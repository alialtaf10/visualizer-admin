{{-- resources/views/admin/tenants/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Create Tenant')
@section('header', 'Create New Tenant')

@section('content')
<div class="max-w-4xl mx-auto">
    <form method="POST" action="{{ route('admin.tenants.store') }}">
        @csrf
        
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="p-6 border-b">
                <h3 class="text-lg font-semibold">Tenant Information</h3>
                <p class="text-sm text-gray-500 mt-1">Basic information about the organization</p>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Organization Name *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <p class="text-xs text-gray-500 mt-1">Example: ABC Windows Ltd.</p>
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Tenant Type *</label>
                        <select name="type" required class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Select Type</option>
                            <option value="Manufacturer" {{ old('type') == 'Manufacturer' ? 'selected' : '' }}>Manufacturer</option>
                            <option value="Fabricator" {{ old('type') == 'Fabricator' ? 'selected' : '' }}>Fabricator</option>
                            <option value="Installer" {{ old('type') == 'Installer' ? 'selected' : '' }}>Installer</option>
                            <option value="Retailer" {{ old('type') == 'Retailer' ? 'selected' : '' }}>Retailer / Showroom</option>
                            <option value="Demo" {{ old('type') == 'Demo' ? 'selected' : '' }}>Internal / Demo</option>
                        </select>
                        @error('type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Subscription Plan *</label>
                        <select name="plan_id" required class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Select Plan</option>
                            @foreach($plans as $plan)
                            <option value="{{ $plan->id }}" {{ old('plan_id') == $plan->id ? 'selected' : '' }}>
                                {{ $plan->name }} - ${{ number_format($plan->monthly_price, 2) }}/month
                            </option>
                            @endforeach
                        </select>
                        @error('plan_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Initial Status</label>
                        <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="active">Active</option>
                            <option value="suspended">Suspended</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="p-6 border-b">
                <h3 class="text-lg font-semibold">Admin User Account</h3>
                <p class="text-sm text-gray-500 mt-1">Create the initial admin user for this tenant</p>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Admin Name *</label>
                        <input type="text" name="admin_name" value="{{ old('admin_name') }}" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('admin_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Admin Email *</label>
                        <input type="email" name="admin_email" value="{{ old('admin_email') }}" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('admin_email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
                
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Temporary Password *</label>
                    <input type="password" name="admin_password" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <p class="text-xs text-gray-500 mt-1">Minimum 8 characters. User can change this on first login.</p>
                    @error('admin_password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="p-6 border-b">
                <h3 class="text-lg font-semibold">Module Licensing</h3>
                <p class="text-sm text-gray-500 mt-1">Select which modules this tenant can access (based on their plan)</p>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                    @foreach($modules as $module)
                    <label class="flex items-center p-3 border rounded-lg hover:bg-gray-50 cursor-pointer">
                        <input type="checkbox" name="modules[]" value="{{ $module->id }}" 
                               {{ in_array($module->id, old('modules', [])) ? 'checked' : '' }}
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
                <h3 class="text-lg font-semibold">Additional Settings</h3>
                <p class="text-sm text-gray-500 mt-1">Optional configuration for this tenant</p>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Timezone</label>
                        <select name="settings[timezone]" class="w-full px-3 py-2 border border-gray-300 rounded">
                            <option value="UTC">UTC</option>
                            <option value="America/New_York">Eastern Time</option>
                            <option value="America/Chicago">Central Time</option>
                            <option value="America/Denver">Mountain Time</option>
                            <option value="America/Los_Angeles">Pacific Time</option>
                            <option value="Europe/London">London</option>
                            <option value="Europe/Paris">Paris</option>
                            <option value="Asia/Dubai">Dubai</option>
                            <option value="Asia/Singapore">Singapore</option>
                            <option value="Australia/Sydney">Sydney</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Language</label>
                        <select name="settings[locale]" class="w-full px-3 py-2 border border-gray-300 rounded">
                            <option value="en">English</option>
                            <option value="es">Spanish</option>
                            <option value="fr">French</option>
                            <option value="de">German</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="flex justify-end space-x-3">
            <a href="{{ route('admin.tenants.index') }}" class="px-4 py-2 border border-gray-300 rounded text-gray-700 hover:bg-gray-50">
                Cancel
            </a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Create Tenant
            </button>
        </div>
    </form>
</div>
@endsection