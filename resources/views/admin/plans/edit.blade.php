{{-- resources/views/admin/plans/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Edit Plan')
@section('header', 'Edit Plan: ' . $plan->name)

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-lg shadow p-6">
        <form method="POST" action="{{ route('admin.plans.update', $plan) }}">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Plan Name *</label>
                    <input type="text" name="name" value="{{ old('name', $plan->name) }}" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Monthly Price *</label>
                    <input type="number" step="0.01" name="monthly_price" value="{{ old('monthly_price', $plan->monthly_price) }}" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('monthly_price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
            
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Annual Price</label>
                    <input type="number" step="0.01" name="annual_price" value="{{ old('annual_price', $plan->annual_price) }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Max Users *</label>
                    <input type="number" name="max_users" value="{{ old('max_users', $plan->features['max_users'] ?? 5) }}" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
            
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Max Locations</label>
                    <input type="number" name="max_locations" value="{{ old('max_locations', $plan->features['max_locations'] ?? 1) }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Monthly Quotes Limit</label>
                    <input type="number" name="monthly_quotes_limit" value="{{ old('monthly_quotes_limit', $plan->features['monthly_quotes_limit'] ?? -1) }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Custom Features</label>
                <div id="features-container">
                    @php
                        $features = $plan->features['custom_features'] ?? [];
                    @endphp
                    @if(count($features) > 0)
                        @foreach($features as $index => $feature)
                        <div class="flex mb-2">
                            <input type="text" name="features[]" value="{{ $feature }}" 
                                   class="flex-1 px-3 py-2 border border-gray-300 rounded-l focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <button type="button" onclick="this.parentElement.remove()" class="px-4 py-2 bg-red-200 border border-red-300 border-l-0 rounded-r hover:bg-red-300">
                                ×
                            </button>
                        </div>
                        @endforeach
                    @endif
                    <div class="flex mb-2">
                        <input type="text" name="features[]" placeholder="Enter a feature" 
                               class="flex-1 px-3 py-2 border border-gray-300 rounded-l focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <button type="button" onclick="addFeature()" class="px-4 py-2 bg-gray-200 border border-gray-300 border-l-0 rounded-r hover:bg-gray-300">
                            +
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Included Modules</label>
                <div class="border rounded-lg p-4 max-h-64 overflow-y-auto">
                    @foreach(\App\Models\Module::where('is_active', true)->get() as $module)
                    <label class="flex items-center mb-2">
                        <input type="checkbox" name="modules[]" value="{{ $module->id }}" 
                               {{ $plan->modules->contains($module->id) ? 'checked' : '' }}
                               class="mr-2">
                        <span class="text-sm">{{ $module->name }}</span>
                    </label>
                    @endforeach
                </div>
            </div>
            
            <div class="mb-6">
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" {{ $plan->is_active ? 'checked' : '' }} class="mr-2">
                    <span class="text-gray-700 text-sm font-bold">Active</span>
                </label>
            </div>
            
            <div class="flex justify-end space-x-3">
                <a href="{{ route('admin.plans.index') }}" class="px-4 py-2 border border-gray-300 rounded text-gray-700 hover:bg-gray-50">
                    Cancel
                </a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    Update Plan
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function addFeature() {
    const container = document.getElementById('features-container');
    const div = document.createElement('div');
    div.className = 'flex mb-2';
    div.innerHTML = `
        <input type="text" name="features[]" placeholder="Enter a feature" 
               class="flex-1 px-3 py-2 border border-gray-300 rounded-l focus:outline-none focus:ring-2 focus:ring-blue-500">
        <button type="button" onclick="this.parentElement.remove()" class="px-4 py-2 bg-red-200 border border-red-300 border-l-0 rounded-r hover:bg-red-300">
            ×
        </button>
    `;
    container.appendChild(div);
}
</script>
@endpush
@endsection