@extends('layouts.app')

@section('title', 'Active Sessions')
@section('header', 'Browser Sessions')
@section('subheader', 'Security monitoring for your account')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="glass overflow-hidden rounded-[2.5rem] shadow-xl border-white animate-fade-in">
        <div class="p-8 border-b border-slate-100 bg-slate-50/30">
            <h3 class="text-lg font-black text-slate-800">Your Active Devices</h3>
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mt-1">IF NECESSARY, YOU MAY LOG OUT OF ALL YOUR OTHER BROWSER SESSIONS ACROSS ALL OF YOUR DEVICES.</p>
        </div>

        <div class="p-8 space-y-6">
            @forelse($sessions as $session)
            <div class="flex items-center justify-between p-6 bg-slate-100/50 rounded-3xl border border-slate-100 group transition-all duration-300 hover:border-brand-200">
                <div class="flex items-center space-x-5">
                    <div class="w-12 h-12 bg-white rounded-2xl shadow-sm flex items-center justify-center text-slate-400 group-hover:text-brand-500 transition-colors">
                        @if($session->user_agent)
                            @if(str_contains(strtolower($session->user_agent), 'mobile'))
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" stroke-width="2"></path></svg>
                            @else
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" stroke-width="2"></path></svg>
                            @endif
                        @endif
                    </div>
                    <div>
                        <p class="text-sm font-black text-slate-700">{{ $session->ip_address }}</p>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                            {{ $session->id === request()->session()->getId() ? 'This device' : 'Last active ' . \Carbon\Carbon::createFromTimestamp($session->last_activity)->diffForHumans() }}
                        </p>
                    </div>
                </div>
                
                @if($session->id !== request()->session()->getId())
                <form action="{{ route('tenant.profile.sessions.destroy', $session->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-rose-500 hover:text-rose-600 font-black text-[10px] uppercase tracking-widest px-4 py-2 hover:bg-rose-50 rounded-xl transition-all">
                        LOG OUT
                    </button>
                </form>
                @else
                <span class="bg-emerald-50 text-emerald-600 px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest">
                    ACTIVE
                </span>
                @endif
            </div>
            @empty
            <div class="text-center py-12">
                <p class="text-sm font-bold text-slate-400">No session data available.</p>
            </div>
            @endforelse
        </div>

        <div class="p-8 border-t border-slate-50 bg-slate-50/20 text-center">
            <p class="text-xs font-bold text-slate-400 mb-6">IF YOU FEEL YOUR ACCOUNT HAS BEEN COMPROMISED, YOU SHOULD LOG OUT ALL SESSIONS AND CHANGE YOUR PASSWORD IMMEDIATELY.</p>
            <button class="bg-rose-500 text-white px-10 py-4 rounded-2xl font-black text-sm shadow-xl shadow-rose-500/20 hover:bg-rose-600 transition-all duration-300">
                LOG OUT ALL OTHER SESSIONS
            </button>
        </div>
    </div>
</div>
@endsection
