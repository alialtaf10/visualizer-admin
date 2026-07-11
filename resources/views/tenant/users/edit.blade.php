@extends('layouts.app')

@section('title', 'Edit Member')
@section('header', 'Edit Member: ' . $user->name)
@section('subheader', 'Configure role and access control')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="glass p-8 rounded-[2.5rem] shadow-xl border-white animate-fade-in">
        <form action="{{ route('tenant.users.update', $user) }}" method="POST" class="space-y-8">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Full Name</label>
                    <input type="text" name="name" value="{{ $user->name }}" required 
                           class="w-full bg-slate-100/50 border-transparent focus:border-brand-300 focus:bg-white rounded-2xl px-6 py-4 text-sm font-bold focus:ring-4 focus:ring-brand-500/10 transition-all duration-300">
                </div>
                <div class="space-y-2">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Email Address</label>
                    <input type="email" name="email" value="{{ $user->email }}" required 
                           class="w-full bg-slate-100/50 border-transparent focus:border-brand-300 focus:bg-white rounded-2xl px-6 py-4 text-sm font-bold focus:ring-4 focus:ring-brand-500/10 transition-all duration-300">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">System Role</label>
                    <select name="role_id" required 
                            class="w-full bg-slate-100/50 border-transparent focus:border-brand-300 focus:bg-white rounded-2xl px-6 py-4 text-sm font-bold focus:ring-4 focus:ring-brand-500/10 transition-all duration-300 appearance-none">
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}" {{ $user->role_id == $role->id ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $role->name)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="space-y-2">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Account Status</label>
                    <div class="flex items-center space-x-4">
                        <label class="flex-1 cursor-pointer group">
                            <input type="radio" name="status" value="active" {{ $user->status === 'active' ? 'checked' : '' }} class="hidden peer">
                            <div class="bg-slate-100/50 peer-checked:bg-emerald-500 peer-checked:text-white p-4 rounded-2xl text-center font-bold text-xs transition-all duration-300">
                                Active
                            </div>
                        </label>
                        <label class="flex-1 cursor-pointer group">
                            <input type="radio" name="status" value="inactive" {{ $user->status === 'inactive' ? 'checked' : '' }} class="hidden peer">
                            <div class="bg-slate-100/50 peer-checked:bg-rose-500 peer-checked:text-white p-4 rounded-2xl text-center font-bold text-xs transition-all duration-300">
                                Inactive
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <div class="pt-8 border-t border-slate-100 flex items-center justify-between">
                <a href="{{ route('tenant.users.index') }}" class="text-sm font-bold text-slate-400 hover:text-slate-600 transition-colors px-4">
                    Discard Changes
                </a>
                <button type="submit" class="bg-gradient-to-r from-brand-600 to-brand-500 text-white px-10 py-4 rounded-2xl font-black text-sm shadow-xl shadow-brand-500/25 hover:shadow-brand-500/40 hover:-translate-y-1 transition-all duration-300 ring-2 ring-white/20">
                    UPDATE MEMBER
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
