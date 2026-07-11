{{-- resources/views/admin/audit/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Log Details')
@section('header', 'Audit Log Details')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="p-6 border-b bg-gray-50">
            <div class="flex justify-between items-center">
                <div>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                        @if($log->action === 'create') bg-green-100 text-green-800
                        @elseif($log->action === 'update') bg-blue-100 text-blue-800
                        @elseif($log->action === 'delete') bg-red-100 text-red-800
                        @else bg-gray-100 text-gray-800
                        @endif">
                        {{ $log->action_icon }} {{ ucfirst($log->action) }}
                    </span>
                    <span class="ml-2 text-sm text-gray-500">ID: {{ $log->id }}</span>
                </div>
                <div class="text-sm text-gray-500">
                    {{ $log->created_at->format('F j, Y g:i A') }}
                </div>
            </div>
        </div>
        
        <div class="p-6 space-y-6">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">User</label>
                    <p class="text-gray-900">{{ $log->user_name ?? 'System' }}</p>
                    <p class="text-sm text-gray-500">{{ $log->user_email }}</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Role</label>
                    <p class="text-gray-900">{{ $log->user_role ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Tenant</label>
                    <p class="text-gray-900">{{ $log->tenant_name ?? 'Platform' }}</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Event Type</label>
                    <p class="text-gray-900">{{ ucfirst($log->event_type) }}</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Entity</label>
                    <p class="text-gray-900">{{ class_basename($log->entity_type) }}</p>
                    <p class="text-sm text-gray-500">ID: {{ $log->entity_id }}</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Entity Name</label>
                    <p class="text-gray-900">{{ $log->entity_name ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">IP Address</label>
                    <p class="text-gray-900 font-mono">{{ $log->ip_address ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Request URL</label>
                    <p class="text-gray-900 text-sm">{{ $log->request_url ?? 'N/A' }}</p>
                </div>
            </div>
            
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Description</label>
                <p class="text-gray-900 bg-gray-50 p-3 rounded">{{ $log->description }}</p>
            </div>
            
            @if($log->old_values || $log->new_values)
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase mb-2">Changes</label>
                <div class="space-y-2">
                    @if($log->changes)
                        @foreach($log->changes as $field => $newValue)
                            <div class="bg-gray-50 p-3 rounded">
                                <div class="font-mono text-sm font-semibold text-gray-700">{{ $field }}</div>
                                <div class="grid grid-cols-2 gap-4 mt-2 text-sm">
                                    <div>
                                        <span class="text-xs text-gray-500">Old Value</span>
                                        <div class="font-mono text-red-600">{{ json_encode($log->old_values[$field] ?? 'null') }}</div>
                                    </div>
                                    <div>
                                        <span class="text-xs text-gray-500">New Value</span>
                                        <div class="font-mono text-green-600">{{ json_encode($newValue) }}</div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
            @endif
            
            @if($log->metadata)
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Metadata</label>
                <pre class="bg-gray-900 text-green-400 p-4 rounded text-xs overflow-x-auto">{{ json_encode($log->metadata, JSON_PRETTY_PRINT) }}</pre>
            </div>
            @endif
        </div>
        
        <div class="p-6 border-t bg-gray-50 flex justify-between">
            <a href="{{ route('admin.audit.logs', ['user_id' => $log->user_id]) }}" class="text-blue-600 hover:text-blue-800">
                ← View all logs from this user
            </a>
            <a href="{{ route('admin.audit.logs') }}" class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
                Back to Logs
            </a>
        </div>
    </div>
</div>
@endsection