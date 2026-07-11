@extends('layouts.app')

@section('title', 'View Draft')
@section('header', 'Design Draft Detail')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-8 border-b border-gray-100 flex justify-between items-center bg-gray-50">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ $draft->customer_name }}</h2>
                <p class="text-gray-500 mt-1">Ref: {{ $draft->project_ref ?? 'N/A' }} • Created on {{ $draft->created_at->format('M d, Y') }}</p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('tenant.drafts.edit', $draft) }}" class="bg-white border border-gray-200 px-4 py-2 rounded-lg text-gray-700 hover:bg-gray-50 transition font-medium">Edit Design</a>
                @if(!$draft->is_ordered)
                <form action="{{ route('tenant.drafts.order', $draft) }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition font-bold">Mark as Ordered</button>
                </form>
                @else
                <span class="bg-green-100 text-green-700 px-4 py-2 rounded-lg font-bold">Already Ordered</span>
                @endif
            </div>
        </div>
        
        <div class="p-8 grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-8">
                {{-- Design Preview (Placeholder) --}}
                <div class="aspect-video bg-gray-100 rounded-xl flex items-center justify-center border-2 border-dashed border-gray-200">
                    <div class="text-center">
                        <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <p class="text-gray-400 font-medium">Visualizer Preview Not Available in Admin</p>
                    </div>
                </div>
                
                <div class="bg-gray-50 rounded-xl p-6">
                    <h3 class="font-bold text-gray-800 mb-4">Design Data (Raw JSON)</h3>
                    <pre class="text-xs bg-gray-900 text-green-400 p-4 rounded-lg overflow-x-auto max-h-96">{{ json_encode($draft->design_data, JSON_PRETTY_PRINT) }}</pre>
                </div>
            </div>
            
            <div class="space-y-6">
                <div class="bg-white border border-gray-100 rounded-xl p-6 shadow-sm">
                    <h4 class="font-bold text-gray-900 mb-4">Customer Details</h4>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Name:</span>
                            <span class="font-medium">{{ $draft->customer_name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Project Ref:</span>
                            <span class="font-medium">{{ $draft->project_ref ?? 'N/A' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Designer:</span>
                            <span class="font-medium text-blue-600">{{ $draft->user->name }}</span>
                        </div>
                    </div>
                </div>
                
                <div class="bg-blue-50 rounded-xl p-6 border border-blue-100">
                    <h4 class="font-bold text-blue-900 mb-4">Quick Stats</h4>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-blue-700">Status:</span>
                            <span class="font-bold {{ $draft->is_ordered ? 'text-green-600' : 'text-blue-600' }}">
                                {{ $draft->is_ordered ? 'Ordered' : 'Draft' }}
                            </span>
                        </div>
                        <div class="flex justify-between text-blue-700">
                            <span>Last Updated:</span>
                            <span>{{ $draft->updated_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
