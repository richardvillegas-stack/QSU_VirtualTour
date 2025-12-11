@php
    $layout = request()->routeIs('superadmin.*') ? 'layouts.superadmin' : 'layouts.admin';
    $prefix = request()->routeIs('superadmin.*') ? 'superadmin.cab.' : 'admin.';
@endphp
@extends($layout)

@section('content')
<div style="max-width: 800px; margin: 0 auto;">
    <h2 style="margin-bottom: 20px; color: #333;">Edit Virtual Tour</h2>

    @if($errors->any())
        <div style="background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 6px; margin-bottom: 20px;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route($prefix . 'virtual-tours.update', $tour->id) }}" method="POST" enctype="multipart/form-data" style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        @csrf 
        @method('PUT')

        <div class="form-group">
            <label for="title">Tour Title *</label>
            <input type="text" id="title" name="title" value="{{ old('title', $tour->title) }}" 
                   class="form-control" required placeholder="Enter location title">
            @error('title') <div style="color:#ef4444; font-size:12px; margin-top:5px;">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="description">Description *</label>
            <textarea id="description" name="description" rows="3" class="form-control" 
                      required placeholder="Enter location description">{{ old('description', $tour->description) }}</textarea>
            @error('description') <div style="color:#ef4444; font-size:12px; margin-top:5px;">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="category">Category *</label>
            <select id="category" name="category" class="form-control" required>
                <option value="">Select Category</option>
                <option value="academic" {{ old('category', $tour->category) == 'academic' ? 'selected' : '' }}>Academic Departments</option>
                <option value="administrative" {{ old('category', $tour->category) == 'administrative' ? 'selected' : '' }}>Administrative Offices</option>
                <option value="facilities" {{ old('category', $tour->category) == 'facilities' ? 'selected' : '' }}>Campus Facilities</option>
            </select>
            @error('category') <div style="color:#ef4444; font-size:12px; margin-top:5px;">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Current Image</label>
            <div style="margin-top: 10px;">
                <img src="{{ asset('images/'.$tour->image) }}" alt="{{ $tour->title }}" 
                     style="max-width: 200px; border-radius: 6px; border: 2px solid #e5e7eb;">
                <p style="color: #6b7280; font-size: 12px; margin-top: 5px;">Current image</p>
            </div>
        </div>

        <div class="form-group">
            <label for="image">Replace Image (Optional)</label>
            <input type="file" id="image" name="image" class="form-control" 
                   accept="image/jpg,image/jpeg,image/png">
            <small style="color: #6b7280;">Leave empty to keep current image. Supported formats: JPG, JPEG, PNG, 360 IMAGE (Max: 10MB)</small>
            @error('image') <div style="color:#ef4444; font-size:12px; margin-top:5px;">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="kuula_link">Kuula Link *</label>
            <input type="url" id="kuula_link" name="kuula_link" value="{{ old('kuula_link', $tour->kuula_link) }}" 
                   class="form-control" required placeholder="https://kuula.co/your-tour-id">
            <small style="color: #6b7280;">Example: https://kuula.co/post/7q2T7</small>
            @error('kuula_link') <div style="color:#ef4444; font-size:12px; margin-top:5px;">{{ $message }}</div> @enderror
        </div>

        <!-- REMOVED sort_order field since column doesn't exist -->

        <div style="display: flex; gap: 10px; margin-top: 20px;">
            <button type="submit" class="btn-primary" style="padding: 10px 20px; background: #ff7a00; color: white; border: none; border-radius: 4px; cursor: pointer;">
                Update Virtual Tour
            </button>
            <a href="{{ route($prefix . 'virtual-tours.index') }}" style="padding: 10px 20px; background: #6b7280; color: white; text-decoration: none; border-radius: 4px;">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection