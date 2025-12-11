@extends('layouts.superadmin')

@section('title', 'Admin Management - QSU Cabarroguis')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/cabarroguis/manage-admins.css') }}">
@endsection

@section('content')

        <!-- Welcome Section -->
        <div class="welcome-section">
            <div class="welcome-text">
                <h1><i class="fas fa-users-cog"></i> Admin Management</h1>
                <p>Manage system administrators and their access levels securely.</p>
            </div>
            <div class="date-display">
                <div class="current-date" id="currentDate"></div>
                <div class="current-time" id="currentTime"></div>
            </div>
        </div>

        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- Stats Section -->
        <div class="stats-section">
            <div class="stat-card superadmin">
                <div class="stat-icon">
                    <i class="fas fa-crown"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $admins->where('role', 'superadmin')->count() }}</h3>
                    <p>Super Admins</p>
                </div>
            </div>
            <div class="stat-card admin">
                <div class="stat-icon">
                    <i class="fas fa-user-shield"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $admins->where('role', 'admin')->count() }}</h3>
                    <p>Regular Admins</p>
                </div>
            </div>
            <div class="stat-card total">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $admins->count() }}</h3>
                    <p>Total Admins</p>
                </div>
            </div>
        </div>

        <!-- Add New Admin Section -->
        <div class="add-admin-section">
            <div class="section-header">
                <h3><i class="fas fa-user-plus"></i> Add New Administrator</h3>
            </div>
            <form action="{{ route('superadmin.addAdmin') }}" method="POST" class="add-admin-form">
                @csrf
                <div class="form-row">
                    <div class="form-group">
                        <label for="name"><i class="fas fa-user"></i> Full Name</label>
                        <input type="text" id="name" name="name" required placeholder="Enter full name" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="email"><i class="fas fa-envelope"></i> Email Address</label>
                        <input type="email" id="email" name="email" required placeholder="Enter email address" class="form-control">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="password"><i class="fas fa-lock"></i> Password</label>
                        <input type="password" id="password" name="password" required placeholder="Enter password" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="password_confirmation"><i class="fas fa-lock-open"></i> Confirm Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="Confirm password" class="form-control">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="role"><i class="fas fa-shield-alt"></i> Role</label>
                        <select id="role" name="role" required class="form-control">
                            <option value="">Select Role</option>
                            <option value="admin">Admin</option>
                            <option value="superadmin">Super Admin</option>
                        </select>
                    </div>
                </div>
                <div class="form-actions">
                    <button type="reset" class="btn btn-secondary">
                        <i class="fas fa-redo"></i> Reset
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-plus-circle"></i> Add Administrator
                    </button>
                </div>
            </form>
        </div>

        <!-- Current Admins Section -->
        <div class="current-admins-section">
            <div class="section-header">
                <h3><i class="fas fa-list"></i> Current Administrators</h3>
                <span class="admin-count">{{ $admins->count() }} total</span>
            </div>

            @forelse($admins as $admin)
                <div class="admin-card {{ $admin->role }}">
                    <div class="admin-header">
                        <div class="admin-info">
                            <div class="admin-avatar {{ $admin->role }}">
                                {{ strtoupper(substr($admin->name, 0, 1)) }}
                            </div>
                            <div class="admin-details">
                                <h3>{{ $admin->name }}</h3>
                                <p class="admin-email">{{ $admin->email }}</p>
                                <span class="admin-role {{ $admin->role }}">
                                    @if($admin->role === 'superadmin')
                                        <i class="fas fa-crown"></i> Super Administrator
                                    @else
                                        <i class="fas fa-user-shield"></i> Administrator
                                    @endif
                                </span>
                            </div>
                        </div>
                        <div class="admin-actions">
                            @if($admin->id !== 1) <!-- Default admin ID -->
                                <form action="{{ route('superadmin.deleteAdmin', $admin->id) }}" method="POST" class="delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Delete administrator" onclick="return confirm('Are you sure you want to delete this administrator?')">
                                        <i class="fas fa-trash-alt"></i> Delete
                                    </button>
                                </form>
                            @else
                                <button class="btn btn-danger btn-sm" disabled title="You cannot delete the default admin account">
                                    <i class="fas fa-lock"></i> Protected
                                </button>
                            @endif
                        </div>
                    </div>
                    <div class="admin-meta">
                        <small><i class="fas fa-calendar-alt"></i> Joined: {{ $admin->created_at->format('M d, Y') }}</small>
                        @if($admin->profile_picture)
                            <small><i class="fas fa-image"></i> Profile Photo</small>
                        @endif
                        <small><i class="fas fa-user-circle"></i> ID: {{ $admin->id }}</small>
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <h3>No Administrators Found</h3>
                    <p>Add your first administrator using the form above.</p>
                </div>
            @endforelse
        </div>


@endsection

@section('page-scripts')
<script src="{{ asset('js/cabarroguis/manage-admins.js') }}"></script>
@endsection
