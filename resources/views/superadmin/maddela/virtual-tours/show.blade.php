@extends('layouts.superadmin')

@section('title', 'Virtual Tour Details - Maddela Campus')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/Maddela/virtual-tours.css') }}">
@endsection

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Virtual Tour Details</h1>
                <p class="text-gray-600 mt-2">View virtual tour information for Maddela campus</p>
            </div>
            <div class="flex space-x-4">
                <a href="{{ route('superadmin.maddela.virtual-tours.edit', $tour->id) }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition duration-200 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    Edit Tour
                </a>
                <a href="{{ route('superadmin.maddela.virtual-tours.index') }}"
                   class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg font-medium transition duration-200 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to List
                </a>
            </div>
        </div>

        <!-- Tour Details -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <!-- Tour Image -->
            <div class="relative">
                @if($tour->image)
                    <img src="{{ asset('images/virtual-tours/' . $tour->image) }}" alt="{{ $tour->title }}"
                         class="w-full h-64 object-cover">
                @else
                    <div class="w-full h-64 bg-gray-200 flex items-center justify-center">
                        <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                @endif

                <!-- Status Badge -->
                <div class="absolute top-4 right-4">
                    <span class="px-3 py-1 text-sm font-medium rounded-full
                        @if($tour->status) bg-green-100 text-green-800
                        @else bg-red-100 text-red-800 @endif">
                        {{ $tour->status ? 'Active' : 'Inactive' }}
                    </span>
                </div>
            </div>

            <!-- Tour Info -->
            <div class="p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Basic Information -->
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 mb-4">{{ $tour->title }}</h2>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Category</label>
                                <p class="text-lg text-gray-800">
                                    @if($tour->category == 'academic')
                                        Academic Departments
                                    @elseif($tour->category == 'administrative')
                                        Administrative Offices
                                    @else
                                        Campus Facilities
                                    @endif
                                </p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-500">Sort Order</label>
                                <p class="text-lg text-gray-800">{{ $tour->sort_order }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-500">Created</label>
                                <p class="text-lg text-gray-800">{{ $tour->created_at->format('M d, Y \a\t g:i A') }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-500">Last Updated</label>
                                <p class="text-lg text-gray-800">{{ $tour->updated_at->format('M d, Y \a\t g:i A') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Kuula Link -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Virtual Tour Link</h3>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <label class="block text-sm font-medium text-gray-500 mb-2">Kuula.co URL</label>
                            <a href="{{ $tour->kuula_link }}" target="_blank"
                               class="text-blue-600 hover:text-blue-800 break-all flex items-center">
                                {{ $tour->kuula_link }}
                                <svg class="w-4 h-4 ml-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                </svg>
                            </a>
                        </div>

                        <!-- Preview Button -->
                        <div class="mt-4">
                            <button onclick="window.VirtualTours.showKuulaPreview('{{ $tour->kuula_link }}', '{{ $tour->title }}')"
                                    class="w-full bg-green-600 hover:bg-green-700 text-white px-4 py-3 rounded-lg font-medium transition duration-200 flex items-center justify-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                </svg>
                                Preview Virtual Tour
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div class="mt-8">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Description</h3>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-700 leading-relaxed">{{ $tour->description }}</p>
                    </div>
                </div>

                <!-- Actions -->
                <div class="mt-8 flex justify-between items-center">
                    <div class="flex space-x-4">
                        <form action="{{ route('superadmin.maddela.virtual-tours.toggle-status', $tour->id) }}" method="POST" class="inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="px-4 py-2 rounded-lg font-medium transition duration-200
                                    @if($tour->status)
                                        bg-red-600 hover:bg-red-700 text-white
                                    @else
                                        bg-green-600 hover:bg-green-700 text-white
                                    @endif">
                                @if($tour->status)
                                    Deactivate Tour
                                @else
                                    Activate Tour
                                @endif
                            </button>
                        </form>
                    </div>

                    <div class="flex space-x-4">
                        <a href="{{ route('superadmin.maddela.virtual-tours.edit', $tour->id) }}"
                           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition duration-200">
                            Edit Tour
                        </a>
                        <form action="{{ route('superadmin.maddela.virtual-tours.destroy', $tour->id) }}" method="POST" class="inline"
                              onsubmit="return confirm('Are you sure you want to delete this virtual tour? This action cannot be undone.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-medium transition duration-200">
                                Delete Tour
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Kuula Preview Modal -->
<div id="kuulaModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg max-w-4xl w-full max-h-screen overflow-hidden">
            <div class="flex justify-between items-center p-4 border-b">
                <h3 class="text-lg font-semibold" id="modalTitle">Virtual Tour Preview</h3>
                <button onclick="window.VirtualTours.closeModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="p-4">
                <div class="aspect-video">
                    <iframe id="kuulaFrame" src="" class="w-full h-full rounded-lg" frameborder="0" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function previewTour(url, title) {
    document.getElementById('modalTitle').textContent = title;
    document.getElementById('kuulaFrame').src = url;
    document.getElementById('kuulaModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('kuulaModal').classList.add('hidden');
    document.getElementById('kuulaFrame').src = '';
}

// Close modal when clicking outside
document.getElementById('kuulaModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeModal();
    }
});

// Close modal on escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeModal();
    }
});
</script>

@if(session('success'))
<script>
    alert('{{ session('success') }}');
</script>
@endif

@if(session('error'))
<script>
    alert('{{ session('error') }}');
</script>
@endif
@endsection

@section('page-scripts')
<script src="{{ asset('js/Maddela/virtual-tours.js') }}"></script>
@endsection
