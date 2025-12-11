class LogsManager {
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
        
        console.log('🚀 Initializing SuperAdmin Activity Logs System...');
        this.initializeElements();
        this.initializeEventListeners();
        this.initializeClock();
        this.loadInitialData();
        
        // Real-time updates every 5 seconds
        this.refreshInterval = setInterval(() => {
            this.updateActiveDurations();
        }, 5000);
        
        this.isInitialized = true;
    }

    initializeElements() {
        this.elements = {
            logsTableBody: document.getElementById('logsTableBody'),
            emptyState: document.getElementById('emptyState'),
            totalLogsElement: document.getElementById('totalLogs'),
            loginCountElement: document.getElementById('loginCount'),
            logoutCountElement: document.getElementById('logoutCount'),
            activeUsersElement: document.getElementById('activeUsers'),
            actionFilter: document.getElementById('actionFilter'),
            roleFilter: document.getElementById('roleFilter'),
            dateFilter: document.getElementById('dateFilter'),
            searchInput: document.getElementById('searchInput'),
            currentDate: document.getElementById('currentDate'),
            currentTime: document.getElementById('currentTime'),
            recordCount: document.getElementById('recordCount')
        };
    }

    initializeEventListeners() {
        // Filter event listeners
        this.elements.actionFilter?.addEventListener('change', (e) => {
            this.currentFilters.action = e.target.value;
            this.applyFilters();
        });

        this.elements.roleFilter?.addEventListener('change', (e) => {
            this.currentFilters.role = e.target.value;
            this.applyFilters();
        });

        this.elements.dateFilter?.addEventListener('change', (e) => {
            this.currentFilters.date = e.target.value;
            this.applyFilters();
        });

        this.elements.searchInput?.addEventListener('input', (e) => {
            this.currentFilters.search = e.target.value.toLowerCase();
            this.applyFilters();
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', (e) => {
            if (e.ctrlKey && e.key === 'r') {
                e.preventDefault();
                this.refreshLogs();
            }
            if (e.ctrlKey && e.key === 'f') {
                e.preventDefault();
                this.elements.searchInput?.focus();
            }
        });
    }

    initializeClock() {
        const updateClock = () => {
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
                this.elements.currentTime.textContent = now.toLocaleTimeString('en-US', {
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: true
                });
            }
        };

        updateClock();
        setInterval(updateClock, 1000);
    }

    loadInitialData() {
        this.fetchLogsFromAPI();
    }

    async fetchLogsFromAPI() {
        try {
            console.log('📡 Fetching logs from API...');
            
            const response = await fetch('/api/admin-logs', {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': this.csrfToken
                },
                credentials: 'same-origin'
            });
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();
            console.log('📊 API Response:', data);
            
            if (data.success) {
                this.processLogs(data.logs);
                this.showToast('Logs loaded successfully', 'success');
            } else {
                throw new Error(data.message || 'API returned error');
            }
            
        } catch (error) {
            console.error('❌ API fetch failed:', error);
            this.showToast('Failed to load logs: ' + error.message, 'error');
            // Load sample data for testing
            this.loadSampleData();
        }
    }

    processLogs(rawLogs) {
        console.log('🔄 Processing logs:', rawLogs);
        
        // Filter only SuperAdmin logs
        const superAdminLogs = rawLogs.filter(log => {
            const role = this.normalizeRole(log.role);
            return role === 'superadmin';
        });
        
        console.log(`✅ Found ${superAdminLogs.length} SuperAdmin logs out of ${rawLogs.length} total logs`);
        
        this.allLogs = superAdminLogs;
        this.applyFilters();
        
        if (this.allLogs.length > 0) {
            this.showNewLogsNotification();
        }
    }

    loadSampleData() {
        console.log('📝 Loading sample data for testing...');
        const sampleLogs = [
            {
                id: 1,
                user_id: 1,
                name: 'Super Admin',
                email: 'superadmin2025@gmail.com',
                role: 'superadmin',
                action: 'Login',
                login_time: new Date(Date.now() - 2 * 60 * 60 * 1000).toISOString(), // 2 hours ago
                logout_time: null,
                created_at: new Date(Date.now() - 2 * 60 * 60 * 1000).toISOString(),
                timestamp: new Date(Date.now() - 2 * 60 * 60 * 1000).toISOString(),
            },
            {
                id: 2,
                user_id: 1,
                name: 'Super Admin',
                email: 'superadmin2025@gmail.com',
                role: 'superadmin',
                action: 'Login',
                login_time: new Date(Date.now() - 24 * 60 * 60 * 1000).toISOString(), // 1 day ago
                logout_time: new Date(Date.now() - 21 * 60 * 60 * 1000).toISOString(), // 3 hours after login
                created_at: new Date(Date.now() - 24 * 60 * 60 * 1000).toISOString(),
                timestamp: new Date(Date.now() - 24 * 60 * 60 * 1000).toISOString(),
            },
            {
                id: 3,
                user_id: 1,
                name: 'Super Admin',
                email: 'superadmin2025@gmail.com',
                role: 'superadmin',
                action: 'Logout',
                login_time: new Date(Date.now() - 48 * 60 * 60 * 1000).toISOString(), // 2 days ago
                logout_time: new Date(Date.now() - 43 * 60 * 60 * 1000).toISOString(), // 5 hours after login
                created_at: new Date(Date.now() - 48 * 60 * 60 * 1000).toISOString(),
                timestamp: new Date(Date.now() - 48 * 60 * 60 * 1000).toISOString(),
            }
        ];

        this.allLogs = sampleLogs;
        this.applyFilters();
        this.showToast('Sample data loaded for testing', 'info');
    }

    clearFilters() {
        this.elements.actionFilter.value = 'all';
        this.elements.roleFilter.value = 'all';
        this.elements.dateFilter.value = '';
        this.elements.searchInput.value = '';
        this.currentFilters = { action: 'all', role: 'all', date: '', search: '' };
        this.applyFilters();
        
        this.showToast('Filters cleared successfully', 'success');
    }

    applyFilters() {
        let filteredLogs = [...this.allLogs];

        // Filter by action
        if (this.currentFilters.action !== 'all') {
            filteredLogs = filteredLogs.filter(log => log.action === this.currentFilters.action);
        }

        // Filter by role
        if (this.currentFilters.role !== 'all') {
            filteredLogs = filteredLogs.filter(log => {
                const logRole = this.normalizeRole(log.role);
                return logRole === this.currentFilters.role;
            });
        }

        // Filter by date
        if (this.currentFilters.date) {
            filteredLogs = filteredLogs.filter(log => {
                const logDate = this.extractDateFromTimestamp(log.login_time || log.timestamp || log.created_at);
                return logDate === this.currentFilters.date;
            });
        }

        // Filter by search
        if (this.currentFilters.search) {
            filteredLogs = filteredLogs.filter(log => 
                (log.name && log.name.toLowerCase().includes(this.currentFilters.search)) ||
                (log.email && log.email.toLowerCase().includes(this.currentFilters.search))
            );
        }

        // Sort by time descending (newest first)
        filteredLogs.sort((a, b) => {
            const timeA = new Date(a.timestamp || a.login_time || a.created_at);
            const timeB = new Date(b.timestamp || b.login_time || b.created_at);
            return timeB - timeA;
        });

        this.renderLogs(filteredLogs);
    }

    normalizeRole(role) {
        if (!role) return 'superadmin';
        
        const roleLower = role.toLowerCase().trim();
        
        if (roleLower.includes('super') || roleLower === 'superadmin') return 'superadmin';
        if (roleLower === 'admin') return 'admin';
        if (roleLower === 'staff') return 'staff';
        
        return roleLower;
    }

    extractDateFromTimestamp(timestamp) {
        if (!timestamp) return '';
        try {
            const date = new Date(timestamp);
            return date.toISOString().split('T')[0];
        } catch (e) {
            // Handle MySQL datetime format
            if (typeof timestamp === 'string' && timestamp.includes(' ')) {
                return timestamp.split(' ')[0];
            }
            return '';
        }
    }

    calculateDuration(loginTime, logoutTime) {
        if (!loginTime) return '-';
        
        const login = new Date(loginTime);
        if (isNaN(login.getTime())) return '-';

        const now = new Date();
        let endTime = now;

        if (logoutTime && 
            logoutTime !== 'Still logged in' && 
            logoutTime !== 'Active' && 
            logoutTime !== '0000-00-00 00:00:00' &&
            logoutTime !== 'NULL' &&
            logoutTime !== 'null' &&
            logoutTime !== null) {
            endTime = new Date(logoutTime);
            if (isNaN(endTime.getTime())) {
                endTime = now;
            }
        }

        const diffMs = endTime - login;
        if (diffMs < 0) return '-';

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

    updateActiveDurations() {
        const durationCells = document.querySelectorAll('.duration-cell');
        durationCells.forEach(cell => {
            const row = cell.closest('tr');
            const loginTime = row.dataset.loginTime;
            const logoutTime = row.dataset.logoutTime;
            
            if (!logoutTime || logoutTime === 'null' || logoutTime === 'NULL' || logoutTime === 'null') {
                const duration = this.calculateDuration(loginTime, null);
                cell.textContent = duration;
                cell.classList.add('live-duration');
            }
        });
    }

    updateStats() {
        const totalLogs = this.allLogs.length;
        const loginCount = this.allLogs.filter(log => log.action === 'Login').length;
        const logoutCount = this.allLogs.filter(log => log.action === 'Logout').length;
        
        // Calculate active sessions (users with login but no logout)
        const activeSessions = this.allLogs.filter(log => 
            log.action === 'Login' && 
            (!log.logout_time || 
             log.logout_time === 'Still logged in' || 
             log.logout_time === 'Active' ||
             log.logout_time === '0000-00-00 00:00:00' ||
             log.logout_time === 'NULL' ||
             log.logout_time === 'null' ||
             log.logout_time === null)
        ).length;

        // Update DOM elements
        if (this.elements.totalLogsElement) {
            this.elements.totalLogsElement.textContent = totalLogs.toLocaleString();
        }
        if (this.elements.loginCountElement) {
            this.elements.loginCountElement.textContent = loginCount.toLocaleString();
        }
        if (this.elements.logoutCountElement) {
            this.elements.logoutCountElement.textContent = logoutCount.toLocaleString();
        }
        if (this.elements.activeUsersElement) {
            this.elements.activeUsersElement.textContent = activeSessions.toLocaleString();
        }
    }

    formatTime(timestamp) {
        if (!timestamp || timestamp === '0000-00-00 00:00:00' || timestamp === 'NULL' || timestamp === 'null') return '-';
        try {
            const date = new Date(timestamp);
            return date.toLocaleTimeString('en-US', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: true
            });
        } catch (e) {
            return '-';
        }
    }

    formatDate(timestamp) {
        if (!timestamp) return '-';
        try {
            const date = new Date(timestamp);
            return date.toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'short',
                day: 'numeric'
            });
        } catch (e) {
            return '-';
        }
    }

    escapeHtml(unsafe) {
        if (!unsafe) return '';
        return unsafe
            .toString()
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    renderLogs(logs) {
        this.updateStats();

        // Update record count
        if (this.elements.recordCount) {
            this.elements.recordCount.textContent = `${logs.length} SuperAdmin records`;
        }

        if (logs.length === 0) {
            this.elements.logsTableBody.innerHTML = '';
            this.elements.emptyState.style.display = 'flex';
            return;
        }

        this.elements.emptyState.style.display = 'none';
        
        const rows = logs.map((log, index) => {
            const isNew = this.lastUpdateTime && new Date(log.timestamp || log.login_time || log.created_at) > this.lastUpdateTime;
            const rowClass = isNew ? 'new-row' : '';
            
            // Extract timestamp data
            const timestamp = log.timestamp || log.login_time || log.created_at;
            const displayDate = this.formatDate(timestamp);
            
            // Get action and role
            const action = log.action || 'Unknown';
            const role = this.normalizeRole(log.role);
            
            // Format times
            const loginTime = log.login_time || timestamp;
            const logoutTime = log.logout_time;
            
            const loginTimeDisplay = loginTime ? 
                `<span class="time-cell time-login">${this.formatTime(loginTime)}</span>` : '-';
                
            let logoutTimeDisplay;
            let statusDisplay = '-';
            
            if (logoutTime && 
                logoutTime !== 'Still logged in' && 
                logoutTime !== 'Active' && 
                logoutTime !== '0000-00-00 00:00:00' &&
                logoutTime !== 'NULL' &&
                logoutTime !== 'null' &&
                logoutTime !== null) {
                logoutTimeDisplay = `<span class="time-cell time-logout">${this.formatTime(logoutTime)}</span>`;
                statusDisplay = '<span class="status-badge status-logout">Completed</span>';
            } else if (action === 'Login') {
                logoutTimeDisplay = '-';
                statusDisplay = '<span class="status-active"><i class="fas fa-circle"></i> Active Now</span>';
            } else {
                logoutTimeDisplay = '-';
                statusDisplay = '<span class="status-badge status-logout">Completed</span>';
            }

            const duration = this.calculateDuration(loginTime, logoutTime);

            return `
                <tr class="${rowClass}" data-login-time="${loginTime}" data-logout-time="${logoutTime || 'null'}">
                    <td>
                        <div class="user-cell">
                            <div class="user-name">${this.escapeHtml(log.name || 'Super Admin')}</div>
                            <div class="user-email">${this.escapeHtml(log.email || 'superadmin2025@gmail.com')}</div>
                        </div>
                    </td>
                    <td>
                        <span class="role-badge role-${role}">
                            ${role.charAt(0).toUpperCase() + role.slice(1)}
                        </span>
                    </td>
                    <td>
                        <span class="action-badge action-${action.toLowerCase()}">
                            <i class="fas fa-${action === 'Login' ? 'sign-in-alt' : 'sign-out-alt'}"></i>
                            ${action}
                        </span>
                    </td>
                    <td><strong>${displayDate || '-'}</strong></td>
                    <td>${loginTimeDisplay}</td>
                    <td>${logoutTimeDisplay}</td>
                    <td>
                        <span class="duration-cell">${duration}</span>
                    </td>
                    <td>${statusDisplay}</td>
                </tr>
            `;
        });

        this.elements.logsTableBody.innerHTML = rows.join('');
        this.lastUpdateTime = new Date();
        
        // Update active durations
        setTimeout(() => this.updateActiveDurations(), 100);
    }

    showNewLogsNotification() {
        const liveBadge = document.querySelector('.live-badge');
        if (liveBadge) {
            liveBadge.style.animation = 'pulse 1s ease-in-out 2';
            setTimeout(() => {
                liveBadge.style.animation = '';
            }, 2000);
        }
    }

    showToast(message, type = 'info') {
        // Remove existing toasts
        document.querySelectorAll('.toast').forEach(toast => toast.remove());
        
        // Create toast element
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        toast.innerHTML = `
            <div class="toast-content">
                <i class="fas fa-${type === 'success' ? 'check' : type === 'error' ? 'exclamation' : 'info'}-circle"></i>
                <span>${message}</span>
            </div>
        `;
        
        document.body.appendChild(toast);
        
        // Remove after 4 seconds
        setTimeout(() => {
            if (toast.parentNode) {
                toast.parentNode.removeChild(toast);
            }
        }, 4000);
    }

    refreshLogs() {
        this.fetchLogsFromAPI();
        
        // Show refresh feedback
        const refreshBtn = document.querySelector('.refresh-btn');
        if (refreshBtn) {
            const originalHTML = refreshBtn.innerHTML;
            refreshBtn.innerHTML = '<i class="fas fa-sync fa-spin"></i> Refreshing...';
            refreshBtn.disabled = true;
            
            setTimeout(() => {
                refreshBtn.innerHTML = originalHTML;
                refreshBtn.disabled = false;
            }, 1500);
        }
        
        this.showToast('Refreshing SuperAdmin logs...', 'info');
    }
}

// Initialize the logs manager
const logsManager = new LogsManager();

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    logsManager.init();
});

// Export for global access
window.logsManager = logsManager;