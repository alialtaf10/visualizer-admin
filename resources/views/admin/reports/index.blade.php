@extends('layouts.app')

@section('title', 'Platform Intelligence')
@section('header', 'System Reports')
@section('subheader', 'Aggregate performance metrics and growth analytics')

@section('content')
<div class="space-y-10 animate-fade-in">
    {{-- High-Level Overview --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="glass p-8 rounded-[2.5rem] shadow-xl border-white relative overflow-hidden group">
            <div class="absolute -top-4 -right-4 w-24 h-24 bg-brand-500/5 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4">Total Ecosystem</p>
            <div class="flex items-baseline space-x-2">
                <h4 class="text-4xl font-black text-slate-800 tracking-tight">{{ number_format($stats['total_tenants']) }}</h4>
                <span class="text-xs font-bold text-emerald-500">TENANTS</span>
            </div>
            <div class="mt-4 flex items-center space-x-2">
                <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></div>
                <p class="text-[10px] font-black text-emerald-600 uppercase tracking-widest">{{ $stats['active_tenants'] }} ACTIVE NOW</p>
            </div>
        </div>

        <div class="glass p-8 rounded-[2.5rem] shadow-xl border-white relative overflow-hidden group">
            <div class="absolute -top-4 -right-4 w-24 h-24 bg-accent-500/5 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4">User Adoption</p>
            <div class="flex items-baseline space-x-2">
                <h4 class="text-4xl font-black text-slate-800 tracking-tight">{{ number_format($stats['total_users']) }}</h4>
                <span class="text-xs font-bold text-slate-300">ACCOUNTS</span>
            </div>
            <div class="mt-4 w-full bg-slate-100 h-1.5 rounded-full overflow-hidden">
                <div class="bg-accent-500 h-full rounded-full" style="width: 75%"></div>
            </div>
        </div>

        <div class="glass p-8 rounded-[2.5rem] shadow-xl border-white relative overflow-hidden group">
            <div class="absolute -top-4 -right-4 w-24 h-24 bg-brand-600/5 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4">Design Velocity</p>
            <div class="flex items-baseline space-x-2">
                <h4 class="text-4xl font-black text-slate-800 tracking-tight">{{ number_format($stats['total_drafts']) }}</h4>
                <span class="text-xs font-bold text-brand-500">DRAFTS</span>
            </div>
            <p class="text-[10px] font-bold text-slate-400 uppercase mt-2">{{ $stats['ordered_drafts'] }} PROJECTS CONVERTED</p>
        </div>

        <div class="glass p-8 rounded-[2.5rem] shadow-xl border-white relative overflow-hidden group">
            <div class="absolute -top-4 -right-4 w-24 h-24 bg-emerald-600/5 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4">Revenue Stream</p>
            <div class="flex items-baseline space-x-2">
                <h4 class="text-4xl font-black text-emerald-600 tracking-tight">£{{ number_format($stats['revenue'], 0) }}</h4>
                <span class="text-xs font-bold text-emerald-500">ARR</span>
            </div>
            <div class="mt-4 flex items-center text-xs font-black text-slate-300 uppercase tracking-widest">
                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" stroke-width="3"></path></svg>
                Growth Trend
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
        {{-- High-Volume Tenants --}}
        <div class="glass rounded-[2.5rem] shadow-xl border-white overflow-hidden flex flex-col">
            <div class="px-10 py-8 border-b border-slate-50 flex justify-between items-center bg-white/30">
                <h3 class="text-xl font-black text-slate-800 tracking-tight">Active Performance</h3>
                <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest">BY DESIGN COUNT</span>
            </div>
            <div class="overflow-x-auto custom-scrollbar">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-50/50">
                            <th class="px-10 py-6">Organization</th>
                            <th class="px-10 py-6">Draft Volume</th>
                            <th class="px-10 py-6 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50/50">
                        @foreach($topTenants as $tenant)
                        <tr class="group hover:bg-white/50 transition-all duration-300">
                            <td class="px-10 py-6">
                                <div class="flex items-center space-x-4">
                                    <div class="w-10 h-10 bg-slate-100 rounded-xl flex items-center justify-center text-slate-400 font-black group-hover:bg-brand-50 group-hover:text-brand-600 transition-colors">
                                        {{ substr($tenant->name, 0, 1) }}
                                    </div>
                                    <span class="text-sm font-black text-slate-800 tracking-tight">{{ $tenant->name }}</span>
                                </div>
                            </td>
                            <td class="px-10 py-6">
                                <span class="text-sm font-black text-slate-600">{{ $tenant->drafts_count }}</span>
                            </td>
                            <td class="px-10 py-6 text-right">
                                <span class="px-4 py-1.5 text-[9px] font-black uppercase tracking-widest rounded-xl {{ $tenant->status === 'active' ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }}">
                                    {{ $tenant->status }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Global Event Feed --}}
        <div class="glass rounded-[2.5rem] shadow-xl border-white overflow-hidden">
            <div class="px-10 py-8 border-b border-slate-50 flex justify-between items-center bg-white/30">
                <h3 class="text-xl font-black text-slate-800 tracking-tight">System Events</h3>
                <a href="{{ route('admin.audit.logs') }}" class="text-[10px] font-black text-slate-400 hover:text-brand-600 uppercase tracking-widest transition">Live Logs</a>
            </div>
            <div class="p-10 space-y-6">
                @foreach($recentActivities as $log)
                <div class="flex items-start space-x-5 p-5 bg-slate-50/50 rounded-3xl border border-slate-100 hover:border-brand-200 transition-all group">
                    <div class="w-10 h-10 bg-white rounded-xl shadow-sm flex items-center justify-center text-slate-400 group-hover:text-brand-500 transition-colors shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" stroke-width="2.5"></path></svg>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-black text-slate-800 tracking-tight leading-tight mb-1">{{ $log->description }}</p>
                        <div class="flex items-center space-x-2">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $log->user->name ?? 'SYSTEM_KERNEL' }}</span>
                            <span class="text-slate-200">•</span>
                            <span class="text-[10px] font-bold text-brand-500 uppercase tracking-widest">{{ $log->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
