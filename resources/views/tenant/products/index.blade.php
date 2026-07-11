@extends('layouts.app')

@section('title', 'Product Catalog')
@section('header', 'Product Inventory')
@section('subheader', 'Browse and filter available configurations')

@section('content')
<div x-data="{ selected: [], allSelected: false }" class="space-y-8 animate-fade-in">
    {{-- Filtering & Actions Header --}}
    <div class="glass-card p-6 rounded-[2.5rem] shadow-xl border-white bg-white/50">
        <form action="{{ route('tenant.products.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 lg:grid-cols-5 gap-6 items-end">
            {{-- Search --}}
            <div class="space-y-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Search Products</label>
                <div class="relative group">
                    <input type="text" name="search" value="{{ request('search') }}" 
                           class="w-full bg-slate-100/50 border-transparent focus:border-brand-300 focus:bg-white rounded-xl pl-10 pr-4 py-3 text-sm font-bold focus:ring-4 focus:ring-brand-500/10 transition-all"
                           placeholder="Name, material...">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" stroke-width="2.5"></path></svg>
                </div>
            </div>

            {{-- Category Filter --}}
            <div class="space-y-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Category</label>
                <select name="category_id" onchange="this.form.submit()"
                        class="w-full bg-slate-100/50 border-transparent focus:border-brand-300 focus:bg-white rounded-xl px-4 py-3 text-sm font-bold focus:ring-4 focus:ring-brand-500/10 transition-all appearance-none">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Type Filter (Window/Door) --}}
            <div class="space-y-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Product Type</label>
                <select name="product_type" onchange="this.form.submit()"
                        class="w-full bg-slate-100/50 border-transparent focus:border-brand-300 focus:bg-white rounded-xl px-4 py-3 text-sm font-bold focus:ring-4 focus:ring-brand-500/10 transition-all appearance-none">
                    <option value="">All Types</option>
                    <option value="Window" {{ request('product_type') == 'Window' ? 'selected' : '' }}>Windows</option>
                    <option value="Door" {{ request('product_type') == 'Door' ? 'selected' : '' }}>Doors</option>
                </select>
            </div>

            {{-- General Products Toggle --}}
            <div class="flex flex-col space-y-3 pb-1">
                <label class="relative inline-flex items-center cursor-pointer group">
                    <input type="hidden" name="show_general" value="off">
                    <input type="checkbox" name="show_general" value="on" onchange="this.form.submit()" 
                           {{ request('show_general', 'on') == 'on' ? 'checked' : '' }} class="sr-only peer">
                    <div class="w-10 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[4px] after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-brand-500"></div>
                    <span class="ml-3 text-[10px] font-black text-slate-400 uppercase tracking-widest group-hover:text-slate-600 transition-colors">Show General Products</span>
                </label>
            </div>

            {{-- Add Button --}}
            <div class="flex justify-end">
                @if(auth()->user()->isTenantAdmin() || auth()->user()->isSuperAdmin())
                <a href="{{ route('tenant.products.create') }}" class="w-full group bg-gradient-to-r from-brand-600 to-brand-500 text-white px-6 py-3.5 rounded-xl font-black text-[11px] shadow-xl shadow-brand-500/25 hover:shadow-brand-500/40 hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-center tracking-widest">
                    <svg class="w-4 h-4 mr-2 group-hover:rotate-90 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 6v6m0 0v6m0-6h6m-6 0H6" stroke-width="3"></path></svg>
                    ADD PRODUCT
                </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Product Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8 animate-fade-in">
        @foreach($products as $product)
        @php
            $canEdit = (auth()->user()->isSuperAdmin() && $product->tenant_id === null) || 
                       (auth()->user()->isTenantAdmin() && $product->tenant_id === auth()->user()->tenant_id);
        @endphp
        <div class="group glass-card rounded-[2.5rem] overflow-hidden shadow-xl hover:shadow-brand-500/20 transition-all duration-500 hover:-translate-y-2 flex flex-col border-white/50 bg-white/40 relative">
            {{-- Edit Button (Floating) --}}
            @if($canEdit)
            <a href="{{ route('tenant.products.edit', $product) }}" 
               class="absolute top-4 right-4 z-30 p-2.5 bg-white/90 backdrop-blur-md text-slate-600 hover:text-brand-600 rounded-xl shadow-lg opacity-0 group-hover:opacity-100 transition-all duration-300 hover:scale-110"
               title="Edit Specifications">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" stroke-width="2.5"></path></svg>
            </a>
            @endif

            {{-- Main Clickable Area (Visualizer) --}}
            <a href="https://visulizer1.vercel.app/" target="_blank" class="flex flex-col flex-1">
                {{-- Image Container --}}
                <div class="relative aspect-[4/3] overflow-hidden bg-slate-100">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/40 to-transparent z-10 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    
                    @if($product->images && count($product->images) > 0)
                        <img src="{{ asset(''.$product->images[0]) }}" alt="{{ $product->name }}" 
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    @else
                        <div class="w-full h-full flex items-center justify-center p-8">
                            <svg class="w-16 h-16 text-slate-200 group-hover:text-brand-200 transition-colors duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                    @endif

                    {{-- Badges --}}
                    <div class="absolute top-4 left-4 z-20 flex flex-col gap-2">
                        @if($product->tenant_id === null)
                            <span class="bg-brand-500 text-white text-[8px] font-black px-2.5 py-1 rounded-lg uppercase tracking-widest shadow-lg shadow-brand-500/30">General</span>
                        @endif
                        <span class="bg-white/90 backdrop-blur-md text-slate-800 text-[8px] font-black px-2.5 py-1 rounded-lg uppercase tracking-widest shadow-sm">
                            {{ $product->type ?? 'Standard' }}
                        </span>
                    </div>

                    <div class="absolute bottom-4 right-4 z-20 opacity-0 group-hover:opacity-100 translate-y-4 group-hover:translate-y-0 transition-all duration-500">
                        <div class="bg-brand-500 text-white p-3 rounded-2xl shadow-xl">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" stroke-width="2"></path><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" stroke-width="2"></path></svg>
                        </div>
                    </div>
                </div>

                {{-- Content --}}
                <div class="p-8 flex flex-col flex-1">
                    <div class="mb-4">
                        <p class="text-[10px] font-black text-brand-500 uppercase tracking-widest mb-1">{{ $product->category->name }}</p>
                        <h4 class="text-lg font-black text-slate-800 tracking-tight leading-tight group-hover:text-brand-600 transition-colors">{{ $product->name }}</h4>
                    </div>

                    <div class="mt-auto pt-6 border-t border-slate-100/50 flex items-end justify-between">
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-0.5">Price / m²</p>
                            <p class="text-2xl font-black text-slate-800 tracking-tighter">£{{ number_format($product->base_price, 2) }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-[9px] font-bold text-slate-300 uppercase tracking-widest italic">Unit Area Metric</p>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        @endforeach
    </div>

    @if($products->hasPages())
    <div class="glass-card px-8 py-6 rounded-[2rem] border-white/50 bg-white/40 flex items-center justify-between shadow-xl">
        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Displaying Cluster {{ $products->firstItem() }}-{{ $products->lastItem() }}</p>
        {{ $products->links() }}
    </div>
    @endif
</div>
@endsection
