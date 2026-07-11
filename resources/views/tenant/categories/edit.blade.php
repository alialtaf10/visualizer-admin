@extends('layouts.app')

@section('title', 'Edit Category')
@section('header', 'Edit Category: ' . $category->name)
@section('subheader', 'Update group details and visibility')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="glass p-8 rounded-[2.5rem] shadow-xl border-white animate-fade-in">
        <form action="{{ route('tenant.categories.update', $category) }}" method="POST" class="space-y-8">
            @csrf
            @method('PUT')
            
            <div class="space-y-6">
                <div class="space-y-2">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Category Name</label>
                    <input type="text" name="name" value="{{ $category->name }}" required 
                           class="w-full bg-slate-100/50 border-transparent focus:border-brand-300 focus:bg-white rounded-2xl px-6 py-5 text-sm font-bold focus:ring-4 focus:ring-brand-500/10 transition-all duration-300"
                           placeholder="e.g. Interior Doors">
                </div>

                <div class="space-y-2">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Description</label>
                    <textarea name="description" rows="5" 
                              class="w-full bg-slate-100/50 border-transparent focus:border-brand-300 focus:bg-white rounded-2xl px-6 py-5 text-sm font-bold focus:ring-4 focus:ring-brand-500/10 transition-all duration-300 placeholder:text-slate-300"
                              placeholder="Brief description of the products in this category...">{{ $category->description }}</textarea>
                </div>
            </div>

            <div class="pt-8 border-t border-slate-100 flex items-center justify-between">
                <a href="{{ route('tenant.categories.index') }}" class="text-sm font-bold text-slate-400 hover:text-slate-600 transition-colors px-4">
                    Discard Changes
                </a>
                <button type="submit" class="bg-gradient-to-r from-brand-600 to-brand-500 text-white px-10 py-4 rounded-2xl font-black text-sm shadow-xl shadow-brand-500/25 hover:shadow-brand-500/40 hover:-translate-y-1 transition-all duration-300 ring-2 ring-white/20">
                    UPDATE CATEGORY
                </button>
            </div>
        </form>
    </div>
    
    <div class="mt-8 p-6 bg-amber-50/50 rounded-[2rem] border border-amber-100 flex items-start space-x-4 animate-fade-in" style="animation-delay: 0.1s">
        <div class="p-2 bg-white rounded-lg shadow-sm text-amber-500">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" stroke-width="2.5"></path></svg>
        </div>
        <div>
            <p class="text-xs font-black text-amber-800 uppercase tracking-widest mb-1">Impact Analysis</p>
            <p class="text-[11px] font-bold text-amber-700/70 leading-relaxed">Renaming this category will update the path for {{ $category->products_count ?? 0 }} associated products. This may affect filtering in the external visualizer app.</p>
        </div>
    </div>
</div>
@endsection
