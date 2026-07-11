@extends('layouts.app')

@section('title', 'Pricing Engine')
@section('header', 'Pricing & Matrix Engine')
@section('subheader', 'Configure complex grid pricing and material markups')

@section('content')
<div class="space-y-10 animate-fade-in">
    {{-- Top Section: Matrix & Finishes Toggle --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
        {{-- Matrix Pricing --}}
        <div class="glass p-8 rounded-[2.5rem] border-white shadow-xl">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h3 class="text-lg font-black text-slate-800">Grid Pricing Matrix</h3>
                    <p class="text-xs font-bold text-slate-400">Width x Height based cost calculation</p>
                </div>
                <a href="{{ route('tenant.pricing.create') }}" class="bg-brand-500 text-white p-2.5 rounded-xl hover:bg-brand-600 transition-all shadow-lg shadow-brand-500/20">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4" stroke-width="2.5" stroke-linecap="round"></path></svg>
                </a>
            </div>

            <div class="overflow-hidden rounded-2xl border border-slate-100">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 border-b border-slate-100 text-[10px] font-black uppercase tracking-widest text-slate-400">
                        <tr>
                            <th class="px-6 py-4">Product</th>
                            <th class="px-6 py-4">Dimensions</th>
                            <th class="px-6 py-4 text-right">Base Cost</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($matrices as $matrix)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-6 py-4 text-xs font-bold text-slate-700">{{ $matrix->product->name }}</td>
                            <td class="px-6 py-4 text-xs font-mono text-slate-500">{{ $matrix->width }} x {{ $matrix->height }}mm</td>
                            <td class="px-6 py-4 text-xs font-black text-slate-800 text-right">£{{ number_format($matrix->cost, 2) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="px-6 py-8 text-center text-xs font-bold text-slate-400">No matrix data defined</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                {{ $matrices->links() }}
            </div>
        </div>

        {{-- Product Finishes --}}
        <div class="glass p-8 rounded-[2.5rem] border-white shadow-xl">
            <h3 class="text-lg font-black text-slate-800 mb-2">Material-Specific Surcharges</h3>
            <p class="text-xs font-bold text-slate-400 mb-8">Markups for foils, stains, and anodized finishes</p>

            <form action="{{ route('tenant.pricing.finish.store') }}" method="POST" class="space-y-4 mb-8 p-6 bg-slate-50/50 rounded-3xl border border-slate-100">
                @csrf
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest ml-1">Finish Name</label>
                        <input type="text" name="name" required placeholder="Farrow & Ball Grey" class="w-full bg-white border-transparent focus:border-brand-300 rounded-xl px-4 py-2.5 text-xs font-bold shadow-sm">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest ml-1">Type</label>
                        <select name="type" class="w-full bg-white border-transparent focus:border-brand-300 rounded-xl px-4 py-2.5 text-xs font-bold shadow-sm">
                            <option value="foil">Dual-Color Foil</option>
                            <option value="paint">Premium Paint</option>
                            <option value="stain">Timber Stain</option>
                            <option value="anodized">Anodized</option>
                        </select>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest ml-1">Flat Markup (£)</label>
                        <input type="number" step="0.01" name="markup_flat" required value="0" class="w-full bg-white border-transparent focus:border-brand-300 rounded-xl px-4 py-2.5 text-xs font-bold shadow-sm">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest ml-1">Percentage (%)</label>
                        <input type="number" step="0.1" name="markup_percentage" required value="0" class="w-full bg-white border-transparent focus:border-brand-300 rounded-xl px-4 py-2.5 text-xs font-bold shadow-sm">
                    </div>
                </div>
                <button type="submit" class="w-full bg-slate-900 text-white py-3 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-brand-600 transition-all">
                    Add Finish Markup
                </button>
            </form>

            <div class="space-y-3">
                @foreach($finishes as $finish)
                <div class="flex items-center justify-between p-4 bg-white rounded-2xl border border-slate-100 shadow-sm">
                    <div class="flex items-center space-x-4">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-slate-100 to-slate-200 flex items-center justify-center">
                            <span class="text-[10px] font-black text-slate-400">{{ strtoupper(substr($finish->type, 0, 1)) }}</span>
                        </div>
                        <div>
                            <h4 class="text-xs font-black text-slate-800">{{ $finish->name }}</h4>
                            <p class="text-[9px] font-bold text-slate-400 uppercase">{{ $finish->type }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-xs font-black text-brand-600">+£{{ $finish->markup_flat }}</p>
                        <p class="text-[9px] font-bold text-slate-400">+{{ $finish->markup_percentage }}%</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
