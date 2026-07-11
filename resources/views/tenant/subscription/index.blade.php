@extends('layouts.app')

@section('title', 'Subscription Management')
@section('header', 'Subscription Plan')
@section('subheader', 'Manage your account limits and billing')

@section('content')
<div class="max-w-5xl mx-auto space-y-8">
    {{-- Current Plan Card --}}
    <div class="glass overflow-hidden rounded-[2.5rem] shadow-2xl border-white animate-fade-in relative">
        <div class="absolute top-0 right-0 p-8">
            <div class="bg-brand-500/10 text-brand-600 px-4 py-2 rounded-xl text-xs font-black uppercase tracking-widest animate-pulse">
                Current Active
            </div>
        </div>
        <div class="p-10 md:p-12">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-8">
                <div class="space-y-4">
                    <h3 class="text-4xl font-black text-slate-800 tracking-tighter">{{ $tenant->plan->name }}</h3>
                    <div class="flex items-center space-x-2 text-slate-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" stroke-width="2.5"></path></svg>
                        <span class="text-sm font-bold">Renewing on {{ now()->addMonth()->format('M d, Y') }}</span>
                    </div>
                    <div class="flex items-baseline space-x-2">
                        <span class="text-5xl font-black text-slate-900 leading-none">£{{ number_format($tenant->plan->monthly_price, 2) }}</span>
                        <span class="text-slate-400 font-bold uppercase tracking-widest text-xs">/ month</span>
                    </div>
                </div>
                <div class="flex flex-col space-y-3">
                    <a href="{{ route('tenant.subscription.upgrade') }}" class="bg-slate-900 text-white px-8 py-4 rounded-2xl font-black text-sm hover:bg-black transition-all duration-300 text-center shadow-xl shadow-slate-900/20">
                        UPGRADE PLAN
                    </a>
                    <a href="{{ route('tenant.subscription.invoices') }}" class="text-slate-500 font-bold text-sm text-center hover:text-brand-600 transition-colors">
                        View Invoices
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-12 pt-12 border-t border-slate-100">
                <div class="p-6 bg-slate-50/50 rounded-3xl border border-slate-100">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Team Capacity</p>
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xl font-black text-slate-800">{{ $tenant->users()->count() }} / {{ $tenant->plan->features['max_users'] ?? '∞' }}</span>
                        <span class="text-xs font-bold text-brand-600">{{ round(($tenant->users()->count() / ($tenant->plan->features['max_users'] ?? 1)) * 100) }}%</span>
                    </div>
                    <div class="w-full bg-slate-200 h-1.5 rounded-full overflow-hidden">
                        <div class="bg-brand-500 h-full rounded-full" style="width: {{ ($tenant->users()->count() / ($tenant->plan->features['max_users'] ?? 1)) * 100 }}%"></div>
                    </div>
                </div>
                <div class="p-6 bg-slate-50/50 rounded-3xl border border-slate-100">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Active Modules</p>
                    <div class="flex items-center justify-between">
                        <span class="text-xl font-black text-slate-800">{{ $tenant->modules()->count() }}</span>
                        <div class="flex -space-x-2">
                            @foreach($tenant->modules->take(3) as $module)
                                <div class="w-8 h-8 bg-white border-2 border-slate-50 rounded-lg flex items-center justify-center text-[10px] font-bold text-brand-500 shadow-sm" title="{{ $module->name }}">
                                    {{ substr($module->name, 0, 1) }}
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="p-6 bg-slate-50/50 rounded-3xl border border-slate-100">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Design Drafts</p>
                    <div class="flex items-center justify-between">
                        <span class="text-xl font-black text-slate-800">{{ $tenant->drafts()->count() }}</span>
                        <span class="text-xs font-bold text-emerald-500 uppercase">Unlimited</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Features List --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 animate-fade-in" style="animation-delay: 0.2s">
        <div class="glass p-8 rounded-[2.5rem] shadow-xl">
            <h4 class="text-sm font-black text-slate-800 uppercase tracking-widest mb-6">Included Features</h4>
            <ul class="space-y-4">
                @foreach($tenant->plan->features['custom_features'] ?? ['Cloud Storage', 'Basic Support', 'Standard Visualizer'] as $feature)
                <li class="flex items-center text-sm font-bold text-slate-600">
                    <svg class="w-5 h-5 text-emerald-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" stroke-width="3"></path></svg>
                    {{ $feature }}
                </li>
                @endforeach
            </ul>
        </div>
        <div class="bg-gradient-to-tr from-brand-600 to-accent-600 p-8 rounded-[2.5rem] shadow-xl text-white">
            <h4 class="text-sm font-black uppercase tracking-widest mb-4">Enterprise Customizations?</h4>
            <p class="text-white/80 text-sm font-bold mb-8 leading-relaxed">Need more users, white-labeling, or direct CAD integration? Our enterprise team can help you build a bespoke solution.</p>
            <a href="#" class="inline-block bg-white text-brand-600 px-6 py-3 rounded-xl font-black text-xs hover:bg-brand-50 transition-colors">
                CONTACT SALES
            </a>
        </div>
    </div>
</div>
@endsection
