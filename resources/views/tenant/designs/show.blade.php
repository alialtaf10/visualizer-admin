@extends('layouts.app')

@section('title', 'Technical Specification')
@section('header', 'Engineering Dossier')
@section('subheader', 'Detailed technical parameters for ' . $design->design_name)

@section('content')
<div class="space-y-8 animate-fade-in">
    {{-- Header Actions --}}
    <div class="flex items-center justify-between">
        <a href="{{ route('tenant.designs.index') }}" class="flex items-center text-[11px] font-black text-slate-400 uppercase tracking-widest hover:text-brand-500 transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M10 19l-7-7m0 0l7-7m-7 7h18" stroke-width="3"></path></svg>
            BACK TO REGISTRY
        </a>
        <div class="flex items-center space-x-3">
            <button class="px-6 py-3 bg-white border border-slate-200 rounded-xl text-[10px] font-black uppercase tracking-widest text-slate-600 hover:bg-slate-50 transition-all shadow-sm">
                EXPORT AS PDF
            </button>
            <button class="px-6 py-3 bg-brand-600 text-white rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-brand-700 transition-all shadow-lg shadow-brand-500/20 ring-2 ring-white/20">
                INITIATE PRODUCTION
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Technical Data --}}
        <div class="lg:col-span-2 space-y-8">
            {{-- Core Specs --}}
            <div class="glass p-10 rounded-[3rem] border-white shadow-2xl">
                <div class="flex items-center justify-between mb-10">
                    <h3 class="text-2xl font-black text-slate-800 tracking-tight">Technical Matrix</h3>
                    <div class="px-5 py-2 bg-brand-50 text-brand-600 rounded-2xl text-[11px] font-black uppercase tracking-widest">
                        SPEC_ID: DESIGN-{{ str_pad($design->id, 5, '0', STR_PAD_LEFT) }}
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    <div class="space-y-6">
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">Primary Material</p>
                            <p class="text-sm font-black text-slate-700">{{ $design->material }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">Base Engineering Price</p>
                            <p class="text-xl font-black text-slate-900">£{{ number_format($design->base_price, 2) }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">Dimensions (WxH)</p>
                            <div class="flex items-center space-x-3">
                                <span class="px-4 py-2 bg-slate-100 rounded-xl text-xs font-black text-slate-600">{{ $design->dimensions['width'] }}{{ $design->dimensions['unit'] }}</span>
                                <span class="text-slate-300 font-bold">x</span>
                                <span class="px-4 py-2 bg-slate-100 rounded-xl text-xs font-black text-slate-600">{{ $design->dimensions['height'] }}{{ $design->dimensions['unit'] }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">Sash Configuration</p>
                            <ul class="space-y-2">
                                @foreach($design->design_data as $key => $value)
                                    @if(!is_array($value))
                                    <li class="flex items-center justify-between py-2 border-b border-slate-50">
                                        <span class="text-xs font-bold text-slate-400 uppercase">{{ str_replace('_', ' ', $key) }}</span>
                                        <span class="text-xs font-black text-slate-700">{{ is_bool($value) ? ($value ? 'YES' : 'NO') : $value }}</span>
                                    </li>
                                    @endif
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Raw JSON Schema --}}
            <div class="glass p-10 rounded-[3rem] border-white shadow-xl bg-slate-900/5">
                <div class="flex items-center justify-between mb-6">
                    <h4 class="text-sm font-black text-slate-400 uppercase tracking-[0.3em]">System JSON Payload</h4>
                    <button class="text-[10px] font-black text-brand-500 hover:text-brand-600 uppercase tracking-widest">Copy to Clipboard</button>
                </div>
                <div class="bg-slate-900 rounded-[2rem] p-8 overflow-hidden relative group">
                    <div class="absolute top-4 right-4 opacity-0 group-hover:opacity-100 transition-opacity">
                        <span class="px-3 py-1 bg-white/10 text-white/50 rounded-lg text-[9px] font-mono">APPLICATION/JSON</span>
                    </div>
                    <pre class="text-emerald-400 font-mono text-[11px] leading-relaxed overflow-x-auto custom-scrollbar"><code>{{ json_encode($design->toArray(), JSON_PRETTY_PRINT) }}</code></pre>
                </div>
            </div>
        </div>

        {{-- Sidebar Stats --}}
        <div class="space-y-8">
            <div class="glass p-8 rounded-[3rem] border-white shadow-xl bg-gradient-to-br from-brand-600 to-brand-500 text-white">
                <h4 class="text-[11px] font-black uppercase tracking-[0.3em] opacity-60 mb-6">Valuation Summary</h4>
                <div class="space-y-4">
                    <div class="flex items-center justify-between pb-4 border-b border-white/10">
                        <span class="text-xs font-bold opacity-80 uppercase">Total Quote</span>
                        <span class="text-2xl font-black">£{{ number_format($design->total_price, 2) }}</span>
                    </div>
                    <p class="text-[10px] font-bold opacity-60 uppercase tracking-widest leading-relaxed">Inc. VAT where applicable. Valid for 30 days from engineering sign-off.</p>
                </div>
            </div>

            <div class="glass p-8 rounded-[3rem] border-white shadow-xl bg-white/50">
                <h4 class="text-[11px] font-black text-slate-400 uppercase tracking-[0.3em] mb-6">Identity Tracking</h4>
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-slate-200 rounded-2xl flex items-center justify-center text-slate-500 font-black">
                        {{ substr($design->user->name, 0, 1) }}
                    </div>
                    <div>
                        <p class="text-sm font-black text-slate-800 leading-tight">{{ $design->user->name }}</p>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">Lead Architect</p>
                    </div>
                </div>
                <div class="mt-8 pt-8 border-t border-slate-100 space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] font-black text-slate-400 uppercase">Archived At</span>
                        <span class="text-[10px] font-black text-slate-700 uppercase">{{ $design->created_at->format('M d, Y @ H:i') }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] font-black text-slate-400 uppercase">Status</span>
                        <span class="px-3 py-1 bg-emerald-50 text-emerald-600 rounded-lg text-[9px] font-black uppercase tracking-widest">{{ $design->status }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
