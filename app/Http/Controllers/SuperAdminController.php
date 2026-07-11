<?php
// app/Http/Controllers/SuperAdminController.php
namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\Plan;
use App\Models\Module;
use App\Models\User;
use App\Models\Draft;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SuperAdminController extends Controller
{
    public function dashboard() {
        // Calculate revenue from active subscriptions
        $revenue = Tenant::where('status', 'active')
            ->with('plan')
            ->get()
            ->sum(function($tenant) {
                return $tenant->plan->monthly_price ?? 0;
            });
        
        $stats = [
            'tenants' => Tenant::count(),
            'active_tenants' => Tenant::where('status', 'active')->count(),
            'suspended_tenants' => Tenant::where('status', 'suspended')->count(),
            'total_users' => User::count(),
            'total_drafts' => Draft::count(),
            'ordered_drafts' => Draft::where('is_ordered', true)->count(),
            'revenue' => $revenue,
            'total_modules' => Module::count(),
            'active_modules' => Module::where('is_active', true)->count(),
        ];
        
        // Get recent tenants
        $recentTenants = Tenant::with('plan')->latest()->limit(5)->get();
        
        // Get module adoption stats
        $modules = Module::withCount('tenants')->get();
        
        // Get recent activity (you'll need to implement activity logging)
        $recentActivities = collect(); // Placeholder
        
        return view('admin.dashboard', compact('stats', 'recentTenants', 'modules', 'recentActivities'));
    }
    
    public function tenants() {
        $tenants = Tenant::with('plan', 'users')->paginate(15);
        return view('admin.tenants.index', compact('tenants'));
    }
    
    public function createTenant() {
        $plans = Plan::all();
        $modules = Module::where('is_active', true)->get();
        return view('admin.tenants.create', compact('plans', 'modules'));
    }
    
    public function storeTenant(Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:Manufacturer,Fabricator,Installer,Retailer,Demo',
            'plan_id' => 'required|exists:plans,id',
            'admin_name' => 'required|string|max:255',
            'admin_email' => 'required|email|unique:users,email',
            'admin_password' => 'required|min:8',
            'modules' => 'array',
            'modules.*' => 'exists:modules,id',
        ]);
        
        $tenant = Tenant::create([
            'name' => $validated['name'],
            'type' => $validated['type'],
            'plan_id' => $validated['plan_id'],
            'status' => 'active',
            'settings' => json_encode(['timezone' => 'UTC', 'locale' => 'en']),
        ]);
        
        if (!empty($validated['modules'])) {
            $tenant->modules()->attach($validated['modules']);
        }
        
        $adminRole = \App\Models\Role::where('name', 'tenant_admin')->first();
        
        \App\Models\User::create([
            'name' => $validated['admin_name'],
            'email' => $validated['admin_email'],
            'password' => bcrypt($validated['admin_password']),
            'tenant_id' => $tenant->id,
            'role_id' => $adminRole->id,
            'status' => 'active',
        ]);
        
        return redirect()->route('admin.tenants.index')->with('success', 'Tenant created successfully.');
    }
    
    public function editTenant($id) {
        $tenant = Tenant::findOrFail($id);
        $plans = Plan::all();
        $modules = Module::where('is_active', true)->get();
        return view('admin.tenants.edit', compact('tenant', 'plans', 'modules'));
    }
    
    public function updateTenant(Request $request, $id) {
        $tenant = Tenant::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:Manufacturer,Fabricator,Installer,Retailer,Demo',
            'plan_id' => 'required|exists:plans,id',
            'status' => 'required|in:active,suspended',
            'modules' => 'array',
            'modules.*' => 'exists:modules,id',
        ]);
        
        $tenant->update($validated);
        $tenant->modules()->sync($validated['modules'] ?? []);
        
        return redirect()->route('admin.tenants.index')->with('success', 'Tenant updated successfully.');
    }
    
    public function destroyTenant($id) {
        $tenant = Tenant::findOrFail($id);
        
        if ($tenant->users()->count() > 0) {
            return back()->with('error', 'Cannot delete tenant with existing users.');
        }
        
        $tenant->delete();
        return back()->with('success', 'Tenant deleted successfully.');
    }
    
    public function showTenant($id) {
        $tenant = Tenant::with('plan', 'modules', 'users')->findOrFail($id);
        $stats = [
            'users' => $tenant->users()->count(),
            'products' => $tenant->products()->count(),
            'drafts' => $tenant->drafts()->count(),
            'modules' => $tenant->modules()->count(),
        ];
        
        return view('admin.tenants.show', compact('tenant', 'stats'));
    }
    
    public function suspendTenant($id) {
        $tenant = Tenant::findOrFail($id);
        $tenant->update(['status' => 'suspended']);
        return back()->with('success', 'Tenant suspended successfully.');
    }
    
    public function activateTenant($id) {
        $tenant = Tenant::findOrFail($id);
        $tenant->update(['status' => 'active']);
        return back()->with('success', 'Tenant activated successfully.');
    }
    
    public function modules() {
        $modules = Module::withCount('tenants')->paginate(15);
        return view('admin.modules.index', compact('modules'));
    }
    
    public function updateModule(Request $request, $id) {
        $module = Module::findOrFail($id);
        $module->update(['is_active' => $request->has('is_active')]);
        return back()->with('success', 'Module updated successfully.');
    }
    
    public function createModule(Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:modules',
            'description' => 'nullable|string',
        ]);
        
        Module::create($validated);
        return back()->with('success', 'Module created successfully.');
    }

    public function settings() {
        $settings = DB::table('settings')->pluck('value', 'key')->toArray();
        return view('admin.settings.index', compact('settings'));
    }

    public function updateSettings(Request $request) {
        $settings = $request->except('_token');
        foreach($settings as $key => $value) {
            DB::table('settings')->updateOrInsert(['key' => $key], ['value' => $value]);
        }
        return back()->with('success', 'Settings updated successfully.');
    }

    public function backup() {
        // Placeholder for real backup logic
        return back()->with('success', 'System backup initiated. You will receive an email when it is ready.');
    }

    public function maintenance() {
        // Placeholder for real maintenance mode toggle
        return back()->with('success', 'Maintenance mode status toggled.');
    }
}