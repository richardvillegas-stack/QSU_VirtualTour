@extends('layouts.superadmin')

@section('title', 'View Homepage Virtual Tour - Cabarroguis')

@section('content')
<div class="panel-container">
    <div class="panel-header">
        <h1>{{ $tour->title }}</h1>
        <p>View details of the homepage virtual tour</p>
    </div>

    <div class="panel-actions">
        <a href="{{ route('superadmin.dashboard') }}" class="panel-btn secondary">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
        @if($tour && $tour->id)
        <a href="{{ route('superadmin.cab.homepage-virtual-tours.edit', $tour->id) }}" class="panel-btn">
            <i class="fas fa-edit"></i> Edit Tour
        </a>
        @endif
        <a href="{{ route('superadmin.cab.homepage-virtual-tours.index') }}" class="panel-btn secondary">
            <i class="fas fa-list"></i> Back to List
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
                <strong>Created At:</strong>
                <span>{{ $tour->created_at->format('M d, Y H:i') }}</span>
            </div>

            <div class="detail-row">
                <strong>Updated At:</strong>
                <span>{{ $tour->updated_at->format('M d, Y H:i') }}</span>
            </div>
        </div>

        <div class="tour-preview">
            <h3>Virtual Tour Preview</h3>
            <div class="kuula-preview">
                <iframe
                    width="100%"
                    height="400"
                    src="{{ $tour->kuula_link }}"
                    frameborder="0"
                    allowfullscreen
                    allow="xr-spatial-tracking; gyroscope; accelerometer">
                </iframe>
            </div>
        </div>
    </div>
</div>

<style>
.tour-details {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 30px;
}

.detail-row {
    margin-bottom: 15px;
    display: flex;
    align-items: flex-start;
}

.detail-row strong {
    min-width: 120px;
    color: #333;
}

.detail-row p {
    margin: 0;
    line-height: 1.5;
}

.link-external {
    color: #007bff;
    text-decoration: none;
}

.link-external:hover {
    text-decoration: underline;
}

.tour-preview {
    margin-top: 30px;
}

.tour-preview h3 {
    margin-bottom: 15px;
    color: #333;
}

.kuula-preview iframe {
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}
</style>
@endsection
