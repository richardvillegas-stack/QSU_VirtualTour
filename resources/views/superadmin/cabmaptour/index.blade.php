@extends('layouts.superadmin')

@section('title', 'Cab Map Tours - Cabarroguis')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/cabarroguis/SuperAdminNavigateTour.css') }}">
@endsection

@section('content')
<div class="panel-container">
    <div class="panel-header">
        <h1>Manage Cabarroguis Map Tours</h1>
        <p>Create and manage virtual tours for Cabarroguis locations</p>
    </div>

    <div class="panel-actions">
        <a href="{{ route('superadmin.dashboard') }}" class="panel-btn secondary">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
        <a href="{{ route('superadmin.cab.cabmaptour.create') }}" class="panel-btn primary">
            <i class="fas fa-plus"></i> Add New Tour
        </a>
    </div>

    <div class="panel-content">

    <!-- Description Section -->
    <div class="description-section" style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #007bff;">
        <h3 style="color: #007bff; margin-bottom: 10px;">Interactive Map Experience</h3>
        <p style="margin-bottom: 15px; color: #333;">Explore Campus Through 360° Maps</p>
        <p style="margin-bottom: 15px; color: #666;">Navigate our campus with immersive 360-degree map tours. Discover every corner of QSU with interactive virtual maps and detailed location guides.</p>
        <div style="display: flex; gap: 20px; flex-wrap: wrap;">
            <div style="text-align: center;">
                <div style="font-size: 24px; font-weight: bold; color: #28a745;">1+</div>
                <div style="color: #666; font-size: 14px;">Map Locations</div>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 24px; font-weight: bold; color: #28a745;">360°</div>
                <div style="color: #666; font-size: 14px;">Full Coverage</div>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 24px; font-weight: bold; color: #28a745;">HD</div>
                <div style="color: #666; font-size: 14px;">High Definition</div>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 24px; font-weight: bold; color: #28a745;">24/7</div>
                <div style="color: #666; font-size: 14px;">Accessible Anytime</div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

        @if($tours->count() > 0)
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Kuula Link</th>
                            <th>Preview</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tours as $tour)
                        <tr>
                            <td>{{ $tour->id }}</td>
                            <td>{{ $tour->title }}</td>
                            <td>
                                <a href="{{ $tour->kuula_link }}" target="_blank" class="link-external">
                                    {{ Str::limit($tour->kuula_link, 50) }}
                                    <i class="fas fa-external-link-alt"></i>
                                </a>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-info" onclick="tourManager.showKuulaPreview('{{ $tour->kuula_link }}')">
                                    <i class="fas fa-eye"></i> Preview
                                </button>
                            </td>
                            <td class="actions">
                                <a href="{{ route('superadmin.cab.cabmaptour.edit', $tour->id) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('superadmin.cab.cabmaptour.destroy', $tour->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this tour?')">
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
                <div class="tour-count">
                    <i class="fas fa-map-marked-alt"></i>
                    Showing <strong>{{ $tours->count() }}</strong> tour{{ $tours->count() !== 1 ? 's' : '' }}
                </div>
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-landscape"></i>
                <h3>No Tours Found</h3>
                <p>Get started by creating your first virtual tour.</p>
                <a href="{{ route('superadmin.cab.cabmaptour.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Create First Tour
                </a>
            </div>
        @endif
</div>

<!-- Preview Modal -->
<div id="previewModal" class="preview-modal">
    <div class="preview-modal-content">
        <div class="preview-modal-header">
            <h3>Virtual Tour Preview</h3>
            <button class="preview-modal-close" onclick="tourManager.hidePreview()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="preview-modal-body">
            <div class="preview-container">
                <div class="preview-loading">
                    <i class="fas fa-spinner fa-spin"></i>
                    <p>Loading virtual tour preview...</p>
                </div>
                <iframe id="kuulaIframe" style="width: 100%; height: 100%; border: none; display: none;"></iframe>
            </div>
        </div>
        <div class="preview-modal-footer">
            <a href="#" target="_blank" id="fullViewLink" class="preview-full-link">
                <i class="fas fa-external-link-alt"></i>
                Open in New Tab
            </a>
            <button class="preview-close-btn" onclick="tourManager.hidePreview()">
                <i class="fas fa-times"></i>
                Close Preview
            </button>
        </div>
    </div>
</div>
@endsection