{{-- resources/views/admin/tenants/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Tenant Details')
@section('header', 'Tenant: ' . $tenant->name)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Main Content -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Tenant Information -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-start mb-4">
                <h3 class="text-lg font-semibold">Organization Information</h3>
                <div class="flex space-x-2">
                    <a href="{{ route('admin.tenants.edit', $tenant) }}" class="text-blue-600 hover:text-blue-800">Edit</a>
                    @if($tenant->status === 'active')
                        <form method="POST" action="{{ route('admin.tenants.suspend', $tenant) }}" class="inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="text-yellow-600 hover:text-yellow-800">Suspend</button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('admin.tenants.activate', $tenant) }}" class="inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="text-green-600 hover:text-green-800">Activate</button>
                        </form>
                    @endif
                </div>
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-500">Tenant ID</p>
                    <p class="font-medium">#{{ $tenant->id }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Type</p>
                    <p class="font-medium">{{ $tenant->type }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Status</p>
                    <span class="px-2 py-1 text-xs rounded-full {{ $tenant->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ ucfirst($tenant->status) }}
                    </span>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Created</p>
                    <p class="font-medium">{{ $tenant->created_at->format('F d, Y') }}</p>
                </div>
            </div>
        </div>
        
        <!-- Subscription Details -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Subscription Details</h3>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-500">Current Plan</p>
                    <p class="font-medium text-lg">{{ $tenant->plan->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Monthly Price</p>
                    <p class="font-medium text-lg">${{ number_format($tenant->plan->monthly_price, 2) }}</p>
                </div>
                @if($tenant->plan->annual_price)
                <div>
                    <p class="text-sm text-gray-500">Annual Price</p>
                    <p class="font-medium">${{ number_format($tenant->plan->annual_price, 2) }}</p>
                </div>
                @endif
                <div>
                    <p class="text-sm text-gray-500">Billing Cycle</p>
                    <p class="font-medium">Monthly</p>
                </div>
            </div>
            
            @php $features = $tenant->plan->features ?? []; @endphp
            @if(!empty($features))
            <div class="mt-4 pt-4 border-t">
                <p class="text-sm font-semibold text-gray-700 mb-2">Plan Features</p>
                <ul class="grid grid-cols-2 gap-2">
                    <li class="text-sm">• Max Users: {{ $features['max_users'] ?? 'Unlimited' }}</li>
                    <li class="text-sm">• Max Locations: {{ $features['max_locations'] ?? 1 }}</li>
                    <li class="text-sm">• Monthly Quotes: {{ $features['monthly_quotes_limit'] ?? 'Unlimited' }}</li>
                </ul>
            </div>
            @endif
        </div>
        
        <!-- Licensed Modules -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Licensed Modules</h3>
            <div class="flex flex-wrap gap-2">
                @forelse($tenant->modules as $module)
                    <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm">
                        {{ $module->name }}
                    </span>
                @empty
                    <p class="text-gray-500">No modules licensed yet</p>
                @endforelse
            </div>
        </div>
        
        <!-- Users List -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Team Members</h3>
            <div class="space-y-3">
                @foreach($tenant->users as $user)
                <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                    <div>
                        <p class="font-medium">{{ $user->name }}</p>
                        <p class="text-sm text-gray-500">{{ $user->email }}</p>
                    </div>
                    <div>
                        <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">
                            {{ $user->role->name }}
                        </span>
                        @if(auth()->user()->isSuperAdmin())
                            <form method="POST" action="{{ route('admin.impersonate', $user) }}" class="inline ml-2">
                                @csrf
                                <button type="submit" class="text-sm text-purple-600 hover:text-purple-800">Impersonate</button>
                            </form>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    
    <!-- Sidebar -->
    <div class="space-y-6">
        <!-- Statistics -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Statistics</h3>
            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Total Users</span>
                    <span class="font-bold text-xl">{{ $stats['users'] }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Total Products</span>
                    <span class="font-bold text-xl">{{ $stats['products'] }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Design Drafts</span>
                    <span class="font-bold text-xl">{{ $stats['drafts'] }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Active Modules</span>
                    <span class="font-bold text-xl">{{ $stats['modules'] }}</span>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Quick Actions</h3>
            <div class="space-y-2">
                <a href="{{ route('admin.tenants.edit', $tenant) }}" class="block w-full text-center bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Edit Tenant
                </a>
                @if($tenant->status === 'active')
                    <form method="POST" action="{{ route('admin.tenants.suspend', $tenant) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="w-full bg-yellow-600 text-white px-4 py-2 rounded hover:bg-yellow-700">
                            Suspend Tenant
                        </button>
                    </form>
                @else
                    <form method="POST" action="{{ route('admin.tenants.activate', $tenant) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="w-full bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                            Activate Tenant
                        </button>
                    </form>
                @endif
            </div>
        </div>
        
        <!-- System Info -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">System Information</h3>
            <div class="space-y-2 text-sm">
                <div>
                    <span class="text-gray-500">Tenant ID:</span>
                    <code class="ml-2 text-xs">{{ $tenant->id }}</code>
                </div>
                <div>
                    <span class="text-gray-500">Database:</span>
                    <span class="ml-2">Shared (tenant_id isolation)</span>
                </div>
                <div>
                    <span class="text-gray-500">Created:</span>
                    <span class="ml-2">{{ $tenant->created_at->diffForHumans() }}</span>
                </div>
                <div>
                    <span class="text-gray-500">Last Updated:</span>
                    <span class="ml-2">{{ $tenant->updated_at->diffForHumans() }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection