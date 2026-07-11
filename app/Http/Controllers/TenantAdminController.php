<?php
// app/Http/Controllers/TenantAdminController.php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Tenant;
use App\Models\Module;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TenantAdminController extends Controller
{
    public function dashboard() {
        $tenant = auth()->user()->tenant;
        $stats = [
            'users' => $tenant->users()->count(),
            'products' => $tenant->products()->count(),
            'drafts' => $tenant->drafts()->count(),
            'ordered_drafts' => $tenant->drafts()->where('is_ordered', true)->count(),
            'user_limit' => $tenant->plan->features['max_users'] ?? 999,
        ];
        return view('tenant.dashboard', compact('stats', 'tenant'));
    }

    public function users() {
        $users = auth()->user()->tenant->users()->with('role')->paginate(10);
        return view('tenant.users.index', compact('users'));
    }

    public function createUser() {
        $roles = Role::whereIn('name', ['tenant_admin', 'sales'])->get();
        return view('tenant.users.create', compact('roles'));
    }

    public function storeUser(Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'role_id' => 'required|exists:roles,id',
            'password' => 'required|min:8',
        ]);
        
        $validated['tenant_id'] = auth()->user()->tenant_id;
        $validated['password'] = Hash::make($validated['password']);
        $validated['status'] = 'active';
        
        User::create($validated);
        return redirect()->route('tenant.users.index')->with('success', 'User created successfully.');
    }
    
    public function editUser($id) {
        $user = User::where('tenant_id', auth()->user()->tenant_id)->findOrFail($id);
        $roles = Role::whereIn('name', ['tenant_admin', 'sales'])->get();
        return view('tenant.users.edit', compact('user', 'roles'));
    }
    
    public function updateUser(Request $request, $id) {
        $user = User::where('tenant_id', auth()->user()->tenant_id)->findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role_id' => 'required|exists:roles,id',
            'status' => 'required|in:active,inactive',
        ]);
        
        $user->update($validated);
        return redirect()->route('tenant.users.index')->with('success', 'User updated successfully.');
    }
    
    public function destroyUser($id) {
        $user = User::where('tenant_id', auth()->user()->tenant_id)->findOrFail($id);
        
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }
        
        $user->delete();
        return back()->with('success', 'User deleted successfully.');
    }

    public function modules() {
        $tenant = Tenant::with('plan.modules')->findOrFail(auth()->user()->tenant_id);
        $allModules = Module::where('is_active', true)->get();
        $licensedModules = $tenant->modules;
        
        return view('tenant.modules.index', compact('allModules', 'licensedModules', 'tenant'));
    }

    public function toggleModule(Module $module) {
        $tenant = auth()->user()->tenant;
        
        if ($tenant->modules()->where('module_id', $module->id)->exists()) {
            $tenant->modules()->detach($module->id);
            $message = 'Module disabled successfully.';
        } else {
            // Check if tenant's plan includes this module
            $planModules = $tenant->plan->modules->pluck('id')->toArray();
            if (!in_array($module->id, $planModules)) {
                return back()->with('error', 'This module is not included in your current plan.');
            }
            $tenant->modules()->attach($module->id);
            $message = 'Module enabled successfully.';
        }
        
        return back()->with('success', $message);
    }

    public function subscription() {
        $tenant = auth()->user()->tenant;
        return view('tenant.subscription.index', compact('tenant'));
    }

    public function upgradePlans() {
        $plans = \App\Models\Plan::where('is_active', true)->get();
        return view('tenant.subscription.upgrade', compact('plans'));
    }

    public function changePlan(Request $request) {
        $validated = $request->validate(['plan_id' => 'required|exists:plans,id']);
        auth()->user()->tenant->update(['plan_id' => $validated['plan_id']]);
        return redirect()->route('tenant.subscription.index')->with('success', 'Plan updated successfully.');
    }

    public function invoices() {
        $invoices = []; // Placeholder for real billing logic
        return view('tenant.subscription.invoices', compact('invoices'));
    }

    public function downloadInvoice($id) {
        return back()->with('error', 'Invoice download not available in demo mode.');
    }
}