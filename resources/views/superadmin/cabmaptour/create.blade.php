@extends('layouts.superadmin')

@section('title', 'Create Map Tour - Cabarroguis')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/cabarroguis/SuperAdminNavigateTour.css') }}">
@endsection

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-lg border-0">
                <div class="card-header pb-0">
                    <div class="d-flex align-items-center">
                        <a href="{{ route('superadmin.cab.cabmaptour.index') }}" 
                           class="btn btn-outline-primary btn-sm me-3">
                            <i class="fas fa-arrow-left me-1"></i> Back
                        </a>
                        <div>
                            <h5 class="mb-0">Add New Drone Tour</h5>
                            <p class="text-sm text-muted mb-0">Create a new virtual tour for Cabarroguis Campus</p>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('superadmin.cab.cabmaptour.store') }}" method="POST" id="tourForm" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="title" class="form-label">Tour Title *</label>
                                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" 
                                           value="{{ old('title') }}" 
                                           placeholder="Enter tour title (e.g., Main Campus Overview)" required>
                                    @error('title')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="kuula_link" class="form-label">Kuula Link *</label>
                                    <input type="url" name="kuula_link" class="form-control @error('kuula_link') is-invalid @enderror" 
                                           value="{{ old('kuula_link') }}" 
                                           placeholder="https://kuula.co/post/..." 
                                           required
                                           id="kuulaLinkInput">
                                    <small class="form-text text-muted">
                                        Enter the full Kuula URL for preview and reference
                                    </small>
                                    @error('kuula_link')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Image Upload Section -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="image_path" class="form-label">Drone Shot Image *</label>
                                    <input type="file" name="image_path" class="form-control @error('image_path') is-invalid @enderror" 
                                           accept="image/*" 
                                           required
                                           id="imageUpload">
                                    <small class="form-text text-muted">
                                        Upload the drone shot image that will be displayed on the map tour page (Recommended: 1920x1080px or similar aspect ratio)
                                    </small>
                                    @error('image_path')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Image Preview -->
                        <div class="row mt-3">
                            <div class="col-12">
                                <div class="image-preview-container" id="imagePreviewContainer" style="display: none;">
                                    <div class="card">
                                        <div class="card-header">
                                            <h6 class="mb-0">Image Preview</h6>
                                        </div>
                                        <div class="card-body text-center">
                                            <img id="imagePreview" class="img-fluid rounded" style="max-height: 300px;" alt="Image preview">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Preview Section -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="card bg-gradient-dark">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h6 class="text-white mb-0">Live Kuula Preview</h6>
                                        <button type="button" class="btn btn-outline-light btn-sm" onclick="testKuulaPreview()">
                                            <i class="fas fa-sync-alt me-1"></i>
                                            Refresh Preview
                                        </button>
                                    </div>
                                    <div class="card-body">
                                        <div class="embed-responsive embed-responsive-16by9">
                                            <iframe 
                                                id="kuulaPreview"
                                                src=""
                                                frameborder="0" 
                                                class="embed-responsive-item"
                                                allowfullscreen
                                                loading="lazy">
                                            </iframe>
                                        </div>
                                        <div class="text-center mt-3">
                                            <small class="text-white-50">
                                                <i class="fas fa-info-circle me-1"></i>
                                                This preview shows the actual Kuula tour from your provided link
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-12 text-end">
                                <button type="submit" class="btn bg-gradient-primary btn-lg" id="submitBtn">
                                    <i class="fas fa-plus me-2"></i>
                                    Create Tour
                                </button>
                                <a href="{{ route('superadmin.cab.cabmaptour.index') }}" 
                                   class="btn btn-outline-secondary btn-lg">
                                    Cancel
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('tourForm');
    const kuulaInput = document.getElementById('kuulaLinkInput');
    const imageUpload = document.getElementById('imageUpload');
    const imagePreview = document.getElementById('imagePreview');
    const imagePreviewContainer = document.getElementById('imagePreviewContainer');
    const submitBtn = document.getElementById('submitBtn');
    const kuulaPreview = document.getElementById('kuulaPreview');

    // Update preview when Kuula link changes
    kuulaInput.addEventListener('input', function() {
        const kuulaLink = this.value.trim();
        if (kuulaLink.includes('kuula.co')) {
            kuulaPreview.src = kuulaLink;
        } else {
            kuulaPreview.src = '';
        }
    });

    // Image preview functionality
    imageUpload.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.src = e.target.result;
                imagePreviewContainer.style.display = 'block';
            }
            reader.readAsDataURL(file);
        } else {
            imagePreviewContainer.style.display = 'none';
        }
    });

    // Load preview if there's an existing value (after validation error)
    if (kuulaInput.value && kuulaInput.value.includes('kuula.co')) {
        kuulaPreview.src = kuulaInput.value;
    }

    form.addEventListener('submit', function(e) {
        // Show loading state
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Creating...';
        submitBtn.disabled = true;
    });
});

// Make function globally available
function testKuulaPreview() {
    const kuulaInput = document.getElementById('kuulaLinkInput');
    const kuulaPreview = document.getElementById('kuulaPreview');
    
    if (kuulaInput.value && kuulaInput.value.includes('kuula.co')) {
        kuulaPreview.src = kuulaInput.value;
    } else {
        alert('Please enter a valid Kuula link first');
    }
}
</script>
@endsection