@extends('layouts.app')

@section('title', 'Operations Dashboard')
@section('header', 'Welcome back, ' . auth()->user()->name)
@section('subheader', 'Here is what is happening across your workspace today')

@section('content')
<div class="space-y-8 animate-fade-in">
    {{-- Key Metrics Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="glass p-6 rounded-[2rem] shadow-lg border-white relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-24 h-24 bg-brand-500/5 rounded-full blur-2xl"></div>
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 bg-brand-50 rounded-xl flex items-center justify-center text-brand-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" stroke-width="2.5"></path></svg>
                </div>
                <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Active Users</span>
            </div>
            <h4 class="text-3xl font-black text-slate-800">{{ $stats['users'] }}</h4>
            <p class="text-[10px] font-bold text-slate-400 mt-1 uppercase tracking-tighter">LIMIT: {{ $tenant->plan->features['max_users'] ?? '∞' }} MEMBERS</p>
        </div>

        <div class="glass p-6 rounded-[2rem] shadow-lg border-white relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-24 h-24 bg-accent-500/5 rounded-full blur-2xl"></div>
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 bg-accent-50 rounded-xl flex items-center justify-center text-accent-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" stroke-width="2.5"></path></svg>
                </div>
                <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Product Catalog</span>
            </div>
            <h4 class="text-3xl font-black text-slate-800">{{ $stats['products'] }}</h4>
            <p class="text-[10px] font-bold text-slate-400 mt-1 uppercase tracking-tighter">TOTAL SKUS INVENTORY</p>
        </div>

        <div class="glass p-6 rounded-[2rem] shadow-lg border-white relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-24 h-24 bg-brand-600/5 rounded-full blur-2xl"></div>
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 bg-brand-50 rounded-xl flex items-center justify-center text-brand-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" stroke-width="2.5"></path></svg>
                </div>
                <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Active Drafts</span>
            </div>
            <h4 class="text-3xl font-black text-slate-800">{{ $stats['drafts'] }}</h4>
            <p class="text-[10px] font-bold text-slate-400 mt-1 uppercase tracking-tighter">DESIGN PIPELINE</p>
        </div>

        <div class="glass p-6 rounded-[2rem] shadow-lg border-white relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-24 h-24 bg-emerald-500/5 rounded-full blur-2xl"></div>
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" stroke-width="2.5"></path></svg>
                </div>
                <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Ordered</span>
            </div>
            <h4 class="text-3xl font-black text-slate-800">{{ $stats['ordered_drafts'] }}</h4>
            <p class="text-[10px] font-bold text-slate-400 mt-1 uppercase tracking-tighter">CONVERTED PROJECTS</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Subscription & Modules --}}
        <div class="lg:col-span-1 space-y-8">
            <div class="glass p-8 rounded-[2.5rem] shadow-xl border-white relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-brand-600 to-accent-500"></div>
                <h3 class="text-lg font-black text-slate-800 mb-6 flex items-center">
                    <svg class="w-5 h-5 mr-3 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M13 10V3L4 14h7v7l9-11h-7z" stroke-width="2.5"></path></svg>
                    Plan & Extensions
                </h3>
                
                <div class="space-y-4">
                    <div class="p-4 bg-slate-50/50 rounded-2xl border border-slate-100">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Active Plan</p>
                        <p class="text-sm font-black text-slate-800">{{ $tenant->plan->name }}</p>
                    </div>
                    
                    <div class="p-4 bg-slate-50/50 rounded-2xl border border-slate-100">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Licensed Modules</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach($tenant->modules as $module)
                                <span class="px-3 py-1 bg-white text-brand-600 rounded-lg text-[9px] font-black uppercase tracking-widest shadow-sm ring-1 ring-brand-100">{{ $module->name }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="mt-8 pt-6 border-t border-slate-50 flex items-center justify-between">
                    <a href="{{ route('tenant.subscription.index') }}" class="text-xs font-black text-brand-600 hover:text-brand-700 transition-colors uppercase tracking-widest">Billing Details →</a>
                    <a href="{{ route('tenant.modules.manage') }}" class="text-xs font-black text-slate-400 hover:text-slate-600 transition-colors uppercase tracking-widest">Manage →</a>
                </div>
            </div>

            <div class="bg-gradient-to-tr from-brand-600 to-accent-600 p-8 rounded-[2.5rem] shadow-xl text-white">
                <h4 class="text-sm font-black uppercase tracking-widest mb-3">Enterprise Pro</h4>
                <p class="text-white/80 text-xs font-bold leading-relaxed mb-6">Unlock advanced CAD integration and white-labeling features today.</p>
                <a href="#" class="inline-block bg-white text-brand-600 px-6 py-3 rounded-xl font-black text-[10px] hover:bg-brand-50 transition-colors">UPGRADE NOW</a>
            </div>
        </div>

        {{-- Recent Activity --}}
        <div class="lg:col-span-2 glass p-8 rounded-[2.5rem] shadow-xl border-white">
            <h3 class="text-lg font-black text-slate-800 mb-8 flex items-center">
                <svg class="w-5 h-5 mr-3 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" stroke-width="2.5"></path></svg>
                Recent Pipeline Activity
            </h3>

            <div class="space-y-6">
                @forelse($tenant->drafts()->latest()->limit(5)->get() as $draft)
                    <div class="flex items-center justify-between p-5 bg-slate-50/50 rounded-3xl border border-slate-100 hover:border-brand-200 transition-all group">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-white rounded-2xl shadow-sm flex items-center justify-center text-slate-400 group-hover:text-brand-500 transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-width="2"></path></svg>
                            </div>
                            <div>
                                <p class="text-sm font-black text-slate-800">{{ $draft->customer_name }}</p>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Designed by {{ $draft->user->name }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-xs font-black text-slate-700 tracking-tighter">{{ $draft->created_at->diffForHumans() }}</p>
                            @if($draft->is_ordered)
                                <span class="text-[9px] font-black text-emerald-500 uppercase tracking-widest">Ordered</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12 bg-slate-50/30 rounded-[2rem] border border-dashed border-slate-200">
                        <p class="text-sm font-bold text-slate-400">No recent activity found.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-8 text-center">
                <a href="{{ route('tenant.drafts.index') }}" class="text-xs font-black text-slate-400 hover:text-brand-500 transition-colors uppercase tracking-widest">View All Drafts →</a>
            </div>
        </div>
    </div>
</div>
@endsection