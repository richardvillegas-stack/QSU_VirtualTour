class MaddelaLogsManager {
    constructor() {
        this.allLogs = [];
        this.currentFilters = {
            action: 'all',
            role: 'all',
            date: '',
            search: ''
        };
        this.elements = {};
        this.refreshInterval = null;
        this.isInitialized = false;
        this.csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    }

    init() {
        if (this.isInitialized) return;

        console.log('🚀 Initializing Maddela SuperAdmin Activity Logs System...');
        this.initializeElements();
        this.initializeEventListeners();
        this.initializeClock();
        this.loadInitialData();

        // Real-time updates every 5 seconds
        this.refreshInterval = setInterval(() => {
            this.loadLogs();
        }, 5000);

        this.isInitialized = true;
    }

    initializeElements() {
        this.elements = {
            logsTableBody: document.getElementById('logsTableBody'),
            totalLogs: document.getElementById('totalLogs'),
            loginCount: document.getElementById('loginCount'),
            logoutCount: document.getElementById('logoutCount'),
            activeUsers: document.getElementById('activeUsers'),
            recordCount: document.getElementById('recordCount'),
            actionFilter: document.getElementById('actionFilter'),
            roleFilter: document.getElementById('roleFilter'),
            dateFilter: document.getElementById('dateFilter'),
            searchInput: document.getElementById('searchInput'),
            emptyState: document.getElementById('emptyState'),
            currentDate: document.getElementById('currentDate'),
            currentTime: document.getElementById('currentTime')
        };
    }

    initializeEventListeners() {
        // Filter event listeners
        if (this.elements.actionFilter) {
            this.elements.actionFilter.addEventListener('change', () => this.applyFilters());
        }
        if (this.elements.roleFilter) {
            this.elements.roleFilter.addEventListener('change', () => this.applyFilters());
        }
        if (this.elements.dateFilter) {
            this.elements.dateFilter.addEventListener('change', () => this.applyFilters());
        }
        if (this.elements.searchInput) {
            this.elements.searchInput.addEventListener('input', this.debounce(() => this.applyFilters(), 300));
        }
    }

    initializeClock() {
        this.updateClock();
        setInterval(() => this.updateClock(), 1000);
    }

    updateClock() {
        const now = new Date();
        if (this.elements.currentDate) {
            this.elements.currentDate.textContent = now.toLocaleDateString('en-US', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
        }
        if (this.elements.currentTime) {
            this.elements.currentTime.textContent = now.toLocaleTimeString('en-US');
        }
    }

    async loadInitialData() {
        await this.loadLogs();
    }

    async loadLogs() {
        try {
            const response = await fetch('/superadmin/maddela/logs/api', {
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': this.csrfToken,
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();

            if (data.success) {
                this.allLogs = data.logs || [];
                this.updateStatistics();
                this.applyFilters();
            } else {
                console.error('Failed to load logs:', data.error);
                this.showError('Failed to load activity logs');
            }
        } catch (error) {
            console.error('Error loading logs:', error);
            this.showError('Error loading activity logs');
        }
    }

    updateStatistics() {
        const loginLogs = this.allLogs.filter(log => log.action.includes('Login'));
        const logoutLogs = this.allLogs.filter(log => log.action.includes('Logout'));
        const activeUsers = new Set(this.allLogs.filter(log => !log.logout_time).map(log => log.user_id)).size;

        if (this.elements.totalLogs) {
            this.elements.totalLogs.textContent = this.allLogs.length;
        }
        if (this.elements.loginCount) {
            this.elements.loginCount.textContent = loginLogs.length;
        }
        if (this.elements.logoutCount) {
            this.elements.logoutCount.textContent = logoutLogs.length;
        }
        if (this.elements.activeUsers) {
            this.elements.activeUsers.textContent = activeUsers;
        }
    }

    applyFilters() {
        this.currentFilters.action = this.elements.actionFilter?.value || 'all';
        this.currentFilters.role = this.elements.roleFilter?.value || 'all';
        this.currentFilters.date = this.elements.dateFilter?.value || '';
        this.currentFilters.search = this.elements.searchInput?.value || '';

        let filteredLogs = [...this.allLogs];

        // Apply action filter
        if (this.currentFilters.action !== 'all') {
            filteredLogs = filteredLogs.filter(log => log.action === this.currentFilters.action);
        }

        // Apply role filter
        if (this.currentFilters.role !== 'all') {
            filteredLogs = filteredLogs.filter(log => log.role === this.currentFilters.role);
        }

        // Apply date filter
        if (this.currentFilters.date) {
            const filterDate = new Date(this.currentFilters.date).toDateString();
            filteredLogs = filteredLogs.filter(log => {
                const logDate = new Date(log.created_at).toDateString();
                return logDate === filterDate;
            });
        }

        // Apply search filter
        if (this.currentFilters.search) {
            const searchTerm = this.currentFilters.search.toLowerCase();
            filteredLogs = filteredLogs.filter(log =>
                log.name.toLowerCase().includes(searchTerm) ||
                log.email.toLowerCase().includes(searchTerm) ||
                log.action.toLowerCase().includes(searchTerm)
            );
        }

        this.renderLogs(filteredLogs);
    }

    renderLogs(logs) {
        if (!this.elements.logsTableBody) return;

        if (logs.length === 0) {
            this.elements.logsTableBody.innerHTML = `
                <tr>
                    <td colspan="8" class="loading-state">
                        <div class="empty-icon">
                            <i class="fas fa-clipboard-list"></i>
                        </div>
                        <h3>No activity logs found</h3>
                        <p>Try adjusting your filters or check back later.</p>
                    </td>
                </tr>
            `;
            if (this.elements.emptyState) {
                this.elements.emptyState.style.display = 'block';
            }
            if (this.elements.recordCount) {
                this.elements.recordCount.textContent = '0 records';
            }
            return;
        }

        if (this.elements.emptyState) {
            this.elements.emptyState.style.display = 'none';
        }

        if (this.elements.recordCount) {
            this.elements.recordCount.textContent = `${logs.length} record${logs.length !== 1 ? 's' : ''}`;
        }

        this.elements.logsTableBody.innerHTML = logs.map(log => this.createLogRow(log)).join('');
    }

    createLogRow(log) {
        const loginTime = log.login_time ? new Date(log.login_time).toLocaleString() : '-';
        const logoutTime = log.logout_time ? new Date(log.logout_time).toLocaleString() : '-';
        const duration = this.calculateDuration(log.login_time, log.logout_time);
        const status = log.logout_time ? 'Completed' : 'Active';

        return `
            <tr>
                <td>
                    <div class="user-info">
                        <div class="user-name">${log.name}</div>
                        <div class="user-email">${log.email}</div>
                    </div>
                </td>
                <td>
                    <span class="role-badge role-${log.role.toLowerCase().replace('_', '-')}">${this.formatRole(log.role)}</span>
                </td>
                <td>
                    <div class="action-info">
                        <i class="fas ${this.getActionIcon(log.action)} action-icon"></i>
                        <span>${log.action}</span>
                    </div>
                </td>
                <td>${new Date(log.created_at).toLocaleDateString()}</td>
                <td>${loginTime}</td>
                <td>${logoutTime}</td>
                <td>${duration}</td>
                <td>
                    <span class="status-badge status-${status.toLowerCase()}">${status}</span>
                </td>
            </tr>
        `;
    }

    formatRole(role) {
        return role.split('_').map(word => word.charAt(0).toUpperCase() + word.slice(1)).join(' ');
    }

    getActionIcon(action) {
        if (action.includes('Login')) return 'fa-sign-in-alt';
        if (action.includes('Logout')) return 'fa-sign-out-alt';
        if (action.includes('Created')) return 'fa-plus';
        if (action.includes('Updated')) return 'fa-edit';
        if (action.includes('Deleted')) return 'fa-trash';
        return 'fa-cog';
    }

    calculateDuration(loginTime, logoutTime) {
        if (!loginTime || !logoutTime) return '-';

        const login = new Date(loginTime);
        const logout = new Date(logoutTime);
        const diffMs = logout - login;

        const hours = Math.floor(diffMs / (1000 * 60 * 60));
        const minutes = Math.floor((diffMs % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((diffMs % (1000 * 60)) / 1000);

        if (hours > 0) {
            return `${hours}h ${minutes}m ${seconds}s`;
        } else if (minutes > 0) {
            return `${minutes}m ${seconds}s`;
        } else {
            return `${seconds}s`;
        }
    }

    clearFilters() {
        this.currentFilters = {
            action: 'all',
            role: 'all',
            date: '',
            search: ''
        };

        if (this.elements.actionFilter) this.elements.actionFilter.value = 'all';
        if (this.elements.roleFilter) this.elements.roleFilter.value = 'all';
        if (this.elements.dateFilter) this.elements.dateFilter.value = '';
        if (this.elements.searchInput) this.elements.searchInput.value = '';

        this.applyFilters();
    }

    refreshLogs() {
        this.loadLogs();
        this.showNotification('Logs refreshed successfully', 'success');
    }

    showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `notification ${type}`;
        notification.innerHTML = `
            <i class="fas ${type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle'}"></i>
            <span>${message}</span>
        `;

        document.body.appendChild(notification);

        setTimeout(() => {
            notification.classList.add('fade-out');
            setTimeout(() => {
                if (notification.parentElement) {
                    document.body.removeChild(notification);
                }
            }, 300);
        }, 3000);
    }

    showError(message) {
        this.showNotification(message, 'error');
    }

    debounce(func, wait) {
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

    destroy() {
        if (this.refreshInterval) {
            clearInterval(this.refreshInterval);
            this.refreshInterval = null;
        }
        this.isInitialized = false;
    }
}

// Initialize logs manager when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    window.logsManager = new MaddelaLogsManager();
    window.logsManager.init();
});
