{{-- resources/views/admin/modules/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Module Management')
@section('header', 'System Modules')

@section('content')
<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="p-4 border-b flex justify-between items-center">
        <div>
            <h3 class="text-lg font-semibold">Manage Platform Modules</h3>
            <p class="text-sm text-gray-500 mt-1">Enable/disable modules and manage module assignments</p>
        </div>
        <a href="{{ route('admin.modules.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            + New Module
        </a>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Module</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Slug</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tenants</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($modules as $module)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <div class="font-medium">{{ $module->name }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <code class="text-sm bg-gray-100 px-2 py-1 rounded">{{ $module->slug }}</code>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        {{ Str::limit($module->description ?? 'No description', 50) }}
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">
                            {{ $module->tenants_count ?? 0 }} tenants
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <form method="POST" action="{{ route('admin.modules.toggle', $module) }}" class="inline">
                            @csrf
                            <button type="submit" class="focus:outline-none">
                                <span class="px-2 py-1 text-xs rounded-full {{ $module->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $module->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </button>
                        </form>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex space-x-2">
                            <a href="{{ route('admin.modules.edit', $module) }}" class="text-blue-600 hover:text-blue-800">Edit</a>
                            <form method="POST" action="{{ route('admin.modules.destroy', $module) }}" class="inline" onsubmit="return confirm('Delete this module? This action cannot be undone.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                        No modules found. Click "New Module" to create one.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="px-6 py-4 border-t">
        {{ $modules->links() }}
    </div>
</div>

<div class="mt-6 bg-blue-50 rounded-lg p-6">
    <h3 class="text-lg font-semibold mb-2">Module Information</h3>
    <p class="text-sm text-gray-600 mb-4">Modules control which features are available to tenants. Each module can be:</p>
    <ul class="list-disc list-inside text-sm text-gray-600 space-y-1">
        <li>Included in subscription plans</li>
        <li>Purchased as add-ons by tenants</li>
        <li>Enabled/disabled globally by platform admins</li>
        <li>Assigned to specific tenant types</li>
    </ul>
</div>
@endsection