@extends('layouts.app')

@section('title', 'Draft Intelligence')
@section('header', 'Draft Analytics')
@section('subheader', 'Conversion funnel and project performance tracking')

@section('content')
<div class="space-y-8 animate-fade-in">
    {{-- Summary Row --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="glass p-8 rounded-[2.5rem] shadow-xl border-white group hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-brand-50 text-brand-600 rounded-2xl flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" stroke-width="2.5"></path></svg>
                </div>
                <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Total Projects</span>
            </div>
            <h4 class="text-4xl font-black text-slate-800">{{ number_format($summary['total']) }}</h4>
            <p class="text-[10px] font-bold text-slate-400 uppercase mt-2">Active Designs in Library</p>
        </div>
        <div class="glass p-8 rounded-[2.5rem] shadow-xl border-white group hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" stroke-width="2.5"></path></svg>
                </div>
                <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Conversions</span>
            </div>
            <h4 class="text-4xl font-black text-emerald-600">{{ number_format($summary['ordered']) }}</h4>
            <p class="text-[10px] font-bold text-slate-400 uppercase mt-2">Successfully Ordered</p>
        </div>
        <div class="glass p-8 rounded-[2.5rem] shadow-xl border-white group hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-accent-50 text-accent-600 rounded-2xl flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" stroke-width="2.5"></path></svg>
                </div>
                <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Efficiency</span>
            </div>
            <h4 class="text-4xl font-black text-accent-600">
                {{ $summary['total'] > 0 ? round(($summary['ordered'] / $summary['total']) * 100, 1) : 0 }}%
            </h4>
            <p class="text-[10px] font-bold text-slate-400 uppercase mt-2">Lead to Order Ratio</p>
        </div>
    </div>

    {{-- Activity Table --}}
    <div class="glass-card rounded-[2.5rem] overflow-hidden shadow-2xl">
        <div class="p-8 border-b border-slate-100 flex justify-between items-center bg-white/30">
            <h3 class="text-lg font-black text-slate-800 tracking-tight">Granular Activity Log</h3>
            <div class="flex items-center space-x-3">
                <form action="{{ route('tenant.reports.export') }}" method="GET" class="inline">
                    <input type="hidden" name="type" value="drafts">
                    <button type="submit" class="bg-white/50 px-6 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest text-slate-600 hover:text-brand-500 transition-all shadow-sm border border-white">
                        DOWNLOAD DATA
                    </button>
                </form>
            </div>
        </div>

        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-50">
                        <th class="px-8 py-6">Customer & Project</th>
                        <th class="px-8 py-6">Designer</th>
                        <th class="px-8 py-6">Fulfillment Status</th>
                        <th class="px-8 py-6">Timestamp</th>
                        <th class="px-8 py-6 text-right">Reference</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50/50">
                    @foreach($drafts as $draft)
                    <tr class="group hover:bg-white/50 transition-all duration-300">
                        <td class="px-8 py-6">
                            <div>
                                <h4 class="text-sm font-black text-slate-800 tracking-tight">{{ $draft->customer_name }}</h4>
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mt-0.5">{{ $draft->project_ref ?? 'GENERAL_REF' }}</p>
                            </div>
                        </td>
                        <td class="px-8 py-6 text-xs font-bold text-slate-600">
                            {{ $draft->user->name }}
                        </td>
                        <td class="px-8 py-6">
                            @if($draft->is_ordered)
                                <span class="inline-flex items-center px-4 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest bg-emerald-50 text-emerald-600">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-2"></span>
                                    ORDERED
                                </span>
                            @else
                                <span class="inline-flex items-center px-4 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest bg-amber-50 text-amber-600">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-2"></span>
                                    IN DRAFT
                                </span>
                            @endif
                        </td>
                        <td class="px-8 py-6 text-[11px] font-bold text-slate-500">
                            {{ $draft->created_at->format('M d, Y') }}
                            <p class="text-[9px] text-slate-300 mt-0.5 uppercase tracking-tighter">{{ $draft->created_at->format('H:i A') }}</p>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <span class="text-[10px] font-mono text-slate-300 bg-slate-50 px-2 py-1 rounded">#{{ str_pad($draft->id, 6, '0', STR_PAD_LEFT) }}</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($drafts->hasPages())
        <div class="px-8 py-6 bg-slate-50/50 border-t border-slate-100">
            {{ $drafts->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
