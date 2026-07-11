@extends('layouts.app')

@section('title', 'Upgrade Plan')
@section('header', 'Compare Plans')
@section('subheader', 'Scale your business with more features')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 animate-fade-in">
        @foreach($plans as $plan)
        <div class="glass relative p-8 rounded-[2.5rem] shadow-xl border-white transition-all duration-500 hover:scale-[1.02] {{ $plan->id === auth()->user()->tenant->plan_id ? 'ring-2 ring-brand-500' : '' }}">
            @if($plan->id === auth()->user()->tenant->plan_id)
                <div class="absolute -top-4 left-1/2 -translate-x-1/2 bg-brand-500 text-white px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest shadow-lg shadow-brand-500/30">
                    YOUR CURRENT PLAN
                </div>
            @endif
            
            <div class="text-center space-y-4 mb-8">
                <h3 class="text-xl font-black text-slate-800 tracking-tight">{{ $plan->name }}</h3>
                <div class="flex items-baseline justify-center space-x-1">
                    <span class="text-4xl font-black text-slate-900 leading-none">£{{ number_format($plan->monthly_price, 0) }}</span>
                    <span class="text-slate-400 font-bold uppercase tracking-widest text-[10px]">/ month</span>
                </div>
            </div>

            <div class="space-y-4 mb-10">
                <div class="flex items-center text-sm font-bold text-slate-600">
                    <svg class="w-5 h-5 text-brand-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" stroke-width="2"></path></svg>
                    Up to {{ $plan->features['max_users'] }} Users
                </div>
                <div class="flex items-center text-sm font-bold text-slate-600">
                    <svg class="w-5 h-5 text-brand-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" stroke-width="2"></path></svg>
                    Unlimited Drafts
                </div>
                @foreach($plan->features['custom_features'] ?? [] as $feature)
                <div class="flex items-center text-sm font-bold text-slate-600">
                    <svg class="w-5 h-5 text-emerald-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" stroke-width="3"></path></svg>
                    {{ $feature }}
                </div>
                @endforeach
            </div>

            <form action="{{ route('tenant.subscription.change') }}" method="POST">
                @csrf
                <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                @if($plan->id === auth()->user()->tenant->plan_id)
                    <button type="button" disabled class="w-full bg-slate-100 text-slate-400 py-4 rounded-2xl font-black text-sm cursor-not-allowed">
                        CURRENT PLAN
                    </button>
                @else
                    <button type="submit" class="w-full bg-gradient-to-r from-brand-600 to-brand-500 text-white py-4 rounded-2xl font-black text-sm shadow-xl shadow-brand-500/20 hover:shadow-brand-500/40 hover:-translate-y-1 transition-all duration-300">
                        SELECT PLAN
                    </button>
                @endif
            </form>
        </div>
        @endforeach
    </div>

    <div class="mt-16 glass p-10 rounded-[2.5rem] shadow-xl text-center border-white">
        <h4 class="text-2xl font-black text-slate-800 tracking-tight mb-4">Enterprise Requirements?</h4>
        <p class="text-slate-500 font-bold mb-8 max-w-2xl mx-auto">If your business requires high-volume throughput, custom SLA, or advanced integrations, we offer tailored enterprise solutions.</p>
        <a href="mailto:sales@designhub.com" class="inline-flex items-center bg-slate-900 text-white px-10 py-4 rounded-2xl font-black text-sm hover:bg-black transition-all duration-300 shadow-xl shadow-slate-900/20">
            CONTACT OUR SALES TEAM
            <svg class="w-4 h-4 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M14 5l7 7m0 0l-7 7m7-7H3" stroke-width="3"></path></svg>
        </a>
    </div>
</div>
@endsection
