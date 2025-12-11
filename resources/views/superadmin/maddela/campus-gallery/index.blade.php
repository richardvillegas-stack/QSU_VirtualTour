@extends('layouts.superadmin')

@section('title', 'Campus Gallery - Maddela')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/Maddela/SuperAdminMaddelaNavigateTour.css') }}">
@endsection

@section('content')
<div class="panel-container">
    <div class="panel-header">
        <h1>Campus Gallery Management</h1>
        <p>Manage and organize campus gallery images for Maddela Campus</p>
    </div>

    <div class="panel-actions">
        <a href="{{ route('superadmin.maddela.dashboard') }}" class="panel-btn secondary">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
        <a href="{{ route('superadmin.maddela.campus-gallery.create') }}" class="panel-btn primary">
            <i class="fas fa-plus"></i> Add New Image
        </a>
    </div>

    <div class="panel-content">
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle"></i>
                {{ session('error') }}
            </div>
        @endif

        @if($galleries->count() > 0)
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($galleries as $gallery)
                        <tr>
                            <td>
                                <img src="{{ asset($gallery->image) }}" alt="{{ $gallery->title }}" class="gallery-thumb" style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px;">
                            </td>
                            <td>{{ $gallery->title }}</td>
                            <td>{{ Str::limit($gallery->description, 50) }}</td>
                            <td>{{ $gallery->created_at->format('M d, Y') }}</td>
                            <td class="actions">
                                <a href="{{ route('superadmin.maddela.campus-gallery.edit', $gallery->id) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('superadmin.maddela.campus-gallery.destroy', $gallery->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this image?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="table-footer">
                <div class="gallery-count">
                    <i class="fas fa-images"></i>
                    Showing <strong>{{ $galleries->count() }}</strong> image{{ $galleries->count() !== 1 ? 's' : '' }}
                </div>
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-images"></i>
                <h3>No Gallery Images Found</h3>
                <p>Start building your Maddela campus gallery by adding the first image.</p>
                <a href="{{ route('superadmin.maddela.campus-gallery.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add First Image
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
