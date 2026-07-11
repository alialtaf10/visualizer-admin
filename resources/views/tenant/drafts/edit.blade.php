@extends('layouts.app')

@section('title', 'Edit Design Draft')
@section('header', 'Edit Draft: ' . $draft->customer_name)
@section('subheader', 'Refine project details and configuration')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="glass p-8 rounded-[2.5rem] shadow-xl border-white animate-fade-in">
        <form action="{{ route('tenant.drafts.update', $draft) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Customer Name</label>
                    <input type="text" name="customer_name" value="{{ $draft->customer_name }}" required 
                           class="w-full bg-slate-100/50 border-transparent focus:border-brand-300 focus:bg-white rounded-2xl px-5 py-4 text-sm font-bold focus:ring-4 focus:ring-brand-500/10 transition-all duration-300">
                </div>

                <div class="space-y-2">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Project Reference</label>
                    <input type="text" name="project_ref" value="{{ $draft->project_ref }}"
                           class="w-full bg-slate-100/50 border-transparent focus:border-brand-300 focus:bg-white rounded-2xl px-5 py-4 text-sm font-bold focus:ring-4 focus:ring-brand-500/10 transition-all duration-300">
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Status</label>
                <div class="flex items-center space-x-4">
                    <label class="flex-1 cursor-pointer group">
                        <input type="radio" name="is_ordered" value="0" {{ !$draft->is_ordered ? 'checked' : '' }} class="hidden peer">
                        <div class="bg-slate-100/50 peer-checked:bg-brand-500 peer-checked:text-white p-4 rounded-2xl text-center font-bold text-sm transition-all duration-300 group-hover:bg-slate-200 peer-checked:group-hover:bg-brand-600">
                            Draft Mode
                        </div>
                    </label>
                    <label class="flex-1 cursor-pointer group">
                        <input type="radio" name="is_ordered" value="1" {{ $draft->is_ordered ? 'checked' : '' }} class="hidden peer">
                        <div class="bg-slate-100/50 peer-checked:bg-emerald-500 peer-checked:text-white p-4 rounded-2xl text-center font-bold text-sm transition-all duration-300 group-hover:bg-slate-200 peer-checked:group-hover:bg-emerald-600">
                            Ordered
                        </div>
                    </label>
                </div>
            </div>

            <div class="pt-6 border-t border-slate-100 flex items-center justify-between">
                <a href="{{ route('tenant.drafts.index') }}" class="text-sm font-bold text-slate-400 hover:text-slate-600 transition-colors px-4">
                    Cancel
                </a>
                <div class="flex space-x-3">
                    <button type="submit" class="bg-gradient-to-r from-brand-600 to-brand-500 text-white px-10 py-4 rounded-2xl font-black text-sm shadow-xl shadow-brand-500/25 hover:shadow-brand-500/40 hover:-translate-y-1 transition-all duration-300 ring-2 ring-white/20">
                        SAVE CHANGES
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
