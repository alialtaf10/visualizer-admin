@extends('layouts.app')

@section('title', 'Module Adoption')
@section('header', 'Module Adoption')
@section('subheader', 'Platform-wide module usage analytics')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-gray-50 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                    <th class="px-6 py-4">Module Name</th>
                    <th class="px-6 py-4">Description</th>
                    <th class="px-6 py-4 text-center">Active Installs</th>
                    <th class="px-6 py-4">Adoption Rate</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($modules as $module)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 font-bold text-gray-900">{{ $module->name }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500 max-w-xs truncate">{{ $module->description }}</td>
                    <td class="px-6 py-4 text-center font-bold text-blue-600">{{ $module->tenants_count }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-24 bg-gray-100 rounded-full h-1.5">
                                @php $rate = $totalTenants > 0 ? ($module->tenants_count / $totalTenants) * 100 : 0; @endphp
                                <div class="bg-blue-600 rounded-full h-1.5" style="width: {{ $rate }}%"></div>
                            </div>
                            <span class="text-xs font-medium text-gray-600">{{ round($rate) }}%</span>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
