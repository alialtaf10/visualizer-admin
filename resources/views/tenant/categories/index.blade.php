@extends('layouts.app')

@section('title', 'Categories')
@section('header', 'Product Categories')
@section('subheader', 'Organize your catalog with smart grouping')

@section('content')
<div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div class="flex items-center space-x-2 bg-white/50 p-1.5 rounded-2xl glass-card w-full md:w-auto">
        <div class="flex-1 px-4 py-2 flex items-center space-x-3 min-w-[200px]">
            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" stroke-width="2.5"></path></svg>
            <input type="text" placeholder="Filter categories..." class="bg-transparent border-none focus:ring-0 text-sm font-bold text-slate-600 w-full placeholder:text-slate-300">
        </div>
    </div>
    
    <a href="{{ route('tenant.categories.create') }}" class="group bg-gradient-to-r from-brand-600 to-brand-500 text-white px-8 py-4 rounded-2xl font-black text-sm shadow-xl shadow-brand-500/25 hover:shadow-brand-500/40 hover:-translate-y-1 transition-all duration-300 flex items-center justify-center ring-2 ring-white/20">
        <svg class="w-5 h-5 mr-2 group-hover:rotate-90 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
        </svg>
        NEW CATEGORY
    </a>
</div>

<div class="glass-card rounded-[2.5rem] overflow-hidden animate-fade-in shadow-2xl">
    <div class="overflow-x-auto custom-scrollbar">
        <table class="w-full text-left">
            <thead>
                <tr class="text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100">
                    <th class="px-8 py-6">Category Name</th>
                    <th class="px-8 py-6">Description</th>
                    <th class="px-8 py-6 text-center">Catalog Size</th>
                    <th class="px-8 py-6 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50/50">
                @foreach($categories as $category)
                <tr class="group hover:bg-white/50 transition-all duration-300">
                    <td class="px-8 py-6">
                        <div class="flex items-center space-x-4">
                            <div class="w-10 h-10 bg-brand-50 rounded-xl flex items-center justify-center text-brand-600 font-black group-hover:scale-110 transition-transform">
                                {{ substr($category->name, 0, 1) }}
                            </div>
                            <span class="text-sm font-black text-slate-800 tracking-tight">{{ $category->name }}</span>
                        </div>
                    </td>
                    <td class="px-8 py-6">
                        <span class="text-xs font-bold text-slate-400 line-clamp-1 max-w-[300px]">
                            {{ $category->description ?? 'No detailed description' }}
                        </span>
                    </td>
                    <td class="px-8 py-6 text-center">
                        <div class="inline-flex items-center px-4 py-1.5 bg-brand-50 text-brand-600 rounded-full text-[10px] font-black uppercase tracking-widest ring-1 ring-brand-100">
                            {{ $category->products_count ?? 0 }} PRODUCTS
                        </div>
                    </td>
                    <td class="px-8 py-6 text-right">
                        <div class="flex items-center justify-end space-x-3">
                            <a href="{{ route('tenant.categories.edit', $category) }}" 
                               class="p-2 text-slate-400 hover:text-brand-500 hover:bg-brand-50 rounded-lg transition-all duration-200"
                               title="Edit">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" stroke-width="2"></path></svg>
                            </a>
                            <form action="{{ route('tenant.categories.destroy', $category) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="p-2 text-slate-400 hover:text-rose-500 hover:bg-rose-50 rounded-lg transition-all duration-200"
                                        onclick="return confirm('Archive this category?')"
                                        title="Delete">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" stroke-width="2"></path></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    @if($categories->isEmpty())
    <div class="py-20 text-center bg-slate-50/20">
        <div class="w-20 h-20 bg-slate-100 rounded-[2rem] flex items-center justify-center mx-auto mb-6 text-slate-300">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l5 5a2 2 0 01.586 1.414V19a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" stroke-width="2"></path></svg>
        </div>
        <h4 class="text-lg font-black text-slate-800 mb-1">No Categories Found</h4>
        <p class="text-sm font-bold text-slate-400">Start organizing your catalog by creating your first category.</p>
    </div>
    @endif
</div>
@endsection
