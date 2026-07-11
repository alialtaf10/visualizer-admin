@extends('layouts.app')

@section('title', 'CRM Integrations')
@section('header', 'Connected Services')
@section('subheader', 'Manage webhooks and external CRM synchronization')

@section('content')
<div class="space-y-10 animate-fade-in">
    {{-- Integration Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        {{-- Add New Service Card --}}
        <div class="glass p-1 rounded-[2.5rem] border-brand-200/50 group cursor-pointer hover:shadow-2xl transition-all duration-500" x-data="{ open: false }" @click="open = !open">
            <div class="bg-white rounded-[2.2rem] h-full p-8 flex flex-col items-center justify-center text-center space-y-4 border border-slate-100">
                <div class="w-16 h-16 bg-brand-50 text-brand-500 rounded-[1.5rem] flex items-center justify-center group-hover:scale-110 group-hover:bg-brand-500 group-hover:text-white transition-all duration-500 shadow-sm">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 6v6m0 0v6m0-6h6m-6 0H6" stroke-width="2.5" stroke-linecap="round"></path></svg>
                </div>
                <div>
                    <h4 class="text-sm font-black text-slate-800">Connect New Service</h4>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">CRM, ERP or Webhooks</p>
                </div>
            </div>

            {{-- Slide-up Form --}}
            <div x-show="open" x-transition class="p-8 space-y-6 bg-slate-50 rounded-b-[2.5rem] border-t border-slate-200">
                <form action="{{ route('tenant.integrations.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="space-y-1">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Service Name</label>
                        <input type="text" name="service_name" required placeholder="Business Pilot" class="w-full bg-white border border-slate-200 rounded-xl px-4 py-2 text-xs font-bold">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Webhook URL</label>
                        <input type="url" name="webhook_url" placeholder="https://api.crm.com/v1/..." class="w-full bg-white border border-slate-200 rounded-xl px-4 py-2 text-xs font-bold">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">API Key / Token</label>
                        <input type="password" name="api_key" placeholder="••••••••••••••••" class="w-full bg-white border border-slate-200 rounded-xl px-4 py-2 text-xs font-bold">
                    </div>
                    <button type="submit" class="w-full bg-brand-600 text-white py-3 rounded-xl text-[10px] font-black uppercase tracking-widest shadow-lg shadow-brand-600/20">
                        Authorize Connection
                    </button>
                </form>
            </div>
        </div>

        {{-- Pre-defined Service: Business Pilot (Visual Placeholder) --}}
        <div class="glass p-1 rounded-[2.5rem] border-white group transition-all duration-500">
            <div class="bg-white rounded-[2.2rem] h-full p-8 space-y-6 border border-slate-100">
                <div class="flex items-center justify-between">
                    <div class="w-12 h-12 bg-[#0048ff]/10 text-[#0048ff] rounded-xl flex items-center justify-center font-black italic">BP</div>
                    <span class="bg-emerald-500/10 text-emerald-600 px-3 py-1 rounded-full text-[8px] font-black uppercase tracking-widest">Active</span>
                </div>
                <div>
                    <h4 class="text-sm font-black text-slate-800">Business Pilot</h4>
                    <p class="text-[10px] font-bold text-slate-400 mt-1 line-clamp-2">Sync leads, quotes, and contract data automatically with Business Pilot CRM.</p>
                </div>
                <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                    <button class="text-[9px] font-black text-slate-400 uppercase tracking-widest hover:text-brand-600">Configure Mapping</button>
                    <button class="text-[9px] font-black text-rose-400 uppercase tracking-widest">Disconnect</button>
                </div>
            </div>
        </div>

        {{-- Existing Integrations Loop --}}
        @foreach($integrations as $integration)
        <div class="glass p-1 rounded-[2.5rem] border-white group transition-all duration-500">
            <div class="bg-white rounded-[2.2rem] h-full p-8 space-y-6 border border-slate-100">
                <div class="flex items-center justify-between">
                    <div class="w-12 h-12 bg-slate-100 text-slate-400 rounded-xl flex items-center justify-center font-black uppercase">{{ substr($integration->service_name, 0, 2) }}</div>
                    <span class="bg-emerald-500/10 text-emerald-600 px-3 py-1 rounded-full text-[8px] font-black uppercase tracking-widest">Connected</span>
                </div>
                <div>
                    <h4 class="text-sm font-black text-slate-800">{{ $integration->service_name }}</h4>
                    <p class="text-[10px] font-bold text-slate-400 mt-1 truncate">{{ $integration->webhook_url }}</p>
                </div>
                <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                    <button class="text-[9px] font-black text-slate-400 uppercase tracking-widest hover:text-brand-600">Edit</button>
                    <button class="text-[9px] font-black text-rose-400 uppercase tracking-widest">Delete</button>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Webhook Event Log Placeholder --}}
    <div class="glass p-8 rounded-[2.5rem] border-white shadow-xl">
        <div class="flex items-center justify-between mb-8">
            <h3 class="text-lg font-black text-slate-800">Integration Event Logs</h3>
            <div class="flex space-x-2">
                <span class="w-3 h-3 bg-emerald-500 rounded-full animate-pulse"></span>
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Real-time Stream</span>
            </div>
        </div>

        <div class="space-y-4">
            <div class="flex items-center space-x-4 p-4 bg-slate-50 rounded-2xl border border-slate-100">
                <div class="text-[10px] font-mono text-slate-400 w-20">10:42:15</div>
                <div class="text-[10px] font-black text-emerald-600 uppercase w-24 tracking-widest">SUCCESS</div>
                <div class="text-[11px] font-bold text-slate-700 flex-1">Lead "John Doe" synchronized with Business Pilot</div>
                <div class="text-[10px] font-mono text-slate-400 italic">200 OK</div>
            </div>
            <div class="flex items-center space-x-4 p-4 bg-slate-50 rounded-2xl border border-slate-100">
                <div class="text-[10px] font-mono text-slate-400 w-20">10:35:02</div>
                <div class="text-[10px] font-black text-brand-600 uppercase w-24 tracking-widest">OUTBOUND</div>
                <div class="text-[11px] font-bold text-slate-700 flex-1">Sending Quote #Q-8821 to Webhook: https://hooks.zapier.com/...</div>
                <div class="text-[10px] font-mono text-slate-400 italic">PENDING</div>
            </div>
        </div>
    </div>
</div>
@endsection
