@extends('layouts.superadmin')

@section('content')
<div class="cabmaptour-container">
    <div class="cabmaptour-header">
        <div class="header-content">
            <h2>Manage Maddela Map Tours</h2>
            <p>Create and manage virtual tours for Maddela locations</p>
        </div>
        <div class="cabmaptour-actions">
            <a href="{{ url('superadmin/maddela/dashboard') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i>
                Back to Dashboard
            </a>
            <a href="{{ route('superadmin.maddela.maptour.create') }}" class="btn-add">
                <i class="fas fa-plus"></i>
                Add New Tour
            </a>
        </div>
    </div>

    <!-- Description Section -->
    <div class="description-section" style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #007bff;">
        <h3 style="color: #007bff; margin-bottom: 10px;">Interactive Map Experience</h3>
        <p style="margin-bottom: 15px; color: #333;">Explore Campus Through 360° Maps</p>
        <p style="margin-bottom: 15px; color: #666;">Navigate our campus with immersive 360-degree map tours. Discover every corner of QSU Maddela with interactive virtual maps and detailed location guides.</p>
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
    <div class="cabmaptour-table-wrapper">
        <table class="cabmaptour-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Map Link</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tours as $tour)
                <tr>
                    <td class="tour-id">
                        <span class="id-badge">#{{ $tour->id }}</span>
                    </td>
                    <td class="tour-title">
                        <strong>{{ $tour->title }}</strong>
                    </td>
                    <td class="tour-description">
                        <p>{{ Str::limit($tour->description, 50) }}</p>
                    </td>
                    <td class="tour-link">
                        <a href="{{ $tour->map_link }}" target="_blank" class="link-preview">
                            <i class="fas fa-external-link-alt"></i>
                            View Map
                        </a>
                    </td>
                    <td class="tour-status">
                        <span class="status-badge {{ $tour->status ? 'active' : 'inactive' }}">
                            <i class="fas {{ $tour->status ? 'fa-eye' : 'fa-eye-slash' }}"></i>
                            {{ $tour->status ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="actions">
                        <form action="{{ route('superadmin.maddela.maptour.toggle-status', $tour->id) }}" method="POST" class="inline-form">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn-status {{ $tour->status ? 'btn-deactivate' : 'btn-activate' }}">
                                <i class="fas {{ $tour->status ? 'fa-eye-slash' : 'fa-eye' }}"></i>
                                {{ $tour->status ? 'Deactivate' : 'Activate' }}
                            </button>
                        </form>
                        <a href="{{ route('superadmin.maddela.maptour.edit', $tour->id) }}" class="btn-edit">
                            <i class="fas fa-edit"></i>
                            Edit
                        </a>
                        <form action="{{ route('superadmin.maddela.maptour.destroy', $tour->id) }}" method="POST" class="delete-form">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn-delete" onclick="confirmDelete(this)">
                                <i class="fas fa-trash"></i>
                                Delete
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
        <div class="empty-icon">
            <i class="fas fa-landscape"></i>
        </div>
        <h3>No Tours Found</h3>
        <p>Get started by creating your first virtual tour.</p>
        <a href="{{ route('superadmin.maddela.maptour.create') }}" class="btn-add">
            <i class="fas fa-plus"></i>
            Create First Tour
        </a>
    </div>
    @endif
</div>

<script>
function confirmDelete(button) {
    if (confirm('Are you sure you want to delete this map tour? This action cannot be undone.')) {
        button.closest('form').submit();
    }
}
</script>

<style>
.cabmaptour-container {
    padding: 20px;
}

.cabmaptour-header {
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

.cabmaptour-actions {
    display: flex;
    gap: 15px;
}

.btn-back, .btn-add {
    padding: 10px 20px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
}

.btn-back {
    background: #6c757d;
    color: white;
}

.btn-back:hover {
    background: #5a6268;
    color: white;
}

.btn-add {
    background: #007bff;
    color: white;
}

.btn-add:hover {
    background: #0056b3;
    color: white;
}

.alert {
    padding: 15px;
    border-radius: 6px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.alert-success {
    background: #d4edda;
    border: 1px solid #c3e6cb;
    color: #155724;
}

.cabmaptour-table-wrapper {
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    overflow: hidden;
    margin-bottom: 20px;
}

.cabmaptour-table {
    width: 100%;
    border-collapse: collapse;
}

.cabmaptour-table thead {
    background: #f8f9fa;
}

.cabmaptour-table th {
    padding: 15px;
    text-align: left;
    font-weight: 600;
    color: #495057;
    border-bottom: 2px solid #dee2e6;
}

.cabmaptour-table td {
    padding: 15px;
    border-bottom: 1px solid #dee2e6;
    vertical-align: top;
}

.tour-id .id-badge {
    background: #e9ecef;
    color: #495057;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 500;
}

.tour-title strong {
    color: #2c3e50;
}

.tour-description p {
    margin: 0;
    color: #6c757d;
    font-size: 14px;
}

.link-preview {
    color: #007bff;
    text-decoration: none;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.link-preview:hover {
    text-decoration: underline;
}

.status-badge {
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.status-badge.active {
    background: #d4edda;
    color: #155724;
}

.status-badge.inactive {
    background: #f8d7da;
    color: #721c24;
}

.actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.btn-status, .btn-edit, .btn-delete {
    padding: 6px 12px;
    border: none;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 500;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-activate {
    background: #28a745;
    color: white;
}

.btn-activate:hover {
    background: #218838;
}

.btn-deactivate {
    background: #ffc107;
    color: #212529;
}

.btn-deactivate:hover {
    background: #e0a800;
}

.btn-edit {
    background: #007bff;
    color: white;
}

.btn-edit:hover {
    background: #0056b3;
}

.btn-delete {
    background: #dc3545;
    color: white;
}

.btn-delete:hover {
    background: #c82333;
}

.inline-form {
    display: inline;
}

.delete-form {
    display: inline;
}

.table-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 0;
}

.tour-count {
    color: #6c757d;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.empty-icon {
    font-size: 64px;
    color: #dee2e6;
    margin-bottom: 20px;
}

.empty-state h3 {
    color: #495057;
    margin-bottom: 10px;
}

.empty-state p {
    color: #6c757d;
    margin-bottom: 30px;
}
</style>
@endsection
