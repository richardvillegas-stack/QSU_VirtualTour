// Modern SuperAdmin Cab Map Tour Manager
class CabMapTourManager {
    constructor() {
        this.init();
    }

    init() {
        this.initializeEventListeners();
        this.initializeDeleteHandlers();
        this.initializePreviewHandlers();
    }

    initializeEventListeners() {
        this.initializeAutoHideAlerts();
        this.initializeKeyboardNavigation();
    }

    initializePreviewHandlers() {
        console.log('Initializing preview handlers...');
        this.initializeModalHandlers();
    }

    initializeModalHandlers() {
        const modal = document.getElementById('previewModal');
        const closeBtn = document.querySelector('.preview-modal-close');
        const closePreviewBtn = document.querySelector('.preview-close-btn');

        if (closeBtn) {
            closeBtn.addEventListener('click', () => {
                this.hidePreview();
            });
        }

        if (closePreviewBtn) {
            closePreviewBtn.addEventListener('click', () => {
                this.hidePreview();
            });
        }

        if (modal) {
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    this.hidePreview();
                }
            });
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                this.hidePreview();
            }
        });
    }

    showKuulaPreview(kuulaLink) {
        console.log('Showing Kuula preview for:', kuulaLink);
        const modal = document.getElementById('previewModal');
        const modalBody = document.querySelector('.preview-modal-body');
        const kuulaIframe = document.getElementById('kuulaIframe');
        const fullViewLink = document.getElementById('fullViewLink');
        const loadingElement = document.querySelector('.preview-loading');

        if (!modal || !modalBody) {
            console.error('Modal elements not found');
            return;
        }

        // Show modal
        modal.style.display = 'block';
        document.body.style.overflow = 'hidden';

        // Show loading
        if (loadingElement) loadingElement.style.display = 'block';
        if (kuulaIframe) kuulaIframe.style.display = 'none';

        // Set full view link
        if (fullViewLink) {
            fullViewLink.href = kuulaLink;
        }

        // Load Kuula iframe
        if (kuulaIframe) {
            kuulaIframe.onload = () => {
                if (loadingElement) loadingElement.style.display = 'none';
                kuulaIframe.style.display = 'block';
            };

            kuulaIframe.onerror = () => {
                if (loadingElement) loadingElement.style.display = 'none';
                this.showPreviewError('Failed to load Kuula preview');
            };

            kuulaIframe.src = kuulaLink;
        }
    }

    showPreviewError(message) {
        const modalBody = document.querySelector('.preview-modal-body');
        if (modalBody) {
            modalBody.innerHTML = `
                <div class="preview-notice" style="text-align: center; padding: 40px; color: #64748b;">
                    <i class="fas fa-exclamation-triangle fa-3x" style="color: #f59e0b; margin-bottom: 16px;"></i>
                    <h4 style="margin-bottom: 8px;">Preview Error</h4>
                    <p style="margin-bottom: 16px;">${message}</p>
                    <button class="preview-close-btn" onclick="tourManager.hidePreview()">
                        <i class="fas fa-times"></i>
                        Close
                    </button>
                </div>
            `;
        }
    }

    hidePreview() {
        console.log('Hiding preview');
        const modal = document.getElementById('previewModal');
        const kuulaIframe = document.getElementById('kuulaIframe');
        
        if (modal) {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
        
        // Reset iframe source to stop any ongoing loading
        if (kuulaIframe) {
            kuulaIframe.src = '';
        }
    }

    testKuulaPreview() {
        const kuulaInput = document.getElementById('kuulaLinkInput');
        const kuulaPreview = document.getElementById('kuulaPreview');
        
        if (kuulaInput && kuulaInput.value && kuulaInput.value.includes('kuula.co')) {
            kuulaPreview.src = kuulaInput.value;
        } else {
            alert('Please enter a valid Kuula link first');
        }
    }

    initializeDeleteHandlers() {
        const deleteForms = document.querySelectorAll('.delete-form');
        
        deleteForms.forEach(form => {
            const deleteBtn = form.querySelector('.btn-delete');
            
            if (deleteBtn) {
                deleteBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    this.showDeleteConfirmation(form);
                });
            }
        });
    }

    showDeleteConfirmation(form) {
        if (confirm('Are you sure you want to delete this tour? This action cannot be undone.')) {
            this.showLoadingState(form.querySelector('.btn-delete'), 'Deleting...');
            form.submit();
        }
    }

    showLoadingState(button, text) {
        if (!button) return;
        
        const originalHTML = button.innerHTML;
        button.innerHTML = `<span class="spinner"></span> ${text}`;
        button.disabled = true;
        
        setTimeout(() => {
            if (button.disabled) {
                button.innerHTML = originalHTML;
                button.disabled = false;
            }
        }, 8000);
    }

    initializeAutoHideAlerts() {
        const successMessages = document.querySelectorAll('.alert-success');
        
        successMessages.forEach(alert => {
            setTimeout(() => {
                this.hideElement(alert);
            }, 5000);
        });
    }

    hideElement(element) {
        element.style.transition = 'all 0.5s ease';
        element.style.opacity = '0';
        element.style.transform = 'translateY(-20px)';
        setTimeout(() => {
            if (element.parentNode) {
                element.remove();
            }
        }, 500);
    }

    initializeKeyboardNavigation() {
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                this.hidePreview();
            }
        });
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, initializing CabMapTourManager...');
    window.tourManager = new CabMapTourManager();
});