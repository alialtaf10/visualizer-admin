<?php
// app/Http/Controllers/UserController.php (Tenant User Management)
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = auth()->user()->tenant->users()->with('role')->paginate(10);
        return view('tenant.users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::whereIn('name', ['tenant_admin', 'sales', 'surveyor', 'manufacturing_operator', 'read_only'])->get();
        return view('tenant.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role_id' => 'required|exists:roles,id',
            'password' => 'required|min:8',
            'send_invite' => 'boolean',
        ]);
        
        $validated['tenant_id'] = auth()->user()->tenant_id;
        $validated['password'] = Hash::make($validated['password']);
        $validated['status'] = 'active';
        
        $user = User::create($validated);
        
        if ($request->send_invite) {
            // Send invitation email here
            // Mail::to($user->email)->send(new UserInvitation($user, $request->password));
        }
        
        return redirect()->route('tenant.users.index')->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        $this->authorizeTenantAccess($user);
        $roles = Role::whereIn('name', ['tenant_admin', 'sales', 'surveyor', 'manufacturing_operator', 'read_only'])->get();
        return view('tenant.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $this->authorizeTenantAccess($user);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role_id' => 'required|exists:roles,id',
            'status' => 'required|in:active,inactive',
        ]);
        
        $user->update($validated);
        
        return redirect()->route('tenant.users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        $this->authorizeTenantAccess($user);
        
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }
        
        $user->delete();
        return back()->with('success', 'User deleted successfully.');
    }
    
    public function impersonate(User $user)
    {
        if (!auth()->user()->isSuperAdmin()) {
            abort(403);
        }
        
        session(['impersonate' => auth()->id()]);
        auth()->login($user);
        
        return redirect()->route('tenant.dashboard')->with('success', 'Impersonating user: ' . $user->name);
    }
    
    public function leaveImpersonate()
    {
        if (!session('impersonate')) {
            abort(403);
        }
        
        $originalUserId = session('impersonate');
        session()->forget('impersonate');
        auth()->loginUsingId($originalUserId);
        
        return redirect()->route('admin.dashboard')->with('success', 'Returned to admin account.');
    }
    
    public function profile() {
        $user = auth()->user();
        return view('tenant.profile.index', compact('user'));
    }

    public function updateProfile(Request $request) {
        $user = auth()->user();
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);
        
        $user->update($validated);
        return back()->with('success', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request) {
        $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|min:8|confirmed',
        ]);
        
        auth()->user()->update(['password' => Hash::make($request->password)]);
        return back()->with('success', 'Password updated successfully.');
    }

    public function sessions() {
        $sessions = \Illuminate\Support\Facades\DB::table('sessions')
            ->where('user_id', auth()->id())
            ->get();
        return view('tenant.profile.sessions', compact('sessions'));
    }

    public function destroySession($id) {
        \Illuminate\Support\Facades\DB::table('sessions')->where('id', $id)->delete();
        return back()->with('success', 'Session terminated.');
    }

    private function authorizeTenantAccess($user)
    {
        if (!auth()->user()->isSuperAdmin() && $user->tenant_id !== auth()->user()->tenant_id) {
            abort(403);
        }
    }
}