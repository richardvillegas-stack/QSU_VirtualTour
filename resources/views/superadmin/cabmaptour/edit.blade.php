@extends('layouts.superadmin')

@section('title', 'Edit Map Tour - Cabarroguis')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/cabarroguis/SuperAdminNavigateTour.css') }}">
@endsection

@section('content')
<div class="container">
    <div class="form-header">
        <h2>Edit Kuula Tour</h2>
        <p>Update the tour information below</p>
    </div>

    <form action="{{ route('superadmin.cab.cabmaptour.update', $tour->id) }}" method="POST" class="modern-form" id="tourForm" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="title" class="form-label">
                Title
                <span class="required">*</span>
            </label>
            <input type="text" name="title" class="form-control" 
                   value="{{ old('title', $tour->title) }}" 
                   placeholder="Enter tour title" required>
            @error('title')
                <div class="error-message">
                    <span class="error-icon">⚠</span>
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="form-group">
            <label for="kuula_link" class="form-label">
                Kuula Link
                <span class="required">*</span>
            </label>
            <input type="url" name="kuula_link" class="form-control" 
                   value="{{ old('kuula_link', $tour->kuula_link) }}" 
                   placeholder="https://kuula.co/post/..." 
                   required
                   id="kuulaLinkInput">
            <div class="link-help">
                <strong>Live Preview:</strong> The preview below updates automatically as you type
            </div>
            @error('kuula_link')
                <div class="error-message">
                    <span class="error-icon">⚠</span>
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- Image Upload Section -->
        <div class="form-group">
            <label for="image_path" class="form-label">
                Drone Shot Image
                @if(!$tour->image_path)
                <span class="required">*</span>
                @endif
            </label>
            <input type="file" name="image_path" class="form-control @error('image_path') is-invalid @enderror" 
                   accept="image/*" 
                   id="imageUpload">
            <div class="form-help">
                Upload the drone shot image that will be displayed on the map tour page
                @if($tour->image_path)
                <br><strong>Current Image:</strong> {{ basename($tour->image_path) }}
                @endif
            </div>
            @error('image_path')
                <div class="error-message">
                    <span class="error-icon">⚠</span>
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- Current Image Preview -->
        @if($tour->image_path)
        <div class="form-group">
            <label class="form-label">Current Drone Image</label>
            <div class="current-image-preview">
                <img src="{{ asset('storage/' . $tour->image_path) }}" 
                     alt="Current drone shot" 
                     class="current-image">
                <div class="image-info">
                    <i class="fas fa-info-circle"></i>
                    This is the current image displayed on the map tour page
                </div>
            </div>
        </div>
        @endif

        <!-- New Image Preview -->
        <div class="form-group" id="newImagePreviewContainer" style="display: none;">
            <label class="form-label">New Image Preview</label>
            <div class="image-preview-container">
                <img id="imagePreview" class="preview-image" alt="New image preview">
            </div>
        </div>

        <!-- Preview Section -->
        <div class="form-group">
            <label class="form-label">Kuula Preview</label>
            <div class="preview-container">
                <div class="embed-responsive embed-responsive-16by9">
                    <iframe 
                        id="kuulaPreview"
                        src="{{ old('kuula_link', $tour->kuula_link) }}"
                        frameborder="0" 
                        class="embed-responsive-item"
                        allowfullscreen
                        loading="lazy">
                    </iframe>
                </div>
                <div class="preview-help">
                    <i class="fas fa-info-circle"></i>
                    This preview shows the actual Kuula tour from your provided link
                </div>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-success" id="submitBtn">
                <span class="btn-icon">💾</span>
                Update Tour
            </button>
            <a href="{{ route('superadmin.cab.cabmaptour.index') }}" class="btn btn-secondary">
                <span class="btn-icon">←</span>
                Cancel
            </a>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('tourForm');
    const kuulaInput = document.getElementById('kuulaLinkInput');
    const imageUpload = document.getElementById('imageUpload');
    const imagePreview = document.getElementById('imagePreview');
    const newImagePreviewContainer = document.getElementById('newImagePreviewContainer');
    const submitBtn = document.getElementById('submitBtn');
    const kuulaPreview = document.getElementById('kuulaPreview');

    // Update preview when Kuula link changes
    kuulaInput.addEventListener('input', function() {
        const kuulaLink = this.value.trim();
        if (kuulaLink.includes('kuula.co')) {
            kuulaPreview.src = kuulaLink;
        }
    });

    // Image preview functionality
    imageUpload.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.src = e.target.result;
                newImagePreviewContainer.style.display = 'block';
            }
            reader.readAsDataURL(file);
        } else {
            newImagePreviewContainer.style.display = 'none';
        }
    });

    form.addEventListener('submit', function(e) {
        // Show loading state
        submitBtn.innerHTML = '<span class="spinner"></span> Updating Tour...';
        submitBtn.disabled = true;
    });
});
</script>

<style>
.current-image-preview {
    border: 2px dashed #dee2e6;
    border-radius: 8px;
    padding: 20px;
    text-align: center;
    background: #f8f9fa;
}

.current-image {
    max-width: 100%;
    max-height: 300px;
    border-radius: 4px;
}

.image-info {
    margin-top: 10px;
    color: #6c757d;
    font-size: 0.875rem;
}

.preview-image {
    max-width: 100%;
    max-height: 300px;
    border-radius: 4px;
    border: 2px solid #007bff;
}
</style>
@endsection