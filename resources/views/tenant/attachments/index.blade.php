@extends('layouts.app')

@section('title', 'Attachment Registry')
@section('header', 'Attachment Registry')
@section('subheader', 'Manage handles, hinges, and hardware for the visualizer')

@section('content')
<div class="space-y-8 animate-fade-in">
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <div class="bg-brand-500/10 p-3 rounded-2xl">
                <svg class="w-6 h-6 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" stroke-width="2"></path><circle cx="12" cy="12" r="3" stroke-width="2"></circle></svg>
            </div>
            <div>
                <h3 class="text-lg font-black text-slate-800 tracking-tight">Hardware Catalog</h3>
                <p class="text-xs font-bold text-slate-400">Registry of all loadable components</p>
            </div>
        </div>
        <a href="{{ route('tenant.attachments.create') }}" class="bg-slate-900 text-white px-6 py-3 rounded-2xl font-black text-xs hover:bg-brand-600 hover:-translate-y-1 transition-all duration-300 shadow-xl shadow-slate-900/10">
            ADD NEW HARDWARE
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse($attachments as $attachment)
        <div class="glass group p-5 rounded-[2.5rem] border-white hover:border-brand-300 transition-all duration-500 hover:shadow-2xl hover:shadow-brand-500/10">
            <div class="aspect-square bg-slate-100 rounded-[2rem] overflow-hidden mb-6 relative">
                @if($attachment->image)
                    <img src="{{ asset($attachment->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                @else
                    <div class="w-full h-full flex items-center justify-center">
                        <svg class="w-12 h-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-width="2"></path></svg>
                    </div>
                @endif
                <div class="absolute top-4 left-4">
                    <span class="bg-white/90 backdrop-blur-md px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest text-slate-600 shadow-sm">
                        {{ $attachment->type }}
                    </span>
                </div>
            </div>

            <div class="space-y-4 px-2">
                <div>
                    <h4 class="text-sm font-black text-slate-800 truncate">{{ $attachment->name }}</h4>
                    <p class="text-[10px] font-bold text-slate-400 mt-1 uppercase tracking-tighter">ID: #ATTACH-{{ str_pad($attachment->id, 4, '0', STR_PAD_LEFT) }}</p>
                </div>

                <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                    <a href="{{ route('tenant.attachments.edit', $attachment) }}" class="text-[10px] font-black text-brand-600 uppercase tracking-widest hover:text-brand-800 transition-colors">
                        Configure
                    </a>
                    <form action="{{ route('tenant.attachments.destroy', $attachment) }}" method="POST" onsubmit="return confirm('Delete this hardware component?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-[10px] font-black text-rose-400 uppercase tracking-widest hover:text-rose-600 transition-colors">
                            Remove
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full py-20 text-center glass rounded-[3rem] border-dashed border-2 border-slate-200">
            <p class="text-slate-400 font-bold">No hardware components found in your registry.</p>
        </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $attachments->links() }}
    </div>
</div>
@endsection
