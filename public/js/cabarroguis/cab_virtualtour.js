/* =======================
   MODERN VIRTUAL GALLERY SCRIPT
   Advanced Interactions & Animations
   ======================= */
class ModernVirtualGallery {
    constructor() {
        this.currentView = 'grid';
        this.activeFilter = 'all';
        this.currentKuulaLink = null;
        this.isFullscreen = false;
        this.currentTourIndex = 0;
        this.tourItems = [];
        
        this.init();
    }

    init() {
        console.log('🚀 Initializing Modern Virtual Gallery...');
        this.createParticles();
        this.bindEvents();
        this.initSmoothAnimations();
        this.initIntersectionObserver();
        this.initKeyboardShortcuts();
        this.collectTourItems();
        console.log('✅ Modern Virtual Gallery initialized');
    }

    collectTourItems() {
        this.tourItems = Array.from(document.querySelectorAll('.gallery-card-modern'));
        console.log(`📸 Collected ${this.tourItems.length} tour items`);
    }

    createParticles() {
        const particlesContainer = document.querySelector('.particles');
        if (!particlesContainer) return;

        const particleCount = 15;
        
        for (let i = 0; i < particleCount; i++) {
            const particle = document.createElement('div');
            particle.className = 'particle';
            
            // Random properties
            const size = Math.random() * 4 + 1;
            const left = Math.random() * 100;
            const animationDuration = Math.random() * 20 + 10;
            const animationDelay = Math.random() * 5;
            
            particle.style.width = `${size}px`;
            particle.style.height = `${size}px`;
            particle.style.left = `${left}%`;
            particle.style.animationDuration = `${animationDuration}s`;
            particle.style.animationDelay = `${animationDelay}s`;
            
            particlesContainer.appendChild(particle);
        }
    }

    bindEvents() {
        console.log('🔗 Binding modern events...');

        // Modern filter tabs
        document.querySelectorAll('.filter-tab-modern').forEach(tab => {
            tab.addEventListener('click', (e) => {
                this.handleFilterTabClick(e.target);
            });
        });

        // Modern view toggle
        document.querySelectorAll('.view-btn-modern').forEach(btn => {
            btn.addEventListener('click', (e) => {
                this.handleViewToggle(e.target);
            });
        });

        // Modern search functionality
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            searchInput.addEventListener('input', (e) => {
                this.handleSearchInput(e.target);
            });

            searchInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    this.filterGalleryItems();
                }
            });

            // Clear search
            document.getElementById('clearSearch')?.addEventListener('click', () => {
                this.clearSearch();
            });
        }

        // Modern card interactions
        document.addEventListener('click', (e) => {
            const card = e.target.closest('.gallery-card-modern');
            if (card) {
                this.handleCardClick(card);
            }
        });

        // Close modal on overlay click
        document.querySelector('.modal-overlay')?.addEventListener('click', () => {
            this.closeKuulaViewer();
        });

        // Close modal on escape
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                this.closeKuulaViewer();
            }
            
            // Navigation between tours when modal is open
            if (document.getElementById('kuulaModal').classList.contains('active')) {
                if (e.key === 'ArrowLeft') {
                    this.navigateToPreviousTour();
                } else if (e.key === 'ArrowRight') {
                    this.navigateToNextTour();
                }
            }
        });

        console.log('✅ All modern events bound successfully');
    }

    handleFilterTabClick(tab) {
        // Remove active class from all tabs
        document.querySelectorAll('.filter-tab-modern').forEach(t => {
            t.classList.remove('active');
        });
        
        // Add active class to clicked tab
        tab.classList.add('active');
        
        this.activeFilter = tab.dataset.filter;
        this.filterGalleryItems();
        
        // Add ripple effect
        this.createRippleEffect(tab);
    }

    handleViewToggle(button) {
        document.querySelectorAll('.view-btn-modern').forEach(btn => {
            btn.classList.remove('active');
        });
        button.classList.add('active');
        
        this.currentView = button.dataset.view;
        this.toggleGridView();
        
        // Add ripple effect
        this.createRippleEffect(button);
    }

    toggleGridView() {
        const grid = document.getElementById('galleryGridModern');
        if (this.currentView === 'list') {
            grid.classList.add('list-view');
        } else {
            grid.classList.remove('list-view');
        }
    }

    handleSearchInput(input) {
        const clearBtn = document.getElementById('clearSearch');
        if (input.value.length > 0) {
            clearBtn.classList.add('visible');
        } else {
            clearBtn.classList.remove('visible');
        }
        
        this.debounce(() => {
            this.filterGalleryItems();
        }, 300)();
    }

    clearSearch() {
        const searchInput = document.getElementById('searchInput');
        const clearBtn = document.getElementById('clearSearch');
        
        searchInput.value = '';
        clearBtn.classList.remove('visible');
        searchInput.focus();
        this.filterGalleryItems();
    }

    handleCardClick(card) {
        // Create ripple effect
        this.createRippleEffect(card);
        
        // Get card data
        const link = card.dataset.kuulaLink;
        const title = card.querySelector('.card-title-modern').textContent;
        const description = card.querySelector('.card-description-modern').textContent;
        
        // Find the index of this card in the tour items
        this.currentTourIndex = this.tourItems.indexOf(card);
        
        if (link) {
            this.openKuulaViewer(link, title, description);
        }
    }

    createRippleEffect(element) {
        const ripple = document.createElement('span');
        const rect = element.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const x = event.clientX - rect.left - size / 2;
        const y = event.clientY - rect.top - size / 2;
        
        ripple.style.width = ripple.style.height = size + 'px';
        ripple.style.left = x + 'px';
        ripple.style.top = y + 'px';
        ripple.classList.add('ripple');
        
        element.style.position = 'relative';
        element.style.overflow = 'hidden';
        element.appendChild(ripple);
        
        setTimeout(() => {
            ripple.remove();
        }, 600);
    }

    filterGalleryItems() {
        const searchTerm = document.getElementById('searchInput')?.value.toLowerCase() || '';
        const items = document.querySelectorAll('.gallery-card-modern');
        const emptyState = document.getElementById('emptyStateModern');
        const resultsCount = document.getElementById('searchResultsCount');

        let visibleCount = 0;

        items.forEach((item, index) => {
            const title = item.querySelector('.card-title-modern').textContent.toLowerCase();
            const desc = item.querySelector('.card-description-modern').textContent.toLowerCase();
            const category = item.dataset.category;
            
            const matchesSearch = title.includes(searchTerm) || desc.includes(searchTerm);
            const matchesFilter = this.activeFilter === 'all' || category === this.activeFilter;

            const isVisible = matchesSearch && matchesFilter;
            
            if (isVisible) {
                item.style.display = 'block';
                visibleCount++;
                // Staggered animation
                setTimeout(() => {
                    this.animateCardAppearance(item);
                }, index * 50);
            } else {
                item.style.display = 'none';
            }
        });

        // Update results count if element exists
        if (resultsCount) {
            resultsCount.textContent = visibleCount;
        }

        // Show/hide empty state
        if (visibleCount === 0) {
            emptyState.classList.add('visible');
        } else {
            emptyState.classList.remove('visible');
        }

        // Re-collect tour items after filtering
        this.collectTourItems();
    }

    animateCardAppearance(card) {
        card.style.animation = 'none';
        setTimeout(() => {
            card.style.animation = 'fadeInUp 0.6s ease-out';
        }, 50);
    }

    initIntersectionObserver() {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '50px'
        });

        // Observe all modern cards
        document.querySelectorAll('.gallery-card-modern').forEach(card => {
            observer.observe(card);
        });
    }

    initSmoothAnimations() {
        // Add ripple effect styles
        const style = document.createElement('style');
        style.textContent = `
            .ripple {
                position: absolute;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.3);
                transform: scale(0);
                animation: ripple-animation 0.6s linear;
                pointer-events: none;
            }
            
            @keyframes ripple-animation {
                to {
                    transform: scale(4);
                    opacity: 0;
                }
            }
            
            .gallery-card-modern {
                opacity: 0;
                transform: translateY(30px);
                transition: opacity 0.6s ease, transform 0.6s ease;
            }

            .navigation-controls {
                position: absolute;
                bottom: 20px;
                left: 50%;
                transform: translateX(-50%);
                display: flex;
                gap: 10px;
                z-index: 100;
            }

            .nav-btn {
                background: var(--bg-glass);
                backdrop-filter: blur(10px);
                border: 1px solid var(--glass-border);
                color: var(--text-primary);
                width: 40px;
                height: 40px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                transition: all 0.3s ease;
            }

            .nav-btn:hover {
                background: var(--primary);
                transform: translateY(-2px);
            }

            .nav-btn:disabled {
                opacity: 0.5;
                cursor: not-allowed;
            }

            .nav-btn:disabled:hover {
                background: var(--bg-glass);
                transform: none;
            }
        `;
        document.head.appendChild(style);
    }

    openKuulaViewer(link, title, description) {
        this.currentKuulaLink = link;
        
        document.getElementById('modalLocationTitle').textContent = title;
        document.getElementById('modalLocationDesc').textContent = description;
        
        const modal = document.getElementById('kuulaModal');
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
        
        this.loadKuulaIframe(link);
        this.addNavigationControls();
    }

    loadKuulaIframe(link) {
        const container = document.getElementById('kuulaContainer');
        
        container.innerHTML = this.createLoadingState();
        
        setTimeout(() => {
            const iframe = document.createElement('iframe');
            iframe.src = link;
            iframe.allowFullscreen = true;
            iframe.style.width = '100%';
            iframe.style.height = '100%';
            iframe.style.border = 'none';
            iframe.allow = 'accelerometer; gyroscope; vr; xr; xr-spatial-tracking; fullscreen;';
            iframe.referrerPolicy = 'no-referrer';
            iframe.title = `Virtual Tour - ${document.getElementById('modalLocationTitle').textContent}`;
            
            iframe.onload = () => {
                console.log('✅ Virtual Tour loaded successfully');
                // Focus the iframe for keyboard interactions
                iframe.contentWindow.focus();
            };
            
            iframe.onerror = () => {
                this.showErrorState();
            };
            
            container.innerHTML = '';
            container.appendChild(iframe);
        }, 500);
    }

    addNavigationControls() {
        const modalContent = document.querySelector('.modal-content');
        let navControls = modalContent.querySelector('.navigation-controls');
        
        if (!navControls) {
            navControls = document.createElement('div');
            navControls.className = 'navigation-controls';
            navControls.innerHTML = `
                <button class="nav-btn" id="prevTour" title="Previous Tour (←)">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="nav-btn" id="nextTour" title="Next Tour (→)">
                    <i class="fas fa-chevron-right"></i>
                </button>
            `;
            modalContent.appendChild(navControls);

            // Add event listeners for navigation
            document.getElementById('prevTour').addEventListener('click', () => {
                this.navigateToPreviousTour();
            });

            document.getElementById('nextTour').addEventListener('click', () => {
                this.navigateToNextTour();
            });
        }

        this.updateNavigationButtons();
    }

    updateNavigationButtons() {
        const prevBtn = document.getElementById('prevTour');
        const nextBtn = document.getElementById('nextTour');

        if (prevBtn && nextBtn) {
            prevBtn.disabled = this.currentTourIndex <= 0;
            nextBtn.disabled = this.currentTourIndex >= this.tourItems.length - 1;
        }
    }

    navigateToPreviousTour() {
        if (this.currentTourIndex > 0) {
            this.currentTourIndex--;
            this.loadTourByIndex(this.currentTourIndex);
        }
    }

    navigateToNextTour() {
        if (this.currentTourIndex < this.tourItems.length - 1) {
            this.currentTourIndex++;
            this.loadTourByIndex(this.currentTourIndex);
        }
    }

    loadTourByIndex(index) {
        const tourItem = this.tourItems[index];
        if (tourItem) {
            const link = tourItem.dataset.kuulaLink;
            const title = tourItem.querySelector('.card-title-modern').textContent;
            const description = tourItem.querySelector('.card-description-modern').textContent;
            
            this.currentKuulaLink = link;
            document.getElementById('modalLocationTitle').textContent = title;
            document.getElementById('modalLocationDesc').textContent = description;
            
            this.loadKuulaIframe(link);
            this.updateNavigationButtons();
            
            // Add smooth transition effect
            this.animateModalTransition();
        }
    }

    animateModalTransition() {
        const container = document.getElementById('kuulaContainer');
        container.style.opacity = '0';
        container.style.transition = 'opacity 0.3s ease';
        
        setTimeout(() => {
            container.style.opacity = '1';
        }, 300);
    }

    createLoadingState() {
        return `
            <div class="loading-state">
                <div class="loading-spinner-large"></div>
                <div class="loading-text">
                    <h4>Loading Virtual Experience</h4>
                    <p>Initializing immersive tour...</p>
                </div>
            </div>
        `;
    }

    showErrorState() {
        const container = document.getElementById('kuulaContainer');
        container.innerHTML = `
            <div class="error-state">
                <div class="error-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="error-text">
                    <h4>Unable to Load Virtual Tour</h4>
                    <p>Please check your connection and try again.</p>
                    <button class="retry-btn" onclick="modernGallery.retryLoading()">
                        <i class="fas fa-redo"></i>
                        Retry
                    </button>
                </div>
            </div>
        `;
    }

    retryLoading() {
        if (this.currentKuulaLink) {
            this.loadKuulaIframe(this.currentKuulaLink);
        }
    }

    closeKuulaViewer() {
        const modal = document.getElementById('kuulaModal');
        modal.classList.remove('active');
        document.body.style.overflow = '';
        
        const container = document.getElementById('kuulaContainer');
        container.innerHTML = '';
        
        this.isFullscreen = false;
        
        // Remove navigation controls
        const navControls = document.querySelector('.navigation-controls');
        if (navControls) {
            navControls.remove();
        }
    }

    toggleFullscreen() {
        const modalContainer = document.querySelector('.modal-container');
        
        if (!this.isFullscreen) {
            modalContainer.classList.add('fullscreen');
            this.isFullscreen = true;
        } else {
            modalContainer.classList.remove('fullscreen');
            this.isFullscreen = false;
        }
    }

    clearAllFilters() {
        this.clearSearch();
        
        document.querySelectorAll('.filter-tab-modern').forEach(tab => {
            tab.classList.remove('active');
        });
        document.querySelector('.filter-tab-modern[data-filter="all"]').classList.add('active');
        this.activeFilter = 'all';
        
        document.querySelectorAll('.view-btn-modern').forEach(btn => {
            btn.classList.remove('active');
        });
        document.querySelector('.view-btn-modern[data-view="grid"]').classList.add('active');
        this.currentView = 'grid';
        this.toggleGridView();
        
        this.filterGalleryItems();
    }

    initKeyboardShortcuts() {
        document.addEventListener('keydown', (e) => {
            // Search focus
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                const searchInput = document.getElementById('searchInput');
                if (searchInput) {
                    searchInput.focus();
                }
            }
            
            // Filter shortcuts
            if (e.altKey) {
                switch(e.key) {
                    case '1':
                        e.preventDefault();
                        this.setFilter('all');
                        break;
                    case '2':
                        e.preventDefault();
                        this.setFilter('academic');
                        break;
                    case '3':
                        e.preventDefault();
                        this.setFilter('administrative');
                        break;
                    case '4':
                        e.preventDefault();
                        this.setFilter('facilities');
                        break;
                }
            }
        });
    }

    setFilter(filter) {
        const tab = document.querySelector(`.filter-tab-modern[data-filter="${filter}"]`);
        if (tab) {
            this.handleFilterTabClick(tab);
        }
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
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    console.log('📄 DOM fully loaded, initializing Modern Virtual Gallery...');
    window.modernGallery = new ModernVirtualGallery();
});

// Global functions for HTML onclick handlers
window.openKuulaViewer = function(link, title, description) {
    window.modernGallery.openKuulaViewer(link, title, description);
};

window.closeKuulaViewer = function() {
    window.modernGallery.closeKuulaViewer();
};

window.toggleFullscreen = function() {
    window.modernGallery.toggleFullscreen();
};

window.resetFiltersModern = function() {
    window.modernGallery.clearAllFilters();
};