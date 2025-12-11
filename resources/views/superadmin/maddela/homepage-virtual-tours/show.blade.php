@extends('layouts.superadmin')

@section('title', 'View Homepage Virtual Tour - Maddela')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/Maddela/SuperAdminMaddelaNavigateTour.css') }}">
@endsection

@section('content')
<div class="panel-container">
    <div class="panel-header">
        <h1>View Homepage Virtual Tour</h1>
        <p>Details of the virtual tour displayed on the Maddela homepage</p>
    </div>

    <div class="panel-actions">
        <a href="{{ route('superadmin.dashboard') }}" class="panel-btn secondary">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
        <a href="{{ route('superadmin.maddela.homepage-virtual-tours.index') }}" class="panel-btn secondary">
            <i class="fas fa-list"></i> Back to List
        </a>
        <a href="{{ route('superadmin.maddela.homepage-virtual-tours.edit', $tour->id) }}" class="panel-btn primary">
            <i class="fas fa-edit"></i> Edit Tour
        </a>
    </div>

    <div class="panel-content">
        <div class="tour-details">
            <div class="detail-row">
                <strong>Title:</strong>
                <span>{{ $tour->title }}</span>
            </div>

            <div class="detail-row">
                <strong>Kuula Link:</strong>
                <a href="{{ $tour->kuula_link }}" target="_blank" class="link-external">
                    {{ $tour->kuula_link }}
                    <i class="fas fa-external-link-alt"></i>
                </a>
            </div>

            <div class="detail-row">
                <strong>Description:</strong>
                <p>{{ $tour->description }}</p>
            </div>

            <div class="detail-row">
                <strong>Status:</strong>
                <span class="status-badge {{ $tour->is_active ? 'active' : 'inactive' }}">
                    {{ $tour->is_active ? 'Active' : 'Inactive' }}
                </span>
            </div>

            <div class="detail-row">
                <strong>Created At:</strong>
                <span>{{ $tour->created_at->format('M d, Y H:i') }}</span>
            </div>

            <div class="detail-row">
                <strong>Updated At:</strong>
                <span>{{ $tour->updated_at->format('M d, Y H:i') }}</span>
            </div>
        </div>

        <div class="tour-preview">
            <h3>Tour Preview</h3>
            <iframe src="{{ $tour->kuula_link }}" width="100%" height="400" frameborder="0" allowfullscreen></iframe>
        </div>
    </div>
</div>
@endsection
