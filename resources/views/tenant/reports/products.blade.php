@extends('layouts.app')

@section('title', 'Product Intelligence')
@section('header', 'Product Analytics')
@section('subheader', 'Inventory performance and popularity metrics')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 animate-fade-in">
    {{-- Product Performance --}}
    <div class="lg:col-span-2 glass-card rounded-[2.5rem] shadow-xl border-white overflow-hidden">
        <div class="p-8 border-b border-slate-100 flex justify-between items-center bg-white/30">
            <h3 class="text-lg font-black text-slate-800 tracking-tight">Usage Popularity</h3>
            <form action="{{ route('tenant.reports.export') }}" method="GET">
                <input type="hidden" name="type" value="products">
                <button type="submit" class="bg-white/50 px-6 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest text-slate-600 hover:text-brand-500 transition-all shadow-sm border border-white">
                    EXPORT CSV
                </button>
            </form>
        </div>
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-50">
                        <th class="px-8 py-6">Product Details</th>
                        <th class="px-8 py-6">Classification</th>
                        <th class="px-8 py-6 text-center">Library Saturation</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50/50">
                    @foreach($products as $product)
                    <tr class="group hover:bg-white/50 transition-all duration-300">
                        <td class="px-8 py-6">
                            <div class="flex items-center space-x-4">
                                <div class="w-10 h-10 bg-brand-50 rounded-xl flex items-center justify-center text-brand-600 font-black">
                                    {{ substr($product->name, 0, 1) }}
                                </div>
                                <span class="text-sm font-black text-slate-800">{{ $product->name }}</span>
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            <span class="inline-flex items-center px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-widest bg-slate-100 text-slate-500 ring-1 ring-slate-200">
                                {{ $product->category->name }}
                            </span>
                        </td>
                        <td class="px-8 py-6 text-center">
                            <span class="inline-flex items-center px-4 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest bg-brand-500 text-white shadow-lg shadow-brand-500/20">
                                {{ $product->drafts_count }} USES
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Category Breakdown --}}
    <div class="lg:col-span-1 space-y-8">
        <div class="glass p-8 rounded-[2.5rem] shadow-xl border-white h-full">
            <h3 class="text-xl font-black text-slate-800 tracking-tight mb-8">Category Density</h3>
            <div class="space-y-8">
                @foreach($topCategories as $category)
                <div class="group">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-sm font-black text-slate-700">{{ $category->name }}</span>
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ $category->products_count }} ITEMS</span>
                    </div>
                    <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                        @php $maxProducts = $topCategories->max('products_count') ?: 1; @endphp
                        <div class="bg-gradient-to-r from-accent-600 to-accent-400 h-full rounded-full transition-all duration-1000" 
                             style="width: {{ ($category->products_count / $maxProducts) * 100 }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="mt-12 p-6 bg-slate-50/50 rounded-3xl border border-slate-100">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Insight</p>
                <p class="text-xs font-bold text-slate-500 leading-relaxed">
                    Most drafted products are from the <span class="text-brand-600">"{{ $topCategories->first()->name ?? 'N/A' }}"</span> category. Consider expanding your inventory in this segment.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
