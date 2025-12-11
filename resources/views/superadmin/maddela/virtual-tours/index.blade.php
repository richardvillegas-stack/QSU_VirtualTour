@extends('layouts.superadmin')

@section('title', 'Virtual Tours - Maddela')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/Maddela/superadmin_virtualtour.css') }}">
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Virtual Tours Management</h3>
                    <div class="card-tools">
                        <a href="{{ route('superadmin.maddela.virtual-tours.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Add New Tour
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
                        </div>
                    @endif

                    <!-- Category Statistics -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="small-box bg-info">
                                <div class="inner">
                                    <h3>{{ $categoryCounts['total'] }}</h3>
                                    <p>Total Tours</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-vr-cardboard"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="small-box bg-success">
                                <div class="inner">
                                    <h3>{{ $categoryCounts['academic'] }}</h3>
                                    <p>Academic</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-graduation-cap"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="small-box bg-warning">
                                <div class="inner">
                                    <h3>{{ $categoryCounts['administrative'] }}</h3>
                                    <p>Administrative</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-building"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="small-box bg-danger">
                                <div class="inner">
                                    <h3>{{ $categoryCounts['facilities'] }}</h3>
                                    <p>Facilities</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-university"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($tours->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th>Title</th>
                                        <th>Category</th>
                                        <th>Status</th>
                                        <th>Sort Order</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($tours as $tour)
                                    <tr>
                                        <td>
                                            @if($tour->image)
                                                <img src="{{ asset('images/virtual-tours/' . $tour->image) }}" alt="{{ $tour->title }}" class="img-thumbnail" style="max-width: 60px; max-height: 60px;">
                                            @else
                                                <div class="text-center">
                                                    <i class="fas fa-image text-muted" style="font-size: 24px;"></i>
                                                </div>
                                            @endif
                                        </td>
                                        <td>{{ $tour->title }}</td>
                                        <td>
                                            <span class="badge badge-primary">
                                                @switch($tour->category)
                                                    @case('academic')
                                                        Academic Departments
                                                        @break
                                                    @case('administrative')
                                                        Administrative Offices
                                                        @break
                                                    @case('facilities')
                                                        Campus Facilities
                                                        @break
                                                @endswitch
                                            </span>
                                        </td>
                                        <td>
                                            @if($tour->is_active)
                                                <span class="badge badge-success">Active</span>
                                            @else
                                                <span class="badge badge-secondary">Inactive</span>
                                            @endif
                                        </td>
                                        <td>{{ $tour->sort_order }}</td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="{{ route('superadmin.maddela.virtual-tours.edit', $tour->id) }}" class="btn btn-warning btn-sm">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                                <button type="button" class="btn btn-info btn-sm" onclick="toggleStatus({{ $tour->id }})">
                                                    <i class="fas fa-toggle-{{ $tour->is_active ? 'on' : 'off' }}"></i>
                                                </button>
                                                <form action="{{ route('superadmin.maddela.virtual-tours.destroy', $tour->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this tour?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-vr-cardboard fa-3x text-muted mb-3"></i>
                            <h4>No Virtual Tours Found</h4>
                            <p class="text-muted">Start by creating your first virtual tour for the Maddela campus.</p>
                            <a href="{{ route('superadmin.maddela.virtual-tours.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Create First Tour
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleStatus(id) {
    if (confirm('Are you sure you want to toggle the status of this tour?')) {
        fetch(`{{ route('superadmin.maddela.virtual-tours.index') }}/${id}/toggle`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
            },
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Failed to toggle status. Please try again.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred. Please try again.');
        });
    }
}
</script>
@endsection
