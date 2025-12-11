@extends('layouts.superadmin')

@section('title', 'Activity Logs - QSU Cabarroguis')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/cabarroguis/logs.css') }}">
@endsection

@section('content')
        <!-- Welcome Section -->
        <div class="welcome-section">
            <div class="welcome-text">
                <h1><i class="fas fa-history"></i> Activity Logs</h1>
                <p>Monitor system activities and user sessions in real-time.</p>
            </div>
            <div class="date-display">
                <div class="current-date" id="currentDate"></div>
                <div class="current-time" id="currentTime"></div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="logs-container">
            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card total-sessions">
                    <div class="stat-icon">
                        <i class="fas fa-history"></i>
                    </div>
                    <div class="stat-info">
                        <h3 id="totalLogs">0</h3>
                        <p>Total Sessions</p>
                    </div>
                </div>
                <div class="stat-card login-count">
                    <div class="stat-icon">
                        <i class="fas fa-sign-in-alt"></i>
                    </div>
                    <div class="stat-info">
                        <h3 id="loginCount">0</h3>
                        <p>Login Count</p>
                    </div>
                </div>
                <div class="stat-card logout-count">
                    <div class="stat-icon">
                        <i class="fas fa-sign-out-alt"></i>
                    </div>
                    <div class="stat-info">
                        <h3 id="logoutCount">0</h3>
                        <p>Logout Count</p>
                    </div>
                </div>
                <div class="stat-card active-users">
                    <div class="stat-icon">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <div class="stat-info">
                        <h3 id="activeUsers">0</h3>
                        <p>Active Sessions</p>
                    </div>
                </div>
            </div>

            <!-- Logs Section -->
            <section class="logs-section">
                <div class="section-header">
                    <div class="section-title">
                        <h2><i class="fas fa-table"></i> Session Activity Logs</h2>
                        <span class="record-count" id="recordCount">0 records</span>
                    </div>
                    <div class="section-actions">
                        <div class="live-badge">
                            <span class="status-dot"></span>
                            <span>Live Updates</span>
                        </div>
                        <button class="refresh-btn" onclick="logsManager.refreshLogs()" title="Refresh logs">
                            <i class="fas fa-sync-alt"></i>
                            Refresh
                        </button>
                    </div>
                </div>

                <!-- Filters -->
                <div class="filters-section">
                    <div class="filters-grid">
                        <div class="filter-group">
                            <label><i class="fas fa-tasks"></i> Action</label>
                            <div class="select-wrapper">
                                <select class="filter-select" id="actionFilter">
                                    <option value="all">All Actions</option>
                                    <option value="Login">Login</option>
                                    <option value="Logout">Logout</option>
                                </select>
                            </div>
                        </div>

                        <div class="filter-group">
                            <label><i class="fas fa-user-tag"></i> Role</label>
                            <div class="select-wrapper">
                                <select class="filter-select" id="roleFilter">
                                    <option value="all">All Roles</option>
                                    <option value="superadmin">Super Admin</option>
                                    <option value="admin">Admin</option>
                                    <option value="staff">Staff</option>
                                </select>
                            </div>
                        </div>

                        <div class="filter-group">
                            <label><i class="fas fa-calendar"></i> Date</label>
                            <div class="input-wrapper">
                                <input type="date" class="filter-input" id="dateFilter">
                            </div>
                        </div>

                        <div class="filter-group search-group">
                            <label><i class="fas fa-search"></i> Search</label>
                            <div class="search-wrapper">
                                <input type="text" class="search-input" id="searchInput" placeholder="Search users..." />
                            </div>
                        </div>

                        <button class="clear-btn" onclick="logsManager.clearFilters()" title="Clear all filters">
                            <i class="fas fa-eraser"></i>
                            Clear Filters
                        </button>
                    </div>
                </div>

                <!-- Logs Table -->
                <div class="table-container">
                    <table class="logs-table">
                        <thead>
                            <tr>
                                <th><i class="fas fa-user-circle"></i> User Information</th>
                                <th><i class="fas fa-shield-alt"></i> Role</th>
                                <th><i class="fas fa-tasks"></i> Action</th>
                                <th><i class="fas fa-calendar-alt"></i> Date</th>
                                <th><i class="fas fa-sign-in-alt"></i> Login Time</th>
                                <th><i class="fas fa-sign-out-alt"></i> Logout Time</th>
                                <th><i class="fas fa-hourglass-end"></i> Duration</th>
                                <th><i class="fas fa-badge-check"></i> Status</th>
                            </tr>
                        </thead>
                        <tbody id="logsTableBody">
                            <tr>
                                <td colspan="8" class="loading-state">
                                    <div class="loading-spinner"></div>
                                    <span>Loading activity logs...</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Empty State -->
                <div id="emptyState" class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-inbox"></i>
                    </div>
                    <h3>No activity logs found</h3>
                    <p>When there are sessions in the database, they will appear here automatically.</p>
                </div>
            </section>

@endsection

@section('page-scripts')
<script src="{{ asset('js/cabarroguis/logs.js') }}"></script>
@endsection
