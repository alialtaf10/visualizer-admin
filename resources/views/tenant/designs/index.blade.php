@extends('layouts.app')

@section('title', 'Design Registry')
@section('header', 'Design Portfolio')
@section('subheader', 'Official record of engineered window and door configurations')

@section('content')
<div class="space-y-8 animate-fade-in">
    {{-- Registry Header --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <h3 class="text-xl font-black text-slate-800 tracking-tight">Active Design Registry</h3>
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mt-1">Managed Engineering Specs & Pricing</p>
        </div>
        
        <a href="{{ route('tenant.designs.create') }}" class="group bg-gradient-to-r from-brand-600 to-brand-500 text-white px-8 py-4 rounded-2xl font-black text-sm shadow-xl shadow-brand-500/25 hover:shadow-brand-500/40 hover:-translate-y-1 transition-all duration-300 flex items-center justify-center ring-2 ring-white/20">
            <svg class="w-5 h-5 mr-2 group-hover:rotate-90 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            ARCHIVE NEW DESIGN
        </a>
    </div>

    {{-- Design Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($designs as $design)
        <div class="glass relative rounded-[2.5rem] shadow-xl border-white group hover:scale-[1.02] transition-all duration-500 overflow-hidden">
            {{-- Status Badge --}}
            <div class="absolute top-6 right-6 z-10">
                <span class="px-4 py-1.5 rounded-xl text-[9px] font-black uppercase tracking-widest bg-white/90 backdrop-blur-md shadow-sm 
                    @if($design->status === 'saved') text-brand-600 @elseif($design->status === 'ordered') text-emerald-600 @else text-slate-500 @endif">
                    {{ $design->status }}
                </span>
            </div>

            {{-- Design Preview Placeholder --}}
            <div class="h-48 bg-slate-100 relative overflow-hidden flex items-center justify-center">
                <div class="absolute inset-0 bg-gradient-to-br from-brand-500/10 to-accent-500/10"></div>
                <svg class="w-16 h-16 text-slate-300 group-hover:scale-110 transition-transform duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
            </div>

            {{-- Content --}}
            <div class="p-8">
                <div class="mb-6">
                    <h4 class="text-lg font-black text-slate-800 tracking-tight mb-1">{{ $design->design_name }}</h4>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ $design->material }} • {{ $design->dimensions['width'] }}x{{ $design->dimensions['height'] }}{{ $design->dimensions['unit'] }}</p>
                </div>

                <div class="flex items-center justify-between p-4 bg-slate-50/50 rounded-2xl border border-slate-100 mb-6">
                    <div>
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-tighter">Total Valuation</p>
                        <p class="text-xl font-black text-slate-900 leading-none mt-1">£{{ number_format($design->total_price, 2) }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-tighter">Created By</p>
                        <p class="text-xs font-bold text-slate-700 mt-1">{{ explode(' ', $design->user->name)[0] }}</p>
                    </div>
                </div>

                {{-- Action Footer --}}
                <div class="flex items-center justify-between pt-6 border-t border-slate-100/50">
                    <div class="flex items-center space-x-2">
                        <a href="{{ route('tenant.designs.show', $design) }}" class="p-2.5 text-slate-400 hover:text-brand-500 hover:bg-brand-50 rounded-xl transition-all" title="View Technical Specs">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" stroke-width="2"></path><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" stroke-width="2"></path></svg>
                        </a>
                        <a href="{{ route('tenant.designs.edit', $design) }}" class="p-2.5 text-slate-400 hover:text-brand-500 hover:bg-brand-50 rounded-xl transition-all" title="Modify Status">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" stroke-width="2"></path></svg>
                        </a>
                    </div>
                    <form action="{{ route('tenant.designs.destroy', $design) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-2.5 text-slate-400 hover:text-rose-500 hover:bg-rose-50 rounded-xl transition-all" onclick="return confirm('Erase design from registry?')">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" stroke-width="2"></path></svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full py-32 text-center glass rounded-[3rem] border-2 border-dashed border-slate-200">
            <div class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" stroke-width="1.5"></path></svg>
            </div>
            <h4 class="text-xl font-black text-slate-400 uppercase tracking-widest">Registry Empty</h4>
            <p class="text-xs font-bold text-slate-400 mt-2">Archive your first engineered configuration to start your portfolio.</p>
        </div>
        @endforelse
    </div>

    @if($designs->hasPages())
    <div class="flex justify-center pt-10">
        {{ $designs->links() }}
    </div>
    @endif
</div>
@endsection
