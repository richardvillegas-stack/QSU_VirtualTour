/**
 * QSU Cabarroguis SuperAdmin Dashboard - Complete Dashboard Manager
 * Consolidated version with all features
 */

class DashboardManager {
    constructor() {
        this.charts = {};
        this.data = {
            users: 0,
            views: 0,
            feedbacks: 0,
            issues: 0,
            feedbackBreakdown: {
                good: 0,
                average: 0,
                poor: 0
            },
            recentActivities: []
        };
        this.isDarkMode = false;
        this.refreshInterval = null;
        this.notifications = [];
        this.isInitialized = false;
        
        this.init();
    }
    
    /**
     * Initialize the dashboard
     */
    async init() {
        if (this.isInitialized) return;
        
        console.log('🚀 Initializing QSU Cabarroguis SuperAdmin Dashboard...');
        
        try {
            this.loadThemePreference();
            this.initializeEventListeners();
            this.initializeClock();
            await this.loadDashboardData();
            this.startRealTimeUpdates();
            this.checkSystemStatus();
            this.loadNotifications();
            this.initializeCharts();
            
            // Show welcome message
            setTimeout(() => {
                this.showNotification('Welcome to QSU Cabarroguis Admin Panel!', 'success');
            }, 1000);
            
            this.isInitialized = true;
        } catch (error) {
            console.error('Error initializing dashboard:', error);
            this.showNotification('Failed to initialize dashboard. Please refresh the page.', 'error');
        }
    }
    
    /**
     * Load theme preference from localStorage
     */
    loadThemePreference() {
        const savedTheme = localStorage.getItem('dashboardTheme');
        this.isDarkMode = savedTheme === 'dark';
        this.applyTheme();
    }
    
    /**
     * Apply current theme
     */
    applyTheme() {
        const darkModeToggle = document.getElementById('darkModeToggle');
        
        if (this.isDarkMode) {
            document.documentElement.setAttribute('data-theme', 'dark');
            document.body.classList.add('dark-theme');
            if (darkModeToggle) {
                const icon = darkModeToggle.querySelector('i');
                if (icon) icon.className = 'fas fa-sun';
            }
        } else {
            document.documentElement.removeAttribute('data-theme');
            document.body.classList.remove('dark-theme');
            if (darkModeToggle) {
                const icon = darkModeToggle.querySelector('i');
                if (icon) icon.className = 'fas fa-moon';
            }
        }
        
        localStorage.setItem('dashboardTheme', this.isDarkMode ? 'dark' : 'light');
    }
    
    /**
     * Initialize event listeners
     */
    initializeEventListeners() {
        // Profile panel toggle
        const profileToggle = document.getElementById('profileToggle');
        const closePanel = document.getElementById('closePanel');
        const profilePanel = document.getElementById('profilePanel');
        
        if (profileToggle && profilePanel && closePanel) {
            profileToggle.addEventListener('click', (e) => {
                e.stopPropagation();
                profilePanel.classList.toggle('active');
            });
            
            closePanel.addEventListener('click', () => {
                profilePanel.classList.remove('active');
            });
            
            // Close panel when clicking outside
            document.addEventListener('click', (e) => {
                if (!profilePanel.contains(e.target) && !profileToggle.contains(e.target)) {
                    profilePanel.classList.remove('active');
                }
            });
        }
        
        // Initialize sidebar toggle with enhanced UX
        this.initializeSidebarToggle();
        
        // Refresh button
        const refreshBtn = document.querySelector('.refresh-btn');
        if (refreshBtn) {
            refreshBtn.addEventListener('click', () => this.refreshFeedbackStats());
        }

        // Card click effects
        document.querySelectorAll('.stat-card').forEach(card => {
            card.addEventListener('click', (e) => {
                if (!e.target.closest('a')) {
                    card.style.transform = 'scale(0.98)';
                    setTimeout(() => {
                        card.style.transform = '';
                    }, 150);
                }
            });
        });
        
        // Add animation to stat cards on load
        setTimeout(() => {
            document.querySelectorAll('.stat-card').forEach((card, index) => {
                card.style.animationDelay = `${index * 100}ms`;
                card.classList.add('animate-in');
            });
        }, 300);
    }
    
    /**
     * Initialize charts
     */
    initializeCharts() {
        // Initialize feedback breakdown chart if canvas exists
        const feedbackChartCanvas = document.getElementById('feedbackChart');
        if (feedbackChartCanvas && typeof Chart !== 'undefined') {
            this.initializeFeedbackChart();
        }
        
        // Initialize user activity chart if canvas exists
        const activityChartCanvas = document.getElementById('activityChart');
        if (activityChartCanvas && typeof Chart !== 'undefined') {
            this.initializeActivityChart();
        }
    }
    
    /**
     * Initialize feedback breakdown chart
     */
    initializeFeedbackChart() {
        const ctx = document.getElementById('feedbackChart').getContext('2d');
        const breakdown = this.data.feedbackBreakdown;
        
        this.charts.feedback = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Good', 'Average', 'Poor'],
                datasets: [{
                    data: [breakdown.good, breakdown.average, breakdown.poor],
                    backgroundColor: [
                        'rgba(16, 185, 129, 0.8)',
                        'rgba(245, 158, 11, 0.8)',
                        'rgba(239, 68, 68, 0.8)'
                    ],
                    borderColor: [
                        'rgb(16, 185, 129)',
                        'rgb(245, 158, 11)',
                        'rgb(239, 68, 68)'
                    ],
                    borderWidth: 2,
                    hoverOffset: 15
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true,
                            color: this.isDarkMode ? '#e9ecef' : '#374151'
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = Math.round((context.raw / total) * 100);
                                label += context.raw + ' (' + percentage + '%)';
                                return label;
                            }
                        }
                    }
                },
                cutout: '65%'
            }
        });
    }
    
    /**
     * Initialize user activity chart
     */
    initializeActivityChart() {
        const ctx = document.getElementById('activityChart').getContext('2d');
        const days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
        const activityData = [65, 78, 85, 92, 88, 72, 95];
        
        this.charts.activity = new Chart(ctx, {
            type: 'line',
            data: {
                labels: days,
                datasets: [{
                    label: 'User Activity',
                    data: activityData,
                    borderColor: 'rgb(37, 99, 235)',
                    backgroundColor: 'rgba(37, 99, 235, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: 'rgb(37, 99, 235)',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            color: this.isDarkMode ? '#e9ecef' : '#374151',
                            font: {
                                size: 12
                            }
                        }
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        backgroundColor: this.isDarkMode ? 'rgba(0, 0, 0, 0.8)' : 'rgba(255, 255, 255, 0.9)',
                        titleColor: this.isDarkMode ? '#e9ecef' : '#374151',
                        bodyColor: this.isDarkMode ? '#e9ecef' : '#374151',
                        borderColor: 'rgba(37, 99, 235, 0.2)',
                        borderWidth: 1
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: this.isDarkMode ? 'rgba(255, 255, 255, 0.1)' : 'rgba(0, 0, 0, 0.1)'
                        },
                        ticks: {
                            color: this.isDarkMode ? '#e9ecef' : '#374151'
                        }
                    },
                    x: {
                        grid: {
                            color: this.isDarkMode ? 'rgba(255, 255, 255, 0.1)' : 'rgba(0, 0, 0, 0.1)'
                        },
                        ticks: {
                            color: this.isDarkMode ? '#e9ecef' : '#374151'
                        }
                    }
                }
            }
        });
    }
    
    /**
     * Initialize real-time clock
     */
    initializeClock() {
        const updateClock = () => {
            const now = new Date();
            const currentDate = document.getElementById('currentDate');
            const currentTime = document.getElementById('currentTime');
            
            if (currentDate) {
                const options = {
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                };
                currentDate.textContent = now.toLocaleDateString('en-US', options);
            }
            
            if (currentTime) {
                currentTime.textContent = now.toLocaleTimeString('en-US', {
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit'
                });
            }
        };
        
        updateClock();
        setInterval(updateClock, 1000);
    }
    
    /**
     * Load dashboard data
     */
    async loadDashboardData() {
        try {
            this.showLoadingState();
            
            // Fetch stats from API
            const statsData = await this.fetchStatsData();
            this.data = { ...this.data, ...statsData };
            
            this.updateStatistics();
            this.updateFeedbackBreakdown();
            this.updateRecentActivities();
            this.updateSystemStatus({ status: 'operational' });
            
            this.hideLoadingState();
            
            this.showNotification('Dashboard loaded successfully!', 'success');
            
        } catch (error) {
            console.error('Error loading dashboard data:', error);
            this.showNotification('Failed to load dashboard data. Using fallback data.', 'error');
            
            // Use fallback data
            this.data = {
                users: 1227,
                views: 8351,
                feedbacks: 155,
                issues: 3,
                feedbackBreakdown: {
                    good: 85,
                    average: 45,
                    poor: 25
                },
                recentActivities: [
                    { id: 1, user: 'John Doe', action: 'Viewed Virtual Tour', time: '5 min ago', type: 'view' },
                    { id: 2, user: 'Jane Smith', action: 'Submitted Feedback', time: '15 min ago', type: 'feedback' },
                    { id: 3, user: 'Admin User', action: 'Updated Campus Gallery', time: '1 hour ago', type: 'update' },
                    { id: 4, user: 'Robert Johnson', action: 'Registered Account', time: '2 hours ago', type: 'register' }
                ]
            };
            
            this.updateStatistics();
            this.updateFeedbackBreakdown();
            this.updateRecentActivities();
            this.hideLoadingState();
        }
    }
    
    /**
     * Fetch statistics data from API
     */
    async fetchStatsData() {
        try {
            // Use relative URL for API endpoint
            const response = await fetch('/api/dashboard/stats', {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            
            if (!response.ok) {
                throw new Error(`Failed to fetch stats: ${response.status}`);
            }
            
            const data = await response.json();
            
            // Ensure data has expected structure
            return {
                users: data.users || 0,
                views: data.views || 0,
                feedbacks: data.feedbacks || 0,
                issues: data.issues || 0,
                feedbackBreakdown: data.feedbackBreakdown || {
                    good: 0,
                    average: 0,
                    poor: 0
                },
                recentActivities: data.recentActivities || []
            };
            
        } catch (error) {
            console.error('Error fetching stats:', error);
            throw error;
        }
    }
    
    /**
     * Update statistics display
     */
    updateStatistics() {
        const elements = {
            totalUsers: document.getElementById('totalUsers'),
            totalViews: document.getElementById('totalViews'),
            totalFeedbacks: document.getElementById('totalFeedbacks'),
            pendingIssues: document.getElementById('pendingIssues'),
            userIncrease: document.getElementById('userIncrease'),
            viewIncrease: document.getElementById('viewIncrease'),
            feedbackIncrease: document.getElementById('feedbackIncrease'),
            issueDecrease: document.getElementById('issueDecrease'),
            loginCount: document.getElementById('loginCount'),
            feedbackCount: document.getElementById('feedbackCount'),
            feedbackBadge: document.getElementById('feedbackBadge')
        };
        
        // Update main stats with animation
        this.animateValue(elements.totalUsers, 0, this.data.users, 1000);
        this.animateValue(elements.totalViews, 0, this.data.views, 1000);
        this.animateValue(elements.totalFeedbacks, 0, this.data.feedbacks, 1000);
        this.animateValue(elements.pendingIssues, 0, this.data.issues, 1000);
        
        // Update trends (mock data - replace with actual calculations)
        if (elements.userIncrease) elements.userIncrease.textContent = '12%';
        if (elements.viewIncrease) elements.viewIncrease.textContent = '8%';
        if (elements.feedbackIncrease) elements.feedbackIncrease.textContent = '15%';
        if (elements.issueDecrease) elements.issueDecrease.textContent = '5%';
        
        // Update profile panel stats
        if (elements.loginCount) elements.loginCount.textContent = Math.floor(this.data.users / 50);
        if (elements.feedbackCount) elements.feedbackCount.textContent = this.data.feedbacks;
        
        // Update sidebar badge
        if (elements.feedbackBadge) {
            elements.feedbackBadge.textContent = this.data.feedbacks;
            if (this.data.feedbacks > 0) {
                elements.feedbackBadge.style.display = 'flex';
            }
        }
    }
    
    /**
     * Update feedback breakdown display
     */
    updateFeedbackBreakdown() {
        const breakdown = this.data.feedbackBreakdown;
        const total = breakdown.good + breakdown.average + breakdown.poor;
        
        const elements = {
            goodCount: document.getElementById('goodFeedbackCount'),
            goodPercent: document.getElementById('goodFeedbackPercent'),
            averageCount: document.getElementById('averageFeedbackCount'),
            averagePercent: document.getElementById('averageFeedbackPercent'),
            poorCount: document.getElementById('poorFeedbackCount'),
            poorPercent: document.getElementById('poorFeedbackPercent')
        };
        
        // Animate counts
        if (elements.goodCount) this.animateValue(elements.goodCount, 0, breakdown.good, 800);
        if (elements.averageCount) this.animateValue(elements.averageCount, 0, breakdown.average, 800);
        if (elements.poorCount) this.animateValue(elements.poorCount, 0, breakdown.poor, 800);
        
        // Calculate and update percentages
        if (elements.goodPercent && total > 0) {
            const percent = Math.round((breakdown.good / total) * 100);
            elements.goodPercent.textContent = `${percent}%`;
        }
        if (elements.averagePercent && total > 0) {
            const percent = Math.round((breakdown.average / total) * 100);
            elements.averagePercent.textContent = `${percent}%`;
        }
        if (elements.poorPercent && total > 0) {
            const percent = Math.round((breakdown.poor / total) * 100);
            elements.poorPercent.textContent = `${percent}%`;
        }
        
        // Update chart if it exists
        if (this.charts.feedback) {
            this.charts.feedback.data.datasets[0].data = [breakdown.good, breakdown.average, breakdown.poor];
            this.charts.feedback.update();
        }
    }
    
    /**
     * Update recent activities
     */
    updateRecentActivities() {
        const activitiesContainer = document.getElementById('recentActivities');
        if (!activitiesContainer || !this.data.recentActivities) return;
        
        const activities = this.data.recentActivities.slice(0, 5); // Show only 5 most recent
        
        activitiesContainer.innerHTML = activities.map(activity => `
            <div class="activity-item">
                <div class="activity-avatar ${activity.type}">
                    <i class="fas fa-${this.getActivityIcon(activity.type)}"></i>
                </div>
                <div class="activity-content">
                    <p><strong>${activity.user}</strong> ${activity.action}</p>
                    <span class="activity-time">${activity.time}</span>
                </div>
            </div>
        `).join('');
    }
    
    /**
     * Get activity icon based on type
     */
    getActivityIcon(type) {
        const icons = {
            view: 'eye',
            feedback: 'comment',
            update: 'sync',
            register: 'user-plus'
        };
        return icons[type] || 'info-circle';
    }
    
    /**
     * Animate value changes
     */
    animateValue(element, start, end, duration) {
        if (!element) return;
        
        let startTimestamp = null;
        const step = (timestamp) => {
            if (!startTimestamp) startTimestamp = timestamp;
            const progress = Math.min((timestamp - startTimestamp) / duration, 1);
            const value = Math.floor(progress * (end - start) + start);
            element.textContent = this.formatNumber(value);
            
            if (progress < 1) {
                window.requestAnimationFrame(step);
            }
        };
        
        window.requestAnimationFrame(step);
    }
    
    /**
     * Format number with commas
     */
    formatNumber(num) {
        return num.toLocaleString('en-US');
    }
    
    /**
     * Refresh feedback statistics
     */
    async refreshFeedbackStats() {
        const refreshBtn = document.querySelector('.refresh-btn');
        if (refreshBtn) {
            const icon = refreshBtn.querySelector('i');
            if (icon) icon.classList.add('fa-spin');
        }
        
        try {
            // Simulate API call
            await new Promise(resolve => setTimeout(resolve, 1500));
            
            // Update with new random data for demo
            this.data.feedbackBreakdown = {
                good: this.getRandomInt(60, 85),
                average: this.getRandomInt(20, 45),
                poor: this.getRandomInt(5, 25)
            };
            
            this.updateFeedbackBreakdown();
            this.showNotification('Feedback stats updated!', 'success');
            
        } catch (error) {
            console.error('Error refreshing feedback stats:', error);
            this.showNotification('Failed to update feedback stats', 'error');
        } finally {
            if (refreshBtn) {
                const icon = refreshBtn.querySelector('i');
                if (icon) {
                    setTimeout(() => {
                        icon.classList.remove('fa-spin');
                    }, 300);
                }
            }
        }
    }
    
    /**
     * Start real-time updates with improved error handling and debouncing
     */
    startRealTimeUpdates() {
        // Clear any existing interval
        if (this.refreshInterval) {
            clearInterval(this.refreshInterval);
        }
        
        let isUpdating = false;
        
        // Update statistics every 30 seconds with debouncing
        this.refreshInterval = setInterval(() => {
            if (!isUpdating) {
                isUpdating = true;
                this.updateLiveStatistics()
                    .then(() => {
                        // Success - data updated
                    })
                    .catch(err => {
                        console.error('Error updating live statistics:', err);
                    })
                    .finally(() => {
                        isUpdating = false;
                    });
            }
        }, 30000);
        
        // Check system status every minute with error handling
        setInterval(() => {
            this.checkSystemStatus()
                .catch(err => {
                    console.error('Error checking system status:', err);
                });
        }, 60000);
    }
    
    /**
     * Update live statistics with smooth animations
     */
    async updateLiveStatistics() {
        try {
            const statsData = await this.fetchStatsData();
            
            // Animate stat value changes
            const oldData = { ...this.data };
            this.data = { ...this.data, ...statsData };
            
            // Update with fade animation
            this.updateStatisticsWithAnimation(oldData);
            
            // Update charts if they exist
            if (this.charts.feedback) {
                this.updateFeedbackBreakdownWithTransition();
            }
            
        } catch (error) {
            console.error('Error updating live statistics:', error);
            throw error;
        }
    }
    
    /**
     * Update statistics with smooth fade animation
     */
    updateStatisticsWithAnimation(oldData) {
        const statBoxes = document.querySelectorAll('.stat-card');
        statBoxes.forEach((box, index) => {
            const valueElement = box.querySelector('.stat-value');
            if (valueElement) {
                // Add fade-out effect
                valueElement.style.transition = 'opacity 0.3s cubic-bezier(0.34, 1.56, 0.64, 1)';
                valueElement.style.opacity = '0.6';
                
                // Update value after fade
                setTimeout(() => {
                    valueElement.style.opacity = '1';
                }, 150);
            }
        });
    }
    
    /**
     * Update feedback breakdown with smooth chart transition
     */
    updateFeedbackBreakdownWithTransition() {
        if (this.charts.feedback && this.data.feedbackBreakdown) {
            // Smooth chart update with animation
            this.charts.feedback.data.datasets[0].data = [
                this.data.feedbackBreakdown.good || 0,
                this.data.feedbackBreakdown.average || 0,
                this.data.feedbackBreakdown.poor || 0
            ];
            
            // Use 'none' mode to avoid animation reset
            this.charts.feedback.update('none');
        }
    }
    
    /**
     * Check system status
     */
    async checkSystemStatus() {
        try {
            const status = await this.fetchSystemStatus();
            this.updateSystemStatus(status);
        } catch (error) {
            console.error('Error checking system status:', error);
        }
    }
    
    /**
     * Fetch system status
     */
    async fetchSystemStatus() {
        return new Promise((resolve) => {
            setTimeout(() => {
                resolve({
                    status: 'operational',
                    lastCheck: new Date().toISOString()
                });
            }, 500);
        });
    }
    
    /**
     * Update system status display
     */
    updateSystemStatus(status) {
        const statusElements = document.querySelectorAll('.system-status .status');
        statusElements.forEach(element => {
            if (element.classList.contains('status')) {
                element.textContent = status.status === 'operational' ? 'All Systems Operational' : 'System Issues';
                element.className = `status ${status.status}`;
            }
        });
    }
    
    /**
     * Load notifications
     */
    async loadNotifications() {
        try {
            // Mock notifications for demo
            this.notifications = [
                { id: 1, title: 'New Feedback Received', message: 'User submitted feedback for Campus Tour', time: '5 min ago', type: 'info' },
                { id: 2, title: 'System Update', message: 'Scheduled maintenance on Sunday', time: '1 hour ago', type: 'warning' },
                { id: 3, title: 'New User Registered', message: '3 new users joined today', time: '2 hours ago', type: 'success' }
            ];
            
            this.updateNotificationBadge();
            
        } catch (error) {
            console.error('Error loading notifications:', error);
        }
    }
    
    /**
     * Update notification badge
     */
    updateNotificationBadge() {
        const badge = document.getElementById('notificationBadge');
        if (badge && this.notifications.length > 0) {
            badge.textContent = this.notifications.length;
            badge.style.display = 'flex';
        }
    }
    
    /**
     * Show notifications
     */
    showNotifications() {
        if (this.notifications.length > 0) {
            const notificationList = this.notifications.map(n => 
                `• ${n.title}: ${n.message} (${n.time})`
            ).join('\n');
            
            this.showNotification(`You have ${this.notifications.length} new notifications`, 'info');
            
            // In a real app, you would show a proper notifications panel
            setTimeout(() => {
                if (confirm(`View ${this.notifications.length} notifications?\n\n${notificationList}`)) {
                    // Navigate to notifications page or open modal
                    console.log('Opening notifications panel...');
                }
            }, 100);
        } else {
            this.showNotification('No new notifications', 'info');
        }
    }
    
    /**
     * Show notification toast
     */
    showNotification(message, type = 'info') {
        // Remove existing notifications
        const existingNotifications = document.querySelectorAll('.dashboard-notification');
        existingNotifications.forEach(notification => {
            notification.style.opacity = '0';
            notification.style.transform = 'translateY(-20px)';
            setTimeout(() => notification.remove(), 300);
        });
        
        // Create notification element
        const notification = document.createElement('div');
        notification.className = `dashboard-notification ${type}`;
        notification.innerHTML = `
            <i class="fas fa-${this.getNotificationIcon(type)}"></i>
            <span>${message}</span>
            <button class="notification-close">
                <i class="fas fa-times"></i>
            </button>
        `;
        
        // Add styles for notification
        const style = document.createElement('style');
        style.textContent = `
            .dashboard-notification {
                position: fixed;
                top: 100px;
                right: 30px;
                background: white;
                color: #374151;
                padding: 15px 20px;
                border-radius: 8px;
                box-shadow: 0 4px 20px rgba(0,0,0,0.15);
                display: flex;
                align-items: center;
                gap: 12px;
                z-index: 9999;
                max-width: 350px;
                animation: slideInRight 0.3s ease-out forwards;
                border-left: 4px solid var(--${type}-color);
            }
            
            .dark-theme .dashboard-notification {
                background: #2c3e50;
                color: #e9ecef;
            }
            
            .dashboard-notification.success { border-left-color: var(--success-color); }
            .dashboard-notification.error { border-left-color: var(--accent-color); }
            .dashboard-notification.warning { border-left-color: var(--warning-color); }
            .dashboard-notification.info { border-left-color: var(--info-color); }
            
            .dashboard-notification i {
                font-size: 18px;
            }
            
            .dashboard-notification span {
                flex: 1;
                font-size: 14px;
                font-weight: 500;
            }
            
            .dashboard-notification .notification-close {
                background: none;
                border: none;
                color: inherit;
                cursor: pointer;
                opacity: 0.7;
                transition: opacity 0.2s;
                padding: 5px;
                border-radius: 4px;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            
            .dashboard-notification .notification-close:hover {
                opacity: 1;
                background: rgba(0,0,0,0.05);
            }
            
            .dark-theme .dashboard-notification .notification-close:hover {
                background: rgba(255,255,255,0.1);
            }
            
            @keyframes slideInRight {
                from {
                    opacity: 0;
                    transform: translateX(100%);
                }
                to {
                    opacity: 1;
                    transform: translateX(0);
                }
            }
        `;
        document.head.appendChild(style);
        
        // Add close event
        const closeBtn = notification.querySelector('.notification-close');
        closeBtn.addEventListener('click', () => {
            notification.style.opacity = '0';
            notification.style.transform = 'translateY(-20px)';
            setTimeout(() => {
                if (notification.parentElement) {
                    notification.remove();
                }
            }, 300);
        });
        
        // Add to page
        document.body.appendChild(notification);
        
        // Auto-remove after 5 seconds
        setTimeout(() => {
            if (notification.parentElement) {
                notification.style.opacity = '0';
                notification.style.transform = 'translateY(-20px)';
                setTimeout(() => {
                    if (notification.parentElement) {
                        notification.remove();
                    }
                }, 300);
            }
        }, 5000);
    }
    
    /**
     * Get notification icon based on type
     */
    getNotificationIcon(type) {
        const icons = {
            success: 'check-circle',
            error: 'exclamation-circle',
            warning: 'exclamation-triangle',
            info: 'info-circle'
        };
        return icons[type] || 'info-circle';
    }
    
    /**
     * Toggle dark mode
     */
    toggleDarkMode() {
        this.isDarkMode = !this.isDarkMode;
        this.applyTheme();
        
        // Update charts if they exist
        if (this.charts.feedback) {
            this.charts.feedback.destroy();
            this.initializeFeedbackChart();
        }
        if (this.charts.activity) {
            this.charts.activity.destroy();
            this.initializeActivityChart();
        }
        
        const message = this.isDarkMode ? 
            'Dark mode enabled' : 
            'Light mode enabled';
        
        this.showNotification(message, 'info');
    }
    
    /**
     * Refresh all data
     */
    async refreshData() {
        const refreshBtn = document.querySelector('.action-btn .fa-sync-alt');
        if (refreshBtn) {
            refreshBtn.classList.add('fa-spin');
            setTimeout(() => {
                refreshBtn.classList.remove('fa-spin');
            }, 1000);
        }
        
        this.showNotification('Refreshing dashboard data...', 'info');
        await this.loadDashboardData();
    }
    
    /**
     * Show loading state
     */
    showLoadingState() {
        document.body.classList.add('loading');
        
        // Add loading indicator to stats cards
        document.querySelectorAll('.stat-info h3').forEach(el => {
            if (el.textContent === '0') {
                const spinner = document.createElement('span');
                spinner.className = 'loading-spinner';
                el.innerHTML = '';
                el.appendChild(spinner);
            }
        });
    }
    
    /**
     * Hide loading state
     */
    hideLoadingState() {
        document.body.classList.remove('loading');
        
        // Remove loading spinners
        document.querySelectorAll('.loading-spinner').forEach(el => {
            el.remove();
        });
    }
    
    /**
     * Generate random integer (for demo purposes)
     */
    getRandomInt(min, max) {
        return Math.floor(Math.random() * (max - min + 1)) + min;
    }
    
    /**
     * Clean up resources
     */
    destroy() {
        if (this.refreshInterval) {
            clearInterval(this.refreshInterval);
        }
        
        // Destroy charts
        Object.values(this.charts).forEach(chart => {
            if (chart && chart.destroy) {
                chart.destroy();
            }
        });
        
        // Remove all notifications
        document.querySelectorAll('.dashboard-notification').forEach(n => n.remove());
        
        this.isInitialized = false;
        console.log('Dashboard manager cleaned up');
    }
    
    /**
     * Initialize sidebar toggle with slide-in/out animation and floating toggle
     */
    initializeSidebarToggle() {
        const hamburger = document.querySelector('.hamburger-toggle');
        const floatingToggle = document.getElementById('sidebarToggleFloating');
        const sidebar = document.querySelector('.sidebar');
        const mobileHamburger = document.getElementById('mobileHamburgerToggle');
        
        // Built-in hamburger toggle (inside sidebar header)
        if (hamburger) {
            hamburger.addEventListener('click', (e) => {
                e.stopPropagation();
                this.hideSidebar();
                
                // Add spring animation to hamburger
                hamburger.style.animation = 'none';
                setTimeout(() => {
                    hamburger.style.animation = 'pulse 0.4s cubic-bezier(0.34, 1.56, 0.64, 1)';
                }, 10);
            });
        }
        
        // Floating toggle button (appears when sidebar is hidden)
        if (floatingToggle) {
            floatingToggle.addEventListener('click', (e) => {
                e.stopPropagation();
                this.showSidebar();
                
                // Add spring animation to floating toggle
                floatingToggle.style.animation = 'none';
                setTimeout(() => {
                    floatingToggle.style.animation = 'pulse 0.4s cubic-bezier(0.34, 1.56, 0.64, 1)';
                }, 10);
            });
        }
        
        // Mobile hamburger toggle in navbar (for mobile screens)
        if (mobileHamburger) {
            mobileHamburger.addEventListener('click', (e) => {
                e.stopPropagation();
                // On mobile, toggle between visible and hidden states
                if (sidebar && sidebar.classList.contains('hidden')) {
                    this.showSidebar();
                } else {
                    this.hideSidebar();
                }
            });
        }
        
        // Close sidebar on menu item click
        const menuItems = document.querySelectorAll('.sidebar-menu .menu-item a');
        menuItems.forEach(item => {
            item.addEventListener('click', () => {
                // On mobile devices, hide sidebar after selection
                if (window.innerWidth < 768) {
                    this.hideSidebar();
                }
            });
        });
        
        // Handle window resize for responsive behavior
        window.addEventListener('resize', () => this.handleWindowResize());
        
        // Close sidebar when clicking on main content (mobile only)
        const mainContent = document.querySelector('.main-content');
        if (mainContent) {
            mainContent.addEventListener('click', () => {
                if (window.innerWidth < 768 && sidebar && !sidebar.classList.contains('hidden')) {
                    this.hideSidebar();
                }
            });
        }
    }
    
    /**
     * Hide sidebar and show floating toggle button
     */
    hideSidebar() {
        const sidebar = document.querySelector('.sidebar');
        const floatingToggle = document.getElementById('sidebarToggleFloating');
        
        if (sidebar) {
            sidebar.classList.add('hidden');
            sidebar.classList.remove('collapsed');
        }
        
        if (floatingToggle) {
            floatingToggle.classList.add('visible');
        }
        
        // Update mobile hamburger state if present
        const mobileHamburger = document.getElementById('mobileHamburgerToggle');
        if (mobileHamburger) {
            mobileHamburger.classList.add('active');
        }
        
        document.body.classList.add('sidebar-hidden');
    }
    
    /**
     * Show sidebar and hide floating toggle button
     */
    showSidebar() {
        const sidebar = document.querySelector('.sidebar');
        const floatingToggle = document.getElementById('sidebarToggleFloating');
        
        if (sidebar) {
            sidebar.classList.remove('hidden');
            sidebar.classList.remove('collapsed');
        }
        
        if (floatingToggle) {
            floatingToggle.classList.remove('visible');
        }
        
        // Update mobile hamburger state if present
        const mobileHamburger = document.getElementById('mobileHamburgerToggle');
        if (mobileHamburger) {
            mobileHamburger.classList.remove('active');
        }
        
        document.body.classList.remove('sidebar-hidden');
    }
    
    /**
     * Handle window resize for responsive sidebar
     */
    handleWindowResize() {
        const sidebar = document.querySelector('.sidebar');
        
        // On desktop (768px and above), always show sidebar
        if (window.innerWidth >= 768) {
            if (sidebar) {
                sidebar.classList.remove('hidden');
                sidebar.classList.remove('collapsed');
            }
            
            const floatingToggle = document.getElementById('sidebarToggleFloating');
            if (floatingToggle) {
                floatingToggle.classList.remove('visible');
            }
            
            document.body.classList.remove('sidebar-hidden');
        }
    }
}

// Initialize dashboard when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Only initialize if we're on the dashboard page
    if (document.querySelector('.dashboard-grid')) {
        window.dashboardManager = new DashboardManager();
        
        // Add loading spinner styles
        const spinnerStyle = document.createElement('style');
        spinnerStyle.textContent = `
            .loading-spinner {
                display: inline-block;
                width: 24px;
                height: 24px;
                border: 3px solid rgba(37, 99, 235, 0.1);
                border-radius: 50%;
                border-top-color: var(--primary-color);
                animation: spin 1s ease-in-out infinite;
                vertical-align: middle;
                margin: 0 8px;
            }
            
            body.loading {
                cursor: wait;
            }
            
            body.loading .stat-card {
                opacity: 0.7;
                pointer-events: none;
            }
            
            @keyframes spin {
                to { transform: rotate(360deg); }
            }
            
            .stat-card.animate-in {
                animation: fadeInUp 0.5s ease-out forwards;
                opacity: 0;
                transform: translateY(20px);
            }
            
            @keyframes fadeInUp {
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
        `;
        document.head.appendChild(spinnerStyle);
    }
});

// Clean up on page unload
window.addEventListener('beforeunload', function() {
    if (window.dashboardManager) {
        window.dashboardManager.destroy();
    }
});

// Make functions available globally for inline onclick handlers
window.DashboardManager = DashboardManager;

// Global functions for inline onclick handlers
window.refreshFeedbackStats = function() {
    if (window.dashboardManager) {
        window.dashboardManager.refreshFeedbackStats();
    }
};

window.showNotifications = function() {
    if (window.dashboardManager) {
        window.dashboardManager.showNotifications();
    }
};

window.toggleDarkMode = function() {
    if (window.dashboardManager) {
        window.dashboardManager.toggleDarkMode();
    }
};

window.refreshData = function() {
    if (window.dashboardManager) {
        window.dashboardManager.refreshData();
    }
};

// Utility functions available globally
window.DashboardUtils = {
    formatNumber: function(num) {
        if (num >= 1000000) {
            return (num / 1000000).toFixed(1) + 'M';
        }
        if (num >= 1000) {
            return (num / 1000).toFixed(1) + 'K';
        }
        return num.toString();
    },
    
    formatDate: function(date) {
        return new Date(date).toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
    },
    
    debounce: function(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
};