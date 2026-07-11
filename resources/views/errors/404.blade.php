@extends('layouts.app')

@section('title', '404 - Page Not Found')

@section('content')
<div class="min-h-[60vh] flex flex-col items-center justify-center text-center px-6 animate-fade-in">
    {{-- Error Graphic --}}
    <div class="relative mb-12">
        <div class="absolute inset-0 bg-brand-500/20 rounded-full blur-[80px] animate-pulse-slow"></div>
        <div class="relative">
            <h1 class="text-[12rem] font-black leading-none tracking-tighter text-transparent bg-clip-text bg-gradient-to-tr from-brand-600 via-brand-500 to-accent-500 opacity-20 select-none">
                404
            </h1>
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="w-32 h-32 bg-white rounded-[2.5rem] shadow-2xl flex items-center justify-center animate-float">
                    <svg class="w-16 h-16 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 9.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    {{-- Error Text --}}
    <div class="space-y-4 max-w-lg relative z-10">
        <h2 class="text-4xl font-black text-slate-800 tracking-tight">Lost in the Clouds?</h2>
        <p class="text-slate-500 font-bold leading-relaxed">
            The page you're looking for seems to have drifted away. It might have been moved, deleted, or never existed in the first place.
        </p>
    </div>

    {{-- Action Buttons --}}
    <div class="mt-12 flex flex-col sm:flex-row items-center gap-4 relative z-10">
        <a href="{{ url()->previous() }}" class="glass px-8 py-4 rounded-2xl font-black text-sm text-slate-600 hover:bg-white transition-all duration-300 border-white/50">
            GO BACK
        </a>
        <a href="/" class="bg-gradient-to-r from-brand-600 to-brand-500 text-white px-10 py-4 rounded-2xl font-black text-sm shadow-xl shadow-brand-500/25 hover:shadow-brand-500/40 hover:-translate-y-1 transition-all duration-300 ring-2 ring-white/20">
            RETURN TO DASHBOARD
        </a>
    </div>

    {{-- Helpful Links --}}
    <div class="mt-20 grid grid-cols-2 md:grid-cols-4 gap-8 opacity-40 hover:opacity-100 transition-opacity duration-500">
        <div class="text-center">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Status</p>
            <p class="text-xs font-black text-emerald-500">All Systems Operational</p>
        </div>
        <div class="text-center">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Support</p>
            <p class="text-xs font-black text-slate-600">help.designhub.com</p>
        </div>
        <div class="text-center">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">ID</p>
            <p class="text-xs font-black text-slate-600">ERR_404_NF</p>
        </div>
        <div class="text-center">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Server</p>
            <p class="text-xs font-black text-slate-600">Hub-Node-01</p>
        </div>
    </div>
</div>
@endsection
