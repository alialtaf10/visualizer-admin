{{-- resources/views/tenant/drafts/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Design Drafts')
@section('header', 'Saved Designs')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($drafts as $draft)
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
            @if($draft->thumbnail_path)
                <img src="{{ Storage::url($draft->thumbnail_path) }}" alt="{{ $draft->customer_name }}" class="w-full h-48 object-cover">
            @else
                <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                    <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
            @endif
            <div class="p-4">
                <h3 class="font-semibold text-lg">{{ $draft->customer_name }}</h3>
                @if($draft->project_ref)
                    <p class="text-sm text-gray-600">Project: {{ $draft->project_ref }}</p>
                @endif
                <p class="text-xs text-gray-500 mt-1">Created: {{ $draft->created_at->format('M d, Y') }}</p>
                <div class="flex space-x-2 mt-4">
                    <a href="{{ route('tenant.drafts.json', $draft) }}" 
                       class="flex-1 bg-blue-600 text-white text-center px-3 py-2 rounded hover:bg-blue-700 transition text-sm"
                       target="_blank">
                        Load in Designer
                    </a>
                    <form method="POST" action="{{ route('tenant.drafts.destroy', $draft) }}" onsubmit="return confirm('Delete this draft?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-600 text-white px-3 py-2 rounded hover:bg-red-700 transition text-sm">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full text-center py-12">
            <p class="text-gray-500">No drafts yet. Start designing in the visualizer!</p>
        </div>
    @endforelse
</div>

<div class="mt-6">
    {{ $drafts->links() }}
</div>
@endsection