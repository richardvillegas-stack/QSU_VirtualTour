@extends('layouts.superadmin')

@section('title', 'Edit Homepage Virtual Tour - Cabarroguis')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/cabarroguis/SuperAdminNavigateTour.css') }}">
@endsection

@section('content')
<div class="panel-container">
    <div class="panel-header">
        <h1>Edit Homepage Virtual Tour</h1>
        <p>Update the virtual tour details</p>
    </div>

    <div class="panel-actions">
        <a href="{{ route('superadmin.cab.homepage-virtual-tours.show', $tour->id) }}" class="panel-btn secondary">
            <i class="fas fa-eye"></i> View Tour
        </a>
        <a href="{{ route('superadmin.cab.homepage-virtual-tours.index') }}" class="panel-btn secondary">
            <i class="fas fa-arrow-left"></i> Back to List
        </a>
    </div>

    <div class="panel-content">
        <form action="{{ route('superadmin.cab.homepage-virtual-tours.update', $tour->id) }}" method="POST" class="admin-form">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="title">Title *</label>
                <input type="text" id="title" name="title" value="{{ old('title', $tour->title) }}" required class="form-control">
                @error('title')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="kuula_link">Kuula Link *</label>
                <input type="url" id="kuula_link" name="kuula_link" value="{{ old('kuula_link', $tour->kuula_link) }}" required class="form-control" placeholder="https://kuula.co/...">
                @error('kuula_link')
                    <div class="error-message">{{ $message }}</div>
                @enderror
                <small class="form-hint">Enter the full Kuula embed or share link for the virtual tour</small>
            </div>

            <div class="form-group">
                <label for="description">Description *</label>
                <textarea id="description" name="description" rows="5" required class="form-control">{{ old('description', $tour->description) }}</textarea>
                @error('description')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="is_active">Status *</label>
                <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" {{ old('is_active', $tour->is_active) ? 'checked' : '' }}>
                    <label class="custom-control-label" for="is_active">Active (displayed on homepage)</label>
                </div>
                @error('is_active')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Virtual Tour
                </button>
                <a href="{{ route('superadmin.cab.homepage-virtual-tours.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
