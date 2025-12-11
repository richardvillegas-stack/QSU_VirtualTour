<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>QSU | Dashboard</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Pannellum 360 Viewer CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pannellum/build/pannellum.css"/>
    <!-- Particles.js -->
    <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
    <!-- User Dashboard CSS -->
    <link rel="stylesheet" href="{{ asset('css/cabarroguis/UserDashboard.css') }}">
</head>
<body>
    <!-- Modern Glass Header -->
    <header class="glass-header">
        <div class="header-content">
            <!-- Brand Section -->
            <div class="header-brand">
                <div class="brand-logos">
                    <img src="{{ asset('images/QSU_Logo-removebg.png') }}" alt="QSU Logo" class="brand-logo">
                    <img src="{{ asset('images/BagongPilipinas.png') }}" alt="PH Logo" class="brand-logo">
                </div>
                <div class="brand-text">
                    <h1>QSU Cabarroguis Virtual Tour</h1>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="glass-nav">
                <a href="{{ route('cab.homepage') }}" class="nav-link active">
                    <i class="fas fa-home"></i>
                    <span>Home</span>
                </a>
                <a href="{{ route('cab.virtualtour') }}" class="nav-link">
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

            <!-- Back Button -->
            <a href="{{ route('landing.page') }}" class="glass-action">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Main</span>
            </a>
        </div>
    </header>

    <!-- Main Content - Original Features with Modern Design -->
    <main class="modern-main">
        <!-- Hero Section with 360 Viewer -->
        <section class="hero-section">
            <div class="hero-content">
                <!-- Hero Text -->
                <div class="hero-text">
                    <h1 class="hero-title">Explore. Experience. Engage.</h1>
                    <p class="hero-subtitle">Discover QSU Cabarroguis Campus through our immersive 360° virtual tours.</p>
                    <a href="{{ route('cab.mapTour') }}" class="glass-action hero-cta">
                        <i class="fas fa-play-circle"></i>
                        <span>Start Virtual Tour</span>
                    </a>
                </div>
                
                <!-- 360 Panorama -->
                <div class="hero-visual">
                    <div id="pano-360"></div>
                </div>
            </div>
        </section>

        <!-- Dashboard Cards Section - Original Layout -->
        <section class="dashboard-section">
            <h2 class="section-title">Dashboard Overview</h2>
            
            <div class="dashboard-cards">
                <!-- Virtual Tour Card -->
                <div class="glass-card">
                    <div class="card-icon virtual-tour">
                        <i class="fas fa-vr-cardboard"></i>
                    </div>
                    <h3>Virtual Tour</h3>
                    <p>Explore immersive 360° tours of QSU campuses and facilities.</p>
                    <a href="{{ route('cab.virtualtour') }}" class="card-link">
                        <i class="fas fa-arrow-right"></i>
                        Explore Tours
                    </a>
                </div>

                <!-- Feedback Analytics Card -->
                <div class="glass-card">
                    <div class="card-icon feedback">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <h3>Feedback Analytics</h3>
                    <div class="feedback-stats">
                        <div class="stat-item good">
                            <div class="stat-info">
                                <i class="fas fa-smile"></i>
                                <span class="stat-label">Good Ratings</span>
                            </div>
                            <span class="stat-value" id="good-count">{{ $goodCount ?? 0 }}</span>
                        </div>
                        <div class="stat-item average">
                            <div class="stat-info">
                                <i class="fas fa-meh"></i>
                                <span class="stat-label">Average Ratings</span>
                            </div>
                            <span class="stat-value" id="average-count">{{ $averageCount ?? 0 }}</span>
                        </div>
                        <div class="stat-item poor">
                            <div class="stat-info">
                                <i class="fas fa-frown"></i>
                                <span class="stat-label">Poor Ratings</span>
                            </div>
                            <span class="stat-value" id="poor-count">{{ $poorCount ?? 0 }}</span>
                        </div>
                    </div>
                    <a href="{{ route('cab.feedback') }}" class="card-link">
                        <i class="fas fa-arrow-right"></i>
                        View Details
                    </a>
                </div>

                <!-- Contact Card -->
                <div class="glass-card">
                    <div class="card-icon contact">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h3>Contact Info</h3>
                    <div class="contact-info">
                        <div class="contact-item">
                            <i class="fas fa-phone"></i>
                            <span>{{ $contact->phone ?? '+63 912 345 6789' }}</span>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-envelope"></i>
                            <span>{{ $contact->gmail ?? 'qsu.cabarroguis@gmail.com' }}</span>
                        </div>
                        <div class="contact-item">
                            <i class="fab fa-facebook"></i>
                            <span>{{ $contact->fb_page ?? 'QSU Cabarroguis' }}</span>
                        </div>
                    </div>
                    <a href="{{ route('cab.contact') }}" class="card-link">
                        <i class="fas fa-arrow-right"></i>
                        Contact Us
                    </a>
                </div>
            </div>
        </section>

        <!-- Homepage Virtual Tour Section -->
        @if($homepageTour && $homepageTour->kuula_link)
        <section class="campus-section">
            <h2 class="section-title">{{ $homepageTour->title }}</h2>
            <p class="section-subtitle">{{ $homepageTour->description }}</p>

            <div class="virtual-tour-container">
                <iframe
                    src="{{ $homepageTour->kuula_link }}"
                    width="100%"
                    height="600"
                    frameborder="0"
                    allowfullscreen
                    allow="xr-spatial-tracking; gyroscope; accelerometer">
                </iframe>
            </div>
        </section>
        @endif

        <!-- Campus Gallery Slider - Original Feature -->
        <section class="campus-section">
            <h2 class="section-title">Campus Gallery</h2>
            <p class="section-subtitle">Discover QSU Cabarroguis through immersive images</p>

            <div class="slider-container">
                <div class="slider">
                    @forelse ($abouts as $about)
                    <div class="slide">
                        <div class="slide-image">
                            <img src="{{ asset($about->image) }}" alt="{{ $about->title }}">
                            <div class="slide-overlay"></div>
                        </div>
                        <div class="slide-content">
                            <h3>{{ $about->title }}</h3>
                            <p>{{ $about->description }}</p>
                            <div class="slide-indicator">
                                <i class="fas fa-image"></i>
                                Campus View
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="slide">
                        <div class="slide-image">
                            <div class="placeholder-image">
                                <i class="fas fa-university"></i>
                            </div>
                            <div class="slide-overlay"></div>
                        </div>
                        <div class="slide-content">
                            <h3>Welcome to QSU</h3>
                            <p>Experience the beauty of our campus through virtual tours. More images coming soon from our admin team.</p>
                            <div class="slide-indicator">
                                <i class="fas fa-camera"></i>
                                Gallery Preview
                            </div>
                        </div>
                    </div>
                    @endforelse
                </div>

                <!-- Slider Controls -->
                <div class="slider-nav">
                    <button class="slider-btn prev-btn">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button class="slider-btn next-btn">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>

                <!-- Slider Dots -->
                @if($abouts->count() > 1)
                <div class="slider-dots">
                    @foreach ($abouts as $index => $about)
                    <span class="dot @if($index==0) active @endif" data-index="{{ $index }}"></span>
                    @endforeach
                </div>
                @endif

                <!-- Slide Counter -->
                <div class="slide-counter">
                    <span id="current-slide">1</span> / <span id="total-slides">{{ count($abouts) > 0 ? count($abouts) : 1 }}</span>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="glass-footer">
        <div class="footer-content">
            <p>&copy; 2025 Quirino State University - Cabarroguis Campus. All rights reserved.</p>
        </div>
    </footer>

    <!-- JS Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/pannellum/build/pannellum.js"></script>
    <script src="{{ asset('js/cabarroguis/userdashboard.js') }}"></script>

    <!-- Real-time Feedback Analytics Script -->
    <script>
        const feedbackAnalytics = {
            updateStats: function() {
                fetch('/api/feedback-stats')
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            document.getElementById('good-count').textContent = data.good;
                            document.getElementById('average-count').textContent = data.average;
                            document.getElementById('poor-count').textContent = data.poor;
                        }
                    })
                    .catch(error => console.error('Error updating feedback stats:', error));
            },
            init: function() {
                this.updateStats();
                setInterval(() => this.updateStats(), 30000);
            }
        };

        document.addEventListener('DOMContentLoaded', function() {
            feedbackAnalytics.init();
        });
    </script>
    
    <script>
        // Panorama image variable for Pannellum
        const panoramaImage = "{{ asset('images/360/panoramic.jpg') }}";
        
        // Initialize 360 viewer if image exists
        if (panoramaImage) {
            pannellum.viewer('pano-360', {
                "type": "equirectangular",
                "panorama": panoramaImage,
                "autoLoad": true,
                "autoRotate": -2,
                "showControls": true,
                "showZoomCtrl": true,
                "showFullscreenCtrl": true,
                "hotSpotDebug": false,
                "compass": true,
                "northOffset": 0
            });
        }
    </script>
</body>
</html>