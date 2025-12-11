<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QSU | Modern Virtual Gallery</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/cabarroguis/cab_virtualtour.css') }}">
    <script src="{{ asset('js/echo-broadcast.js') }}"></script>
</head>
<body>
    <!-- Animated Background -->
    <div class="animated-bg"></div>
    <div class="particles"></div>

    <!-- Modern Header -->
    <header class="glass-header">
        <div class="header-content">
            <!-- Brand -->
            <div class="header-brand">
                <div class="brand-logos">
                    <img src="{{ asset('images/QSU_Logo-removebg.png') }}" alt="QSU Logo" class="brand-logo">
                    <img src="{{ asset('images/BagongPilipinas.png') }}" alt="PH Logo" class="brand-logo">
                </div>
                <div class="brand-text">
                    <h1>QSU Virtual Gallery</h1>
                    <span class="brand-subtitle">Immersive Digital Experience</span>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="glass-nav">
                <a href="{{ route('cab.homepage') }}" class="nav-link">
                    <i class="fas fa-home"></i>
                    <span>Home</span>
                </a>
                <a href="{{ route('cab.virtualtour') }}" class="nav-link active">
                    <i class="fas fa-vr-cardboard"></i>
                    <span>Virtual Gallery</span>
                </a>
                <a href="{{ route('cab.feedback') }}" class="nav-link">
                    <i class="fas fa-comment"></i>
                    <span>Feedback</span>
                </a>
                <a href="{{ route('cab.contact') }}" class="nav-link">
                    <i class="fas fa-phone"></i>
                    <span>Contact</span>
                </a>
            </nav>

            <!-- Action Button -->
            <a href="{{ route('landing.page') }}" class="glass-action">
                <i class="fas fa-arrow-left"></i>
                <span>Main Site</span>
            </a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="modern-main">
        <!-- Hero Section -->
        <section class="hero-section">
            <div class="hero-content">
                <div class="hero-badge">
                    <i class="fas fa-rocket"></i>
                    Enjoy Virtual Experience
                </div>
                <h1 class="hero-title">Explore Campus in <span>Virtual Tour</span></h1>
                <p class="hero-subtitle">Immerse yourself in our state-of-the-art virtual tours. Experience QSU like never before with cutting-edge technology and stunning visuals.</p>
            </div>
        </section>
        
        <!-- Modern Filter Section -->
        <div class="filter-section-modern">
            <div class="filter-header">
                <h3 class="filter-title">Browse Locations</h3>
                <div class="search-view-container">
                    <!-- Modern Search -->
                    <div class="search-container-modern">
                        <div class="search-icon-modern">
                            <i class="fas fa-search"></i>
                        </div>
                        <input type="text" id="searchInput" placeholder="Search campus locations...">
                        <div class="search-actions-modern">
                            <button class="search-clear-modern" id="clearSearch">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Modern View Toggle -->
                    <div class="view-toggle-modern">
                        <button class="view-btn-modern active" data-view="grid" title="Grid View">
                            <i class="fas fa-th"></i>
                        </button>
                        <button class="view-btn-modern" data-view="list" title="List View">
                            <i class="fas fa-list"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Modern Filter Tabs -->
            <div class="filter-tabs-modern">
                <button class="filter-tab-modern active" data-filter="all">
                    <i class="fas fa-th"></i>
                    All Locations ({{ count($tours) }})
                </button>
                <button class="filter-tab-modern" data-filter="academic">
                    <i class="fas fa-graduation-cap"></i>
                    Academic ({{ $tours->where('category', 'academic')->count() }})
                </button>
                <button class="filter-tab-modern" data-filter="administrative">
                    <i class="fas fa-building"></i>
                    Administrative ({{ $tours->where('category', 'administrative')->count() }})
                </button>
                <button class="filter-tab-modern" data-filter="facilities">
                    <i class="fas fa-university"></i>
                    Facilities ({{ $tours->where('category', 'facilities')->count() }})
                </button>
            </div>
        </div>

        <!-- Modern Gallery Grid -->
        <div class="gallery-grid-modern" id="galleryGridModern">
            @forelse ($tours as $item)
            <div class="gallery-card-modern" data-category="{{ $item->category }}" data-title="{{ strtolower($item->title) }}" data-description="{{ strtolower($item->description) }}" data-kuula-link="{{ $item->kuula_link }}">
                <div class="card-image-modern">
                    @if($item->image)
                    <img src="{{ asset('images/virtual-tours/' . $item->image) }}" alt="{{ $item->title }}" class="card-img-modern">
                    @else
                    <div class="card-placeholder">
                        <i class="fas fa-building"></i>
                    </div>
                    @endif
                    <div class="card-overlay-modern">
                        <div class="overlay-content-modern">
                            <div class="view-button-modern" onclick="openKuulaViewer('{{ $item->kuula_link }}', '{{ $item->title }}', '{{ $item->description }}')">
                                <i class="fas fa-play-circle"></i>
                                <span>Start Virtual Tour</span>
                            </div>
                        </div>
                    </div>
                    <div class="card-badge-modern">
                        <i class="fas fa-vr-cardboard"></i>
                        Virtual Tour Ready
                    </div>
                </div>
                <div class="card-content-modern">
                    <div class="card-header-modern">
                        <h3 class="card-title-modern">{{ $item->title }}</h3>
                        <div class="card-category-modern {{ $item->category }}">
                            {{ $item->category_name ?? ucfirst($item->category) }}
                        </div>
                    </div>
                    <p class="card-description-modern">{{ $item->description }}</p>
                    <div class="card-footer-modern">
                        <div class="card-meta-modern">
                            <i class="fas fa-clock"></i>
                            <span>Interactive Experience</span>
                        </div>
                        <div class="card-arrow-modern">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="empty-state-modern">
                <div class="empty-icon-modern">
                    <i class="fas fa-university"></i>
                </div>
                <h3>No virtual tours available</h3>
                <p>Virtual tours will be available soon. Please check back later.</p>
            </div>
            @endforelse
        </div>

        <!-- Modern Empty State for Search -->
        <div class="empty-state-modern" id="emptyStateModern" style="display: none;">
            <div class="empty-icon-modern">
                <i class="fas fa-search"></i>
            </div>
            <h3>No locations found</h3>
            <p>Try adjusting your search or filter to find what you're looking for.</p>
            <button class="reset-filters-btn-modern" onclick="resetFiltersModern()">
                <i class="fas fa-refresh"></i>
                Reset All Filters
            </button>
        </div>
    </main>

    <!-- Kuula Viewer Modal -->
    <div class="kuula-modal" id="kuulaModal">
        <div class="modal-overlay" onclick="closeKuulaViewer()"></div>
        <div class="modal-container">
            <div class="modal-header">
                <div class="modal-title">
                    <h3 id="modalLocationTitle">Location Title</h3>
                    <p id="modalLocationDesc">Location description</p>
                </div>
                <div class="modal-actions">
                    <button class="modal-btn" onclick="toggleFullscreen()" title="Toggle Fullscreen">
                        <i class="fas fa-expand"></i>
                    </button>
                    <button class="modal-btn" onclick="closeKuulaViewer()" title="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            <div class="modal-content">
                <div class="kuula-container" id="kuulaContainer">
                    <!-- Kuula iframe will be loaded here dynamically -->
                </div>
            </div>
        </div>
    </div>

    <!-- Modern Footer -->
    <footer class="glass-footer">
        <div class="footer-content">
            <div class="footer-brand">
                <div class="footer-logos">
                    <img src="{{ asset('images/QSU_Logo-removebg.png') }}" alt="QSU Logo" class="footer-logo">
                </div>
                <div class="footer-text">
                    <h4>QSU Cabarroguis Campus</h4>
                    <p>Next-Generation Virtual Experience</p>
                </div>
            </div>
            
            <div class="footer-links">
                <a href="#"><i class="fas fa-shield-alt"></i> Privacy</a>
                <a href="#"><i class="fas fa-file-contract"></i> Terms</a>
                <a href="#"><i class="fas fa-universal-access"></i> Accessibility</a>
                <a href="#"><i class="fas fa-question-circle"></i> Help</a>
            </div>
            
            <div class="footer-copyright">
                <p>&copy; 2025 Quirino State University. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Virtual Tour Functions
        function openKuulaViewer(kuulaLink, title, description) {
            // Validate kuulaLink
            if (!kuulaLink || kuulaLink.trim() === '') {
                alert('Virtual tour link is not available.');
                return;
            }
            
            const modal = document.getElementById('kuulaModal');
            const titleElement = document.getElementById('modalLocationTitle');
            const descElement = document.getElementById('modalLocationDesc');
            const container = document.getElementById('kuulaContainer');
            
            // Set modal content
            titleElement.textContent = title || 'Virtual Tour';
            descElement.textContent = description || 'Interactive virtual tour experience';
            
            // Create Kuula embed
            let embedUrl = kuulaLink.trim();
            
            // Ensure the URL has proper parameters
            if (!embedUrl.includes('?')) {
                embedUrl += '?';
            } else {
                embedUrl += '&';
            }
            
            embedUrl += 'logo=1&info=1&fs=1&vr=0&sd=1&thumbs=1';
            
            // Clear previous iframe
            container.innerHTML = '';
            
            // Create new iframe
            const iframe = document.createElement('iframe');
            iframe.src = embedUrl;
            iframe.frameBorder = "0";
            iframe.allowFullscreen = true;
            iframe.allow = "fullscreen; vr; xr-spatial-tracking; gyroscope; accelerometer";
            iframe.style.width = "100%";
            iframe.style.height = "100%";
            iframe.style.border = "none";
            
            container.appendChild(iframe);
            
            // Show modal
            modal.style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        function closeKuulaViewer() {
            const modal = document.getElementById('kuulaModal');
            const container = document.getElementById('kuulaContainer');
            
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
            
            // Clear iframe to stop any running processes
            container.innerHTML = '';
        }

        function toggleFullscreen() {
            const container = document.getElementById('kuulaContainer');
            const iframe = container.querySelector('iframe');
            
            if (!document.fullscreenElement) {
                if (container.requestFullscreen) {
                    container.requestFullscreen();
                } else if (container.webkitRequestFullscreen) {
                    container.webkitRequestFullscreen();
                } else if (container.msRequestFullscreen) {
                    container.msRequestFullscreen();
                }
            } else {
                if (document.exitFullscreen) {
                    document.exitFullscreen();
                } else if (document.webkitExitFullscreen) {
                    document.webkitExitFullscreen();
                } else if (document.msExitFullscreen) {
                    document.msExitFullscreen();
                }
            }
        }

        // Filter and Search Functionality
        function resetFiltersModern() {
            document.querySelectorAll('.filter-tab-modern').forEach(tab => {
                tab.classList.remove('active');
            });
            document.querySelector('.filter-tab-modern[data-filter="all"]').classList.add('active');
            
            document.getElementById('searchInput').value = '';
            
            filterToursModern();
        }

        function filterToursModern() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const activeFilter = document.querySelector('.filter-tab-modern.active').dataset.filter;
            const cards = document.querySelectorAll('.gallery-card-modern');
            let visibleCount = 0;

            cards.forEach(card => {
                const category = card.dataset.category;
                const title = card.dataset.title;
                const description = card.dataset.description;
                
                const matchesCategory = activeFilter === 'all' || category === activeFilter;
                const matchesSearch = !searchTerm || 
                    (title && title.includes(searchTerm)) || 
                    (description && description.includes(searchTerm));
                
                if (matchesCategory && matchesSearch) {
                    card.style.display = 'block';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            // Show/hide empty state
            const emptyState = document.getElementById('emptyStateModern');
            const emptyStateDefault = document.querySelector('.empty-state-modern:not(#emptyStateModern)');
            
            if (visibleCount === 0 && cards.length > 0) {
                if (emptyState) emptyState.style.display = 'block';
                if (emptyStateDefault) emptyStateDefault.style.display = 'none';
            } else {
                if (emptyState) emptyState.style.display = 'none';
                if (emptyStateDefault) emptyStateDefault.style.display = 'block';
            }
        }

        // Event Listeners
        document.addEventListener('DOMContentLoaded', function() {
            // Filter tabs
            document.querySelectorAll('.filter-tab-modern').forEach(tab => {
                tab.addEventListener('click', function() {
                    document.querySelectorAll('.filter-tab-modern').forEach(t => {
                        t.classList.remove('active');
                    });
                    this.classList.add('active');
                    filterToursModern();
                });
            });

            // Search input
            document.getElementById('searchInput').addEventListener('input', filterToursModern);
            
            // Clear search
            document.getElementById('clearSearch').addEventListener('click', function() {
                document.getElementById('searchInput').value = '';
                filterToursModern();
            });

            // View toggle
            document.querySelectorAll('.view-btn-modern').forEach(btn => {
                btn.addEventListener('click', function() {
                    const view = this.dataset.view;
                    const grid = document.getElementById('galleryGridModern');
                    
                    document.querySelectorAll('.view-btn-modern').forEach(b => {
                        b.classList.remove('active');
                    });
                    this.classList.add('active');
                    
                    if (view === 'list') {
                        grid.classList.add('list-view');
                    } else {
                        grid.classList.remove('list-view');
                    }
                });
            });

            // Close modal on ESC key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeKuulaViewer();
                }
            });

            // Close modal when clicking overlay
            document.querySelector('.modal-overlay').addEventListener('click', function() {
                closeKuulaViewer();
            });
        });
    </script>
    <script>
        // Real-time update via Laravel Echo broadcasts
        document.addEventListener('DOMContentLoaded', function() {
            if (window.Echo) {
                window.Echo.channel('virtual-tours')
                    .listen('virtual-tour.updated', function(data) {
                        console.log('Virtual tour updated event received:', data);
                        // Reload the page to show the latest tours
                        setTimeout(() => {
                            location.reload();
                        }, 500);
                    });
            }
        });
    </script>
</body>
</html>