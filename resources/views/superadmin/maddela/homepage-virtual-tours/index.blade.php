@extends('layouts.superadmin')

@section('title', 'Homepage Virtual Tours - Maddela')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/Maddela/SuperAdminMaddelaNavigateTour.css') }}">
@endsection

@section('content')
<div class="panel-container">
    <div class="panel-header">
        <h1>Homepage Virtual Tours</h1>
        <p>Manage virtual tours displayed on the Maddela homepage</p>
    </div>

    <div class="panel-actions">
        <a href="{{ route('superadmin.dashboard') }}" class="panel-btn secondary">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
        <a href="{{ route('superadmin.maddela.homepage-virtual-tours.create') }}" class="panel-btn primary">
            <i class="fas fa-plus"></i> Add New Tour
        </a>
    </div>

    <div class="panel-content">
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
                            <th>Title</th>
                            <th>Kuula Link</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tours as $tour)
                        <tr>
                            <td>{{ $tour->title }}</td>
                            <td>
                                <a href="{{ $tour->kuula_link }}" target="_blank" class="link-external">
                                    {{ Str::limit($tour->kuula_link, 50) }}
                                    <i class="fas fa-external-link-alt"></i>
                                </a>
                            </td>
                            <td>
                                <span class="status-badge {{ $tour->is_active ? 'active' : 'inactive' }}">
                                    {{ $tour->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>{{ $tour->created_at->format('M d, Y') }}</td>
                            <td class="actions">
                                @if($tour && $tour->id)
                                <a href="{{ route('superadmin.maddela.homepage-virtual-tours.show', $tour->id) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i> View
                                </a>
                                <a href="{{ route('superadmin.maddela.homepage-virtual-tours.edit', $tour->id) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('superadmin.maddela.homepage-virtual-tours.destroy', $tour->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this tour?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-route"></i>
                <h3>No Homepage Virtual Tours</h3>
                <p>Create your first homepage virtual tour to get started.</p>
                <a href="{{ route('superadmin.maddela.homepage-virtual-tours.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Create First Tour
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
