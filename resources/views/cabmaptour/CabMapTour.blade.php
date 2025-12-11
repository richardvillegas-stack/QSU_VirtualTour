<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QSU Cabarroguis - Virtual Campus Tour</title>
    <link rel="stylesheet" href="{{ asset('css/cabarroguis/CabMapTour.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
</head>
<body>
    <!-- Loading Screen -->
    <div class="loading-screen">
        <div class="loading-content">
            <div class="loading-spinner"></div>
            <h3>Loading Virtual Campus Tour</h3>
            <p>Preparing your immersive experience...</p>
        </div>
    </div>

    <!-- Header Section -->
    <header class="tour-header">
        <div class="container">
            <nav class="tour-nav">
                <a href="http://127.0.0.1:8000/cab/dashboard" class="nav-back">
                    <i class="fas fa-arrow-left"></i>
                    Back to Dashboard
                </a>
                <div class="nav-controls">
                    <button class="nav-control-btn" id="themeToggle">
                        <i class="fas fa-moon"></i>
                    </button>
                </div>
            </nav>
            <div class="header-content">
                <div class="header-badge">Virtual Experience</div>
                <h1 class="animate__animated animate__fadeInUp">Explore QSU Cabarroguis</h1>
                <p class="animate__animated animate__fadeInUp animate__delay-1s">Immerse yourself in our campus through stunning 360° virtual experiences</p>
            </div>
        </div>
    </header>

    <!-- Digital Map Interface -->
    <main class="tour-main">
        <div class="container">
            <div class="digital-map-container">
                <div class="map-header">
                    <div class="map-title">
                        <i class="fas fa-map-marked-alt"></i>
                        Interactive Campus Map
                        <span class="map-status">Live</span>
                    </div>
                    <div class="map-controls">
                        <button class="map-control-btn" id="searchLocations">
                            <i class="fas fa-search"></i>
                            Search
                        </button>
                        <button class="map-control-btn" id="mapLayers">
                            <i class="fas fa-layer-group"></i>
                            Layers
                        </button>
                        <button class="map-control-btn" id="vrMode">
                            <i class="fas fa-vr-cardboard"></i>
                            VR Mode
                        </button>
                    </div>
                </div>
                
                <div class="map-content">
                    <div class="map-view">
                        <div class="kuula-container">
                            @if($tours->count() > 0)
                                @foreach($tours as $index => $tour)
                                    <div class="tour-scene {{ $index === 0 ? 'active' : '' }}" data-tour-id="{{ $tour->id }}">
                                        <iframe 
                                            class="kuula-embed"
                                            src="{{ $tour->kuula_link }}"
                                            frameborder="0"
                                            allowfullscreen
                                            allowvr
                                            loading="lazy">
                                        </iframe>
                                        <div class="scene-info">
                                            <h4>{{ $tour->title }}</h4>
                                            <p>{{ $tour->description ?? 'Explore this location' }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="tour-scene active">
                                    <iframe 
                                        class="kuula-embed"
                                        src="https://kuula.co/share/collection/7FhvN?logo=1&info=1&fs=1&vr=0&sd=1&thumbs=1"
                                        frameborder="0"
                                        allowfullscreen
                                        allowvr>
                                    </iframe>
                                    <div class="scene-info">
                                        <h4>Main Campus Overview</h4>
                                        <p>Explore our beautiful campus grounds</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                        
                        <div class="map-overlay">
                            <div class="overlay-content">
                                <h3>Welcome to QSU Cabarroguis</h3>
                                <p>Navigate through our campus using the interactive map or explore locations from the sidebar</p>
                                <div class="overlay-actions">
                                    <button class="btn btn-gradient" id="startTour">
                                        <i class="fas fa-play"></i>
                                        Start Guided Tour
                                    </button>
                                    <button class="btn btn-outline" id="exploreFreely">
                                        <i class="fas fa-compass"></i>
                                        Explore Freely
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="map-navigation">
                            <button class="nav-btn prev-scene">
                                <i class="fas fa-chevron-left"></i>
                            </button>
                            <button class="nav-btn next-scene">
                                <i class="fas fa-chevron-right"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="map-sidebar">
                        <div class="sidebar-section">
                            <div class="section-header">
                                <h3><i class="fas fa-building"></i> Campus Locations</h3>
                                <div class="section-badge">{{ $tours->count() }} spots</div>
                            </div>
                            <div class="location-list">
                                @if($tours->count() > 0)
                                    @foreach($tours as $index => $tour)
                                        <div class="location-item {{ $index === 0 ? 'active' : '' }}" data-scene-index="{{ $index }}">
                                            <div class="location-icon">
                                                <i class="fas fa-{{ $this->getLocationIcon($tour->title) }}"></i>
                                            </div>
                                            <div class="location-info">
                                                <h4>{{ $tour->title }}</h4>
                                                <p>{{ $tour->description ?? 'Click to explore' }}</p>
                                            </div>
                                            <div class="location-indicator">
                                                <i class="fas fa-chevron-right"></i>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <!-- Default locations when no tours available -->
                                    <div class="location-item active" data-scene-index="0">
                                        <div class="location-icon">
                                            <i class="fas fa-university"></i>
                                        </div>
                                        <div class="location-info">
                                            <h4>Main Building</h4>
                                            <p>Administration and classrooms</p>
                                        </div>
                                        <div class="location-indicator">
                                            <i class="fas fa-chevron-right"></i>
                                        </div>
                                    </div>
                                    <div class="location-item" data-scene-index="1">
                                        <div class="location-icon">
                                            <i class="fas fa-book"></i>
                                        </div>
                                        <div class="location-info">
                                            <h4>Library</h4>
                                            <p>Research and study areas</p>
                                        </div>
                                        <div class="location-indicator">
                                            <i class="fas fa-chevron-right"></i>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                        
                        <div class="sidebar-section">
                            <div class="section-header">
                                <h3><i class="fas fa-vr-cardboard"></i> Tour Controls</h3>
                            </div>
                            <div class="tour-controls">
                                <button class="control-btn" id="fullScreenBtn">
                                    <i class="fas fa-expand"></i>
                                    Full Screen
                                </button>
                                @if($tours->count() > 0)
                                    @foreach($tours as $tour)
                                        <button class="control-btn share-tour" data-link="{{ $tour->kuula_link }}">
                                            <i class="fas fa-share-alt"></i>
                                            Share
                                        </button>
                                    @endforeach
                                @else
                                    <button class="control-btn share-tour" data-link="https://kuula.co/share/collection/7FhvN">
                                        <i class="fas fa-share-alt"></i>
                                        Share
                                    </button>
                                @endif
                                <button class="control-btn" id="tourInfo">
                                    <i class="fas fa-info-circle"></i>
                                    Info
                                </button>
                            </div>
                        </div>
                        
                        <div class="sidebar-section">
                            <div class="section-header">
                                <h3><i class="fas fa-clock"></i> Quick Stats</h3>
                            </div>
                            <div class="stats-grid">
                                <div class="stat-item">
                                    <div class="stat-value">{{ $tours->count() }}</div>
                                    <div class="stat-label">Locations</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-value">360°</div>
                                    <div class="stat-label">Views</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-value">VR</div>
                                    <div class="stat-label">Ready</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="tour-footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-brand">
                    <div class="footer-logo">
                        <i class="fas fa-university"></i>
                        <span>QSU Cabarroguis</span>
                    </div>
                    <p>Experience our beautiful campus through immersive virtual reality tours</p>
                    <div class="social-links">
                        <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="footer-links">
                    <div class="link-group">
                        <h4>Quick Links</h4>
                        <a href="http://127.0.0.1:8000/cab/dashboard">Dashboard</a>
                        <a href="#">Campus Map</a>
                        <a href="#">Virtual Tours</a>
                        <a href="#">Events</a>
                    </div>
                    <div class="link-group">
                        <h4>Support</h4>
                        <a href="#">Help Center</a>
                        <a href="#">Contact Us</a>
                        <a href="#">Feedback</a>
                        <a href="#">Accessibility</a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} Quirino State University - Cabarroguis Campus. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Share Modal -->
    <div id="shareModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Share Virtual Tour</h3>
                <button class="modal-close">&times;</button>
            </div>
            <div class="modal-body">
                <div class="share-options">
                    <input type="text" id="shareLink" readonly class="share-input">
                    <button class="btn btn-copy" id="copyLink">
                        <i class="fas fa-copy"></i>
                        Copy Link
                    </button>
                </div>
                <div class="share-buttons">
                    <a href="#" class="share-btn facebook" id="shareFacebook">
                        <i class="fab fa-facebook-f"></i>
                        Facebook
                    </a>
                    <a href="#" class="share-btn twitter" id="shareTwitter">
                        <i class="fab fa-twitter"></i>
                        Twitter
                    </a>
                    <a href="#" class="share-btn whatsapp" id="shareWhatsapp">
                        <i class="fab fa-whatsapp"></i>
                        WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Back to Top Button -->
    <button class="back-to-top">
        <i class="fas fa-chevron-up"></i>
    </button>

    <script src="{{ asset('js/cabarroguis/CabMapTour.js') }}"></script>
</body>
</html>

<?php
// Helper function to get appropriate icons based on location title
if (!function_exists('getLocationIcon')) {
    function getLocationIcon($title) {
        $title = strtolower($title);
        if (str_contains($title, 'library')) return 'book';
        if (str_contains($title, 'science') || str_contains($title, 'lab')) return 'flask';
        if (str_contains($title, 'sport') || str_contains($title, 'gym')) return 'running';
        if (str_contains($title, 'admin')) return 'user-tie';
        if (str_contains($title, 'classroom') || str_contains($title, 'room')) return 'chalkboard';
        if (str_contains($title, 'cafe') || str_contains($title, 'food')) return 'utensils';
        return 'map-marker-alt';
    }
}
?>