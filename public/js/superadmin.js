/**
 * QSU SuperAdmin Panel - Main JavaScript
 * Handles sidebar, navigation, and common functionality
 */

class SuperAdminManager {
    constructor() {
        this.sidebarActive = false;
        this.sidebarCollapsed = false;
        this.isAnimating = false;
        this.init();
    }

    init() {
        console.log('🚀 Initializing QSU SuperAdmin Panel...');
        this.initializeSidebar();
        this.initializeMobileMenu();
        this.initializeNotifications();
        this.initializeSearch();
        this.initializeTheme();
        this.initializeTooltips();
    }

    /**
     * Initialize sidebar functionality with built-in hamburger toggle
     */
    initializeSidebar() {
        const sidebar = document.querySelector('.sidebar');
        const hamburgerToggle = document.querySelector('.sidebar .hamburger-toggle');
        const floatingToggle = document.getElementById('sidebarToggleFloating');
        const mobileHamburgerToggle = document.getElementById('mobileHamburgerToggle');

        // Set active menu item based on current route
        this.setActiveMenuItem();

        // Helper functions
        const hideSidebar = () => {
            if (sidebar) sidebar.classList.add('hidden');
            if (floatingToggle) floatingToggle.classList.add('visible');
            if (mobileHamburgerToggle) mobileHamburgerToggle.classList.add('active');
            document.body.classList.add('sidebar-hidden');
            this.sidebarActive = false;
        };

        const showSidebar = () => {
            if (sidebar) sidebar.classList.remove('hidden');
            if (floatingToggle) floatingToggle.classList.remove('visible');
            if (mobileHamburgerToggle) mobileHamburgerToggle.classList.remove('active');
            document.body.classList.remove('sidebar-hidden');
            this.sidebarActive = true;
        };

        // Built-in hamburger toggle event
        if (hamburgerToggle) {
            hamburgerToggle.addEventListener('click', (e) => {
                e.stopPropagation();
                hideSidebar();
            });
        }

        // Floating toggle button event
        if (floatingToggle) {
            floatingToggle.addEventListener('click', (e) => {
                e.stopPropagation();
                showSidebar();
            });
        }

        // Mobile hamburger toggle event
        if (mobileHamburgerToggle) {
            mobileHamburgerToggle.addEventListener('click', (e) => {
                e.stopPropagation();
                if (sidebar && sidebar.classList.contains('hidden')) {
                    showSidebar();
                } else {
                    hideSidebar();
                }
            });
        }

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', (e) => {
            if (window.innerWidth <= 768 && !this.sidebarActive) return;
            
            const isClickInsideSidebar = sidebar?.contains(e.target);
            const isClickOnToggle = hamburgerToggle?.contains(e.target) || 
                                   mobileHamburgerToggle?.contains(e.target) ||
                                   floatingToggle?.contains(e.target);
            
            if (!isClickInsideSidebar && !isClickOnToggle && window.innerWidth <= 768) {
                if (this.sidebarActive) {
                    hideSidebar();
                }
            }
        });

        // Handle window resize
        let resizeTimeout;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimeout);
            resizeTimeout = setTimeout(() => {
                this.handleResize();
            }, 250);
        });

        // Add click handlers to menu items
        const menuItems = document.querySelectorAll('.menu-item a');
        menuItems.forEach(item => {
            item.addEventListener('click', (e) => {
                // Close sidebar on mobile
                if (window.innerWidth <= 768) {
                    setTimeout(() => {
                        hideSidebar();
                    }, 300);
                }
            });
        });

        // Initialize mobile state on page load
        this.handleResize();
    }

    /**
     * Handle window resize
     */
    handleResize() {
        const sidebar = document.querySelector('.sidebar');
        const mobileHamburgerToggle = document.getElementById('mobileHamburgerToggle');
        
        if (window.innerWidth > 768) {
            // On desktop, ensure sidebar is visible (not hidden)
            sidebar?.classList.remove('hidden');
            document.body.classList.remove('sidebar-hidden');
            this.sidebarActive = false;
            
            // Hide mobile toggle
            if (mobileHamburgerToggle) {
                mobileHamburgerToggle.style.display = 'none';
            }
        } else {
            // On mobile, show mobile toggle and hide sidebar by default
            if (mobileHamburgerToggle) {
                mobileHamburgerToggle.style.display = 'flex';
            }
            if (!this.sidebarActive) {
                sidebar?.classList.add('hidden');
                document.body.classList.add('sidebar-hidden');
            }
        }
    }

    /**
     * Initialize tooltips for collapsed sidebar
     */
    initializeTooltips() {
        const menuItems = document.querySelectorAll('.menu-item a');
        
        // Add tooltip data attributes
        menuItems.forEach(item => {
            const text = item.querySelector('span')?.textContent || '';
            if (text) {
                item.setAttribute('data-tooltip', text);
            }
        });
    }

    /**
     * Set active menu item based on current URL
     */
    setActiveMenuItem() {
        const menuItems = document.querySelectorAll('.menu-item a');
        const currentUrl = window.location.pathname;

        menuItems.forEach(item => {
            const href = item.getAttribute('href');
            item.classList.remove('active');
            
            if (href && (currentUrl.includes(href) || currentUrl === href)) {
                item.classList.add('active');
            }
        });
    }

    /**
     * Initialize mobile menu
     */
    initializeMobileMenu() {
        this.updateMobileMenuVisibility();
        window.addEventListener('resize', () => this.updateMobileMenuVisibility());
    }

    /**
     * Update mobile menu visibility based on screen size
     */
    updateMobileMenuVisibility() {
        const mobileHamburgerToggle = document.getElementById('mobileHamburgerToggle');

        if (window.innerWidth <= 768) {
            if (mobileHamburgerToggle) {
                mobileHamburgerToggle.style.display = 'flex';
            }
        } else {
            if (mobileHamburgerToggle) {
                mobileHamburgerToggle.style.display = 'none';
            }
        }
    }

    /**
     * Initialize notifications
     */
    initializeNotifications() {
        const notificationBtn = document.querySelector('.action-btn:has(.fa-bell)');
        if (notificationBtn) {
            notificationBtn.addEventListener('click', () => {
                this.showNotifications();
            });
        }
    }

    /**
     * Show notifications panel
     */
    showNotifications() {
        // Create notification panel if it doesn't exist
        let notificationPanel = document.getElementById('notificationPanel');
        if (!notificationPanel) {
            notificationPanel = document.createElement('div');
            notificationPanel.id = 'notificationPanel';
            notificationPanel.className = 'notification-panel';
            notificationPanel.innerHTML = `
                <div class="notification-header">
                    <h3>Notifications</h3>
                    <button class="close-notification-panel">&times;</button>
                </div>
                <div class="notification-content">
                    <div class="notification-item">
                        <i class="fas fa-info-circle"></i>
                        <div class="notification-text">
                            <p>Welcome to QSU SuperAdmin Panel</p>
                            <small>Just now</small>
                        </div>
                    </div>
                    <div class="notification-item">
                        <i class="fas fa-check-circle"></i>
                        <div class="notification-text">
                            <p>System is running normally</p>
                            <small>5 minutes ago</small>
                        </div>
                    </div>
                </div>
            `;
            document.body.appendChild(notificationPanel);

            // Close button functionality
            const closeBtn = notificationPanel.querySelector('.close-notification-panel');
            closeBtn.addEventListener('click', () => {
                notificationPanel.remove();
            });

            // Close on outside click
            document.addEventListener('click', (e) => {
                if (!notificationPanel.contains(e.target) && !e.target.closest('.action-btn:has(.fa-bell)')) {
                    notificationPanel.remove();
                }
            });
        } else {
            notificationPanel.remove();
        }
    }

    /**
     * Initialize search functionality
     */
    initializeSearch() {
        // Global search functionality can be added here
        const searchInputs = document.querySelectorAll('.search-input');
        searchInputs.forEach(input => {
            input.addEventListener('input', (e) => {
                this.handleSearch(e.target.value);
            });
        });
    }

    /**
     * Handle search functionality
     */
    handleSearch(query) {
        // Implement search logic based on current page
        console.log('Searching for:', query);
    }

    /**
     * Initialize theme functionality
     */
    initializeTheme() {
        const themeToggle = document.getElementById('darkModeToggle');
        if (themeToggle) {
            themeToggle.addEventListener('click', () => {
                this.toggleTheme();
            });
        }

        // Load saved theme
        const savedTheme = localStorage.getItem('superadmin-theme');
        if (savedTheme === 'dark') {
            this.applyDarkTheme();
        }
    }

    /**
     * Toggle between light and dark theme
     */
    toggleTheme() {
        const body = document.body;
        const themeToggle = document.getElementById('darkModeToggle');

        if (body.classList.contains('dark-theme')) {
            this.applyLightTheme();
        } else {
            this.applyDarkTheme();
        }
    }

    /**
     * Apply dark theme
     */
    applyDarkTheme() {
        document.body.classList.add('dark-theme');
        localStorage.setItem('superadmin-theme', 'dark');

        const themeToggle = document.getElementById('darkModeToggle');
        if (themeToggle) {
            const icon = themeToggle.querySelector('i');
            if (icon) icon.className = 'fas fa-sun';
        }
    }

    /**
     * Apply light theme
     */
    applyLightTheme() {
        document.body.classList.remove('dark-theme');
        localStorage.setItem('superadmin-theme', 'light');

        const themeToggle = document.getElementById('darkModeToggle');
        if (themeToggle) {
            const icon = themeToggle.querySelector('i');
            if (icon) icon.className = 'fas fa-moon';
        }
    }

    /**
     * Show success message
     */
    showSuccess(message) {
        this.showToast(message, 'success');
    }

    /**
     * Show error message
     */
    showError(message) {
        this.showToast(message, 'error');
    }

    /**
     * Show info message
     */
    showInfo(message) {
        this.showToast(message, 'info');
    }

    /**
     * Show toast notification
     */
    showToast(message, type = 'info') {
        // Remove existing toasts
        const existingToasts = document.querySelectorAll('.toast');
        existingToasts.forEach(toast => toast.remove());

        // Create toast element
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        toast.innerHTML = `
            <i class="fas fa-${this.getToastIcon(type)}"></i>
            <span>${message}</span>
        `;

        document.body.appendChild(toast);

        // Animate in
        setTimeout(() => {
            toast.classList.add('show');
        }, 100);

        // Auto remove after 5 seconds
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => {
                if (toast.parentElement) {
                    toast.remove();
                }
            }, 300);
        }, 5000);
    }

    /**
     * Get toast icon based on type
     */
    getToastIcon(type) {
        const icons = {
            success: 'check-circle',
            error: 'exclamation-circle',
            warning: 'exclamation-triangle',
            info: 'info-circle'
        };
        return icons[type] || 'info-circle';
    }

    /**
     * Refresh current page data
     */
    refreshData() {
        // Trigger refresh on current page
        window.location.reload();
    }

    /**
     * Confirm action
     */
    confirmAction(message = 'Are you sure you want to proceed?') {
        return confirm(message);
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    window.superAdminManager = new SuperAdminManager();
});

// Global functions for inline onclick handlers
window.toggleSidebar = function() {
    if (window.superAdminManager) {
        if (window.innerWidth > 768) {
            window.superAdminManager.toggleSidebarCollapse();
        } else {
            window.superAdminManager.toggleSidebar();
        }
    }
};

window.showNotifications = function() {
    if (window.superAdminManager) {
        window.superAdminManager.showNotifications();
    }
};

window.toggleTheme = function() {
    if (window.superAdminManager) {
        window.superAdminManager.toggleTheme();
    }
};

window.refreshData = function() {
    if (window.superAdminManager) {
        window.superAdminManager.refreshData();
    }
};

// Utility functions
window.SuperAdminUtils = {
    formatDate: function(date) {
        return new Date(date).toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
    },

    formatNumber: function(num) {
        return num.toLocaleString();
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