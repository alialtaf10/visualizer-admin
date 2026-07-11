@extends('layouts.app')

@section('title', 'Revenue Reports')
@section('header', 'Revenue Reports')
@section('subheader', 'Platform revenue breakdown and plan distribution')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    {{-- Revenue by Month --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-bold text-gray-800 mb-6">Revenue Trend (Monthly)</h3>
        <div class="space-y-4">
            @foreach($revenueByMonth as $month => $total)
            <div class="flex items-center justify-between">
                <span class="text-gray-600 font-medium">{{ $month }}</span>
                <div class="flex-1 mx-4">
                    <div class="w-full bg-gray-100 rounded-full h-2">
                        @php $maxRevenue = $revenueByMonth->max() ?: 1; @endphp
                        <div class="bg-emerald-500 rounded-full h-2" style="width: {{ ($total / $maxRevenue) * 100 }}%"></div>
                    </div>
                </div>
                <span class="font-bold text-gray-900">${{ number_format($total, 2) }}</span>
            </div>
            @endforeach
        </div>
    </div>
    
    {{-- Plan Distribution --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-bold text-gray-800 mb-6">Plan Distribution</h3>
        <div class="space-y-4">
            @foreach($planDistribution as $planName => $count)
            <div class="flex items-center justify-between">
                <span class="text-gray-600 font-medium">{{ $planName ?: 'No Plan' }}</span>
                <div class="flex-1 mx-4 text-center">
                    <span class="text-xs text-gray-500">{{ $count }} Tenants</span>
                </div>
                <div class="w-1/3">
                    <div class="w-full bg-gray-100 rounded-full h-2">
                        @php $totalTenants = $planDistribution->sum() ?: 1; @endphp
                        <div class="bg-blue-500 rounded-full h-2" style="width: {{ ($count / $totalTenants) * 100 }}%"></div>
                    </div>
                </div>
                <span class="ml-4 font-bold text-gray-900">{{ round(($count / $totalTenants) * 100) }}%</span>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
