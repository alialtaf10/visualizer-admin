@extends('layouts.app')

@section('title', 'Analytics & Insight')
@section('header', 'Workspace Analytics')
@section('subheader', 'Deep dive into your team performance and design metrics')

@section('content')
<div class="space-y-8 animate-fade-in">
    {{-- Top Overview Stats --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="glass p-6 rounded-[2rem] shadow-lg border-white relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-24 h-24 bg-brand-500/5 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Total Drafts</p>
            <div class="flex items-baseline space-x-2">
                <h4 class="text-3xl font-black text-slate-800">{{ $stats['total_drafts'] }}</h4>
                <span class="text-xs font-bold text-emerald-500">+12%</span>
            </div>
            <div class="mt-4 w-full bg-slate-100 h-1 rounded-full overflow-hidden">
                <div class="bg-brand-500 h-full rounded-full" style="width: 70%"></div>
            </div>
        </div>
        <div class="glass p-6 rounded-[2rem] shadow-lg border-white relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-24 h-24 bg-emerald-500/5 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Conversion Rate</p>
            <div class="flex items-baseline space-x-2">
                @php $conversionRate = $stats['total_drafts'] > 0 ? ($stats['ordered_drafts'] / $stats['total_drafts']) * 100 : 0; @endphp
                <h4 class="text-3xl font-black text-slate-800">{{ number_format($conversionRate, 1) }}%</h4>
                <span class="text-xs font-bold text-emerald-500">Peak</span>
            </div>
            <div class="mt-4 w-full bg-slate-100 h-1 rounded-full overflow-hidden">
                <div class="bg-emerald-500 h-full rounded-full" style="width: {{ $conversionRate }}%"></div>
            </div>
        </div>
        <div class="glass p-6 rounded-[2rem] shadow-lg border-white relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-24 h-24 bg-accent-500/5 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Active Products</p>
            <div class="flex items-baseline space-x-2">
                <h4 class="text-3xl font-black text-slate-800">{{ $stats['products_count'] }}</h4>
                <span class="text-xs font-bold text-slate-300">Live</span>
            </div>
            <div class="mt-4 w-full bg-slate-100 h-1 rounded-full overflow-hidden">
                <div class="bg-accent-500 h-full rounded-full" style="width: 85%"></div>
            </div>
        </div>
        <div class="glass p-6 rounded-[2rem] shadow-lg border-white relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-24 h-24 bg-brand-600/5 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Team Activity</p>
            <div class="flex items-baseline space-x-2">
                <h4 class="text-3xl font-black text-slate-800">{{ $stats['active_users'] }}</h4>
                <span class="text-xs font-bold text-brand-500">Online</span>
            </div>
            <div class="mt-4 w-full bg-slate-100 h-1 rounded-full overflow-hidden">
                @php $activePercentage = $stats['total_users'] > 0 ? ($stats['active_users'] / $stats['total_users']) * 100 : 0; @endphp
                <div class="bg-brand-600 h-full rounded-full" style="width: {{ $activePercentage }}%"></div>
            </div>
        </div>
    </div>

    {{-- Main Analytics Charts/Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Member Performance --}}
        <div class="lg:col-span-2 glass p-10 rounded-[2.5rem] shadow-xl border-white">
            <div class="flex items-center justify-between mb-10">
                <h3 class="text-xl font-black text-slate-800 tracking-tight">Team Design Output</h3>
                <div class="flex space-x-2">
                    <button class="bg-white/50 px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest text-slate-400 hover:text-brand-500 transition-colors shadow-sm ring-1 ring-slate-100">7 Days</button>
                    <button class="bg-brand-500 px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest text-white shadow-lg shadow-brand-500/20 ring-1 ring-white/20">30 Days</button>
                </div>
            </div>

            <div class="space-y-8">
                @foreach($stats['drafts_by_user'] as $stat)
                <div class="group">
                    <div class="flex justify-between items-center mb-3">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-slate-100 rounded-lg flex items-center justify-center text-[10px] font-black text-slate-500 group-hover:bg-brand-50 group-hover:text-brand-600 transition-colors">
                                {{ substr($stat->user->name, 0, 1) }}
                            </div>
                            <span class="text-sm font-bold text-slate-700">{{ $stat->user->name }}</span>
                        </div>
                        <span class="text-xs font-black text-slate-400">{{ $stat->total }} <span class="uppercase tracking-widest ml-1">Drafts</span></span>
                    </div>
                    <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                        @php $percentage = ($stat->total / max($stats['total_drafts'], 1)) * 100; @endphp
                        <div class="bg-gradient-to-r from-brand-600 to-brand-400 h-full rounded-full transition-all duration-1000" style="width: {{ $percentage }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Catalog Breakdown --}}
        <div class="lg:col-span-1 space-y-8">
            <div class="glass p-8 rounded-[2.5rem] shadow-xl border-white h-full flex flex-col">
                <h3 class="text-xl font-black text-slate-800 tracking-tight mb-8">Catalog Insights</h3>
                
                <div class="flex-1 flex flex-col justify-center space-y-10">
                    <div class="text-center">
                        <p class="text-5xl font-black text-brand-600 leading-none mb-2">{{ $stats['categories_count'] }}</p>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.3em]">Active Categories</p>
                    </div>
                    <div class="text-center">
                        <p class="text-5xl font-black text-accent-500 leading-none mb-2">{{ $stats['products_count'] }}</p>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.3em]">Managed Products</p>
                    </div>
                </div>

                <div class="mt-8 pt-8 border-t border-slate-100">
                    <a href="{{ route('tenant.reports.export') }}" class="flex items-center justify-center w-full bg-slate-900 text-white py-4 rounded-2xl font-black text-xs hover:bg-black transition-all duration-300 shadow-xl shadow-slate-900/20">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" stroke-width="2.5"></path></svg>
                        EXPORT FULL AUDIT
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection