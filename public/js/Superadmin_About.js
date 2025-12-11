// SuperAdmin About Management JavaScript
class AboutManagement {
    constructor() {
        this.init();
    }

    init() {
        this.initCharacterCounter();
        this.initImagePreview();
        this.initFormValidation();
        console.log('About Management initialized');
    }

    // Character counter for description
    initCharacterCounter() {
        const descriptionInput = document.getElementById('description');
        const charCount = document.getElementById('charCount');

        if (descriptionInput && charCount) {
            descriptionInput.addEventListener('input', () => {
                const length = descriptionInput.value.length;
                charCount.textContent = `${length}/255 characters`;
                
                // Change color when approaching limit
                if (length > 200) {
                    charCount.style.color = '#f59e0b'; // warning
                } else if (length > 240) {
                    charCount.style.color = '#ef4444'; // error
                } else {
                    charCount.style.color = '#64748b'; // default
                }
            });

            // Trigger initial count
            descriptionInput.dispatchEvent(new Event('input'));
        }
    }

    // Image preview functionality
    initImagePreview() {
        // This will be called by the onchange attribute in the HTML
    }

    // Form validation
    initFormValidation() {
        const form = document.getElementById('aboutForm');
        if (form) {
            form.addEventListener('submit', (e) => {
                const title = document.getElementById('title').value.trim();
                const description = document.getElementById('description').value.trim();
                const imageInput = document.getElementById('image');
                
                let isValid = true;
                let errorMessage = '';

                // Title validation
                if (!title) {
                    isValid = false;
                    errorMessage = 'Title is required';
                } else if (title.length > 100) {
                    isValid = false;
                    errorMessage = 'Title must be 100 characters or less';
                }

                // Description validation
                if (!description) {
                    isValid = false;
                    errorMessage = 'Description is required';
                } else if (description.length > 255) {
                    isValid = false;
                    errorMessage = 'Description must be 255 characters or less';
                }

                // For create form, image is required
                if (form.action.includes('store') && (!imageInput || !imageInput.files[0])) {
                    isValid = false;
                    errorMessage = 'Image is required';
                }

                if (!isValid) {
                    e.preventDefault();
                    this.showToast(errorMessage, 'error');
                }
            });
        }
    }

    // Toast notification
    showToast(message, type = 'info') {
        // Remove existing toasts
        const existingToasts = document.querySelectorAll('.custom-toast');
        existingToasts.forEach(toast => toast.remove());

        const toast = document.createElement('div');
        toast.className = `custom-toast custom-toast-${type}`;
        toast.innerHTML = `
            <div class="toast-content">
                <i class="fas fa-${type === 'error' ? 'exclamation-circle' : 'check-circle'}"></i>
                <span>${message}</span>
            </div>
        `;

        // Add styles
        toast.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: ${type === 'error' ? '#ef4444' : '#10b981'};
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 0.5rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            z-index: 10000;
            animation: slideInRight 0.3s ease;
            max-width: 400px;
        `;

        document.body.appendChild(toast);

        // Remove after 5 seconds
        setTimeout(() => {
            toast.style.animation = 'slideOutRight 0.3s ease';
            setTimeout(() => toast.remove(), 300);
        }, 5000);
    }
}

// Image preview function (called from HTML onchange)
function previewImage(input) {
    const preview = document.getElementById('preview');
    const previewContainer = document.getElementById('imagePreview');

    if (input.files && input.files[0]) {
        const reader = new FileReader();

        reader.onload = function(e) {
            preview.src = e.target.result;
            previewContainer.style.display = 'block';
        }

        reader.readAsDataURL(input.files[0]);
    } else {
        previewContainer.style.display = 'none';
    }
}

// Confirmation for delete actions
function confirmDelete() {
    return confirm('Are you sure you want to delete this about entry? This action cannot be undone.');
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.aboutManagement = new AboutManagement();
});

// Add CSS animations
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
    
    .toast-content {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
`;
document.head.appendChild(style);