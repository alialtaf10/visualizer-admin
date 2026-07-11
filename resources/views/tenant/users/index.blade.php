@extends('layouts.app')

@section('title', 'Team Management')
@section('header', 'Team Members')
@section('subheader', 'Manage permissions and roles for your organization')

@section('content')
<div class="space-y-8">
    {{-- Filtering & Actions --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="flex items-center space-x-3 w-full md:w-auto">
            <div class="flex items-center space-x-4 bg-white/50 p-1.5 rounded-[1.5rem] glass-card w-full md:w-80 shadow-lg shadow-slate-200/50">
                <div class="flex-1 px-5 py-3 flex items-center space-x-3">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" stroke-width="2.5"></path></svg>
                    <input type="text" placeholder="Search by name or email..." class="bg-transparent border-none focus:ring-0 text-sm font-bold text-slate-600 w-full placeholder:text-slate-300">
                </div>
            </div>
            <div class="hidden lg:block">
                <select class="bg-white/50 border-white rounded-[1.5rem] px-6 py-4 text-[11px] font-black uppercase tracking-widest text-slate-500 focus:ring-brand-500/10 transition-all outline-none glass-card shadow-lg shadow-slate-200/50 appearance-none min-w-[160px]">
                    <option>All Roles</option>
                    <option>Admins</option>
                    <option>Sales</option>
                    <option>Designers</option>
                </select>
            </div>
        </div>

        <a href="{{ route('tenant.users.create') }}" class="group bg-gradient-to-r from-brand-600 to-brand-500 text-white px-8 py-4 rounded-2xl font-black text-sm shadow-xl shadow-brand-500/25 hover:shadow-brand-500/40 hover:-translate-y-1 transition-all duration-300 flex items-center justify-center ring-2 ring-white/20">
            <svg class="w-5 h-5 mr-2 group-hover:rotate-12 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
            </svg>
            INVITE MEMBER
        </a>
    </div>

    {{-- Users Grid/Table --}}
    <div class="glass-card rounded-[2.5rem] overflow-hidden shadow-2xl animate-fade-in">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-100/50 bg-white/30">
                        <th class="px-8 py-6">Member Profile</th>
                        <th class="px-8 py-6">Role & Permissions</th>
                        <th class="px-8 py-6">Account Status</th>
                        <th class="px-8 py-6">Last Activity</th>
                        <th class="px-8 py-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50/50">
                    @foreach($users as $user)
                    <tr class="group hover:bg-white/50 transition-all duration-300">
                        <td class="px-8 py-6">
                            <div class="flex items-center space-x-4">
                                <div class="relative">
                                    <div class="w-12 h-12 bg-gradient-to-tr from-brand-100 to-accent-100 rounded-2xl flex items-center justify-center text-brand-600 font-black group-hover:scale-105 transition-transform duration-300">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                    @if($user->last_activity > now()->subMinutes(5))
                                        <div class="absolute -bottom-1 -right-1 w-3.5 h-3.5 bg-emerald-500 border-2 border-white rounded-full"></div>
                                    @endif
                                </div>
                                <div>
                                    <h4 class="text-sm font-black text-slate-800 tracking-tight">{{ $user->name }}</h4>
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $user->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            <span class="inline-flex items-center px-4 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest {{ $user->role->name === 'tenant_admin' ? 'bg-brand-50 text-brand-600' : 'bg-slate-100 text-slate-600' }}">
                                <svg class="w-3 h-3 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" stroke-width="2.5"></path></svg>
                                {{ str_replace('_', ' ', $user->role->name) }}
                            </span>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex items-center space-x-2">
                                <div class="w-2 h-2 rounded-full {{ $user->status === 'active' ? 'bg-emerald-500 animate-pulse' : 'bg-slate-300' }}"></div>
                                <span class="text-[10px] font-black uppercase tracking-widest {{ $user->status === 'active' ? 'text-emerald-600' : 'text-slate-400' }}">
                                    {{ $user->status ?? 'active' }}
                                </span>
                            </div>
                        </td>
                        <td class="px-8 py-6 text-[11px] font-bold text-slate-500">
                            {{ $user->created_at->format('M d, Y') }}
                        </td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex items-center justify-end space-x-2">
                                <a href="{{ route('tenant.users.edit', $user) }}" class="p-2.5 text-slate-400 hover:text-brand-500 hover:bg-brand-50 rounded-xl transition-all" title="Edit Permissions">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" stroke-width="2"></path></svg>
                                </a>
                                @if($user->id !== auth()->id())
                                <form action="{{ route('tenant.users.destroy', $user) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2.5 text-slate-400 hover:text-rose-500 hover:bg-rose-50 rounded-xl transition-all" onclick="return confirm('Remove this member from team?')" title="Remove">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" stroke-width="2"></path></svg>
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
        
        @if($users->hasPages())
        <div class="px-8 py-6 bg-slate-50/50 border-t border-slate-100 flex items-center justify-between">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total {{ $users->total() }} Members</p>
            {{ $users->links() }}
        </div>
        @endif
    </div>
</div>
@endsection