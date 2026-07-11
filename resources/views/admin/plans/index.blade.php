@extends('layouts.app')

@section('title', 'Service Tiers')
@section('header', 'Subscription Architecture')
@section('subheader', 'Configure platform tiers, pricing, and resource limits')

@section('content')
<div class="space-y-8 animate-fade-in">
    {{-- Header Actions --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <h3 class="text-xl font-black text-slate-800 tracking-tight">Active Pricing Tiers</h3>
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mt-1">Managed Plans and Scalability Metrics</p>
        </div>
        
        <a href="{{ route('admin.plans.create') }}" class="group bg-gradient-to-r from-brand-600 to-brand-500 text-white px-8 py-4 rounded-2xl font-black text-sm shadow-xl shadow-brand-500/25 hover:shadow-brand-500/40 hover:-translate-y-1 transition-all duration-300 flex items-center justify-center ring-2 ring-white/20">
            <svg class="w-5 h-5 mr-2 group-hover:rotate-90 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            ADD NEW TIER
        </a>
    </div>

    {{-- Plans Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($plans as $plan)
        <div class="glass relative rounded-[2.5rem] shadow-xl border-white group hover:scale-[1.02] transition-all duration-500 overflow-hidden">
            {{-- Plan Header --}}
            <div class="p-8 pb-0">
                <div class="flex items-center justify-between mb-6">
                    <div class="px-4 py-1.5 bg-brand-50 text-brand-600 rounded-xl text-[10px] font-black uppercase tracking-widest">
                        {{ $plan->is_active ?? true ? 'Active Tier' : 'Hidden' }}
                    </div>
                    <div class="text-right">
                        <span class="text-4xl font-black text-slate-900 leading-none">£{{ number_format($plan->monthly_price, 0) }}</span>
                        <span class="text-[10px] font-black text-slate-300 uppercase block tracking-widest mt-1">PER MONTH</span>
                    </div>
                </div>
                <h3 class="text-2xl font-black text-slate-800 tracking-tight group-hover:text-brand-600 transition-colors">{{ $plan->name }}</h3>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">PROVISIONED FOR {{ $plan->tenants_count ?? 0 }} TENANTS</p>
            </div>

            {{-- Limits Section --}}
            <div class="p-8 space-y-4">
                <div class="flex items-center justify-between p-4 bg-slate-50/50 rounded-2xl border border-slate-100">
                    <div class="flex items-center space-x-3">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" stroke-width="2.5"></path></svg>
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-widest">Seat Limit</span>
                    </div>
                    <span class="text-sm font-black text-slate-800">{{ $plan->features['max_users'] ?? '∞' }}</span>
                </div>
                <div class="flex items-center justify-between p-4 bg-slate-50/50 rounded-2xl border border-slate-100">
                    <div class="flex items-center space-x-3">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" stroke-width="2.5"></path><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" stroke-width="2.5"></path></svg>
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-widest">Branch Limit</span>
                    </div>
                    <span class="text-sm font-black text-slate-800">{{ $plan->features['max_locations'] ?? 1 }}</span>
                </div>
            </div>

            {{-- Action Footer --}}
            <div class="p-6 bg-slate-50/50 border-t border-slate-100 flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <a href="{{ route('admin.plans.show', $plan) }}" class="p-2 text-slate-400 hover:text-brand-500 hover:bg-white rounded-xl transition-all shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" stroke-width="2"></path><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" stroke-width="2"></path></svg>
                    </a>
                    <a href="{{ route('admin.plans.edit', $plan) }}" class="p-2 text-slate-400 hover:text-brand-500 hover:bg-white rounded-xl transition-all shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" stroke-width="2"></path></svg>
                    </a>
                </div>
                @if(($plan->tenants_count ?? 0) == 0)
                    <form action="{{ route('admin.plans.destroy', $plan) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-2 text-slate-400 hover:text-rose-500 hover:bg-white rounded-xl transition-all shadow-sm" onclick="return confirm('Erase this tier permanently?')">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" stroke-width="2"></path></svg>
                        </button>
                    </form>
                @endif
            </div>
        </div>
        @empty
        <div class="col-span-full py-20 text-center bg-slate-50/20 rounded-[2.5rem] border-2 border-dashed border-slate-200">
            <h4 class="text-lg font-black text-slate-400 uppercase tracking-widest">No tiers defined</h4>
        </div>
        @endforelse
    </div>

    @if($plans->hasPages())
    <div class="flex justify-center pt-8">
        {{ $plans->links() }}
    </div>
    @endif
</div>
@endsection