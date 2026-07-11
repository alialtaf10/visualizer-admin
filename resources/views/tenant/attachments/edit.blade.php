@extends('layouts.app')

@section('title', 'Edit Hardware')
@section('header', 'Edit Hardware: ' . $attachment->name)
@section('subheader', 'Update component specifications and visualizer logic')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="glass p-10 rounded-[3rem] shadow-2xl border-white animate-fade-in">
        <form action="{{ route('tenant.attachments.update', $attachment) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-6">
                    <div class="space-y-2">
                        <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Component Name</label>
                        <input type="text" name="name" value="{{ $attachment->name }}" required
                               class="w-full bg-slate-100/50 border-transparent focus:border-brand-300 focus:bg-white rounded-2xl px-6 py-4 text-sm font-bold focus:ring-4 focus:ring-brand-500/10 transition-all duration-300">
                    </div>

                    <div class="space-y-2">
                        <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Hardware Type</label>
                        <select name="type" required 
                                class="w-full bg-slate-100/50 border-transparent focus:border-brand-300 focus:bg-white rounded-2xl px-6 py-4 text-sm font-bold focus:ring-4 focus:ring-brand-500/10 transition-all duration-300 appearance-none">
                            <option value="Handle" {{ $attachment->type == 'Handle' ? 'selected' : '' }}>Handle</option>
                            <option value="Hinge" {{ $attachment->type == 'Hinge' ? 'selected' : '' }}>Hinge</option>
                            <option value="Lock" {{ $attachment->type == 'Lock' ? 'selected' : '' }}>Lock</option>
                            <option value="Letterbox" {{ $attachment->type == 'Letterbox' ? 'selected' : '' }}>Letterbox</option>
                            <option value="Accessory" {{ $attachment->type == 'Accessory' ? 'selected' : '' }}>Other Accessory</option>
                        </select>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest ml-1">Identifier Image</label>
                    <div class="relative group aspect-square">
                        <div class="w-full h-full border-2 border-dashed border-slate-200 group-hover:border-brand-400 rounded-3xl p-6 transition-all duration-300 flex flex-col items-center justify-center bg-slate-50/50 overflow-hidden">
                            @if($attachment->image)
                                <img id="image-preview" src="{{ asset($attachment->image) }}" class="absolute inset-0 w-full h-full object-contain bg-white">
                            @else
                                <svg class="w-10 h-10 text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4" stroke-width="2" stroke-linecap="round"></path></svg>
                                <p class="text-[10px] font-black text-slate-400 text-center uppercase tracking-widest">Upload<br>Component PNG</p>
                                <img id="image-preview" class="absolute inset-0 w-full h-full object-contain hidden bg-white">
                            @endif
                        </div>
                        <input type="file" name="image" accept="image/*" onchange="previewImage(this)"
                               class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                    </div>
                </div>
            </div>

            <div class="space-y-2">
                <div class="flex items-center justify-between ml-1">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest">Visualizer Logic (JSON)</label>
                    <span class="text-[9px] font-black text-brand-500 uppercase tracking-tighter">Placement Coordinates & Scale</span>
                </div>
                <div class="relative group">
                    <textarea name="config" rows="6" 
                              class="w-full bg-slate-900 text-brand-300 font-mono text-xs rounded-3xl px-6 py-8 focus:ring-4 focus:ring-brand-500/10 outline-none transition-all duration-300">{{ json_encode($attachment->config, JSON_PRETTY_PRINT) }}</textarea>
                </div>
            </div>

            <div class="pt-8 border-t border-slate-100 flex items-center justify-between">
                <a href="{{ route('tenant.attachments.index') }}" class="text-xs font-black text-slate-400 hover:text-slate-600 transition-colors uppercase tracking-widest">
                    Discard Changes
                </a>
                <button type="submit" class="bg-gradient-to-r from-brand-600 to-brand-500 text-white px-10 py-4 rounded-2xl font-black text-xs shadow-xl shadow-brand-500/25 hover:shadow-brand-500/40 hover:-translate-y-1 transition-all duration-300">
                    UPDATE COMPONENT
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('image-preview').src = e.target.result;
            document.getElementById('image-preview').classList.remove('hidden');
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
