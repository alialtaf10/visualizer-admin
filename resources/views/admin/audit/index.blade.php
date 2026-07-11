@extends('layouts.app')

@section('title', 'Audit & Security')
@section('header', 'Platform Registry')
@section('subheader', 'Traceability and security audit trail for all system activities')

@section('content')
<div class="space-y-8 animate-fade-in">
    {{-- Advanced Filtering Engine --}}
    <div class="glass p-8 rounded-[2.5rem] shadow-xl border-white bg-white/30">
        <form method="GET" action="{{ route('admin.audit.logs') }}" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4">
                <div class="space-y-1.5">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Event Type</label>
                    <select name="event_type" class="w-full bg-white/50 border-white rounded-xl px-4 py-2.5 text-xs font-bold text-slate-600 focus:ring-4 focus:ring-brand-500/10 transition-all outline-none">
                        <option value="">All Events</option>
                        @foreach($eventTypes as $type)
                            <option value="{{ $type }}" {{ request('event_type') == $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="space-y-1.5">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Action</label>
                    <select name="action" class="w-full bg-white/50 border-white rounded-xl px-4 py-2.5 text-xs font-bold text-slate-600 focus:ring-4 focus:ring-brand-500/10 transition-all outline-none">
                        <option value="">All Actions</option>
                        @foreach($actions as $action)
                            <option value="{{ $action }}" {{ request('action') == $action ? 'selected' : '' }}>{{ ucfirst($action) }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Responsible</label>
                    <select name="user_id" class="w-full bg-white/50 border-white rounded-xl px-4 py-2.5 text-xs font-bold text-slate-600 focus:ring-4 focus:ring-brand-500/10 transition-all outline-none">
                        <option value="">All Users</option>
                        @foreach($users as $user)
                            <option value="{{ $user->user_id }}" {{ request('user_id') == $user->user_id ? 'selected' : '' }}>{{ $user->user_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Start Date</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full bg-white/50 border-white rounded-xl px-4 py-2.5 text-xs font-bold text-slate-600 focus:ring-4 focus:ring-brand-500/10 outline-none">
                </div>

                <div class="space-y-1.5">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">End Date</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full bg-white/50 border-white rounded-xl px-4 py-2.5 text-xs font-bold text-slate-600 focus:ring-4 focus:ring-brand-500/10 outline-none">
                </div>

                <div class="space-y-1.5">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Keyword</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search logic..." class="w-full bg-white/50 border-white rounded-xl px-4 py-2.5 text-xs font-bold text-slate-600 focus:ring-4 focus:ring-brand-500/10 outline-none">
                </div>
            </div>

            <div class="flex items-center justify-between pt-4 border-t border-slate-100/50">
                <div class="flex items-center space-x-2">
                    <a href="{{ route('admin.audit.export', request()->all()) }}" class="flex items-center px-6 py-3 bg-emerald-500 text-white rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-emerald-600 transition-all shadow-lg shadow-emerald-500/20">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" stroke-width="2.5"></path></svg>
                        EXPORT AUDIT
                    </a>
                    <a href="{{ route('admin.audit.logs') }}" class="px-6 py-3 bg-slate-100 text-slate-400 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-slate-200 transition-all">
                        RESET
                    </a>
                </div>
                <button type="submit" class="px-10 py-3 bg-brand-600 text-white rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-brand-700 transition-all shadow-lg shadow-brand-600/20 ring-2 ring-white/20">
                    APPLY ENGINE FILTERS
                </button>
            </div>
        </form>
    </div>

    {{-- Log Table --}}
    <div class="glass-card rounded-[2.5rem] shadow-2xl overflow-hidden">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-100/50 bg-white/30">
                        <th class="px-8 py-6">Timestamp</th>
                        <th class="px-8 py-6">Identity</th>
                        <th class="px-8 py-6">Operation</th>
                        <th class="px-8 py-6">Context</th>
                        <th class="px-8 py-6 text-right">Access</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50/50">
                    @forelse($logs as $log)
                    <tr class="group hover:bg-white/50 transition-all duration-300">
                        <td class="px-8 py-6">
                            <p class="text-xs font-black text-slate-800">{{ $log->created_at->format('H:i:s') }}</p>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-tighter">{{ $log->created_at->format('M d, Y') }}</p>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-slate-100 rounded-lg flex items-center justify-center text-[10px] font-black text-slate-400 group-hover:bg-brand-50 group-hover:text-brand-600 transition-colors">
                                    {{ substr($log->user_name ?? 'S', 0, 1) }}
                                </div>
                                <div>
                                    <p class="text-sm font-black text-slate-800 tracking-tight">{{ $log->user_name ?? 'System' }}</p>
                                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">{{ $log->user_role ?? 'KERNEL' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            <span class="inline-flex items-center px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-widest
                                @if($log->action === 'create') bg-emerald-50 text-emerald-600
                                @elseif($log->action === 'update') bg-brand-50 text-brand-600
                                @elseif($log->action === 'delete') bg-rose-50 text-rose-600
                                @elseif($log->action === 'login') bg-indigo-50 text-indigo-600
                                @else bg-slate-100 text-slate-500
                                @endif">
                                {{ $log->action }}
                            </span>
                        </td>
                        <td class="px-8 py-6">
                            <p class="text-xs font-bold text-slate-600 max-w-xs leading-relaxed">{{ Str::limit($log->description, 60) }}</p>
                            <p class="text-[9px] font-black text-slate-300 uppercase tracking-widest mt-1">{{ ucfirst($log->event_type) }}</p>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex flex-col items-end">
                                <span class="text-[10px] font-mono text-slate-400 mb-2">{{ $log->ip_address ?? '0.0.0.0' }}</span>
                                <a href="{{ route('admin.audit.show', $log) }}" class="text-[10px] font-black text-brand-500 hover:text-brand-600 uppercase tracking-widest">Details →</a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-8 py-20 text-center">
                            <p class="text-sm font-black text-slate-400 uppercase tracking-widest">No matching audit logs found</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($logs->hasPages())
        <div class="px-8 py-6 bg-slate-50/50 border-t border-slate-100">
            {{ $logs->withQueryString()->links() }}
        </div>
        @endif
    </div>

    @if(auth()->user()->isSuperAdmin())
    <div class="glass p-8 rounded-[2.5rem] border-white bg-amber-50/50 flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="flex items-center space-x-4">
            <div class="w-12 h-12 bg-amber-500 text-white rounded-2xl flex items-center justify-center shadow-lg shadow-amber-500/20">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" stroke-width="2.5"></path></svg>
            </div>
            <div>
                <h4 class="text-sm font-black text-slate-800 uppercase tracking-tight">Database Hygiene</h4>
                <p class="text-xs font-bold text-slate-500">Purge logs older than 90 days to maintain performance.</p>
            </div>
        </div>
        <form method="POST" action="{{ route('admin.audit.cleanup') }}" onsubmit="return confirm('Initiate destructive cleanup of old logs?')">
            @csrf
            @method('DELETE')
            <input type="hidden" name="days" value="90">
            <button type="submit" class="bg-amber-600 text-white px-8 py-3 rounded-xl font-black text-[10px] uppercase tracking-widest hover:bg-amber-700 transition-all shadow-lg shadow-amber-600/20">
                RUN CLEANUP ENGINE
            </button>
        </form>
    </div>
    @endif
</div>
@endsection