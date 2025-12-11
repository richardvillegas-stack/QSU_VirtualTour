<?php
use Illuminate\Support\Facades\Auth;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @if(Auth::user()->role === 'superadmin')
        <title>SuperAdmin Dashboard - QSU Maddela</title>
    @else
        <title>Admin Dashboard - QSU Maddela</title>
    @endif
    <link rel="stylesheet" href="{{ asset('css/Maddela/superadmin_maddela.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>

<body>

    <!-- ================= NAVBAR ================= -->
    <header class="navbar">
        <div class="navbar-brand">
            <img src="{{ asset('images/QSU Logo.jpg') }}" alt="QSU Logo" class="logo">
            <div class="brand-text">
                <h2>QSU Maddela</h2>
                <p>
                    @if(Auth::user()->role === 'superadmin')
                        SuperAdmin Panel
                    @else
                        Admin Panel
                    @endif
                </p>
            </div>
        </div>

        <div class="navbar-controls">
            <div class="profile-section" id="profileToggle">
                <img src="{{ Auth::user()->profile_picture ? asset('storage/' . Auth::user()->profile_picture) : asset('images/SuperAdmin.jpg') }}"
                     alt="Profile Picture" id="profilePic">
                <div class="profile-info">
                    <span id="profileName">{{ Auth::user()->name }}</span>
                    <span class="profile-role">
                        @if(Auth::user()->role === 'superadmin')
                            Super Administrator
                        @else
                            Administrator
                        @endif
                    </span>
                </div>
                <i class="fas fa-chevron-down"></i>
            </div>

            <div class="quick-actions">
                <button class="action-btn" onclick="dashboardManager.showNotifications()">
                    <i class="fas fa-bell"></i>
                    <span class="notification-badge" id="notificationCount">0</span>
                </button>
                <button class="action-btn" onclick="dashboardManager.refreshData()">
                    <i class="fas fa-sync-alt"></i>
                </button>
                <button class="action-btn" onclick="dashboardManager.toggleDarkMode()" id="darkModeToggle">
                    <i class="fas fa-moon"></i>
                </button>
                <button class="action-btn logout-btn-nav" onclick="document.getElementById('logout-form').submit()" title="Logout">
                    <i class="fas fa-sign-out-alt"></i>
                </button>
            </div>
        </div>
    </header>

    <!-- ================= PROFILE PANEL ================= -->
    <div id="profilePanel" class="profile-panel">
        <div class="panel-header">
            <img id="panelProfilePic" src="{{ Auth::user()->profile_picture ? asset('storage/' . Auth::user()->profile_picture) : asset('images/SuperAdmin.jpg') }}"
                 alt="Profile Picture">
            <h3>{{ Auth::user()->name }}</h3>
            <p>
                @if(Auth::user()->role === 'superadmin')
                    Super Administrator
                @else
                    Administrator
                @endif
            </p>
            <div class="profile-stats">
                <div class="stat">
                    <span class="number">
                        @if(Auth::user()->role === 'superadmin')
                            Super Admin
                        @else
                            Admin
                        @endif
                    </span>
                    <span class="label">Role</span>
                </div>
                <div class="stat">
                    <span class="number" id="loginCount">0</span>
                    <span class="label">Logins</span>
                </div>
            </div>
        </div>

        <div class="panel-actions">
            <a href="{{ route('superadmin.maddela.manageAdmins') }}" class="panel-btn">
                <i class="fas fa-users-cog"></i>
                <span>Manage Admins</span>
                <i class="fas fa-chevron-right"></i>
            </a>
            @if(Auth::user()->role === 'superadmin')
                <a href="{{ route('superadmin.maddela.logs') }}" class="panel-btn">
                    <i class="fas fa-clipboard-list"></i>
                    <span>Admin Logs</span>
                    <i class="fas fa-chevron-right"></i>
                </a>
            @endif
            <a href="{{ route('superadmin.maddela.feedbacks.index') }}" class="panel-btn">
                <i class="fas fa-comments"></i>
                <span>View Feedbacks</span>
                <i class="fas fa-chevron-right"></i>
            </a>
            <div class="panel-btn system-info">
                <i class="fas fa-server"></i>
                <div class="info">
                    <span>System Status</span>
                    <span class="status online">All Systems Operational</span>
                </div>
            </div>
        </div>

        <div class="panel-footer">
            <button class="logout-btn" onclick="document.getElementById('logout-form').submit()">
                <i class="fas fa-sign-out-alt"></i>
                Logout
            </button>
            <button class="close-panel" id="closePanel">
                <i class="fas fa-times"></i>
                Close
            </button>
        </div>
    </div>

    <!-- ================= SIDEBAR ================= -->
    <nav class="sidebar">
        <div class="sidebar-menu">
            <a href="{{ route('superadmin.maddela.dashboard') }}" class="menu-item active">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('superadmin.maddela.virtual-tours.index') }}" class="menu-item">
                <i class="fas fa-vr-cardboard"></i>
                <span>Virtual Tours</span>
            </a>
            <a href="{{ route('superadmin.maddela.maptour.index') }}" class="menu-item">
                <i class="fas fa-map-marked-alt"></i>
                <span>Campus Map Tour</span>
            </a>
            <a href="{{ route('superadmin.maddela.feedbacks.index') }}" class="menu-item">
                <i class="fas fa-comments"></i>
                <span>Feedback</span>
                <span class="menu-badge" id="feedbackCount">{{ $feedbackStats['total'] ?? 0 }}</span>
            </a>
            <a href="{{ route('superadmin.maddela.contacts.index') }}" class="menu-item">
                <i class="fas fa-address-book"></i>
                <span>Contacts</span>
            </a>
            <a href="{{ route('superadmin.maddela.manageAdmins') }}" class="menu-item">
                <i class="fas fa-user-shield"></i>
                <span>Admin Management</span>
            </a>
            <a href="{{ route('superadmin.maddela.campus-gallery.index') }}" class="menu-item">
                <i class="fas fa-images"></i>
                <span>Manage Campus Gallery</span>
            </a>
            @if(Auth::user()->role === 'superadmin' || Auth::user()->role === 'maddela_superadmin')
                <a href="{{ route('superadmin.maddela.logs') }}" class="menu-item">
                    <i class="fas fa-clipboard-list"></i>
                    <span>Admin Logs</span>
                </a>
            @endif
        </div>

        <div class="sidebar-footer">
            <div class="system-status">
                <div class="status-indicator online"></div>
                <span>System Online</span>
            </div>
        </div>
    </nav>

    <!-- ================= MAIN CONTENT ================= -->
    <main class="main-content">

        <!-- Welcome Section -->
        <div class="welcome-section">
            <div class="welcome-text">
                <h1>Welcome back, {{ Auth::user()->name }}! 👋</h1>
                <p>Here's what's happening with QSU Maddela Virtual Tour today.</p>
            </div>
            <div class="date-display">
                <div class="current-date" id="currentDate"></div>
                <div class="current-time" id="currentTime"></div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="quick-stats">
            <div class="stat-card primary">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-info">
                    <h3 id="totalUsers">{{ $userStats['total'] ?? 0 }}</h3>
                    <p>Total Users</p>
                </div>
                <div class="stat-trend up">
                    <i class="fas fa-arrow-up"></i>
                    <span id="userIncrease">{{ $userStats['increase'] ?? '0%' }}</span>
                </div>
            </div>

            <div class="stat-card success">
                <div class="stat-icon">
                    <i class="fas fa-eye"></i>
                </div>
                <div class="stat-info">
                    <h3 id="totalViews">{{ $tourStats['total'] ?? 0 }}</h3>
                    <p>Tour Views</p>
                </div>
                <div class="stat-trend up">
                    <i class="fas fa-arrow-up"></i>
                    <span id="viewIncrease">{{ $tourStats['increase'] ?? '0%' }}</span>
                </div>
            </div>

            <div class="stat-card warning">
                <div class="stat-icon">
                    <i class="fas fa-comment-dots"></i>
                </div>
                <div class="stat-info">
                    <h3 id="totalFeedbacks">{{ $feedbackStats['total'] ?? 0 }}</h3>
                    <p>Total Feedbacks</p>
                </div>
                <div class="stat-trend up">
                    <i class="fas fa-arrow-up"></i>
                    <span id="feedbackIncrease">{{ $feedbackStats['increase'] ?? '0%' }}</span>
                </div>
            </div>

            <div class="stat-card danger">
                <div class="stat-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="stat-info">
                    <h3 id="pendingIssues">{{ $issueStats['total'] ?? 0 }}</h3>
                    <p>Pending Issues</p>
                </div>
                <div class="stat-trend down">
                    <i class="fas fa-arrow-down"></i>
                    <span id="issueDecrease">{{ $issueStats['decrease'] ?? '0%' }}</span>
                </div>
            </div>
        </div>

        <!-- Feedback Breakdown -->
        <div class="feedback-breakdown">
            <div class="breakdown-card">
                <div class="breakdown-header">
                    <h3><i class="fas fa-chart-pie"></i> Feedback Breakdown</h3>
                    <button class="refresh-btn" onclick="dashboardManager.refreshFeedbackStats()">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                </div>
                <div class="breakdown-content">
                    <div class="feedback-stat good">
                        <div class="stat-header">
                            <i class="fas fa-smile"></i>
                            <span>Good</span>
                        </div>
                        <div class="stat-value" id="goodFeedbackCount">{{ $feedbackStats['good'] ?? 0 }}</div>
                        <div class="stat-percentage" id="goodFeedbackPercent">{{ $feedbackStats['good_percent'] ?? '0%' }}</div>
                    </div>
                    <div class="feedback-stat average">
                        <div class="stat-header">
                            <i class="fas fa-meh"></i>
                            <span>Average</span>
                        </div>
                        <div class="stat-value" id="averageFeedbackCount">{{ $feedbackStats['average'] ?? 0 }}</div>
                        <div class="stat-percentage" id="averageFeedbackPercent">{{ $feedbackStats['average_percent'] ?? '0%' }}</div>
                    </div>
                    <div class="feedback-stat poor">
                        <div class="stat-header">
                            <i class="fas fa-frown"></i>
                            <span>Poor</span>
                        </div>
                        <div class="stat-value" id="poorFeedbackCount">{{ $feedbackStats['poor'] ?? 0 }}</div>
                        <div class="stat-percentage" id="poorFeedbackPercent">{{ $feedbackStats['poor_percent'] ?? '0%' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- System Overview -->
        <div class="system-overview">
            <div class="overview-card">
                <div class="overview-header">
                    <h3><i class="fas fa-tachometer-alt"></i> System Overview</h3>
                </div>
                <div class="overview-content">
                    <div class="overview-item">
                        <i class="fas fa-database"></i>
                        <div class="overview-info">
                            <span class="label">Database</span>
                            <span class="value online">Operational</span>
                        </div>
                    </div>
                    <div class="overview-item">
                        <i class="fas fa-server"></i>
                        <div class="overview-info">
                            <span class="label">Server</span>
                            <span class="value online">Running</span>
                        </div>
                    </div>
                    <div class="overview-item">
                        <i class="fas fa-shield-alt"></i>
                        <div class="overview-info">
                            <span class="label">Security</span>
                            <span class="value online">Protected</span>
                        </div>
                    </div>
                    <div class="overview-item">
                        <i class="fas fa-backup"></i>
                        <div class="overview-info">
                            <span class="label">Backup</span>
                            <span class="value online">Enabled</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Activity Logs -->
        <div class="activity-logs">
            <div class="logs-card">
                <div class="logs-header">
                    <h3><i class="fas fa-clipboard-list"></i> Recent Activity Logs</h3>
                    <a href="{{ route('superadmin.maddela.logs') }}" class="view-all-btn">
                        <i class="fas fa-external-link-alt"></i>
                        View All Logs
                    </a>
                </div>
                <div class="logs-content">
                    @forelse($logs ?? [] as $log)
                    <div class="log-item">
                        <div class="log-icon">
                            @if(str_contains($log->action, 'Login'))
                                <i class="fas fa-sign-in-alt text-green-500"></i>
                            @elseif(str_contains($log->action, 'Logout'))
                                <i class="fas fa-sign-out-alt text-red-500"></i>
                            @else
                                <i class="fas fa-cog text-blue-500"></i>
                            @endif
                        </div>
                        <div class="log-details">
                            <div class="log-action">{{ $log->action }}</div>
                            <div class="log-meta">
                                <span class="log-admin">{{ $log->name }}</span>
                                <span class="log-time">{{ $log->time->format('M d, Y H:i') }}</span>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="no-logs">
                        <i class="fas fa-clipboard-list"></i>
                        <p>No recent activity logs</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

    </main>

    <!-- Logout Form -->
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <script>
        // Enhanced dashboard manager
        const dashboardManager = {
            showNotifications: function() {
                alert('No new notifications');
            },

            refreshData: function() {
                location.reload();
            },

            toggleDarkMode: function() {
                document.body.classList.toggle('dark-mode');
                const toggleBtn = document.getElementById('darkModeToggle');
                const icon = toggleBtn.querySelector('i');
                if (document.body.classList.contains('dark-mode')) {
                    icon.className = 'fas fa-sun';
                    localStorage.setItem('darkMode', 'enabled');
                } else {
                    icon.className = 'fas fa-moon';
                    localStorage.setItem('darkMode', 'disabled');
                }
            },

            updateDateTime: function() {
                const now = new Date();
                const currentDate = document.getElementById('currentDate');
                const currentTime = document.getElementById('currentTime');

                if (currentDate) {
                    currentDate.textContent = now.toLocaleDateString('en-US', {
                        weekday: 'long',
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric'
                    });
                }

                if (currentTime) {
                    currentTime.textContent = now.toLocaleTimeString('en-US');
                }
            },

            refreshFeedbackStats: function() {
                fetch('/maddela/superadmin/dashboard/feedback-stats')
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Update sidebar badge
                            const feedbackCount = document.getElementById('feedbackCount');
                            if (feedbackCount) {
                                feedbackCount.textContent = data.total;
                            }

                            // Update quick stats
                            const totalFeedbacks = document.getElementById('totalFeedbacks');
                            const feedbackIncrease = document.getElementById('feedbackIncrease');
                            if (totalFeedbacks) totalFeedbacks.textContent = data.total;
                            if (feedbackIncrease) feedbackIncrease.textContent = data.increase;

                            // Update breakdown
                            const goodFeedbackCount = document.getElementById('goodFeedbackCount');
                            const goodFeedbackPercent = document.getElementById('goodFeedbackPercent');
                            const averageFeedbackCount = document.getElementById('averageFeedbackCount');
                            const averageFeedbackPercent = document.getElementById('averageFeedbackPercent');
                            const poorFeedbackCount = document.getElementById('poorFeedbackCount');
                            const poorFeedbackPercent = document.getElementById('poorFeedbackPercent');

                            if (goodFeedbackCount) goodFeedbackCount.textContent = data.good;
                            if (goodFeedbackPercent) goodFeedbackPercent.textContent = data.good_percent;
                            if (averageFeedbackCount) averageFeedbackCount.textContent = data.average;
                            if (averageFeedbackPercent) averageFeedbackPercent.textContent = data.average_percent;
                            if (poorFeedbackCount) poorFeedbackCount.textContent = data.poor;
                            if (poorFeedbackPercent) poorFeedbackPercent.textContent = data.poor_percent;

                            this.showNotification('Feedback stats updated!', 'success');
                        }
                    })
                    .catch(error => {
                        console.error('Error refreshing feedback stats:', error);
                        this.showNotification('Failed to update feedback stats', 'error');
                    });
            },

            showNotification: function(message, type) {
                // Create notification element
                const notification = document.createElement('div');
                notification.className = `notification ${type}`;
                notification.style.cssText = `
                    position: fixed;
                    top: 20px;
                    right: 20px;
                    padding: 12px 20px;
                    border-radius: 6px;
                    color: white;
                    font-weight: 500;
                    z-index: 10000;
                    transition: all 0.3s ease;
                    ${type === 'success' ? 'background: #10b981;' : ''}
                    ${type === 'error' ? 'background: #ef4444;' : ''}
                    ${type === 'info' ? 'background: #3b82f6;' : ''}
                `;
                notification.textContent = message;

                document.body.appendChild(notification);

                // Remove after 3 seconds
                setTimeout(() => {
                    notification.style.opacity = '0';
                    setTimeout(() => {
                        if (notification.parentElement) {
                            document.body.removeChild(notification);
                        }
                    }, 300);
                }, 3000);
            },

            init: function() {
                // Check for saved dark mode preference
                if (localStorage.getItem('darkMode') === 'enabled') {
                    document.body.classList.add('dark-mode');
                    const toggleBtn = document.getElementById('darkModeToggle');
                    if (toggleBtn) {
                        toggleBtn.querySelector('i').className = 'fas fa-sun';
                    }
                }

                // Initialize date/time
                this.updateDateTime();
                setInterval(() => this.updateDateTime(), 1000);

                // Auto-refresh feedback stats every 30 seconds
                setInterval(() => {
                    this.refreshFeedbackStats();
                }, 30000);
            }
        };

        // Profile panel functionality
        document.addEventListener('DOMContentLoaded', function() {
            const profileToggle = document.getElementById('profileToggle');
            const profilePanel = document.getElementById('profilePanel');
            const closePanel = document.getElementById('closePanel');

            if (profileToggle && profilePanel && closePanel) {
                profileToggle.addEventListener('click', function() {
                    profilePanel.classList.toggle('active');
                });

                closePanel.addEventListener('click', function() {
                    profilePanel.classList.remove('active');
                });

                // Close panel when clicking outside
                document.addEventListener('click', function(event) {
                    if (!profileToggle.contains(event.target) && !profilePanel.contains(event.target)) {
                        profilePanel.classList.remove('active');
                    }
                });
            }

            // Initialize dashboard manager
            dashboardManager.init();
        });
    </script>

</body>
</html>
