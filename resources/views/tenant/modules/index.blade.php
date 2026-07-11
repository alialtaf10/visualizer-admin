@extends('layouts.app')

@section('title', 'Module Licensing')
@section('header', 'System Modules')
@section('subheader', 'Configure active extensions and feature sets')

@section('content')
<div class="space-y-8 animate-fade-in">
    {{-- Plan Context --}}
    <div class="glass p-8 rounded-[2.5rem] shadow-xl border-white bg-gradient-to-br from-brand-600/5 to-accent-600/5 flex flex-col md:flex-row items-center justify-between gap-6">
        <div>
            <h3 class="text-xl font-black text-slate-800 tracking-tight">Your Feature Set</h3>
            <p class="text-sm font-bold text-slate-500 mt-1">Currently on the <span class="text-brand-600 font-black uppercase tracking-widest text-xs">{{ $tenant->plan->name }}</span> plan</p>
        </div>
        <div class="flex items-center space-x-3">
            <div class="text-right hidden md:block">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Plan Capacity</p>
                <p class="text-xs font-bold text-slate-700">{{ count($allModules) }} Modules Available</p>
            </div>
            <a href="{{ route('tenant.subscription.upgrade') }}" class="bg-slate-900 text-white px-6 py-3 rounded-xl font-black text-xs hover:bg-black transition-all shadow-lg shadow-slate-900/20">
                UPGRADE PLAN
            </a>
        </div>
    </div>

    {{-- Modules Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        @foreach($allModules as $module)
            @php
                $isInPlan = $tenant->plan->modules->contains($module->id);
                $isLicensed = $licensedModules->contains($module->id);
            @endphp
            <div class="glass p-8 rounded-[2.5rem] shadow-xl border-white flex flex-col justify-between group transition-all duration-500 hover:scale-[1.02] {{ !$isInPlan ? 'opacity-70 grayscale-[0.5]' : '' }}">
                <div>
                    <div class="flex items-start justify-between mb-6">
                        <div class="w-14 h-14 bg-brand-50 rounded-2xl flex items-center justify-center text-brand-600 group-hover:bg-brand-500 group-hover:text-white transition-all duration-500 shadow-sm">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                @if($module->slug === 'visualizer')
                                    <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" stroke-width="2"></path><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" stroke-width="2"></path>
                                @elseif($module->slug === 'quoting')
                                    <path d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" stroke-width="2"></path>
                                @else
                                    <path d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1h-3a1 1 0 01-1-1v-3a1 1 0 011-1h1a2 2 0 100-4h-1a1 1 0 01-1-1V7a1 1 0 011-1h3a1 1 0 001-1V4z" stroke-width="2"></path>
                                @endif
                            </svg>
                        </div>
                        @if($module->slug === 'quoting')
                            <span class="px-3 py-1 bg-brand-500/10 text-brand-600 rounded-full text-[9px] font-black uppercase tracking-widest ring-1 ring-brand-500/20">CORE SYSTEM</span>
                        @endif
                    </div>
                    
                    <h4 class="text-xl font-black text-slate-800 tracking-tight mb-2">{{ $module->name }}</h4>
                    <p class="text-sm font-bold text-slate-500 leading-relaxed">{{ $module->description ?? 'Extend your workflow with advanced capabilities.' }}</p>
                </div>

                <div class="mt-8 pt-8 border-t border-slate-50">
                    @if($isInPlan)
                        <form method="POST" action="{{ route('tenant.modules.toggle', $module) }}" class="flex items-center justify-between">
                            @csrf
                            <div>
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Current Status</p>
                                <p class="text-xs font-black {{ $isLicensed ? 'text-emerald-500' : 'text-slate-400' }}">{{ $isLicensed ? 'ACTIVE' : 'DEACTIVATED' }}</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" onChange="this.form.submit()" class="sr-only peer" {{ $isLicensed ? 'checked' : '' }}>
                                <div class="w-14 h-8 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[4px] after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-emerald-500"></div>
                            </label>
                        </form>
                    @else
                        <div class="flex items-center justify-between p-4 bg-amber-50 rounded-2xl border border-amber-100/50">
                            <span class="text-[10px] font-black text-amber-600 uppercase tracking-widest">Premium Module</span>
                            <span class="text-[10px] font-black text-amber-700 bg-white px-3 py-1 rounded-lg shadow-sm">UPGRADE REQUIRED</span>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection