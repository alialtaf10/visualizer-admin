@extends('layouts.app')

@section('title', 'Platform Control')
@section('header', 'System Overview')
@section('subheader', 'Global monitoring and infrastructure management')

@section('content')
<div class="space-y-10 animate-fade-in">
    {{-- High-Level Stats --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @php
            $statsConfig = [
                ['label' => 'Global Tenants', 'value' => $stats['tenants'] ?? 0, 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4', 'color' => 'brand'],
                ['label' => 'Active Sessions', 'value' => $stats['active_tenants'] ?? 0, 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'emerald'],
                ['label' => 'Pipeline Drafts', 'value' => $stats['total_drafts'] ?? 0, 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'color' => 'accent'],
                ['label' => 'Annual Revenue', 'value' => '£' . number_format($stats['revenue'] ?? 0, 0), 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'amber'],
            ];
        @endphp

        @foreach($statsConfig as $s)
        <div class="glass p-8 rounded-[2.5rem] shadow-xl border-white relative overflow-hidden group">
            <div class="absolute -top-4 -right-4 w-20 h-20 bg-{{ $s['color'] }}-500/5 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-{{ $s['color'] === 'brand' ? 'brand-50' : ($s['color'] === 'accent' ? 'accent-50' : $s['color'] . '-50') }} rounded-2xl flex items-center justify-center text-{{ $s['color'] === 'brand' ? 'brand-600' : ($s['color'] === 'accent' ? 'accent-600' : $s['color'] . '-600') }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="{{ $s['icon'] }}" stroke-width="2.5"></path></svg>
                </div>
                <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Global</span>
            </div>
            <h4 class="text-3xl font-black text-slate-800 tracking-tight">{{ $s['value'] }}</h4>
            <p class="text-[10px] font-bold text-slate-400 mt-1 uppercase tracking-widest">{{ $s['label'] }}</p>
        </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
        {{-- Growth Activity --}}
        <div class="glass rounded-[2.5rem] shadow-xl border-white overflow-hidden flex flex-col">
            <div class="px-10 py-8 border-b border-slate-50 flex justify-between items-center bg-white/30">
                <h3 class="text-xl font-black text-slate-800 tracking-tight">Recent Onboarding</h3>
                <a href="{{ route('admin.tenants.index') }}" class="text-[10px] font-black text-brand-600 hover:text-brand-700 uppercase tracking-widest transition">Full Registry</a>
            </div>
            <div class="p-10 space-y-8 flex-1">
                @forelse($recentTenants ?? [] as $tenant)
                    <div class="flex items-center justify-between group">
                        <div class="flex items-center space-x-5">
                            <div class="w-14 h-14 bg-gradient-to-br from-slate-50 to-slate-100 rounded-[1.25rem] flex items-center justify-center text-slate-400 font-black group-hover:from-brand-50 group-hover:to-brand-100 group-hover:text-brand-600 transition-all duration-300 shadow-sm ring-1 ring-slate-200/50">
                                {{ substr($tenant->name, 0, 1) }}
                            </div>
                            <div>
                                <p class="text-sm font-black text-slate-800 tracking-tight">{{ $tenant->name }}</p>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-0.5">{{ $tenant->plan->name ?? 'STANDARD' }} • {{ $tenant->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        <span class="px-4 py-1.5 text-[10px] font-black uppercase tracking-widest rounded-xl {{ $tenant->status === 'active' ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }}">
                            {{ $tenant->status }}
                        </span>
                    </div>
                @empty
                    <div class="text-center py-20 bg-slate-50/30 rounded-[2rem] border border-dashed border-slate-200">
                        <p class="text-sm font-bold text-slate-400 uppercase tracking-widest">No active growth</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Resource Saturation --}}
        <div class="glass rounded-[2.5rem] shadow-xl border-white overflow-hidden">
            <div class="px-10 py-8 border-b border-slate-50 flex justify-between items-center bg-white/30">
                <h3 class="text-xl font-black text-slate-800 tracking-tight">Module Adoption</h3>
                <a href="{{ route('admin.modules.index') }}" class="text-[10px] font-black text-accent-600 hover:text-accent-700 uppercase tracking-widest transition">Configurations</a>
            </div>
            <div class="p-10 space-y-10">
                @forelse($modules ?? [] as $module)
                    <div class="group">
                        <div class="flex justify-between items-end mb-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-1.5 h-1.5 bg-brand-500 rounded-full"></div>
                                <span class="text-sm font-black text-slate-700 group-hover:text-brand-600 transition-colors">{{ $module->name }}</span>
                            </div>
                            <span class="text-xs font-black text-slate-900 bg-white px-3 py-1 rounded-lg shadow-sm border border-slate-100">{{ $module->tenants_count ?? 0 }} <span class="text-[9px] text-slate-400 uppercase ml-1">Installs</span></span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden p-0.5 shadow-inner">
                            @php 
                                $totalTenants = \App\Models\Tenant::count() ?: 1;
                                $percentage = (($module->tenants_count ?? 0) / $totalTenants) * 100;
                            @endphp
                            <div class="bg-gradient-to-r from-brand-600 to-accent-500 rounded-full h-full transition-all duration-1000 ease-out" style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-slate-400 text-center py-20 font-bold uppercase tracking-widest">No modules licensed</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- System Core Actions --}}
    <div>
        <h3 class="text-xl font-black text-slate-800 tracking-tight mb-8 ml-4 flex items-center">
            <span class="w-2 h-8 bg-brand-500 rounded-full mr-4"></span>
            System Infrastructure
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @php
                $actions = [
                    ['route' => 'admin.tenants.create', 'label' => 'Add Tenant', 'desc' => 'Provision new organization', 'icon' => 'M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z', 'color' => 'brand'],
                    ['route' => 'admin.plans.index', 'label' => 'Tiers & Pricing', 'desc' => 'Manage service subscription', 'icon' => 'M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z', 'color' => 'emerald'],
                    ['route' => 'admin.settings.index', 'label' => 'Cloud Settings', 'desc' => 'Core system parameters', 'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z', 'color' => 'accent'],
                ];
            @endphp

            @foreach($actions as $a)
            <a href="{{ route($a['route']) }}" class="glass group p-8 rounded-[2.5rem] hover:scale-[1.03] transition-all duration-500 border-white relative overflow-hidden shadow-xl hover:shadow-2xl">
                <div class="relative z-10">
                    <div class="w-14 h-14 bg-{{ $a['color'] === 'brand' ? 'brand' : ($a['color'] === 'accent' ? 'accent' : $a['color']) }}-500 rounded-2xl flex items-center justify-center text-white shadow-xl shadow-{{ $a['color'] === 'brand' ? 'brand' : ($a['color'] === 'accent' ? 'accent' : $a['color']) }}-500/20 mb-8 group-hover:rotate-12 transition-transform duration-500">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="{{ $a['icon'] }}" stroke-width="2.5"></path></svg>
                    </div>
                    <h4 class="text-xl font-black text-slate-800 tracking-tight">{{ $a['label'] }}</h4>
                    <p class="text-sm font-bold text-slate-400 mt-1 leading-relaxed">{{ $a['desc'] }}</p>
                </div>
                <div class="absolute -bottom-4 -right-4 w-24 h-24 bg-slate-50 rounded-full group-hover:scale-150 transition-transform duration-700 opacity-50"></div>
            </a>
            @endforeach
        </div>
    </div>
</div>
@endsection