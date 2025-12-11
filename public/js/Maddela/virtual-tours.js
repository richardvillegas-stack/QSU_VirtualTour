/**
 * Virtual Tours JavaScript Module
 * Handles form validation, image previews, Kuula previews, and notifications
 * for Maddela Virtual Tours pages (create, edit, show)
 */

window.VirtualTours = {
    /**
     * Initialize the Virtual Tours functionality
     */
    init: function() {
        this.initFormValidation();
        this.initImagePreview();
        this.initKuulaPreview();
        this.initNotifications();
        this.initModalPreview();
        this.initDeleteConfirmation();
    },

    /**
     * Initialize form validation for create and edit forms
     */
    initFormValidation: function() {
        const forms = document.querySelectorAll('#createTourForm, #editTourForm');

        forms.forEach(form => {
            form.addEventListener('submit', (e) => {
                if (!this.validateForm(form)) {
                    e.preventDefault();
                    return false;
                }

                // Show loading state
                const submitBtn = form.querySelector('#submitBtn');
                if (submitBtn) {
                    submitBtn.innerHTML = '<span class="spinner"></span> Processing...';
                    submitBtn.disabled = true;
                }
            });

            // Real-time validation
            const inputs = form.querySelectorAll('input, textarea, select');
            inputs.forEach(input => {
                input.addEventListener('blur', () => this.validateField(input));
                input.addEventListener('input', () => this.clearFieldError(input));
            });
        });
    },

    /**
     * Validate entire form
     */
    validateForm: function(form) {
        let isValid = true;
        const requiredFields = form.querySelectorAll('[required]');

        requiredFields.forEach(field => {
            if (!this.validateField(field)) {
                isValid = false;
            }
        });

        // Special validation for Kuula link
        const kuulaInput = form.querySelector('[name="kuula_link"]');
        if (kuulaInput && !this.validateKuulaLink(kuulaInput.value)) {
            this.showFieldError(kuulaInput, 'Please enter a valid Kuula.co URL');
            isValid = false;
        }

        return isValid;
    },

    /**
     * Validate individual field
     */
    validateField: function(field) {
        const value = field.value.trim();
        let isValid = true;
        let errorMessage = '';

        // Required field validation
        if (field.hasAttribute('required') && !value) {
            errorMessage = 'This field is required';
            isValid = false;
        }

        // URL validation for Kuula link
        if (field.name === 'kuula_link' && value && !this.validateKuulaLink(value)) {
            errorMessage = 'Please enter a valid Kuula.co URL';
            isValid = false;
        }

        // Email validation if needed
        if (field.type === 'email' && value && !this.validateEmail(value)) {
            errorMessage = 'Please enter a valid email address';
            isValid = false;
        }

        if (!isValid) {
            this.showFieldError(field, errorMessage);
        } else {
            this.clearFieldError(field);
        }

        return isValid;
    },

    /**
     * Validate Kuula link format
     */
    validateKuulaLink: function(url) {
        if (!url) return false;
        try {
            const urlObj = new URL(url);
            return urlObj.hostname.includes('kuula.co');
        } catch {
            return false;
        }
    },

    /**
     * Validate email format
     */
    validateEmail: function(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    },

    /**
     * Show field error
     */
    showFieldError: function(field, message) {
        field.classList.add('is-invalid');
        field.classList.remove('is-valid');

        // Remove existing error message
        const existingError = field.parentNode.querySelector('.error-message');
        if (existingError) {
            existingError.remove();
        }

        // Add error message
        const errorDiv = document.createElement('div');
        errorDiv.className = 'error-message';
        errorDiv.innerHTML = `<span class="error-icon">⚠</span> ${message}`;
        field.parentNode.appendChild(errorDiv);
    },

    /**
     * Clear field error
     */
    clearFieldError: function(field) {
        field.classList.remove('is-invalid');
        field.classList.add('is-valid');

        const errorMessage = field.parentNode.querySelector('.error-message');
        if (errorMessage) {
            errorMessage.remove();
        }
    },

    /**
     * Initialize image preview functionality
     */
    initImagePreview: function() {
        const imageUploads = document.querySelectorAll('#imageUpload');

        imageUploads.forEach(upload => {
            upload.addEventListener('change', (e) => {
                this.handleImagePreview(e.target);
            });
        });
    },

    /**
     * Handle image preview
     */
    handleImagePreview: function(input) {
        const file = input.files[0];
        const previewContainer = document.getElementById('imagePreviewContainer');
        const previewImage = document.getElementById('imagePreview');

        if (!file) {
            if (previewContainer) previewContainer.style.display = 'none';
            return;
        }

        // Validate file type
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        if (!allowedTypes.includes(file.type)) {
            this.showNotification('Please select a valid image file (JPEG, PNG, or GIF)', 'error');
            input.value = '';
            if (previewContainer) previewContainer.style.display = 'none';
            return;
        }

        // Validate file size (10MB max)
        const maxSize = 10 * 1024 * 1024; // 10MB
        if (file.size > maxSize) {
            this.showNotification('Image file size must be less than 10MB', 'error');
            input.value = '';
            if (previewContainer) previewContainer.style.display = 'none';
            return;
        }

        // Show preview
        const reader = new FileReader();
        reader.onload = (e) => {
            if (previewImage) previewImage.src = e.target.result;
            if (previewContainer) previewContainer.style.display = 'block';
        };
        reader.readAsDataURL(file);
    },

    /**
     * Initialize Kuula preview functionality
     */
    initKuulaPreview: function() {
        const kuulaInputs = document.querySelectorAll('#kuulaLinkInput');

        kuulaInputs.forEach(input => {
            input.addEventListener('input', (e) => {
                this.updateKuulaPreview(e.target.value);
            });

            // Initial preview if value exists
            if (input.value) {
                this.updateKuulaPreview(input.value);
            }
        });
    },

    /**
     * Update Kuula preview iframe
     */
    updateKuulaPreview: function(url) {
        const previewFrame = document.getElementById('kuulaPreview');
        if (previewFrame && url.includes('kuula.co')) {
            previewFrame.src = url;
        }
    },

    /**
     * Initialize modal preview for show page
     */
    initModalPreview: function() {
        // This is handled by the showKuulaPreview function called from HTML
    },

    /**
     * Show Kuula preview in modal
     */
    showKuulaPreview: function(url, title) {
        // Create modal if it doesn't exist
        let modal = document.getElementById('kuulaModal');
        if (!modal) {
            modal = document.createElement('div');
            modal.id = 'kuulaModal';
            modal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
            modal.innerHTML = `
                <div class="bg-white rounded-lg max-w-4xl w-full mx-4 max-h-screen overflow-hidden">
                    <div class="flex justify-between items-center p-4 border-b">
                        <h3 class="text-lg font-semibold" id="modalTitle">${title}</h3>
                        <button onclick="window.VirtualTours.closeModal()" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    <div class="p-4">
                        <div class="aspect-video">
                            <iframe id="kuulaFrame" src="${url}" class="w-full h-full rounded-lg" frameborder="0" allowfullscreen></iframe>
                        </div>
                    </div>
                </div>
            `;
            document.body.appendChild(modal);
        } else {
            document.getElementById('modalTitle').textContent = title;
            document.getElementById('kuulaFrame').src = url;
        }

        modal.style.display = 'flex';

        // Close modal on background click
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                this.closeModal();
            }
        });

        // Close modal on escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                this.closeModal();
            }
        });
    },

    /**
     * Close modal
     */
    closeModal: function() {
        const modal = document.getElementById('kuulaModal');
        if (modal) {
            modal.style.display = 'none';
            const frame = document.getElementById('kuulaFrame');
            if (frame) frame.src = '';
        }
    },

    /**
     * Initialize delete confirmation
     */
    initDeleteConfirmation: function() {
        // This is handled by the confirmDelete function called from HTML
    },

    /**
     * Show delete confirmation
     */
    confirmDelete: function(title) {
        return confirm(`Are you sure you want to delete "${title}"? This action cannot be undone.`);
    },

    /**
     * Initialize notifications
     */
    initNotifications: function() {
        // Notifications are shown via showNotification function
    },

    /**
     * Show notification
     */
    showNotification: function(message, type = 'info') {
        // Remove existing notifications
        const existingNotifications = document.querySelectorAll('.notification');
        existingNotifications.forEach(notification => notification.remove());

        // Create notification element
        const notification = document.createElement('div');
        notification.className = `notification fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg max-w-sm ${this.getNotificationClass(type)}`;
        notification.innerHTML = `
            <div class="flex items-center">
                <span class="mr-2">${this.getNotificationIcon(type)}</span>
                <span>${message}</span>
                <button onclick="this.parentElement.parentElement.remove()" class="ml-4 text-current opacity-70 hover:opacity-100">
                    ×
                </button>
            </div>
        `;

        document.body.appendChild(notification);

        // Auto remove after 5 seconds
        setTimeout(() => {
            if (notification.parentElement) {
                notification.remove();
            }
        }, 5000);
    },

    /**
     * Get notification CSS class
     */
    getNotificationClass: function(type) {
        const classes = {
            success: 'bg-green-500 text-white',
            error: 'bg-red-500 text-white',
            warning: 'bg-yellow-500 text-black',
            info: 'bg-blue-500 text-white'
        };
        return classes[type] || classes.info;
    },

    /**
     * Get notification icon
     */
    getNotificationIcon: function(type) {
        const icons = {
            success: '✓',
            error: '✕',
            warning: '⚠',
            info: 'ℹ'
        };
        return icons[type] || icons.info;
    }
};

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    window.VirtualTours.init();
});
