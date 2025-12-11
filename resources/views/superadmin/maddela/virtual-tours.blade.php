@extends('layouts.superadmin')

@section('title', 'Maddela Virtual Tours')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/Maddela/virtual-tours.css') }}">
@endsection

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Virtual Tours - Maddela Campus</h1>
                <p class="text-gray-600 mt-2">Manage virtual tours for Maddela campus</p>
            </div>
            <a href="{{ route('superadmin.maddela.virtual-tours.create') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition duration-200 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                Add Virtual Tour
            </a>
        </div>

        <!-- Virtual Tours Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($virtualTours ?? [] as $tour)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition duration-200">
                <!-- Tour Image -->
                <div class="relative">
                    @if($tour->image)
                        <img src="{{ asset($tour->image) }}" alt="{{ $tour->title }}"
                             class="w-full h-48 object-cover">
                    @else
                        <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                    @endif

                    <!-- Status Badge -->
                    <div class="absolute top-2 right-2">
                        <span class="px-2 py-1 text-xs font-medium rounded-full
                            @if($tour->status) bg-green-100 text-green-800
                            @else bg-red-100 text-red-800 @endif">
                            {{ $tour->status ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                </div>

                <!-- Tour Info -->
                <div class="p-4">
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">{{ $tour->title }}</h3>
                    <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ $tour->description }}</p>

                    <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                        <span>{{ $tour->category }}</span>
                        <span>{{ $tour->created_at->format('M d, Y') }}</span>
                    </div>

                    <!-- Actions -->
                    <div class="flex space-x-2">
                        <a href="{{ route('superadmin.maddela.virtual-tours.show', $tour->id) }}"
                           class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-center py-2 px-4 rounded-md text-sm font-medium transition duration-200">
                            View
                        </a>
                        <a href="{{ route('superadmin.maddela.virtual-tours.edit', $tour->id) }}"
                           class="flex-1 bg-gray-600 hover:bg-gray-700 text-white text-center py-2 px-4 rounded-md text-sm font-medium transition duration-200">
                            Edit
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full">
                <div class="bg-white rounded-lg shadow-md p-12 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <p class="text-lg font-medium text-gray-900 mb-2">No virtual tours found</p>
                    <p class="text-gray-500 mb-6">Get started by adding your first virtual tour.</p>
                    <a href="{{ route('superadmin.maddela.virtual-tours.create') }}"
                       class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition duration-200 inline-flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Add Virtual Tour
                    </a>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</div>

@if(session('success'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (window.VirtualTours && window.VirtualTours.showNotification) {
            window.VirtualTours.showNotification('{{ session('success') }}', 'success');
        } else {
            alert('{{ session('success') }}');
        }
    });
</script>
@endif

@if(session('error'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (window.VirtualTours && window.VirtualTours.showNotification) {
            window.VirtualTours.showNotification('{{ session('error') }}', 'error');
        } else {
            alert('{{ session('error') }}');
        }
    });
</script>
@endif
@endsection

@section('page-scripts')
<script src="{{ asset('js/Maddela/virtual-tours.js') }}"></script>
@endsection
