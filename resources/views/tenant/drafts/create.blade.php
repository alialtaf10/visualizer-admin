@extends('layouts.app')

@section('title', 'New Design Draft')
@section('header', 'Create Design Draft')
@section('subheader', 'Start a new project visualization')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="glass p-8 rounded-[2.5rem] shadow-xl border-white animate-fade-in">
        <form action="{{ route('tenant.drafts.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Customer Name</label>
                    <input type="text" name="customer_name" required 
                           class="w-full bg-slate-100/50 border-transparent focus:border-brand-300 focus:bg-white rounded-2xl px-5 py-4 text-sm font-bold focus:ring-4 focus:ring-brand-500/10 transition-all duration-300"
                           placeholder="e.g. John Doe">
                </div>

                <div class="space-y-2">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Project Reference</label>
                    <input type="text" name="project_ref" 
                           class="w-full bg-slate-100/50 border-transparent focus:border-brand-300 focus:bg-white rounded-2xl px-5 py-4 text-sm font-bold focus:ring-4 focus:ring-brand-500/10 transition-all duration-300"
                           placeholder="e.g. PRJ-2024-001">
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Thumbnail Image</label>
                <div class="relative group">
                    <input type="file" name="thumbnail" 
                           class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                    <div class="w-full bg-slate-100/50 border-2 border-dashed border-slate-200 group-hover:border-brand-300 group-hover:bg-brand-50/30 rounded-2xl p-8 flex flex-col items-center justify-center transition-all duration-300">
                        <div class="w-12 h-12 bg-white rounded-xl shadow-sm flex items-center justify-center mb-3 group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-6 h-6 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <p class="text-xs font-bold text-slate-500">Drop image here or click to upload</p>
                        <p class="text-[10px] text-slate-400 mt-1 uppercase font-bold tracking-tighter">PNG, JPG up to 2MB</p>
                    </div>
                </div>
            </div>

            <input type="hidden" name="design_data" value="{}">

            <div class="pt-6 border-t border-slate-100 flex items-center justify-between">
                <a href="{{ route('tenant.drafts.index') }}" class="text-sm font-bold text-slate-400 hover:text-slate-600 transition-colors px-4">
                    Cancel
                </a>
                <button type="submit" class="bg-gradient-to-r from-brand-600 to-brand-500 text-white px-10 py-4 rounded-2xl font-black text-sm shadow-xl shadow-brand-500/25 hover:shadow-brand-500/40 hover:-translate-y-1 transition-all duration-300 ring-2 ring-white/20">
                    START DESIGNING
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
