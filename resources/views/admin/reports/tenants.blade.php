@extends('layouts.app')

@section('title', 'Tenant Analytics')
@section('header', 'Tenant Analytics')
@section('subheader', 'Detailed metrics and performance per tenant')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-gray-50 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                    <th class="px-6 py-4">Tenant Name</th>
                    <th class="px-6 py-4 text-center">Users</th>
                    <th class="px-6 py-4 text-center">Products</th>
                    <th class="px-6 py-4 text-center">Drafts</th>
                    <th class="px-6 py-4">Current Plan</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Created At</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($tenants as $tenant)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4">
                        <p class="font-bold text-gray-900">{{ $tenant->name }}</p>
                        <p class="text-xs text-gray-500 uppercase tracking-tighter">{{ $tenant->type }}</p>
                    </td>
                    <td class="px-6 py-4 text-center font-medium text-gray-700">{{ $tenant->users_count }}</td>
                    <td class="px-6 py-4 text-center font-medium text-gray-700">{{ $tenant->products_count }}</td>
                    <td class="px-6 py-4 text-center font-medium text-gray-700">{{ $tenant->drafts_count }}</td>
                    <td class="px-6 py-4">
                        <span class="bg-blue-50 text-blue-700 px-2 py-1 rounded text-xs font-semibold">
                            {{ $tenant->plan->name ?? 'No Plan' }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs rounded-full {{ $tenant->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ ucfirst($tenant->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">
                        {{ $tenant->created_at->format('M d, Y') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($tenants->hasPages())
    <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
        {{ $tenants->links() }}
    </div>
    @endif
</div>
@endsection
