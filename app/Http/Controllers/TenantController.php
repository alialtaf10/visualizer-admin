<?php
// app/Http/Controllers/TenantController.php (for Platform Admin)
namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\Plan;
use App\Models\Module;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TenantController extends Controller
{
    public function index()
    {
        $tenants = Tenant::with('plan', 'users')->paginate(15);
        return view('admin.tenants.index', compact('tenants'));
    }

    public function create()
    {
        $plans = Plan::all();
        $modules = Module::where('is_active', true)->get();
        return view('admin.tenants.create', compact('plans', 'modules'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:Manufacturer,Fabricator,Installer,Retailer,Demo',
            'plan_id' => 'required|exists:plans,id',
            'modules' => 'array',
            'modules.*' => 'exists:modules,id',
            'admin_name' => 'required|string|max:255',
            'admin_email' => 'required|email|unique:users,email',
            'admin_password' => 'required|min:8',
        ]);
        
        $tenant = Tenant::create([
            'name' => $validated['name'],
            'type' => $validated['type'],
            'plan_id' => $validated['plan_id'],
            'status' => 'active',
            'settings' => ['timezone' => 'UTC', 'locale' => 'en'],
        ]);
        
        if (!empty($validated['modules'])) {
            $tenant->modules()->attach($validated['modules']);
        }
        
        $adminRole = \App\Models\Role::where('name', 'tenant_admin')->first();
        
        User::create([
            'name' => $validated['admin_name'],
            'email' => $validated['admin_email'],
            'password' => Hash::make($validated['admin_password']),
            'tenant_id' => $tenant->id,
            'role_id' => $adminRole->id,
            'status' => 'active',
        ]);
        
        return redirect()->route('admin.tenants.index')->with('success', 'Tenant created successfully.');
    }

    public function edit(Tenant $tenant)
    {
        $plans = Plan::all();
        $modules = Module::where('is_active', true)->get();
        return view('admin.tenants.edit', compact('tenant', 'plans', 'modules'));
    }

    public function update(Request $request, Tenant $tenant)
    {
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

    public function destroy(Tenant $tenant)
    {
        if ($tenant->users()->count() > 0) {
            return back()->with('error', 'Cannot delete tenant with existing users.');
        }
        
        $tenant->delete();
        return back()->with('success', 'Tenant deleted successfully.');
    }
    
    public function show(Tenant $tenant)
    {
        $stats = [
            'users' => $tenant->users()->count(),
            'products' => $tenant->products()->count(),
            'drafts' => $tenant->drafts()->count(),
            'modules' => $tenant->modules()->count(),
        ];
        
        return view('admin.tenants.show', compact('tenant', 'stats'));
    }
    
    public function suspend(Tenant $tenant)
    {
        $tenant->update(['status' => 'suspended']);
        return back()->with('success', 'Tenant suspended successfully.');
    }
    
    public function activate(Tenant $tenant)
    {
        $tenant->update(['status' => 'active']);
        return back()->with('success', 'Tenant activated successfully.');
    }
}