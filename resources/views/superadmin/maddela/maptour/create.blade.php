@extends('layouts.superadmin')

@section('content')
<div class="edit-tour-container">
    <div class="edit-tour-header">
        <div class="header-content">
            <h2>Create New Maddela Map Tour</h2>
            <p>Add a new interactive map tour for Maddela campus</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('superadmin.maddela.maptour.index') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i>
                Back to Tours
            </a>
        </div>
    </div>

    <div class="edit-tour-form-wrapper">
        <form action="{{ route('superadmin.maddela.maptour.store') }}" method="POST" enctype="multipart/form-data" class="edit-tour-form">
            @csrf

            <div class="form-section">
                <h3>Basic Information</h3>

                <div class="form-group">
                    <label for="title">Tour Title *</label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" required
                           placeholder="Enter tour title (e.g., Main Building 360° Tour)">
                    @error('title')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="description">Description *</label>
                    <textarea id="description" name="description" rows="4" required
                              placeholder="Describe what users will experience in this tour">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="map_link">Map Link *</label>
                    <input type="url" id="map_link" name="map_link" value="{{ old('map_link') }}" required
                           placeholder="https://example.com/map-link">
                    <small class="form-help">Enter the URL to the interactive map or virtual tour</small>
                    @error('map_link')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="sort_order">Sort Order</label>
                    <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', 0) }}" min="0">
                    <small class="form-help">Lower numbers appear first. Leave as 0 for default ordering.</small>
                    @error('sort_order')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-section">
                <h3>Media & Preview</h3>

                <div class="form-group">
                    <label for="image">Tour Image</label>
                    <div class="file-upload-area">
                        <input type="file" id="image" name="image" accept="image/*">
                        <div class="upload-placeholder" id="uploadPlaceholder">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <p>Click to upload or drag and drop</p>
                            <small>JPG, PNG, GIF up to 10MB</small>
                        </div>
                        <div class="upload-preview" id="imagePreview" style="display: none;">
                            <img id="previewImg" src="" alt="Preview">
                            <button type="button" class="remove-image" onclick="removeImage()">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <small class="form-help">Upload a preview image for this map tour</small>
                    @error('image')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-section">
                <h3>Settings</h3>

                <div class="form-group">
                    <label for="status">
                        <input type="checkbox" id="status" name="status" value="1" checked>
                        Active
                    </label>
                    <small class="form-help">This tour will be visible to users when active</small>
                </div>
            </div>

            <div class="form-actions">
                <button type="button" class="btn-cancel" onclick="window.history.back()">
                    <i class="fas fa-times"></i>
                    Cancel
                </button>
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i>
                    Create Tour
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('imagePreview').style.display = 'block';
            document.getElementById('uploadPlaceholder').style.display = 'none';
        };
        reader.readAsDataURL(file);
    }
});

function removeImage() {
    document.getElementById('image').value = '';
    document.getElementById('imagePreview').style.display = 'none';
    document.getElementById('uploadPlaceholder').style.display = 'block';
}
</script>

<style>
.edit-tour-container {
    padding: 20px;
    max-width: 800px;
    margin: 0 auto;
}

.edit-tour-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 2px solid #e9ecef;
}

.header-content h2 {
    margin: 0;
    color: #2c3e50;
    font-size: 28px;
    font-weight: 600;
}

.header-content p {
    margin: 5px 0 0 0;
    color: #6c757d;
    font-size: 16px;
}

.btn-back {
    padding: 10px 20px;
    background: #6c757d;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: background 0.3s ease;
}

.btn-back:hover {
    background: #5a6268;
    color: white;
}

.edit-tour-form-wrapper {
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    overflow: hidden;
}

.edit-tour-form {
    padding: 30px;
}

.form-section {
    margin-bottom: 30px;
}

.form-section h3 {
    color: #2c3e50;
    font-size: 20px;
    font-weight: 600;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 1px solid #e9ecef;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: #495057;
}

.form-group input[type="text"],
.form-group input[type="url"],
.form-group input[type="number"],
.form-group textarea {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #e9ecef;
    border-radius: 6px;
    font-size: 16px;
    transition: border-color 0.3s ease;
    box-sizing: border-box;
}

.form-group input:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #007bff;
    box-shadow: 0 0 0 3px rgba(0,123,255,0.1);
}

.form-group textarea {
    resize: vertical;
    min-height: 100px;
}

.form-help {
    display: block;
    margin-top: 4px;
    color: #6c757d;
    font-size: 14px;
}

.error-message {
    color: #dc3545;
    font-size: 14px;
    margin-top: 4px;
}

.file-upload-area {
    position: relative;
    border: 2px dashed #dee2e6;
    border-radius: 8px;
    padding: 20px;
    text-align: center;
    transition: border-color 0.3s ease;
    cursor: pointer;
}

.file-upload-area:hover {
    border-color: #007bff;
}

.file-upload-area input[type="file"] {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    cursor: pointer;
}

.upload-placeholder {
    color: #6c757d;
}

.upload-placeholder i {
    font-size: 48px;
    margin-bottom: 10px;
    display: block;
}

.upload-preview {
    position: relative;
    display: inline-block;
}

.upload-preview img {
    max-width: 200px;
    max-height: 200px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.remove-image {
    position: absolute;
    top: -8px;
    right: -8px;
    background: #dc3545;
    color: white;
    border: none;
    border-radius: 50%;
    width: 24px;
    height: 24px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
}

.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 15px;
    padding-top: 30px;
    border-top: 1px solid #e9ecef;
}

.btn-cancel, .btn-submit {
    padding: 12px 24px;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    font-weight: 500;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
}

.btn-cancel {
    background: #6c757d;
    color: white;
}

.btn-cancel:hover {
    background: #5a6268;
}

.btn-submit {
    background: #007bff;
    color: white;
}

.btn-submit:hover {
    background: #0056b3;
}
</style>
@endsection
