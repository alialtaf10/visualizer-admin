@extends('layouts.app')

@section('title', 'User Activity')
@section('header', 'User Activity')
@section('subheader', 'Track performance and activity of your team members')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    {{-- User Performance Table --}}
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                <h3 class="font-bold text-gray-800">Team Performance</h3>
                <form action="{{ route('tenant.reports.export') }}" method="GET">
                    <input type="hidden" name="type" value="users">
                    <button type="submit" class="text-sm text-blue-600 hover:text-blue-800 font-medium">Export CSV</button>
                </form>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="bg-gray-50 text-xs font-semibold text-gray-500 uppercase">
                            <th class="px-6 py-4">User</th>
                            <th class="px-6 py-4 text-center">Drafts Created</th>
                            <th class="px-6 py-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($users as $user)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                <p class="font-bold text-gray-900">{{ $user->name }}</p>
                                <p class="text-xs text-gray-500">{{ $user->email }}</p>
                            </td>
                            <td class="px-6 py-4 text-center font-bold text-gray-700">{{ $user->drafts_count }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-0.5 rounded text-xs font-semibold {{ $user->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ ucfirst($user->status) }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Recent Logs --}}
    <div class="space-y-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-bold text-gray-800 mb-6">Recent Activity Logs</h3>
            <div class="space-y-4">
                @foreach($activityLogs as $log)
                <div class="flex items-start space-x-3 text-xs">
                    <div class="p-1.5 bg-gray-50 rounded-lg text-gray-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900">{{ $log->description }}</p>
                        <p class="text-gray-500">{{ $log->user->name ?? 'System' }} • {{ $log->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
