@extends('layouts.app')

@section('title', 'Extras & Sundries')
@section('header', 'Sundry Management')
@section('subheader', 'Manage ancillary items and installation labor rates')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-10 animate-fade-in">
    {{-- Add New Sundry Form --}}
    <div class="lg:col-span-1">
        <div class="glass p-8 rounded-[2.5rem] border-white shadow-xl sticky top-28">
            <h3 class="text-lg font-black text-slate-800 mb-2">New Sundry Item</h3>
            <p class="text-xs font-bold text-slate-400 mb-8">Add non-geometric items to your catalog</p>

            <form action="{{ route('tenant.sundries.store') }}" method="POST" class="space-y-6">
                @csrf
                <div class="space-y-2">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Item Name</label>
                    <input type="text" name="name" required placeholder="Structural Steel Lintel" class="w-full bg-slate-100/50 border-transparent focus:border-brand-300 rounded-2xl px-6 py-4 text-sm font-bold shadow-sm transition-all">
                </div>

                <div class="space-y-2">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Unit Type</label>
                    <select name="unit_type" class="w-full bg-slate-100/50 border-transparent focus:border-brand-300 rounded-2xl px-6 py-4 text-sm font-bold shadow-sm appearance-none">
                        <option value="item">Per Item (Flat)</option>
                        <option value="linear_meter">Per Linear Meter</option>
                        <option value="day">Per Day (Labor)</option>
                        <option value="structural_opening">Per Structural Opening</option>
                    </select>
                </div>

                <div class="space-y-2">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Unit Price (£)</label>
                    <input type="number" step="0.01" name="unit_price" required placeholder="0.00" class="w-full bg-slate-100/50 border-transparent focus:border-brand-300 rounded-2xl px-6 py-4 text-sm font-bold shadow-sm transition-all">
                </div>

                <div class="space-y-2">
                    <div class="flex items-center justify-between ml-1">
                        <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest">Trigger Rules (JSON)</label>
                        <span class="text-[9px] font-black text-brand-500 uppercase tracking-tighter">Conditional Logic</span>
                    </div>
                    <textarea name="auto_trigger_rules" rows="4" class="w-full bg-slate-900 text-brand-300 font-mono text-xs rounded-2xl px-6 py-4 focus:ring-4 focus:ring-brand-500/10 outline-none transition-all">{
    "if_width_gt": 1800,
    "add_qty": 1
}</textarea>
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-brand-600 to-brand-500 text-white py-5 rounded-2xl font-black text-sm shadow-xl shadow-brand-500/20 hover:-translate-y-1 transition-all duration-300">
                    Register Sundry Item
                </button>
            </form>
        </div>
    </div>

    {{-- Sundry List --}}
    <div class="lg:col-span-2">
        <div class="glass p-8 rounded-[2.5rem] border-white shadow-xl min-h-[600px]">
            <div class="flex items-center justify-between mb-8">
                <h3 class="text-lg font-black text-slate-800">Sundries Inventory</h3>
                <span class="bg-brand-500/10 text-brand-600 px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest">
                    {{ $sundries->total() }} Total Items
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @forelse($sundries as $sundry)
                <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm hover:shadow-md transition-shadow group">
                    <div class="flex items-start justify-between mb-4">
                        <div class="bg-slate-100 p-3 rounded-2xl group-hover:bg-brand-50 transition-colors">
                            <svg class="w-6 h-6 text-slate-400 group-hover:text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" stroke-width="2"></path></svg>
                        </div>
                        <div class="text-right">
                            <p class="text-xl font-black text-slate-800">£{{ number_format($sundry->unit_price, 2) }}</p>
                            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">{{ str_replace('_', ' ', $sundry->unit_type) }}</p>
                        </div>
                    </div>
                    
                    <h4 class="text-sm font-black text-slate-800 mb-2 truncate">{{ $sundry->name }}</h4>
                    
                    @if($sundry->auto_trigger_rules)
                    <div class="mt-4 p-3 bg-slate-50 rounded-xl border border-dashed border-slate-200">
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-tighter mb-1">Trigger Logic</p>
                        <code class="text-[10px] text-brand-600 font-mono">{{ json_encode($sundry->auto_trigger_rules) }}</code>
                    </div>
                    @endif
                </div>
                @empty
                <div class="col-span-full py-20 text-center">
                    <p class="text-slate-400 font-bold">No sundry items registered yet.</p>
                </div>
                @endforelse
            </div>
            
            <div class="mt-8">
                {{ $sundries->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
