@extends('layouts.app')

@section('title', 'Edit Product')
@section('header', 'Edit Product: ' . $product->name)
@section('subheader', 'Update specifications and technical configurations')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="glass p-8 rounded-[2.5rem] shadow-xl border-white animate-fade-in">
        <form action="{{ route('tenant.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-6">
                    <div class="space-y-2">
                        <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Product Name</label>
                        <input type="text" name="name" value="{{ $product->name }}" required 
                               class="w-full bg-slate-100/50 border-transparent focus:border-brand-300 focus:bg-white rounded-2xl px-6 py-4 text-sm font-bold focus:ring-4 focus:ring-brand-500/10 transition-all duration-300">
                    </div>

                    <div class="space-y-2">
                        <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Category</label>
                        <select name="category_id" required 
                                class="w-full bg-slate-100/50 border-transparent focus:border-brand-300 focus:bg-white rounded-2xl px-6 py-4 text-sm font-bold focus:ring-4 focus:ring-brand-500/10 transition-all duration-300 appearance-none">
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Base Price / m² (£)</label>
                        <div class="relative">
                            <span class="absolute left-6 top-1/2 -translate-y-1/2 text-slate-400 font-bold">£</span>
                            <input type="number" step="0.01" name="base_price" value="{{ $product->base_price }}" required 
                                   class="w-full bg-slate-100/50 border-transparent focus:border-brand-300 focus:bg-white rounded-2xl pl-10 pr-6 py-4 text-sm font-bold focus:ring-4 focus:ring-brand-500/10 transition-all duration-300">
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="space-y-2">
                        <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Material</label>
                        <select name="material" required 
                                class="w-full bg-slate-100/50 border-transparent focus:border-brand-300 focus:bg-white rounded-2xl px-6 py-4 text-sm font-bold focus:ring-4 focus:ring-brand-500/10 transition-all duration-300 appearance-none">
                            <option value="uPVC" {{ $product->material == 'uPVC' ? 'selected' : '' }}>uPVC</option>
                            <option value="Aluminium" {{ $product->material == 'Aluminium' ? 'selected' : '' }}>Aluminium</option>
                            <option value="Timber" {{ $product->material == 'Timber' ? 'selected' : '' }}>Timber</option>
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Status</label>
                        <div class="flex items-center space-x-4">
                            <label class="flex-1 cursor-pointer group">
                                <input type="radio" name="status" value="active" {{ $product->status === 'active' ? 'checked' : '' }} class="hidden peer">
                                <div class="bg-slate-100/50 peer-checked:bg-emerald-500 peer-checked:text-white p-4 rounded-2xl text-center font-bold text-xs transition-all duration-300">
                                    Active
                                </div>
                            </label>
                            <label class="flex-1 cursor-pointer group">
                                <input type="radio" name="status" value="inactive" {{ $product->status === 'inactive' ? 'checked' : '' }} class="hidden peer">
                                <div class="bg-slate-100/50 peer-checked:bg-rose-500 peer-checked:text-white p-4 rounded-2xl text-center font-bold text-xs transition-all duration-300">
                                    Inactive
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Product Type</label>
                        <select name="type" required 
                                class="w-full bg-slate-100/50 border-transparent focus:border-brand-300 focus:bg-white rounded-2xl px-6 py-4 text-sm font-bold focus:ring-4 focus:ring-brand-500/10 transition-all duration-300 appearance-none">
                            <option value="Window" {{ $product->type == 'Window' ? 'selected' : '' }}>Window</option>
                            <option value="Door" {{ $product->type == 'Door' ? 'selected' : '' }}>Door</option>
                            <option value="Component" {{ $product->type == 'Component' ? 'selected' : '' }}>Component</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- Multi-Image Gallery Manager --}}
            <div class="space-y-6" x-data="{ files: [] }">
                <div class="flex items-center justify-between">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Production Gallery</label>
                    <span class="text-[9px] font-black text-slate-300 uppercase tracking-tighter italic">Adding new images will append to existing gallery</span>
                </div>

                {{-- Existing Images --}}
                @if($product->images && count($product->images) > 0)
                <div class="grid grid-cols-4 sm:grid-cols-6 gap-4">
                    @foreach($product->images as $index => $image)
                        <div class="aspect-square rounded-2xl overflow-hidden border border-slate-100 bg-white shadow-sm relative group">
                            <img src="{{ asset($image) }}" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-rose-500/80 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center cursor-pointer">
                                <span class="text-[9px] text-white font-black uppercase tracking-widest">Mark for Delete</span>
                            </div>
                        </div>
                    @endforeach
                </div>
                @endif

                {{-- Multi-Upload Zone --}}
                <div class="relative group">
                    <div class="w-full border-2 border-dashed border-slate-200 group-hover:border-brand-400 rounded-[2.5rem] p-10 transition-all duration-300 flex flex-col items-center justify-center bg-slate-50/50">
                        <svg class="w-12 h-12 text-slate-300 group-hover:text-brand-500 transition-colors mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-width="2"></path></svg>
                        <p class="text-sm font-bold text-slate-500">Add <span class="text-brand-600">more images</span> to the gallery</p>
                        <input type="file" name="images[]" multiple accept="image/*" 
                               @change="files = Array.from($event.target.files)"
                               class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                    </div>
                </div>

                {{-- New Selection Previews --}}
                <div class="grid grid-cols-4 sm:grid-cols-6 gap-4" x-show="files.length > 0" x-cloak>
                    <template x-for="(file, index) in files" :key="index">
                        <div class="aspect-square rounded-2xl overflow-hidden border border-brand-200 bg-white shadow-sm relative group/item">
                            <img :src="URL.createObjectURL(file)" class="w-full h-full object-cover">
                            <div class="absolute top-1 right-1 bg-brand-500 text-white text-[7px] font-black px-1 rounded uppercase">New</div>
                        </div>
                    </template>
                </div>
            </div>
            
            <div class="space-y-2">
                <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Engineering Data (JSON)</label>
                <div class="relative group">
                    <div class="absolute top-4 right-6 text-[10px] font-black text-slate-300 group-hover:text-brand-400 transition-colors">JSON FORMAT</div>
                    <textarea name="config_options" rows="8" 
                              class="w-full bg-slate-900 text-brand-300 font-mono text-xs rounded-3xl px-6 py-8 focus:ring-4 focus:ring-brand-500/10 outline-none transition-all duration-300">{{ json_encode($product->config_options, JSON_PRETTY_PRINT) }}</textarea>
                </div>
            </div>

            <div class="pt-8 border-t border-slate-100 flex items-center justify-between">
                <a href="{{ route('tenant.products.index') }}" class="text-sm font-bold text-slate-400 hover:text-slate-600 transition-colors px-4">
                    Discard Changes
                </a>
                <button type="submit" class="bg-gradient-to-r from-brand-600 to-brand-500 text-white px-10 py-4 rounded-2xl font-black text-sm shadow-xl shadow-brand-500/25 hover:shadow-brand-500/40 hover:-translate-y-1 transition-all duration-300 ring-2 ring-white/20">
                    UPDATE PRODUCT
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
