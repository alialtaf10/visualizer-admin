{{-- resources/views/admin/modules/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Create Module')
@section('header', 'Create New Module')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow p-6">
        <form method="POST" action="{{ route('admin.modules.store') }}">
            @csrf
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Module Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" required 
                       class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                <p class="text-xs text-gray-500 mt-1">Example: Quoting Module, Manufacturing Module</p>
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Module Slug *</label>
                <input type="text" name="slug" value="{{ old('slug') }}" required 
                       class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                <p class="text-xs text-gray-500 mt-1">Unique identifier: quoting, manufacturing, inventory (lowercase, no spaces)</p>
                @error('slug') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Description</label>
                <textarea name="description" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description') }}</textarea>
                <p class="text-xs text-gray-500 mt-1">Describe what this module does and its features</p>
                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            
            <div class="mb-6">
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} 
                           class="mr-2">
                    <span class="text-gray-700 text-sm font-bold">Active</span>
                </label>
                <p class="text-xs text-gray-500 mt-1">Inactive modules won't be available to any tenant</p>
            </div>
            
            <div class="flex justify-end space-x-3">
                <a href="{{ route('admin.modules.index') }}" class="px-4 py-2 border border-gray-300 rounded text-gray-700 hover:bg-gray-50">
                    Cancel
                </a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    Create Module
                </button>
            </div>
        </form>
    </div>
</div>
@endsection