{{-- resources/views/admin/tenants/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Edit Tenant')
@section('header', 'Edit Tenant: ' . $tenant->name)

@section('content')
<div class="max-w-4xl mx-auto">
    <form method="POST" action="{{ route('admin.tenants.update', $tenant) }}">
        @csrf
        @method('PUT')
        
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="p-6 border-b">
                <h3 class="text-lg font-semibold">Tenant Information</h3>
                <p class="text-sm text-gray-500 mt-1">Update organization details</p>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Organization Name *</label>
                        <input type="text" name="name" value="{{ old('name', $tenant->name) }}" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Tenant Type *</label>
                        <select name="type" required class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="Manufacturer" {{ $tenant->type == 'Manufacturer' ? 'selected' : '' }}>Manufacturer</option>
                            <option value="Fabricator" {{ $tenant->type == 'Fabricator' ? 'selected' : '' }}>Fabricator</option>
                            <option value="Installer" {{ $tenant->type == 'Installer' ? 'selected' : '' }}>Installer</option>
                            <option value="Retailer" {{ $tenant->type == 'Retailer' ? 'selected' : '' }}>Retailer / Showroom</option>
                            <option value="Demo" {{ $tenant->type == 'Demo' ? 'selected' : '' }}>Internal / Demo</option>
                        </select>
                        @error('type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Subscription Plan *</label>
                        <select name="plan_id" required class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                            @foreach($plans as $plan)
                            <option value="{{ $plan->id }}" {{ $tenant->plan_id == $plan->id ? 'selected' : '' }}>
                                {{ $plan->name }} - ${{ number_format($plan->monthly_price, 2) }}/month
                            </option>
                            @endforeach
                        </select>
                        @error('plan_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Status</label>
                        <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="active" {{ $tenant->status == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="suspended" {{ $tenant->status == 'suspended' ? 'selected' : '' }}>Suspended</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="p-6 border-b">
                <h3 class="text-lg font-semibold">Module Licensing</h3>
                <p class="text-sm text-gray-500 mt-1">Manage which modules this tenant can access</p>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                    @foreach($modules as $module)
                    <label class="flex items-center p-3 border rounded-lg hover:bg-gray-50 cursor-pointer">
                        <input type="checkbox" name="modules[]" value="{{ $module->id }}" 
                               {{ $tenant->modules->contains($module->id) ? 'checked' : '' }}
                               class="mr-3">
                        <div>
                            <div class="font-medium text-sm">{{ $module->name }}</div>
                            <div class="text-xs text-gray-500">{{ $module->slug }}</div>
                        </div>
                    </label>
                    @endforeach
                </div>
                @error('modules') <p class="text-red-500 text-xs mt-2">{{ $message }}</p> @enderror
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="p-6 border-b">
                <h3 class="text-lg font-semibold">Usage Statistics</h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-3 gap-4 text-center">
                    <div class="p-4 bg-gray-50 rounded">
                        <div class="text-2xl font-bold text-blue-600">{{ $tenant->users()->count() }}</div>
                        <div class="text-sm text-gray-600">Total Users</div>
                    </div>
                    <div class="p-4 bg-gray-50 rounded">
                        <div class="text-2xl font-bold text-green-600">{{ $tenant->products()->count() }}</div>
                        <div class="text-sm text-gray-600">Products</div>
                    </div>
                    <div class="p-4 bg-gray-50 rounded">
                        <div class="text-2xl font-bold text-purple-600">{{ $tenant->drafts()->count() }}</div>
                        <div class="text-sm text-gray-600">Design Drafts</div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="flex justify-end space-x-3">
            <a href="{{ route('admin.tenants.index') }}" class="px-4 py-2 border border-gray-300 rounded text-gray-700 hover:bg-gray-50">
                Cancel
            </a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Update Tenant
            </button>
        </div>
    </form>
</div>
@endsection