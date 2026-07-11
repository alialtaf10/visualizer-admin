@extends('layouts.app')

@section('title', 'Global Tenants')
@section('header', 'Tenant Registry')
@section('subheader', 'Manage organization access and subscription status')

@section('content')
<div x-data="{ 
    search: '', 
    typeFilter: '', 
    statusFilter: '',
    shouldShow(name, type, status) {
        const matchesSearch = name.toLowerCase().includes(this.search.toLowerCase());
        const matchesType = this.typeFilter === '' || type.includes(this.typeFilter);
        const matchesStatus = this.statusFilter === '' || status.toLowerCase().trim() === this.statusFilter.toLowerCase();
        return matchesSearch && matchesType && matchesStatus;
    }
}" class="space-y-8">
    {{-- Advanced Filtering --}}
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div class="flex flex-wrap items-center gap-4">
            <div class="flex items-center space-x-4 bg-white/50 p-1.5 rounded-[1.5rem] glass-card w-full md:w-80 shadow-lg shadow-slate-200/50">
                <div class="flex-1 px-5 py-3 flex items-center space-x-3">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" stroke-width="2.5"></path></svg>
                    <input type="text" x-model="search" placeholder="Search by name or ID..." class="bg-transparent border-none focus:ring-0 text-sm font-bold text-slate-600 w-full placeholder:text-slate-300">
                </div>
            </div>
            <select x-model="typeFilter" class="bg-white/50 border-white rounded-[1.5rem] px-6 py-4 text-[11px] font-black uppercase tracking-widest text-slate-500 focus:ring-brand-500/10 transition-all outline-none glass-card shadow-lg shadow-slate-200/50 appearance-none min-w-[160px]">
                <option value="">All Types</option>
                <option value="Manufacturer">Manufacturer</option>
                <option value="Fabricator">Fabricator</option>
                <option value="Installer">Installer</option>
                <option value="Retailer">Retailer</option>
                <option value="Demo">Demo</option>
            </select>
            <select x-model="statusFilter" class="bg-white/50 border-white rounded-[1.5rem] px-6 py-4 text-[11px] font-black uppercase tracking-widest text-slate-500 focus:ring-brand-500/10 transition-all outline-none glass-card shadow-lg shadow-slate-200/50 appearance-none min-w-[160px]">
                <option value="">All Status</option>
                <option value="active">Active</option>
                <option value="suspended">Suspended</option>
            </select>
        </div>

        <a href="{{ route('admin.tenants.create') }}" class="group bg-gradient-to-r from-brand-600 to-brand-500 text-white px-8 py-4 rounded-2xl font-black text-sm shadow-xl shadow-brand-500/25 hover:shadow-brand-500/40 hover:-translate-y-1 transition-all duration-300 flex items-center justify-center ring-2 ring-white/20">
            <svg class="w-5 h-5 mr-2 group-hover:rotate-90 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            ADD TENANT
        </a>
    </div>

    {{-- Registry Table --}}
    <div class="glass-card rounded-[2.5rem] overflow-hidden shadow-2xl animate-fade-in">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-100/50 bg-white/30">
                        <th class="px-8 py-6">Organization</th>
                        <th class="px-8 py-6">Tier & Revenue</th>
                        <th class="px-8 py-6">Utilization</th>
                        <th class="px-8 py-6 text-center">Status</th>
                        <th class="px-8 py-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50/50">
                    @foreach($tenants as $tenant)
                    <tr x-show="shouldShow('{{ $tenant->name }}', '{{ $tenant->type }}', '{{ $tenant->status }}')" 
                        class="group hover:bg-white/50 transition-all duration-300">
                        <td class="px-8 py-6">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-slate-100 rounded-2xl flex items-center justify-center text-slate-400 font-black group-hover:bg-brand-50 group-hover:text-brand-600 transition-all duration-300 shadow-sm ring-1 ring-slate-200/50">
                                    {{ substr($tenant->name, 0, 1) }}
                                </div>
                                <div>
                                    <h4 class="text-sm font-black text-slate-800 tracking-tight">{{ $tenant->name }}</h4>
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-0.5">{{ $tenant->type }} • ID: {{ str_pad($tenant->id, 4, '0', STR_PAD_LEFT) }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            <span class="inline-flex items-center px-4 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest bg-brand-50 text-brand-600 mb-1">
                                {{ $tenant->plan->name }}
                            </span>
                            <p class="text-[11px] font-bold text-slate-400">£{{ number_format($tenant->plan->monthly_price, 2) }} / mo</p>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex items-center space-x-2 mb-1">
                                <svg class="w-3.5 h-3.5 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" stroke-width="2.5"></path></svg>
                                <span class="text-xs font-black text-slate-700">{{ $tenant->users_count ?? $tenant->users()->count() }}</span>
                            </div>
                            <p class="text-[9px] font-black text-slate-300 uppercase tracking-tighter">Seats Provisioned</p>
                        </td>
                        <td class="px-8 py-6 text-center">
                            <span class="px-4 py-1.5 text-[9px] font-black uppercase tracking-widest rounded-xl {{ $tenant->status === 'active' ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }}">
                                {{ $tenant->status }}
                            </span>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex items-center justify-end space-x-2">
                                <a href="{{ route('admin.tenants.show', $tenant) }}" class="p-2.5 text-slate-400 hover:text-brand-500 hover:bg-brand-50 rounded-xl transition-all" title="View Dossier">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" stroke-width="2"></path><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" stroke-width="2"></path></svg>
                                </a>
                                <a href="{{ route('admin.tenants.edit', $tenant) }}" class="p-2.5 text-slate-400 hover:text-brand-500 hover:bg-brand-50 rounded-xl transition-all" title="Edit Access">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" stroke-width="2"></path></svg>
                                </a>
                                <div class="w-px h-4 bg-slate-100 mx-1"></div>
                                @if($tenant->status === 'active')
                                    <form method="POST" action="{{ route('admin.tenants.suspend', $tenant) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="p-2.5 text-slate-400 hover:text-amber-500 hover:bg-amber-50 rounded-xl transition-all" title="Suspend Access">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z" stroke-width="2"></path></svg>
                                        </button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.tenants.activate', $tenant) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="p-2.5 text-slate-400 hover:text-emerald-500 hover:bg-emerald-50 rounded-xl transition-all" title="Activate Access">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" stroke-width="2"></path></svg>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        @if($tenants->hasPages())
        <div class="px-8 py-6 bg-slate-50/50 border-t border-slate-100 flex items-center justify-between">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Showing {{ $tenants->firstItem() }} to {{ $tenants->lastItem() }} of {{ $tenants->total() }} Entities</p>
            {{ $tenants->links() }}
        </div>
        @endif
    </div>
</div>
@endsection