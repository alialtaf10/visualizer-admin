@extends('layouts.app')

@section('title', 'Billing History')
@section('header', 'Invoice History')
@section('subheader', 'Download and manage your billing records')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="glass overflow-hidden rounded-[2.5rem] shadow-xl border-white animate-fade-in">
        <div class="p-8 border-b border-slate-100 flex justify-between items-center bg-slate-50/30">
            <h3 class="text-lg font-black text-slate-800">Recent Invoices</h3>
            <div class="bg-brand-50 text-brand-600 px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest">
                {{ count($invoices) }} RECORDS FOUND
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-50">
                        <th class="px-8 py-6">Date</th>
                        <th class="px-8 py-6">Invoice #</th>
                        <th class="px-8 py-6">Amount</th>
                        <th class="px-8 py-6">Status</th>
                        <th class="px-8 py-6 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($invoices as $invoice)
                    <tr class="group hover:bg-slate-50/50 transition-colors">
                        <td class="px-8 py-6 text-sm font-bold text-slate-600">{{ $invoice->date }}</td>
                        <td class="px-8 py-6 text-sm font-black text-slate-800">{{ $invoice->number }}</td>
                        <td class="px-8 py-6 text-sm font-black text-slate-800">£{{ number_format($invoice->amount, 2) }}</td>
                        <td class="px-8 py-6">
                            <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase bg-emerald-100 text-emerald-600">
                                Paid
                            </span>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <a href="{{ route('tenant.subscription.invoice.download', $invoice->id) }}" class="inline-flex items-center text-brand-600 hover:text-brand-700 font-bold text-xs transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" stroke-width="2.5"></path></svg>
                                DOWNLOAD PDF
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-8 py-20 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-16 h-16 bg-slate-100 rounded-[1.5rem] flex items-center justify-center mb-4 text-slate-300">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" stroke-width="2"></path></svg>
                                </div>
                                <p class="text-sm font-bold text-slate-400">No invoices found for this account.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
