@extends('layouts.app')

@section('title', 'System Settings')
@section('header', 'System Configuration')
@section('subheader', 'Manage global platform parameters and integration keys')

@section('content')
<div class="max-w-4xl mx-auto">
    <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-8 animate-fade-in">
        @csrf
        
        {{-- General Settings --}}
        <div class="glass p-8 rounded-[2.5rem] shadow-xl border-white bg-white/50 space-y-8">
            <div class="flex items-center space-x-4 mb-2">
                <div class="w-12 h-12 bg-brand-500 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-brand-500/20">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" stroke-width="2"></path></svg>
                </div>
                <div>
                    <h3 class="text-xl font-black text-slate-800">Platform Identity</h3>
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest">Branding and Localization</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Platform Name</label>
                    <input type="text" name="app_name" value="{{ $settings['app_name'] ?? 'Sash Visualizer' }}" 
                           class="w-full bg-slate-100/50 border-transparent focus:border-brand-300 focus:bg-white rounded-2xl px-6 py-4 text-sm font-bold focus:ring-4 focus:ring-brand-500/10 transition-all duration-300">
                </div>
                <div class="space-y-2">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Support Email</label>
                    <input type="email" name="support_email" value="{{ $settings['support_email'] ?? 'support@sash.com' }}" 
                           class="w-full bg-slate-100/50 border-transparent focus:border-brand-300 focus:bg-white rounded-2xl px-6 py-4 text-sm font-bold focus:ring-4 focus:ring-brand-500/10 transition-all duration-300">
                </div>
            </div>
        </div>

        {{-- Visualizer Configuration --}}
        <div class="glass p-8 rounded-[2.5rem] shadow-xl border-white bg-white/50 space-y-8">
            <div class="flex items-center space-x-4 mb-2">
                <div class="w-12 h-12 bg-accent-500 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-accent-500/20">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" stroke-width="2"></path></svg>
                </div>
                <div>
                    <h3 class="text-xl font-black text-slate-800">Visualizer Engine</h3>
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest">External Integration Keys</p>
                </div>
            </div>

            <div class="space-y-6">
                <div class="space-y-2">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Vercel Endpoint URL</label>
                    <input type="url" name="visualizer_url" value="{{ $settings['visualizer_url'] ?? 'https://visulizer1.vercel.app/' }}" 
                           class="w-full bg-slate-100/50 border-transparent focus:border-brand-300 focus:bg-white rounded-2xl px-6 py-4 text-sm font-bold focus:ring-4 focus:ring-brand-500/10 transition-all duration-300">
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-2">
                        <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">API Key (Production)</label>
                        <input type="password" name="visualizer_api_key" value="{{ $settings['visualizer_api_key'] ?? '••••••••••••' }}" 
                               class="w-full bg-slate-100/50 border-transparent focus:border-brand-300 focus:bg-white rounded-2xl px-6 py-4 text-sm font-bold focus:ring-4 focus:ring-brand-500/10 transition-all duration-300">
                    </div>
                    <div class="space-y-2">
                        <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Max Concurrent Sessions</label>
                        <input type="number" name="max_sessions" value="{{ $settings['max_sessions'] ?? '500' }}" 
                               class="w-full bg-slate-100/50 border-transparent focus:border-brand-300 focus:bg-white rounded-2xl px-6 py-4 text-sm font-bold focus:ring-4 focus:ring-brand-500/10 transition-all duration-300">
                    </div>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-between pt-4">
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.settings.backup') }}" class="px-6 py-3.5 rounded-xl text-[11px] font-black text-slate-500 hover:text-brand-600 hover:bg-brand-50 transition-all uppercase tracking-widest">
                    Manual Backup
                </a>
                <a href="{{ route('admin.settings.maintenance') }}" class="px-6 py-3.5 rounded-xl text-[11px] font-black text-slate-500 hover:text-rose-600 hover:bg-rose-50 transition-all uppercase tracking-widest">
                    Maintenance Mode
                </a>
            </div>
            <button type="submit" class="bg-gradient-to-r from-brand-600 to-brand-500 text-white px-12 py-4 rounded-2xl font-black text-sm shadow-xl shadow-brand-500/25 hover:shadow-brand-500/40 hover:-translate-y-1 transition-all duration-300 ring-2 ring-white/20">
                SAVE CONFIGURATION
            </button>
        </div>
    </form>
</div>
@endsection
