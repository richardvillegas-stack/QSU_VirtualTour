/**
 * Manage Admins JavaScript
 * QSU Cabarroguis Virtual Tour 2025
 * Admin Management Functionality
 */

class ManageAdminsManager {
    constructor() {
        this.init();
    }

    init() {
        this.initializeEventListeners();
        this.initializePasswordValidation();
        this.initializeFormHandling();
        this.updateDateTime();
        setInterval(() => this.updateDateTime(), 1000);
    }

    initializeEventListeners() {
        // Profile panel functionality
        const profileToggle = document.getElementById('profileToggle');
        const profilePanel = document.getElementById('profilePanel');
        const closePanel = document.getElementById('closePanel');

        if (profileToggle && profilePanel && closePanel) {
            profileToggle.addEventListener('click', () => {
                profilePanel.classList.toggle('active');
            });

            closePanel.addEventListener('click', () => {
                profilePanel.classList.remove('active');
            });

            // Close panel when clicking outside
            document.addEventListener('click', (event) => {
                if (!profileToggle.contains(event.target) && !profilePanel.contains(event.target)) {
                    profilePanel.classList.remove('active');
                }
            });
        }

        // Dark mode toggle
        const darkModeToggle = document.getElementById('darkModeToggle');
        if (darkModeToggle) {
            darkModeToggle.addEventListener('click', () => this.toggleDarkMode());
        }

        // Check for saved dark mode preference
        if (localStorage.getItem('darkMode') === 'enabled') {
            document.body.classList.add('dark-mode');
            this.updateDarkModeIcon();
        }
    }

    initializePasswordValidation() {
        const passwordInput = document.getElementById('password');
        const confirmPasswordInput = document.getElementById('password_confirmation');

        if (passwordInput && confirmPasswordInput) {
            confirmPasswordInput.addEventListener('input', () => {
                this.validatePasswordMatch();
            });

            passwordInput.addEventListener('input', () => {
                this.validatePasswordStrength();
            });
        }
    }

    initializeFormHandling() {
        const form = document.querySelector('.add-admin-form');
        if (form) {
            form.addEventListener('submit', (e) => {
                if (!this.validateForm()) {
                    e.preventDefault();
                }
            });
        }
    }

    validatePasswordMatch() {
        const password = document.getElementById('password')?.value;
        const confirmPassword = document.getElementById('password_confirmation')?.value;
        const confirmInput = document.getElementById('password_confirmation');

        if (!password || !confirmPassword) return;

        if (password !== confirmPassword) {
            confirmInput.setCustomValidity('Passwords do not match');
            this.showFieldError(confirmInput, 'Passwords do not match');
        } else {
            confirmInput.setCustomValidity('');
            this.clearFieldError(confirmInput);
        }
    }

    validatePasswordStrength() {
        const password = document.getElementById('password')?.value;
        const passwordInput = document.getElementById('password');

        if (!password) return;

        const strength = this.calculatePasswordStrength(password);
        
        if (password.length < 6) {
            this.showFieldError(passwordInput, 'Password must be at least 6 characters long');
        } else {
            this.clearFieldError(passwordInput);
        }
    }

    calculatePasswordStrength(password) {
        let strength = 0;
        
        if (password.length >= 8) strength++;
        if (/[a-z]/.test(password)) strength++;
        if (/[A-Z]/.test(password)) strength++;
        if (/[0-9]/.test(password)) strength++;
        if (/[^a-zA-Z0-9]/.test(password)) strength++;
        
        return strength;
    }

    validateForm() {
        let isValid = true;

        // Validate required fields
        const requiredFields = document.querySelectorAll('input[required], select[required]');
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                this.showFieldError(field, 'This field is required');
                isValid = false;
            } else {
                this.clearFieldError(field);
            }
        });

        // Validate email format
        const emailField = document.getElementById('email');
        if (emailField && emailField.value) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(emailField.value)) {
                this.showFieldError(emailField, 'Please enter a valid email address');
                isValid = false;
            }
        }

        return isValid;
    }

    showFieldError(field, message) {
        this.clearFieldError(field);
        
        field.style.borderColor = '#e74c3c';
        
        const errorDiv = document.createElement('div');
        errorDiv.className = 'field-error';
        errorDiv.style.color = '#e74c3c';
        errorDiv.style.fontSize = '12px';
        errorDiv.style.marginTop = '5px';
        errorDiv.textContent = message;
        
        field.parentNode.appendChild(errorDiv);
    }

    clearFieldError(field) {
        field.style.borderColor = '';
        
        const existingError = field.parentNode.querySelector('.field-error');
        if (existingError) {
            existingError.remove();
        }
    }

    resetForm() {
        const form = document.querySelector('.add-admin-form');
        if (form) {
            form.reset();
            
            // Clear any error messages
            const errorMessages = form.querySelectorAll('.field-error');
            errorMessages.forEach(error => error.remove());
            
            // Reset border colors
            const inputs = form.querySelectorAll('input, select');
            inputs.forEach(input => {
                input.style.borderColor = '';
            });
        }
    }

    confirmDelete(adminName) {
        return confirm(`Are you sure you want to delete administrator "${adminName}"? This action cannot be undone.`);
    }

    toggleDarkMode() {
        document.body.classList.toggle('dark-mode');
        this.updateDarkModeIcon();
        
        if (document.body.classList.contains('dark-mode')) {
            localStorage.setItem('darkMode', 'enabled');
        } else {
            localStorage.setItem('darkMode', 'disabled');
        }
    }

    updateDarkModeIcon() {
        const toggleBtn = document.getElementById('darkModeToggle');
        if (toggleBtn) {
            const icon = toggleBtn.querySelector('i');
            if (document.body.classList.contains('dark-mode')) {
                icon.className = 'fas fa-sun';
            } else {
                icon.className = 'fas fa-moon';
            }
        }
    }

    updateDateTime() {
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
    }

    showNotifications() {
        // Simple notification implementation
        alert('No new notifications');
    }

    // Utility function to show loading state
    showLoading(button) {
        const originalText = button.innerHTML;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
        button.disabled = true;
        
        // Revert after 5 seconds if still loading
        setTimeout(() => {
            if (button.disabled) {
                button.innerHTML = originalText;
                button.disabled = false;
            }
        }, 5000);
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    window.manageAdminsManager = new ManageAdminsManager();
});

// Global functions for inline event handlers
function resetForm() {
    if (window.manageAdminsManager) {
        window.manageAdminsManager.resetForm();
    }
}

function toggleDarkMode() {
    if (window.manageAdminsManager) {
        window.manageAdminsManager.toggleDarkMode();
    }
}

function showNotifications() {
    if (window.manageAdminsManager) {
        window.manageAdminsManager.showNotifications();
    }
}

function confirmDelete(adminName) {
    if (window.manageAdminsManager) {
        return window.manageAdminsManager.confirmDelete(adminName);
    }
    return confirm(`Are you sure you want to delete administrator "${adminName}"?`);
}