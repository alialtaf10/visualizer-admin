<?php
// app/Http/Controllers/ActivityLogController.php
namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::with(['user', 'tenant'])
            ->orderBy('created_at', 'desc');
        
        // Filter by tenant (for tenant admins)
        if (!auth()->user()->isSuperAdmin()) {
            $query->where('tenant_id', auth()->user()->tenant_id);
        }
        
        // Apply filters
        if ($request->filled('event_type')) {
            $query->where('event_type', $request->event_type);
        }
        
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }
        
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('user_name', 'like', "%{$search}%")
                  ->orWhere('entity_name', 'like', "%{$search}%");
            });
        }
        
        $logs = $query->paginate(50);
        
        // Get filter options
        $eventTypes = ActivityLog::select('event_type')->distinct()->pluck('event_type');
        $actions = ActivityLog::select('action')->distinct()->pluck('action');
        $users = ActivityLog::select('user_id', 'user_name')->distinct()->get();
        
        return view('admin.audit.index', compact('logs', 'eventTypes', 'actions', 'users'));
    }
    
    public function show(ActivityLog $log)
    {
        // Authorize access
        if (!auth()->user()->isSuperAdmin() && $log->tenant_id !== auth()->user()->tenant_id) {
            abort(403);
        }
        
        return view('admin.audit.show', compact('log'));
    }
    
    public function export(Request $request)
    {
        $query = ActivityLog::with(['user', 'tenant']);
        
        if (!auth()->user()->isSuperAdmin()) {
            $query->where('tenant_id', auth()->user()->tenant_id);
        }
        
        // Apply same filters as index
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $logs = $query->get();
        
        // Generate CSV export
        $filename = "audit_logs_" . date('Y-m-d_His') . ".csv";
        $handle = fopen('php://temp', 'w');
        
        // Add headers
        fputcsv($handle, ['ID', 'Date', 'User', 'Action', 'Event Type', 'Description', 'IP Address', 'Tenant']);
        
        // Add data
        foreach ($logs as $log) {
            fputcsv($handle, [
                $log->id,
                $log->created_at,
                $log->user_name,
                $log->action,
                $log->event_type,
                $log->description,
                $log->ip_address,
                $log->tenant_name,
            ]);
        }
        
        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);
        
        return response($csv, 200)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', "attachment; filename={$filename}");
    }
    
    public function stats()
    {
        $query = ActivityLog::query();
        
        if (!auth()->user()->isSuperAdmin()) {
            $query->where('tenant_id', auth()->user()->tenant_id);
        }
        
        $stats = [
            'total_actions' => $query->count(),
            'by_action' => $query->select('action', DB::raw('count(*) as count'))
                ->groupBy('action')
                ->get(),
            'by_event_type' => $query->select('event_type', DB::raw('count(*) as count'))
                ->groupBy('event_type')
                ->get(),
            'last_24_hours' => $query->where('created_at', '>=', now()->subDay())->count(),
            'critical_actions' => $query->where('is_critical', true)->count(),
            'top_users' => $query->select('user_name', DB::raw('count(*) as count'))
                ->whereNotNull('user_name')
                ->groupBy('user_name')
                ->orderBy('count', 'desc')
                ->limit(5)
                ->get(),
        ];
        
        return response()->json($stats);
    }
    
    public function cleanup(Request $request)
    {
        if (!auth()->user()->isSuperAdmin()) {
            abort(403);
        }
        
        $days = $request->input('days', 90);
        $deleted = ActivityLog::where('created_at', '<', now()->subDays($days))->delete();
        
        return back()->with('success', "Deleted {$deleted} log entries older than {$days} days.");
    }
}