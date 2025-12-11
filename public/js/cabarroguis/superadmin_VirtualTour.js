/**
 * SuperAdmin Virtual Tour Management
 * Handles dynamic Kuula embedding, drag & drop sorting, and tour management
 */

class VirtualTourManager {
    constructor() {
        this.init();
    }

    init() {
        this.bindEvents();
        this.initializeKuulaPreviews();
        this.initializeSortable();
    }

    bindEvents() {
        // Delete confirmation
        document.querySelectorAll('.btn-delete').forEach(button => {
            button.addEventListener('click', (e) => {
                if (!confirm('Are you sure you want to delete this virtual tour? This action cannot be undone.')) {
                    e.preventDefault();
                }
            });
        });

        // Form validation
        const forms = document.querySelectorAll('form');
        forms.forEach(form => {
            form.addEventListener('submit', this.validateForm.bind(this));
        });

        // Kuula link validation
        const kuulaInputs = document.querySelectorAll('input[name="kuula_link"]');
        kuulaInputs.forEach(input => {
            input.addEventListener('blur', this.validateKuulaLink.bind(this));
        });

        // Force delete confirmation
        document.querySelectorAll('form[action*="force-delete"]').forEach(form => {
            form.addEventListener('submit', (e) => {
                if (!confirm('⚠️ WARNING: This will permanently delete the virtual tour and all associated data. This action cannot be undone! Are you absolutely sure?')) {
                    e.preventDefault();
                }
            });
        });
    }

    initializeSortable() {
        const sortable = document.getElementById('sortable');
        if (sortable) {
            new Sortable(sortable, {
                handle: '.drag-handle',
                animation: 150,
                ghostClass: 'sortable-ghost',
                chosenClass: 'sortable-chosen',
                dragClass: 'sortable-drag',
                onEnd: (evt) => {
                    this.updateSortOrder();
                }
            });
        }
    }

    updateSortOrder() {
        const rows = document.querySelectorAll('#sortable tr');
        const order = Array.from(rows).map(row => row.getAttribute('data-id'));
        
        fetch('{{ route("superadmin.cab.virtual-tours.update-sort-order") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ order: order })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                this.showNotification('Sort order updated successfully!', 'success');
                // Update order numbers in UI
                rows.forEach((row, index) => {
                    const orderCell = row.querySelector('td:nth-child(3) small');
                    if (orderCell) {
                        orderCell.textContent = `Order: ${index}`;
                    }
                });
            } else {
                this.showNotification('Failed to update sort order.', 'error');
            }
        })
        .catch(error => {
            console.error('Error updating sort order:', error);
            this.showNotification('Error updating sort order.', 'error');
        });
    }

    validateForm(e) {
        const form = e.target;
        const kuulaInput = form.querySelector('input[name="kuula_link"]');
        
        if (kuulaInput && !this.isValidKuulaLink(kuulaInput.value)) {
            e.preventDefault();
            this.showError(kuulaInput, 'Please enter a valid Kuula link starting with https://kuula.co');
            return false;
        }

        return true;
    }

    validateKuulaLink(e) {
        const input = e.target;
        const value = input.value.trim();

        if (value && !this.isValidKuulaLink(value)) {
            this.showError(input, 'Kuula link must start with https://kuula.co');
        } else {
            this.clearError(input);
        }
    }

    isValidKuulaLink(link) {
        return /^https?:\/\/(www\.)?kuula\.co/i.test(link);
    }

    showError(input, message) {
        this.clearError(input);
        
        const errorDiv = document.createElement('div');
        errorDiv.className = 'error-message';
        errorDiv.style.color = '#ef4444';
        errorDiv.style.fontSize = '12px';
        errorDiv.style.marginTop = '5px';
        errorDiv.textContent = message;
        
        input.style.borderColor = '#ef4444';
        input.parentNode.appendChild(errorDiv);
    }

    clearError(input) {
        const existingError = input.parentNode.querySelector('.error-message');
        if (existingError) {
            existingError.remove();
        }
        input.style.borderColor = '';
    }

    initializeKuulaPreviews() {
        // Initialize Kuula previews in table
        document.querySelectorAll('.iframe-wrapper iframe').forEach(iframe => {
            const src = iframe.getAttribute('src');
            if (src && this.isValidKuulaLink(src)) {
                iframe.onload = () => {
                    console.log('Kuula preview loaded:', src);
                };
                iframe.onerror = () => {
                    this.handlePreviewError(iframe);
                };
            }
        });
    }

    handlePreviewError(iframe) {
        iframe.style.background = '#f3f4f6';
        iframe.srcdoc = `
            <!DOCTYPE html>
            <html>
            <head>
                <style>
                    body { 
                        margin: 0; 
                        padding: 0; 
                        display: flex; 
                        align-items: center; 
                        justify-content: center; 
                        height: 100vh; 
                        background: #f3f4f6; 
                        color: #6b7280; 
                        font-family: Arial, sans-serif; 
                    }
                    .error-content { 
                        text-align: center; 
                        padding: 20px; 
                    }
                </style>
            </head>
            <body>
                <div class="error-content">
                    <div style="font-size: 24px; margin-bottom: 10px;">⚠️</div>
                    <div>Preview unavailable</div>
                    <div style="font-size: 12px; margin-top: 5px;">Check Kuula link</div>
                </div>
            </body>
            </html>
        `;
    }

    showNotification(message, type = 'info') {
        // Create notification element
        const notification = document.createElement('div');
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
                document.body.removeChild(notification);
            }, 300);
        }, 3000);
    }
}

// Image preview for forms
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        const previewId = input.getAttribute('data-preview') || 'imagePreview';
        const preview = document.getElementById(previewId);
        
        reader.onload = function(e) {
            if (preview) {
                preview.innerHTML = `
                    <div style="text-align: center;">
                        <img src="${e.target.result}" alt="Preview" style="max-width: 200px; border-radius: 6px; border: 2px solid #e5e7eb;">
                        <p style="color: #6b7280; font-size: 12px; margin-top: 5px;">Image Preview</p>
                    </div>
                `;
            }
        };
        
        reader.readAsDataURL(input.files[0]);
    }
}

// Initialize when document is ready
document.addEventListener('DOMContentLoaded', function() {
    new VirtualTourManager();

    // Image preview handlers
    document.querySelectorAll('input[type="file"][name="image"]').forEach(input => {
        input.addEventListener('change', function() {
            previewImage(this);
        });
    });

    // Auto-format Kuula links
    document.querySelectorAll('input[name="kuula_link"]').forEach(input => {
        input.addEventListener('blur', function() {
            let value = this.value.trim();
            if (value && !value.startsWith('https://')) {
                value = 'https://' + value;
                this.value = value;
            }
        });
    });
});

// Utility functions
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        alert('Kuula link copied to clipboard!');
    });
}

function extractKuulaCode(link) {
    const match = link.match(/kuula\.co\/([a-zA-Z0-9\-]+)/);
    return match ? match[1] : null;
}