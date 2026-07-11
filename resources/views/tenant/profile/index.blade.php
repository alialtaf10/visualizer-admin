@extends('layouts.app')

@section('title', 'My Profile')
@section('header', 'Profile Settings')
@section('subheader', 'Manage your personal information and security')

@section('content')
<div class="max-w-4xl mx-auto space-y-8">
    {{-- Personal Info --}}
    <div class="glass p-8 rounded-[2.5rem] shadow-xl border-white animate-fade-in">
        <h3 class="text-xl font-black text-slate-800 tracking-tight mb-8">Personal Information</h3>
        <form action="{{ route('tenant.profile.update') }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Full Name</label>
                    <input type="text" name="name" value="{{ $user->name }}" required 
                           class="w-full bg-slate-100/50 border-transparent focus:border-brand-300 focus:bg-white rounded-2xl px-5 py-4 text-sm font-bold focus:ring-4 focus:ring-brand-500/10 transition-all duration-300">
                </div>
                <div class="space-y-2">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Email Address</label>
                    <input type="email" name="email" value="{{ $user->email }}" required 
                           class="w-full bg-slate-100/50 border-transparent focus:border-brand-300 focus:bg-white rounded-2xl px-5 py-4 text-sm font-bold focus:ring-4 focus:ring-brand-500/10 transition-all duration-300">
                </div>
            </div>
            <div class="flex justify-end pt-4">
                <button type="submit" class="bg-brand-500 text-white px-8 py-4 rounded-2xl font-black text-sm shadow-xl shadow-brand-500/20 hover:bg-brand-600 transition-all duration-300">
                    UPDATE PROFILE
                </button>
            </div>
        </form>
    </div>

    {{-- Security / Password --}}
    <div class="glass p-8 rounded-[2.5rem] shadow-xl border-white animate-fade-in" style="animation-delay: 0.1s">
        <h3 class="text-xl font-black text-slate-800 tracking-tight mb-8">Change Password</h3>
        <form action="{{ route('tenant.profile.password') }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="space-y-2">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Current Password</label>
                    <input type="password" name="current_password" required 
                           class="w-full bg-slate-100/50 border-transparent focus:border-brand-300 focus:bg-white rounded-2xl px-5 py-4 text-sm font-bold focus:ring-4 focus:ring-brand-500/10 transition-all duration-300">
                </div>
                <div class="space-y-2">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">New Password</label>
                    <input type="password" name="password" required 
                           class="w-full bg-slate-100/50 border-transparent focus:border-brand-300 focus:bg-white rounded-2xl px-5 py-4 text-sm font-bold focus:ring-4 focus:ring-brand-500/10 transition-all duration-300">
                </div>
                <div class="space-y-2">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Confirm Password</label>
                    <input type="password" name="password_confirmation" required 
                           class="w-full bg-slate-100/50 border-transparent focus:border-brand-300 focus:bg-white rounded-2xl px-5 py-4 text-sm font-bold focus:ring-4 focus:ring-brand-500/10 transition-all duration-300">
                </div>
            </div>
            <div class="flex justify-end pt-4">
                <button type="submit" class="bg-slate-900 text-white px-8 py-4 rounded-2xl font-black text-sm hover:bg-black transition-all duration-300 shadow-xl shadow-slate-900/20">
                    UPDATE PASSWORD
                </button>
            </div>
        </form>
    </div>

    {{-- Session Management Link --}}
    <div class="bg-gradient-to-r from-brand-600 to-accent-500 p-8 rounded-[2.5rem] shadow-xl text-white flex flex-col md:flex-row items-center justify-between animate-fade-in" style="animation-delay: 0.2s">
        <div class="mb-6 md:mb-0">
            <h4 class="text-xl font-black mb-1">Browser Sessions</h4>
            <p class="text-white/70 text-sm font-bold">Manage and log out of your active sessions on other browsers and devices.</p>
        </div>
        <a href="{{ route('tenant.profile.sessions') }}" class="bg-white text-brand-600 px-8 py-4 rounded-2xl font-black text-sm hover:bg-brand-50 transition-all duration-300 whitespace-nowrap">
            VIEW ACTIVE SESSIONS
        </a>
    </div>
</div>
@endsection
