<?php
// app/Http/Controllers/ReportController.php
namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\Draft;
use App\Models\User;
use App\Models\Product;
use App\Models\ActivityLog;
use App\Models\Module;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Helpers\ActivityLogger;

class ReportController extends Controller
{
    public function platformReports()
    {
        if (!auth()->user()->isSuperAdmin()) {
            abort(403);
        }
        
        $stats = [
            'total_tenants' => Tenant::count(),
            'active_tenants' => Tenant::where('status', 'active')->count(),
            'suspended_tenants' => Tenant::where('status', 'suspended')->count(),
            'total_users' => User::count(),
            'total_drafts' => Draft::count(),
            'ordered_drafts' => Draft::where('is_ordered', true)->count(),
            'total_products' => Product::count(),
            'total_modules' => Module::count(),
            'revenue' => Tenant::where('status', 'active')->with('plan')->get()->sum(function($tenant) {
                return $tenant->plan->monthly_price ?? 0;
            }),
        ];
        
        $recentActivities = ActivityLog::with('user')->latest()->limit(10)->get();
        $topTenants = Tenant::withCount('drafts')->orderBy('drafts_count', 'desc')->limit(5)->get();
        
        return view('admin.reports.index', compact('stats', 'recentActivities', 'topTenants'));
    }
    
    public function tenantAnalytics()
    {
        $tenants = Tenant::withCount(['users', 'drafts', 'products'])
            ->with('plan')
            ->paginate(20);
            
        return view('admin.reports.tenants', compact('tenants'));
    }
    
    public function revenueReports()
    {
        $revenueByMonth = Tenant::where('status', 'active')
            ->with('plan')
            ->get()
            ->groupBy(function($tenant) {
                return $tenant->created_at->format('Y-m');
            })
            ->map(function($group) {
                return $group->sum(function($tenant) {
                    return $tenant->plan->monthly_price ?? 0;
                });
            });
            
        $planDistribution = Tenant::with('plan')
            ->get()
            ->groupBy('plan.name')
            ->map(function($group) {
                return $group->count();
            });
            
        return view('admin.reports.revenue', compact('revenueByMonth', 'planDistribution'));
    }
    
    public function moduleAdoption()
    {
        $modules = Module::withCount('tenants')->get();
        $totalTenants = Tenant::count();
        
        return view('admin.reports.modules', compact('modules', 'totalTenants'));
    }
    
    public function tenantReports()
    {
        $tenant = auth()->user()->tenant;
        
        $stats = [
            'total_users' => $tenant->users()->count(),
            'active_users' => $tenant->users()->where('status', 'active')->count(),
            'total_drafts' => $tenant->drafts()->count(),
            'ordered_drafts' => $tenant->drafts()->where('is_ordered', true)->count(),
            'products_count' => $tenant->products()->count(),
            'categories_count' => $tenant->categories()->count(),
            'conversion_rate' => $tenant->drafts()->count() > 0 
                ? ($tenant->drafts()->where('is_ordered', true)->count() / $tenant->drafts()->count()) * 100 
                : 0,
            'drafts_by_user' => $tenant->drafts()
                ->select('user_id', DB::raw('count(*) as total'))
                ->groupBy('user_id')
                ->with('user')
                ->get(),
            'drafts_by_month' => $tenant->drafts()
                ->select(DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'), DB::raw('count(*) as total'))
                ->groupBy('month')
                ->orderBy('month', 'desc')
                ->limit(12)
                ->get(),
            'top_products' => DB::table('drafts')
                ->where('tenant_id', $tenant->id)
                ->select(DB::raw('JSON_EXTRACT(design_data, "$.products[*].name") as product_names'))
                ->get(),
        ];
        
        return view('tenant.reports.index', compact('stats'));
    }
    
    public function draftAnalytics()
    {
        $tenant = auth()->user()->tenant;
        
        $drafts = $tenant->drafts()
            ->with('user')
            ->select('id', 'customer_name', 'project_ref', 'is_ordered', 'created_at')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
            
        $summary = [
            'total' => $tenant->drafts()->count(),
            'ordered' => $tenant->drafts()->where('is_ordered', true)->count(),
            'pending' => $tenant->drafts()->where('is_ordered', false)->count(),
            'avg_per_user' => $tenant->drafts()->count() / max($tenant->users()->count(), 1),
        ];
        
        return view('tenant.reports.drafts', compact('drafts', 'summary'));
    }
    
    public function userActivity()
    {
        $tenant = auth()->user()->tenant;
        
        $users = $tenant->users()
            ->withCount('drafts')
            ->with('role')
            ->orderBy('drafts_count', 'desc')
            ->paginate(15);
            
        $activityLogs = ActivityLog::where('tenant_id', $tenant->id)
            ->with('user')
            ->latest()
            ->limit(50)
            ->get();
            
        return view('tenant.reports.users', compact('users', 'activityLogs'));
    }
    
    public function productAnalytics()
    {
        $tenant = auth()->user()->tenant;
        
        $products = $tenant->products()
            ->with('category')
            ->withCount('drafts')
            ->orderBy('drafts_count', 'desc')
            ->paginate(20);
            
        $topCategories = $tenant->categories()
            ->withCount('products')
            ->orderBy('products_count', 'desc')
            ->get();
            
        return view('tenant.reports.products', compact('products', 'topCategories'));
    }
    
    public function exportReport(Request $request)
    {
        $tenant = auth()->user()->tenant;
        $type = $request->type;
        
        switch($type) {
            case 'drafts':
                $data = $tenant->drafts()->with('user')->get();
                $filename = "drafts_report_" . date('Y-m-d') . ".csv";
                break;
            case 'users':
                $data = $tenant->users()->with('role')->get();
                $filename = "users_report_" . date('Y-m-d') . ".csv";
                break;
            case 'products':
                $data = $tenant->products()->with('category')->get();
                $filename = "products_report_" . date('Y-m-d') . ".csv";
                break;
            default:
                return back()->with('error', 'Invalid report type');
        }
        
        ActivityLogger::log('export', 'report', "Exported {$type} report");
        
        $handle = fopen('php://temp', 'w');
        
        // Add headers based on type
        if ($type === 'drafts') {
            fputcsv($handle, ['ID', 'Customer Name', 'Project Ref', 'User', 'Ordered', 'Created At']);
            foreach ($data as $item) {
                fputcsv($handle, [
                    $item->id,
                    $item->customer_name,
                    $item->project_ref,
                    $item->user->name,
                    $item->is_ordered ? 'Yes' : 'No',
                    $item->created_at,
                ]);
            }
        } elseif ($type === 'users') {
            fputcsv($handle, ['ID', 'Name', 'Email', 'Role', 'Status', 'Drafts Count', 'Joined']);
            foreach ($data as $item) {
                fputcsv($handle, [
                    $item->id,
                    $item->name,
                    $item->email,
                    $item->role->name,
                    $item->status,
                    $item->drafts_count,
                    $item->created_at,
                ]);
            }
        } elseif ($type === 'products') {
            fputcsv($handle, ['ID', 'Name', 'Category', 'Base Price', 'Material', 'Created At']);
            foreach ($data as $item) {
                fputcsv($handle, [
                    $item->id,
                    $item->name,
                    $item->category->name,
                    $item->base_price,
                    $item->material,
                    $item->created_at,
                ]);
            }
        }
        
        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);
        
        return response($csv, 200)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', "attachment; filename={$filename}");
    }
}