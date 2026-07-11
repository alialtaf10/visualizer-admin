@extends('layouts.app')

@section('title', 'Plan Details')
@section('header', 'Subscription Plan: ' . $plan->name)
@section('subheader', 'Configure platform limits and features for this plan')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    {{-- Plan Overview --}}
    <div class="lg:col-span-1 space-y-6">
        <div class="glass p-8 rounded-[2.5rem] shadow-xl border-white animate-fade-in">
            <div class="text-center mb-8">
                <div class="w-16 h-16 bg-brand-500 rounded-2xl flex items-center justify-center text-white font-black mx-auto mb-4 shadow-lg shadow-brand-500/20">
                    {{ substr($plan->name, 0, 1) }}
                </div>
                <h3 class="text-2xl font-black text-slate-800 tracking-tight">{{ $plan->name }}</h3>
                <p class="text-[10px] text-brand-500 font-bold uppercase tracking-[0.2em] mt-1">{{ $plan->is_active ? 'Currently Active' : 'Inactive' }}</p>
            </div>

            <div class="space-y-4">
                <div class="flex justify-between items-center p-4 bg-slate-50/50 rounded-2xl border border-slate-100">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Monthly Price</span>
                    <span class="text-lg font-black text-slate-800">£{{ number_format($plan->monthly_price, 2) }}</span>
                </div>
                <div class="flex justify-between items-center p-4 bg-slate-50/50 rounded-2xl border border-slate-100">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Yearly Price</span>
                    <span class="text-lg font-black text-slate-800">£{{ number_format($plan->yearly_price, 2) }}</span>
                </div>
                <div class="flex justify-between items-center p-4 bg-slate-50/50 rounded-2xl border border-slate-100">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Active Tenants</span>
                    <span class="text-lg font-black text-brand-600">{{ $plan->tenants_count ?? 0 }}</span>
                </div>
            </div>

            <div class="mt-8 pt-8 border-t border-slate-100">
                <a href="{{ route('admin.plans.edit', $plan) }}" class="block w-full bg-slate-900 text-white text-center py-4 rounded-2xl font-black text-sm hover:bg-black transition-all duration-300 shadow-xl shadow-slate-900/20">
                    EDIT CONFIGURATION
                </a>
            </div>
        </div>
    </div>

    {{-- Plan Features & Limits --}}
    <div class="lg:col-span-2 space-y-6">
        <div class="glass p-10 rounded-[2.5rem] shadow-xl border-white animate-fade-in" style="animation-delay: 0.1s">
            <h3 class="text-xl font-black text-slate-800 tracking-tight mb-8">Limits & Specifications</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-6">
                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 block">User Capacity</label>
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-slate-100 rounded-xl flex items-center justify-center mr-4">
                                <svg class="w-6 h-6 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" stroke-width="2"></path></svg>
                            </div>
                            <span class="text-2xl font-black text-slate-800">{{ $plan->features['max_users'] ?? 'N/A' }}</span>
                            <span class="text-xs font-bold text-slate-400 ml-2 uppercase">Members</span>
                        </div>
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 block">Module Access</label>
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-slate-100 rounded-xl flex items-center justify-center mr-4">
                                <svg class="w-6 h-6 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1h-3a1 1 0 01-1-1v-3a1 1 0 011-1h1a2 2 0 100-4h-1a1 1 0 01-1-1V7a1 1 0 011-1h3a1 1 0 001-1V4z" stroke-width="2"></path></svg>
                            </div>
                            <span class="text-2xl font-black text-slate-800">{{ count($plan->features['included_modules'] ?? []) }}</span>
                            <span class="text-xs font-bold text-slate-400 ml-2 uppercase">Base Modules</span>
                        </div>
                    </div>
                </div>

                <div class="p-6 bg-brand-50/50 rounded-3xl border border-brand-100">
                    <h4 class="text-[11px] font-black text-brand-600 uppercase tracking-widest mb-4">Included Features</h4>
                    <ul class="space-y-3">
                        @foreach($plan->features['custom_features'] ?? ['Cloud Sync', 'Export to PDF', 'Email Support'] as $feature)
                        <li class="flex items-center text-sm font-bold text-slate-600">
                            <svg class="w-4 h-4 text-brand-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" stroke-width="3"></path></svg>
                            {{ $feature }}
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        <div class="glass p-10 rounded-[2.5rem] shadow-xl border-white animate-fade-in" style="animation-delay: 0.2s">
            <h3 class="text-xl font-black text-slate-800 tracking-tight mb-6">Plan Description</h3>
            <p class="text-slate-500 font-bold leading-relaxed">{{ $plan->description ?? 'No description provided for this plan.' }}</p>
        </div>
    </div>
</div>
@endsection
