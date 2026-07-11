@extends('layouts.app')

@section('title', 'Product Details')
@section('header', $product->name)
@section('subheader', 'Technical specifications and configuration')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    {{-- Product Stats --}}
    <div class="lg:col-span-1 space-y-6">
        <div class="glass p-6 rounded-[2rem] shadow-lg animate-fade-in">
            <div class="flex items-center space-x-4 mb-6">
                <div class="w-12 h-12 bg-brand-100 text-brand-600 rounded-xl flex items-center justify-center font-black">
                    {{ substr($product->name, 0, 1) }}
                </div>
                <div>
                    <h3 class="text-lg font-black text-slate-800 tracking-tight">{{ $product->name }}</h3>
                    <p class="text-[10px] text-brand-500 font-bold uppercase tracking-widest">{{ $product->category->name }}</p>
                </div>
            </div>

            <div class="space-y-4">
                <div class="flex justify-between items-center p-3 bg-slate-50/50 rounded-xl">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Base Price</span>
                    <span class="text-sm font-black text-slate-700">£{{ number_format($product->base_price, 2) }}</span>
                </div>
                <div class="flex justify-between items-center p-3 bg-slate-50/50 rounded-xl">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Material</span>
                    <span class="text-sm font-black text-slate-700">{{ $product->material }}</span>
                </div>
                <div class="flex justify-between items-center p-3 bg-slate-50/50 rounded-xl">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Status</span>
                    <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase {{ $product->status === 'active' ? 'bg-emerald-100 text-emerald-600' : 'bg-rose-100 text-rose-600' }}">
                        {{ $product->status }}
                    </span>
                </div>
            </div>

            <div class="mt-8">
                <a href="{{ route('tenant.products.edit', $product) }}" class="block w-full bg-slate-800 text-white text-center py-4 rounded-2xl font-black text-sm hover:bg-slate-900 transition-all duration-300">
                    EDIT PRODUCT
                </a>
            </div>
        </div>

        <div class="glass p-6 rounded-[2rem] shadow-lg animate-fade-in" style="animation-delay: 0.1s">
            <h4 class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-4">Quick Stats</h4>
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-brand-50/50 p-4 rounded-2xl">
                    <p class="text-xs font-bold text-brand-600 mb-1">Drafts</p>
                    <p class="text-2xl font-black text-brand-900">{{ $product->drafts_count ?? 0 }}</p>
                </div>
                <div class="bg-accent-50/50 p-4 rounded-2xl">
                    <p class="text-xs font-bold text-accent-600 mb-1">Type</p>
                    <p class="text-sm font-black text-accent-900">{{ $product->type ?? 'Standard' }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Configuration Options --}}
    <div class="lg:col-span-2 space-y-6">
        <div class="glass p-8 rounded-[2.5rem] shadow-xl border-white animate-fade-in" style="animation-delay: 0.2s">
            <h3 class="text-xl font-black text-slate-800 tracking-tight mb-6">Configuration Options</h3>
            
            @if($product->config_options)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($product->config_options as $key => $option)
                    <div class="p-5 bg-slate-50/50 rounded-[1.5rem] border border-slate-100 hover:border-brand-200 transition-colors group">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-[11px] font-black text-slate-400 uppercase tracking-widest">{{ $key }}</span>
                            <div class="w-2 h-2 bg-brand-400 rounded-full group-hover:scale-150 transition-transform"></div>
                        </div>
                        <p class="text-sm font-bold text-slate-700">{{ is_array($option) ? implode(', ', $option) : $option }}</p>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12 bg-slate-50/30 rounded-[2rem] border-2 border-dashed border-slate-200">
                    <p class="text-sm font-bold text-slate-400">No custom configurations defined.</p>
                </div>
            @endif
        </div>

        <div class="glass p-8 rounded-[2.5rem] shadow-xl border-white animate-fade-in" style="animation-delay: 0.3s">
            <h3 class="text-xl font-black text-slate-800 tracking-tight mb-6">Recent Usage</h3>
            {{-- Placeholder for usage table/chart --}}
            <div class="h-48 flex items-center justify-center bg-gradient-vite rounded-[2rem] border border-brand-100">
                <div class="text-center">
                    <div class="text-brand-500 font-black mb-1 animate-pulse">ANALYZING DATA</div>
                    <div class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Usage metrics will appear here</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
