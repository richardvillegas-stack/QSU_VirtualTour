/**
 * SuperAdmin Feedback Management System
 * QSU Cabarroguis Virtual Tour 2025
 * Real-time feedback monitoring and management
 */

class SuperAdminFeedbackManager {
    constructor() {
        this.feedbackData = window.feedbackData || [];
        this.charts = {};
        this.filters = {
            type: 'all',
            search: ''
        };
        this.pollingInterval = null;
        this.currentFeedbackId = null;
        
        this.init();
    }

    // Initialize the feedback manager
    init() {
        console.log('🚀 Initializing SuperAdmin Feedback Manager...');
        this.initializeCharts();
        this.initializeEventListeners();
        this.initializeModal();
        this.startRealTimePolling();
        this.updateLastUpdated();
    }

    // Initialize modal functionality
    initializeModal() {
        const modal = document.getElementById('messageModal');
        const closeBtn = document.querySelector('.close');
        const closeModalBtn = document.getElementById('closeModalBtn');

        if (closeBtn) {
            closeBtn.addEventListener('click', () => {
                this.closeModal();
            });
        }

        if (closeModalBtn) {
            closeModalBtn.addEventListener('click', () => {
                this.closeModal();
            });
        }

        // Close modal when clicking outside
        window.addEventListener('click', (event) => {
            if (event.target === modal) {
                this.closeModal();
            }
        });

        // Close modal with Escape key
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && modal.style.display === 'block') {
                this.closeModal();
            }
        });
    }

    // Close modal
    closeModal() {
        const modal = document.getElementById('messageModal');
        if (modal) {
            modal.style.display = 'none';
        }
    }

    // Show message modal
    showMessageModal(message) {
        const modal = document.getElementById('messageModal');
        const messageElement = document.getElementById('modalMessage');
        
        if (modal && messageElement) {
            messageElement.textContent = message;
            modal.style.display = 'block';
        }
    }

    // Initialize feedback charts
    initializeCharts() {
        // Rating Distribution Chart
        const ratingCtx = document.getElementById('ratingChart');
        if (ratingCtx) {
            this.charts.rating = new Chart(ratingCtx, {
                type: 'doughnut',
                data: {
                    labels: ['5 Stars', '4 Stars', '3 Stars', '2 Stars', '1 Star'],
                    datasets: [{
                        data: this.calculateRatingDistribution(),
                        backgroundColor: [
                            '#4ade80',
                            '#22c55e',
                            '#f59e0b',
                            '#f97316',
                            '#ef4444'
                        ],
                        borderWidth: 2,
                        borderColor: 'white'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 15,
                                usePointStyle: true
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: (context) => {
                                    const label = context.label || '';
                                    const value = context.parsed;
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                    return `${label}: ${value} (${percentage}%)`;
                                }
                            }
                        }
                    },
                    cutout: '60%'
                }
            });
        }
        
        // Trend Chart
        const trendCtx = document.getElementById('trendChart');
        if (trendCtx) {
            this.charts.trend = new Chart(trendCtx, {
                type: 'line',
                data: {
                    labels: this.getLast7Days(),
                    datasets: [{
                        label: 'Feedbacks',
                        data: this.calculateWeeklyTrend(),
                        borderColor: '#4361ee',
                        backgroundColor: 'rgba(67, 97, 238, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.1)'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        }
    }

    // Initialize event listeners
    initializeEventListeners() {
        // Refresh button
        const refreshBtn = document.getElementById('refreshBtn');
        if (refreshBtn) {
            refreshBtn.addEventListener('click', () => this.handleRefresh());
        }

        // Filter buttons
        const filterBtns = document.querySelectorAll('.filter-btn');
        filterBtns.forEach(btn => {
            btn.addEventListener('click', (e) => {
                const filterType = e.target.dataset.filter;
                this.filterFeedbacks(filterType);
            });
        });

        // Search input
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            searchInput.addEventListener('input', (e) => {
                this.searchFeedbacks(e.target.value);
            });
        }

        // View message buttons
        this.attachMessageViewListeners();

        // Delete form confirmations
        this.initializeDeleteConfirmations();
    }

    // Handle refresh button click
    handleRefresh() {
        const refreshBtn = document.getElementById('refreshBtn');
        refreshBtn.classList.add('loading');
        
        // Simulate API call - replace with actual API call in production
        setTimeout(() => {
            this.fetchLatestData().then(() => {
                refreshBtn.classList.remove('loading');
                this.showNotification('Data refreshed successfully', 'success');
            }).catch(() => {
                refreshBtn.classList.remove('loading');
                this.showNotification('Failed to refresh data', 'error');
            });
        }, 1000);
    }

    // Fetch latest data from server
    async fetchLatestData() {
        try {
            // In production, replace with actual API endpoint
            // const response = await fetch('/api/feedbacks/latest');
            // const newData = await response.json();
            
            // For demo purposes, we'll simulate new data
            const newData = await this.simulateNewData();
            this.feedbackData = newData;
            
            this.updateAllDisplays();
            return newData;
        } catch (error) {
            console.error('Error fetching latest data:', error);
            throw error;
        }
    }

    // Simulate new data for demo
    async simulateNewData() {
        return new Promise((resolve) => {
            setTimeout(() => {
                // In real application, this would be actual data from your database
                const newData = [...this.feedbackData];
                resolve(newData);
            }, 500);
        });
    }

    // Update all displays
    updateAllDisplays() {
        this.updateStatistics();
        this.updateCharts();
        this.updateFeedbackDisplay();
        this.updateLastUpdated();
    }

    // Update statistics
    updateStatistics() {
        try {
            // Validate feedbackData is an array
            if (!Array.isArray(this.feedbackData)) {
                console.error('Feedback data is not an array:', this.feedbackData);
                this.showNotification('Failed to update feedback stats: Invalid data format', 'error');
                return;
            }

            // Safely calculate statistics with validation
            const total = this.feedbackData.length;

            // Filter with error handling for missing rating property
            const positive = this.feedbackData.filter(f => {
                if (typeof f !== 'object' || f === null) return false;
                const rating = parseInt(f.rating);
                return !isNaN(rating) && rating >= 4;
            }).length;

            const average = this.feedbackData.filter(f => {
                if (typeof f !== 'object' || f === null) return false;
                const rating = parseInt(f.rating);
                return !isNaN(rating) && rating === 3;
            }).length;

            const negative = this.feedbackData.filter(f => {
                if (typeof f !== 'object' || f === null) return false;
                const rating = parseInt(f.rating);
                return !isNaN(rating) && rating <= 2;
            }).length;

            // Update DOM elements with error handling
            const totalEl = document.getElementById('totalFeedbackCount');
            const positiveEl = document.getElementById('positiveFeedbackCount');
            const averageEl = document.getElementById('averageFeedbackCount');
            const negativeEl = document.getElementById('negativeFeedbackCount');

            if (totalEl) totalEl.textContent = total;
            if (positiveEl) positiveEl.textContent = positive;
            if (averageEl) averageEl.textContent = average;
            if (negativeEl) negativeEl.textContent = negative;

        } catch (error) {
            console.error('Error updating feedback statistics:', error);
            this.showNotification('Failed to update feedback stats', 'error');
        }
    }

    // Update charts
    updateCharts() {
        if (this.charts.rating) {
            this.charts.rating.data.datasets[0].data = this.calculateRatingDistribution();
            this.charts.rating.update();
        }
        
        if (this.charts.trend) {
            this.charts.trend.data.datasets[0].data = this.calculateWeeklyTrend();
            this.charts.trend.update();
        }
    }

    // Update feedback display
    updateFeedbackDisplay() {
        const container = document.getElementById('feedbackList');
        if (!container) return;
        
        const filteredFeedbacks = this.getFilteredFeedbacks();
        const feedbackCount = document.getElementById('feedbackCount');
        
        if (feedbackCount) {
            feedbackCount.textContent = `Showing ${filteredFeedbacks.length} of ${this.feedbackData.length} feedbacks`;
        }
        
        if (filteredFeedbacks.length === 0) {
            container.innerHTML = `
                <div class="no-feedback">
                    <i class="fas fa-comment-slash"></i>
                    <p>No feedback found</p>
                </div>
            `;
            return;
        }
        
        container.innerHTML = filteredFeedbacks.map(feedback => `
            <div class="feedback-item ${feedback.rating >= 4 ? 'positive' : feedback.rating <= 2 ? 'negative' : 'average'} ${feedback.is_read ? '' : 'unread'}" 
                 data-feedback-id="${feedback.id}">
                <div class="feedback-header">
                    <div class="feedback-user">
                        <div class="user-avatar">
                            ${this.getInitials(feedback.name)}
                        </div>
                        <div class="user-info">
                            <h4>${this.escapeHtml(feedback.name)}</h4>
                            <div class="department">
                                <i class="fas fa-building"></i>
                                ${this.escapeHtml(feedback.department_or_office)}
                            </div>
                        </div>
                    </div>
                    <div class="feedback-rating">
                        <div class="rating-display">
                            <span class="rating-number">${feedback.rating}/5</span>
                            <div class="rating-stars">
                                ${this.generateStars(feedback.rating)}
                            </div>
                        </div>
                        <span class="feedback-time">${this.formatTime(feedback.created_at)}</span>
                    </div>
                </div>
                <div class="feedback-message">
                    <p>${this.escapeHtml(feedback.message)}</p>
                </div>
                <div class="feedback-actions">
                    <span class="email-badge">
                        <i class="fas fa-envelope"></i> ${this.escapeHtml(feedback.email)}
                    </span>
                    <div class="action-buttons">
                        <button class="btn btn-primary view-message" data-message="${this.escapeHtml(feedback.message)}">
                            <i class="fas fa-eye"></i> View Full
                        </button>
                        <form action="/superadmin/feedbacks/${feedback.id}" method="POST" class="delete-form">
                            <input type="hidden" name="_token" value="${this.getCsrfToken()}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                        ${!feedback.is_read ? `
                        <form action="/superadmin/feedbacks/${feedback.id}/read" method="POST" class="read-form">
                            <input type="hidden" name="_token" value="${this.getCsrfToken()}">
                            <button type="submit" class="btn btn-secondary">
                                <i class="fas fa-check"></i> Mark Read
                            </button>
                        </form>
                        ` : ''}
                    </div>
                </div>
            </div>
        `).join('');

        this.attachMessageViewListeners();
        this.initializeDeleteConfirmations();
    }

    // Get filtered feedbacks
    getFilteredFeedbacks() {
        let filtered = [...this.feedbackData];
        
        // Apply type filter
        switch (this.filters.type) {
            case 'unread':
                filtered = filtered.filter(f => !f.is_read);
                break;
            case 'high-rating':
                filtered = filtered.filter(f => f.rating >= 4);
                break;
            case 'low-rating':
                filtered = filtered.filter(f => f.rating <= 2);
                break;
        }
        
        // Apply search filter
        if (this.filters.search) {
            const searchTerm = this.filters.search.toLowerCase();
            filtered = filtered.filter(feedback => 
                feedback.name.toLowerCase().includes(searchTerm) ||
                feedback.email.toLowerCase().includes(searchTerm) ||
                feedback.department_or_office.toLowerCase().includes(searchTerm) ||
                feedback.message.toLowerCase().includes(searchTerm)
            );
        }
        
        return filtered;
    }

    // Filter feedbacks by type
    filterFeedbacks(type) {
        this.filters.type = type;
        this.updateActiveFilter(type);
        this.updateFeedbackDisplay();
    }

    // Search feedbacks
    searchFeedbacks(searchTerm) {
        this.filters.search = searchTerm;
        this.updateFeedbackDisplay();
    }

    // Update active filter button
    updateActiveFilter(activeFilter) {
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.classList.toggle('active', btn.dataset.filter === activeFilter);
        });
    }

    // Attach message view listeners
    attachMessageViewListeners() {
        const viewMessageBtns = document.querySelectorAll('.view-message');
        viewMessageBtns.forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                const message = btn.getAttribute('data-message');
                this.showMessageModal(message);
            });
        });
    }

    // Initialize delete confirmations
    initializeDeleteConfirmations() {
        const deleteForms = document.querySelectorAll('.delete-form');
        deleteForms.forEach(form => {
            form.addEventListener('submit', (e) => {
                if (!confirm('Are you sure you want to delete this feedback? This action cannot be undone.')) {
                    e.preventDefault();
                    return false;
                }
                
                // Show loading state
                const deleteBtn = form.querySelector('.btn-danger');
                if (deleteBtn) {
                    const originalText = deleteBtn.innerHTML;
                    deleteBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Deleting...';
                    deleteBtn.disabled = true;
                    
                    // Revert after 3 seconds if form doesn't submit
                    setTimeout(() => {
                        if (!deleteBtn.disabled) {
                            deleteBtn.innerHTML = originalText;
                        }
                    }, 3000);
                }
                
                return true;
            });
        });
    }

    // Start real-time polling
    startRealTimePolling() {
        this.pollingInterval = setInterval(async () => {
            try {
                const previousCount = this.feedbackData.length;
                await this.fetchLatestData();
                
                // Check for new feedbacks
                if (this.feedbackData.length > previousCount) {
                    const newCount = this.feedbackData.length - previousCount;
                    this.showRealTimeNotification(newCount);
                }
                
                this.updateLastUpdated();
            } catch (error) {
                console.error('Error in real-time polling:', error);
            }
        }, 30000); // Poll every 30 seconds
    }

    // Update last updated time
    updateLastUpdated() {
        const lastUpdatedEl = document.getElementById('lastUpdated');
        if (lastUpdatedEl) {
            const now = new Date();
            lastUpdatedEl.textContent = now.toLocaleTimeString();
        }
    }

    // Show notification
    showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `notification ${type}`;
        notification.innerHTML = `
            <i class="fas fa-${this.getNotificationIcon(type)}"></i>
            <span>${message}</span>
            <button onclick="this.parentElement.remove()">&times;</button>
        `;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            if (notification.parentElement) {
                notification.remove();
            }
        }, 5000);
    }

    // Show real-time notification
    showRealTimeNotification(newCount) {
        const notification = document.createElement('div');
        notification.className = 'real-time-notification';
        notification.innerHTML = `
            <i class="fas fa-comment-medical"></i>
            <span>${newCount} new feedback${newCount > 1 ? 's' : ''} received!</span>
            <button onclick="this.parentElement.remove()">&times;</button>
        `;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            if (notification.parentElement) {
                notification.remove();
            }
        }, 5000);
    }

    // Utility: Calculate rating distribution
    calculateRatingDistribution() {
        const ratingCounts = [0, 0, 0, 0, 0];
        this.feedbackData.forEach(feedback => {
            if (feedback.rating >= 1 && feedback.rating <= 5) {
                ratingCounts[5 - feedback.rating]++;
            }
        });
        return ratingCounts.reverse();
    }

    // Utility: Calculate weekly trend
    calculateWeeklyTrend() {
        const trendData = new Array(7).fill(0);
        const today = new Date();
        
        this.feedbackData.forEach(feedback => {
            const feedbackDate = new Date(feedback.created_at);
            const dayDiff = Math.floor((today - feedbackDate) / (1000 * 60 * 60 * 24));
            
            if (dayDiff >= 0 && dayDiff < 7) {
                trendData[6 - dayDiff]++;
            }
        });
        
        return trendData;
    }

    // Utility: Get last 7 days
    getLast7Days() {
        const days = [];
        for (let i = 6; i >= 0; i--) {
            const date = new Date();
            date.setDate(date.getDate() - i);
            days.push(date.toLocaleDateString('en-US', { weekday: 'short' }));
        }
        return days;
    }

    // Utility: Generate star rating HTML
    generateStars(rating) {
        let stars = '';
        for (let i = 1; i <= 5; i++) {
            stars += i <= rating 
                ? '<i class="fas fa-star"></i>'
                : '<i class="far fa-star"></i>';
        }
        return stars;
    }

    // Utility: Format time
    formatTime(dateString) {
        const date = new Date(dateString);
        const now = new Date();
        const diffMs = now - date;
        const diffMins = Math.floor(diffMs / 60000);
        const diffHours = Math.floor(diffMs / 3600000);
        const diffDays = Math.floor(diffMs / 86400000);
        
        if (diffMins < 1) return 'Just now';
        if (diffMins < 60) return `${diffMins}m ago`;
        if (diffHours < 24) return `${diffHours}h ago`;
        if (diffDays < 7) return `${diffDays}d ago`;
        
        return date.toLocaleDateString();
    }

    // Utility: Get initials
    getInitials(name) {
        return name
            .split(' ')
            .map(part => part.charAt(0))
            .join('')
            .toUpperCase()
            .substring(0, 2);
    }

    // Utility: Escape HTML
    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // Utility: Get notification icon
    getNotificationIcon(type) {
        const icons = {
            success: 'check-circle',
            error: 'exclamation-circle',
            warning: 'exclamation-triangle',
            info: 'info-circle'
        };
        return icons[type] || 'info-circle';
    }

    // Utility: Get CSRF token
    getCsrfToken() {
        return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    }

    // Cleanup
    destroy() {
        if (this.pollingInterval) {
            clearInterval(this.pollingInterval);
        }
        
        Object.values(this.charts).forEach(chart => {
            if (chart) {
                chart.destroy();
            }
        });
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    window.feedbackManager = new SuperAdminFeedbackManager();
});

// Make manager available globally
window.SuperAdminFeedbackManager = SuperAdminFeedbackManager;