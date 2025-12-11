<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maddela SuperAdmin Activity Logs</title>
    <link rel="stylesheet" href="{{ asset('css/Maddela/MaddelaLogs.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
    <div class="app-container">
        <!-- Header -->
        <header class="app-header">
            <div class="header-content">
                <div class="brand-section">
                    <div class="logo-container">
                        <img src="{{ asset('images/QSU Logo.jpg') }}" alt="QSU Logo" class="logo">
                    </div>
                    <div class="brand-text">
                        <h1>Maddela SuperAdmin Activity Logs</h1>
                        <p>Real-time session monitoring</p>
                    </div>
                </div>

                <div class="header-actions">
                    <div class="date-display">
                        <div class="current-date" id="currentDate"></div>
                        <div class="current-time" id="currentTime"></div>
                    </div>
                    <a href="{{ route('superadmin.maddela.dashboard') }}" class="dashboard-btn">
                        <i class="fas fa-arrow-left"></i>
                        <span>Dashboard</span>
                    </a>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon total-sessions">
                        <i class="fas fa-history"></i>
                    </div>
                    <div class="stat-info">
                        <h3 id="totalLogs">0</h3>
                        <p>Total Sessions</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon login-count">
                        <i class="fas fa-sign-in-alt"></i>
                    </div>
                    <div class="stat-info">
                        <h3 id="loginCount">0</h3>
                        <p>Login Count</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon logout-count">
                        <i class="fas fa-sign-out-alt"></i>
                    </div>
                    <div class="stat-info">
                        <h3 id="logoutCount">0</h3>
                        <p>Logout Count</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon active-users">
                        <i class="fas fa-user-shield"></i>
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
                        <i class="fas fa-list-alt"></i>
                        <h2>Session Activity Logs</h2>
                        <span class="record-count" id="recordCount">0 records</span>
                    </div>
                    <div class="section-actions">
                        <div class="live-badge">
                            <span class="status-dot"></span>
                            <span>Live Updates</span>
                        </div>
                        <button class="refresh-btn" onclick="logsManager.refreshLogs()">
                            <i class="fas fa-sync-alt"></i>
                            Refresh
                        </button>
                    </div>
                </div>

                <!-- Filters -->
                <div class="filters-section">
                    <div class="filters-grid">
                        <div class="filter-group">
                            <div class="select-wrapper">
                                <select class="filter-select" id="actionFilter">
                                    <option value="all">All Actions</option>
                                    <option value="Login">Login</option>
                                    <option value="Logout">Logout</option>
                                </select>
                            </div>
                        </div>

                        <div class="filter-group">
                            <div class="select-wrapper">
                                <select class="filter-select" id="roleFilter">
                                    <option value="all">All Roles</option>
                                    <option value="maddela_superadmin">Maddela Super Admin</option>
                                    <option value="maddela_admin">Maddela Admin</option>
                                    <option value="staff">Staff</option>
                                </select>
                            </div>
                        </div>

                        <div class="filter-group">
                            <div class="input-wrapper">
                                <input type="date" class="filter-input" id="dateFilter">
                            </div>
                        </div>

                        <div class="filter-group search-group">
                            <div class="search-wrapper">
                                <input type="text" class="search-input" id="searchInput" placeholder="Search users...">
                            </div>
                        </div>

                        <button class="clear-btn" onclick="logsManager.clearFilters()">
                            <i class="fas fa-eraser"></i>
                            Clear
                        </button>
                    </div>
                </div>

                <!-- Logs Table -->
                <div class="table-container">
                    <table class="logs-table">
                        <thead>
                            <tr>
                                <th>User Information</th>
                                <th>Role</th>
                                <th>Action</th>
                                <th>Date</th>
                                <th>Login Time</th>
                                <th>Logout Time</th>
                                <th>Duration</th>
                                <th>Status</th>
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
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    <h3>No activity logs found</h3>
                    <p>When there are sessions in the database, they will appear here automatically.</p>
                </div>
            </section>
        </main>
    </div>

    <script src="{{ asset('js/Maddela/MaddelaLogs.js') }}"></script>
</body>
</html>
