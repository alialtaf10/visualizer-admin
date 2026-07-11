@extends('layouts.app')

@section('title', 'New Category')
@section('header', 'Create Category')
@section('subheader', 'Add a new group to organize your catalog')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="glass p-8 rounded-[2.5rem] shadow-xl border-white animate-fade-in">
        <form action="{{ route('tenant.categories.store') }}" method="POST" class="space-y-8">
            @csrf
            
            <div class="space-y-6">
                <div class="space-y-2">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Category Name</label>
                    <input type="text" name="name" required 
                           class="w-full bg-slate-100/50 border-transparent focus:border-brand-300 focus:bg-white rounded-2xl px-6 py-5 text-sm font-bold focus:ring-4 focus:ring-brand-500/10 transition-all duration-300"
                           placeholder="e.g. Premium Collections">
                </div>

                <div class="space-y-2">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Description</label>
                    <textarea name="description" rows="5" 
                              class="w-full bg-slate-100/50 border-transparent focus:border-brand-300 focus:bg-white rounded-2xl px-6 py-5 text-sm font-bold focus:ring-4 focus:ring-brand-500/10 transition-all duration-300 placeholder:text-slate-300"
                              placeholder="Describe the purpose of this category..."></textarea>
                </div>
            </div>

            <div class="pt-8 border-t border-slate-100 flex items-center justify-between">
                <a href="{{ route('tenant.categories.index') }}" class="text-sm font-bold text-slate-400 hover:text-slate-600 transition-colors px-4">
                    Cancel
                </a>
                <button type="submit" class="bg-gradient-to-r from-brand-600 to-brand-500 text-white px-10 py-4 rounded-2xl font-black text-sm shadow-xl shadow-brand-500/25 hover:shadow-brand-500/40 hover:-translate-y-1 transition-all duration-300 ring-2 ring-white/20">
                    CREATE CATEGORY
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
