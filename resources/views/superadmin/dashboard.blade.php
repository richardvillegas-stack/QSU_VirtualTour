@extends('layouts.superadmin')

@section('title', 'Dashboard - QSU Cabarroguis')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/cabarroguis/superadmin_dashboard.css') }}">
<link rel="stylesheet" href="{{ asset('css/cabarroguis/SuperAdminNavigateTour.css') }}">
@endsection

@section('content')
        
        <!-- Welcome Section -->
        <div class="welcome-section">
            <div class="welcome-text">
                <h1>Welcome back, Super Admin! 👋</h1>
                <p>Here's what's happening with QSU Cabarroguis Virtual Tour today.</p>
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
                    <h3 id="totalUsers">{{ isset($userStats) && is_array($userStats) && isset($userStats['total']) ? $userStats['total'] : 0 }}</h3>
                    <p>Total Users</p>
                </div>
                <div class="stat-trend up">
                    <i class="fas fa-arrow-up"></i>
                    <span id="userIncrease">{{ isset($userStats) && is_array($userStats) && isset($userStats['increase']) ? $userStats['increase'] : '0%' }}</span>
                </div>
            </div>

            <div class="stat-card success">
                <div class="stat-icon">
                    <i class="fas fa-eye"></i>
                </div>
                <div class="stat-info">
                    <h3 id="totalViews">{{ isset($tourStats) && is_array($tourStats) && isset($tourStats['total']) ? $tourStats['total'] : 0 }}</h3>
                    <p>Tour Views</p>
                </div>
                <div class="stat-trend up">
                    <i class="fas fa-arrow-up"></i>
                    <span id="viewIncrease">{{ isset($tourStats) && is_array($tourStats) && isset($tourStats['increase']) ? $tourStats['increase'] : '0%' }}</span>
                </div>
            </div>

            <div class="stat-card warning">
                <div class="stat-icon">
                    <i class="fas fa-comment-dots"></i>
                </div>
                <div class="stat-info">
                    <h3 id="totalFeedbacks">{{ isset($feedbackStats) && is_array($feedbackStats) && isset($feedbackStats['total']) ? $feedbackStats['total'] : 0 }}</h3>
                    <p>Total Feedbacks</p>
                </div>
                <div class="stat-trend up">
                    <i class="fas fa-arrow-up"></i>
                    <span id="feedbackIncrease">{{ isset($feedbackStats) && is_array($feedbackStats) && isset($feedbackStats['increase']) ? $feedbackStats['increase'] : '0%' }}</span>
                </div>
            </div>

            <div class="stat-card danger">
                <div class="stat-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="stat-info">
                    <h3 id="pendingIssues">{{ isset($issueStats) && is_array($issueStats) && isset($issueStats['total']) ? $issueStats['total'] : 0 }}</h3>
                    <p>Pending Issues</p>
                </div>
                <div class="stat-trend down">
                    <i class="fas fa-arrow-down"></i>
                    <span id="issueDecrease">{{ isset($issueStats) && is_array($issueStats) && isset($issueStats['decrease']) ? $issueStats['decrease'] : '0%' }}</span>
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
                        <div class="stat-value" id="goodFeedbackCount">{{ isset($feedbackStats) && is_array($feedbackStats) && isset($feedbackStats['good']) ? $feedbackStats['good'] : 0 }}</div>
                        <div class="stat-percentage" id="goodFeedbackPercent">{{ isset($feedbackStats) && is_array($feedbackStats) && isset($feedbackStats['good_percent']) ? $feedbackStats['good_percent'] : '0%' }}</div>
                    </div>
                    <div class="feedback-stat average">
                        <div class="stat-header">
                            <i class="fas fa-meh"></i>
                            <span>Average</span>
                        </div>
                        <div class="stat-value" id="averageFeedbackCount">{{ isset($feedbackStats) && is_array($feedbackStats) && isset($feedbackStats['average']) ? $feedbackStats['average'] : 0 }}</div>
                        <div class="stat-percentage" id="averageFeedbackPercent">{{ isset($feedbackStats) && is_array($feedbackStats) && isset($feedbackStats['average_percent']) ? $feedbackStats['average_percent'] : '0%' }}</div>
                    </div>
                    <div class="feedback-stat poor">
                        <div class="stat-header">
                            <i class="fas fa-frown"></i>
                            <span>Poor</span>
                        </div>
                        <div class="stat-value" id="poorFeedbackCount">{{ isset($feedbackStats) && is_array($feedbackStats) && isset($feedbackStats['poor']) ? $feedbackStats['poor'] : 0 }}</div>
                        <div class="stat-percentage" id="poorFeedbackPercent">{{ isset($feedbackStats) && is_array($feedbackStats) && isset($feedbackStats['poor_percent']) ? $feedbackStats['poor_percent'] : '0%' }}</div>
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
                    <a href="{{ route('superadmin.logs') }}" class="view-all-btn">
                        <i class="fas fa-external-link-alt"></i>
                        View All Logs
                    </a>
                </div>
                <div class="logs-content">
                    @forelse($logs ?? [] as $log)
                    <div class="log-item">
                        <div class="log-icon">
                            @if(str_contains($log->action, 'Login'))
                                <i class="fas fa-sign-in-alt" style="color: #10b981;"></i>
                            @elseif(str_contains($log->action, 'Logout'))
                                <i class="fas fa-sign-out-alt" style="color: #ef4444;"></i>
                            @else
                                <i class="fas fa-cog" style="color: #3b82f6;"></i>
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

    <!-- Profile Panel (Hidden by default) -->
    <div class="profile-panel" id="profilePanel">
        <div class="panel-header">
            <img src="https://ui-avatars.com/api/?name=Super+Admin&background=4361ee&color=fff"
                 alt="Profile" id="panelProfilePic">
            <h3>Super Admin</h3>
            <p>Super Administrator</p>
            <div class="profile-stats">
                <div class="stat">
                    <span class="number" id="loginCount">0</span>
                    <span class="label">Logins</span>
                </div>
                <div class="stat">
                    <span class="number" id="feedbackCount">0</span>
                    <span class="label">Feedbacks</span>
                </div>
            </div>
        </div>
        
        <div class="panel-actions">
            <a href="{{ route('superadmin.manageAdmins') }}" class="panel-btn">
                <i class="fas fa-users-cog"></i>
                <span>Manage Admins</span>
            </a>
            <a href="{{ route('superadmin.logs') }}" class="panel-btn">
                <i class="fas fa-history"></i>
                <span>View Logs</span>
            </a>
            <a href="{{ route('superadmin.feedbacks.index') }}" class="panel-btn">
                <i class="fas fa-comments"></i>
                <span>Feedbacks</span>
            </a>
            <button class="panel-btn" onclick="dashboardManager.toggleDarkMode()">
                <i class="fas fa-moon"></i>
                <span>Toggle Dark Mode</span>
            </button>
        </div>
        
        <div class="panel-footer">
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </button>
            </form>
            <button class="close-panel" id="closePanel">
                <i class="fas fa-times"></i>
                Close Panel
            </button>
        </div>
    </div>
@endsection

@section('page-scripts')
<script src="{{ asset('js/cabarroguis/superadmin_dashboard.js') }}"></script>
@endsection