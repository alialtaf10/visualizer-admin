@extends('layouts.app')

@section('title', 'Invite Member')
@section('header', 'Add Team Member')
@section('subheader', 'Invite a new member to join your organization')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="glass p-8 rounded-[2.5rem] shadow-xl border-white animate-fade-in">
        <form action="{{ route('tenant.users.store') }}" method="POST" class="space-y-8">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Full Name</label>
                    <input type="text" name="name" required 
                           class="w-full bg-slate-100/50 border-transparent focus:border-brand-300 focus:bg-white rounded-2xl px-6 py-4 text-sm font-bold focus:ring-4 focus:ring-brand-500/10 transition-all duration-300"
                           placeholder="e.g. Jane Smith">
                </div>
                <div class="space-y-2">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Email Address</label>
                    <input type="email" name="email" required 
                           class="w-full bg-slate-100/50 border-transparent focus:border-brand-300 focus:bg-white rounded-2xl px-6 py-4 text-sm font-bold focus:ring-4 focus:ring-brand-500/10 transition-all duration-300"
                           placeholder="jane@example.com">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Assign Role</label>
                    <select name="role_id" required 
                            class="w-full bg-slate-100/50 border-transparent focus:border-brand-300 focus:bg-white rounded-2xl px-6 py-4 text-sm font-bold focus:ring-4 focus:ring-brand-500/10 transition-all duration-300 appearance-none">
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}">{{ ucfirst(str_replace('_', ' ', $role->name)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="space-y-2">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Temporary Password</label>
                    <input type="password" name="password" required 
                           class="w-full bg-slate-100/50 border-transparent focus:border-brand-300 focus:bg-white rounded-2xl px-6 py-4 text-sm font-bold focus:ring-4 focus:ring-brand-500/10 transition-all duration-300"
                           placeholder="Minimum 8 characters">
                </div>
            </div>

            <div class="pt-8 border-t border-slate-100 flex items-center justify-between">
                <a href="{{ route('tenant.users.index') }}" class="text-sm font-bold text-slate-400 hover:text-slate-600 transition-colors px-4">
                    Cancel
                </a>
                <button type="submit" class="bg-gradient-to-r from-brand-600 to-brand-500 text-white px-10 py-4 rounded-2xl font-black text-sm shadow-xl shadow-brand-500/25 hover:shadow-brand-500/40 hover:-translate-y-1 transition-all duration-300 ring-2 ring-white/20">
                    SEND INVITATION
                </button>
            </div>
        </form>
    </div>

    <div class="mt-8 p-6 bg-brand-50/50 rounded-[2rem] border border-brand-100 flex items-start space-x-4 animate-fade-in" style="animation-delay: 0.1s">
        <div class="p-2 bg-white rounded-lg shadow-sm text-brand-500">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke-width="2.5"></path></svg>
        </div>
        <p class="text-[11px] font-bold text-brand-700/70 leading-relaxed">The user will receive an email invitation to activate their account. They will be required to change their temporary password upon first login.</p>
    </div>
</div>
@endsection
