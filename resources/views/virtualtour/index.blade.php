@extends('layouts.superadmin')

@section('title', 'Virtual Tours - QSU Cabarroguis')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/cabarroguis/superadmin_virtualtour.css') }}">
@endsection

@section('content')
        <h1 class="page-title">Manage Virtual Tours</h1>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        <!-- Action Bar -->
        <div class="action-bar">
            <a href="{{ route('superadmin.dashboard') }}" class="btn-back">Back to Dashboard</a>
            <a href="{{ route('superadmin.cab.virtual-tours.create') }}" class="btn-primary">+ Add Virtual Tour</a>
        </div>

        <!-- Statistics Cards -->
        <div class="card" style="margin-bottom: 20px;">
            <div style="display: flex; justify-content: space-around; text-align: center;">
                <div>
                    <h3 style="color: #ff7a00; font-size: 24px; margin-bottom: 5px;">{{ $categoryCounts['total'] }}</h3>
                    <p style="color: #666; font-size: 14px;">Total Tours</p>
                </div>
                <div>
                    <h3 style="color: #3b82f6; font-size: 24px; margin-bottom: 5px;">{{ $categoryCounts['academic'] }}</h3>
                    <p style="color: #666; font-size: 14px;">Academic</p>
                </div>
                <div>
                    <h3 style="color: #8b5cf6; font-size: 24px; margin-bottom: 5px;">{{ $categoryCounts['administrative'] }}</h3>
                    <p style="color: #666; font-size: 14px;">Administrative</p>
                </div>
                <div>
                    <h3 style="color: #f59e0b; font-size: 24px; margin-bottom: 5px;">{{ $categoryCounts['facilities'] }}</h3>
                    <p style="color: #666; font-size: 14px;">Facilities</p>
                </div>
            </div>
        </div>

        <!-- Table Card -->
        <div class="card">
            <table class="styled-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tour Title</th>
                        <th>Description</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Kuula Link</th>
                        <th>Preview</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tours as $tour)
                        <tr>
                            <td>{{ $tour->id }}</td>
                            <td>
                                <strong>{{ $tour->title }}</strong>
                            </td>
                            <td>{{ Str::limit($tour->description, 50) }}</td>
                            <td>
                                <span style="padding: 4px 8px; border-radius: 12px; font-size: 12px; 
                                    @if($tour->category == 'academic') background: #dbeafe; color: #1e40af;
                                    @elseif($tour->category == 'administrative') background: #f3e8ff; color: #7c3aed;
                                    @else background: #fef3c7; color: #d97706; @endif">
                                    {{ $tour->category }}
                                </span>
                            </td>
                            <td>
                                <span style="padding: 4px 8px; border-radius: 12px; font-size: 12px; 
                                    @if($tour->is_active) background: #d1fae5; color: #065f46;
                                    @else background: #fee2e2; color: #991b1b; @endif">
                                    {{ $tour->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                @if($tour->kuula_link)
                                    <a href="{{ $tour->kuula_link }}" target="_blank" class="link-btn">View Link</a>
                                @else
                                    <span style="color: #6b7280;">No link</span>
                                @endif
                            </td>
                            <td>
                                @if($tour->kuula_link)
                                    <div class="iframe-wrapper">
                                        <iframe src="{{ $tour->kuula_link }}" frameborder="0" allowfullscreen></iframe>
                                    </div>
                                @else
                                    <div style="width: 220px; height: 140px; background: #f3f4f6; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #6b7280;">
                                        No preview
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div style="display: flex; gap: 5px; flex-wrap: wrap;">
                                    <a href="{{ route('superadmin.cab.virtual-tours.edit', $tour->id) }}" class="btn-edit">Edit</a>
                                    <form action="{{ route('superadmin.cab.virtual-tours.toggle-status', $tour->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn-edit">
                                            {{ $tour->is_active ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>
                                    <form action="{{ route('superadmin.cab.virtual-tours.destroy', $tour->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete" onclick="return confirm('Delete this tour?')">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty-msg">No virtual tours available.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

@endsection

@section('page-scripts')
<script>
    // Auto-hide alerts after 5 seconds
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s ease';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
    });
</script>
@endsection
