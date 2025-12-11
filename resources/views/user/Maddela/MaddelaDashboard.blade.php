<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>QSU Maddela | Dashboard</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Pannellum 360 Viewer CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pannellum/build/pannellum.css"/>
    <!-- User Dashboard CSS -->
    <link rel="stylesheet" href="{{ asset('css/Maddela/MaddelaDashboard.css') }}">
</head>
<body>
    <!-- Background with Gradient -->
    <div class="background-gradient"></div>

    <!-- Global Particles Background -->
    <div id="particles-js"></div>

    <!-- Header -->
    <header class="header-container">
        <div class="header-content">
            <!-- Left Side (Logos + Title) -->
            <div class="header-left">
                <div class="logos">
                    <img src="{{ asset('images/QSU_Logo-removebg.png') }}" alt="QSU Logo" class="logo-main">
                    <img src="{{ asset('images/BagongPilipinas.png') }}" alt="PH Logo" class="logo-ph">
                </div>
                <h1>QSU Maddela Virtual Tour</h1>
            </div>

            <!-- Right Side (Nav + Back) -->
            <div class="header-right">
                <nav class="nav-bar">
                    <a href="{{ route('maddela.dashboard') }}" class="active"><i class="fas fa-home"></i> Home</a>
                    <a href="{{ route('maddela.virtualtour') }}"><i class="fas fa-vr-cardboard"></i> Virtual Gallery</a>
                    <a href="{{ route('maddela.feedback') }}"><i class="fas fa-comment"></i> Feedback</a>
                    <a href="{{ route('maddela.contact') }}"><i class="fas fa-phone"></i> Contact</a>
                </nav>
                <a href="{{ route('landing.page') }}" class="back-button">
                    <i class="fas fa-arrow-left"></i>
                    Back to Main
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-container">
        <!-- Hero Section -->
        <section class="hero-section">
            <div class="hero-content">
                <div class="hero-text">
                    <h1>Explore. Experience. Engage.</h1>
                    <p>Discover QSU Maddela Campus through our immersive 360° virtual tours.</p>
                    <a href="{{ route('maddela.mapTour') }}" class="cta-button">
                        <i class="fas fa-play-circle"></i>
                        Start Virtual Tour
                    </a>
                </div>
                <div class="hero-visual">
                    <!-- 360° Panorama -->
                    <div id="pano-360"></div>
                    <script>
                        const panoramaImage = "{{ asset('images/360/panoramic.jpg') }}";
                    </script>
                </div>
            </div>
        </section>

        <!-- Dashboard Cards -->
        <section class="dashboard-section">
            <h2 class="section-title">Dashboard Overview</h2>
            <div class="dashboard-cards">
                <div class="dashboard-card">
                    <div class="card-icon virtual-tour">
                        <i class="fas fa-vr-cardboard"></i>
                    </div>
                    <h3>Virtual Tour</h3>
                    <p>Explore immersive 360° tours of QSU campuses and facilities.</p>
                    <a href="{{ route('maddela.virtualtour') }}" class="card-link">
                        <i class="fas fa-arrow-right"></i>
                        Explore Tours
                    </a>
                </div>

                <div class="dashboard-card">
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
                    <a href="{{ route('maddela.feedback') }}" class="card-link">
                        <i class="fas fa-arrow-right"></i>
                        View Details
                    </a>
                </div>

                <div class="dashboard-card">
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
                            <span>{{ $contact->gmail ?? 'qsu.maddela@gmail.com' }}</span>
                        </div>
                        <div class="contact-item">
                            <i class="fab fa-facebook"></i>
                            <span>{{ $contact->fb_page ?? 'QSU Maddela' }}</span>
                        </div>
                    </div>
                    <a href="{{ route('maddela.contact') }}" class="card-link">
                        <i class="fas fa-arrow-right"></i>
                        Contact Us
                    </a>
                </div>
            </div>
        </section>

        <!-- Navigate Tour Section (Featured Homepage Virtual Tours) -->
        @if($homepageVirtualTours && $homepageVirtualTours->count() > 0)
        <section class="navigate-tour-section">
            <h2 class="section-title">Featured Virtual Tours</h2>
            <p class="section-subtitle">Curated immersive experiences from around campus</p>
            
            <div class="navigate-tour-container">
                @foreach($homepageVirtualTours as $tour)
                <div class="tour-card">
                    <div class="tour-preview">
                        <iframe
                            width="100%"
                            height="300"
                            src="{{ $tour->kuula_link }}"
                            frameborder="0"
                            allowfullscreen
                            allow="xr-spatial-tracking; gyroscope; accelerometer">
                        </iframe>
                    </div>
                    <div class="tour-info">
                        <h3>{{ $tour->title }}</h3>
                        <p>{{ $tour->description }}</p>
                        <a href="{{ $tour->kuula_link }}" target="_blank" class="tour-link">
                            <i class="fas fa-vr-cardboard"></i>
                            Open Full Tour
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </section>
        @endif

        <!-- Campus Image Slider -->
        <section class="campus-section">
            <h2 class="section-title">Campus Gallery</h2>
            <p class="section-subtitle">Discover QSU Maddela through immersive images</p>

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
                            <div class="slide-overlay"></div>
                        </div>
                        <div class="slide-content">
                            <h3>Welcome to QSU Maddela</h3>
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
                <div class="slider-dots">
                    @foreach ($abouts as $index => $about)
                    <span class="dot @if($index==0) active @endif" data-index="{{ $index }}"></span>
                    @endforeach
                </div>

                <!-- Slide Counter -->
                <div class="slide-counter">
                    <span id="current-slide">1</span> / <span id="total-slides">{{ count($abouts) > 0 ? count($abouts) : 1 }}</span>
                </div>
            </div>
        </section>

        <!-- Explore the Campus Section -->
        <section class="explore-campus-section">
            <div class="explore-header">
                <h2 class="section-title">Explore the Campus</h2>
                <p class="section-subtitle">Experience every corner of QSU Maddela</p>
            </div>

            <div class="explore-grid">
                <div class="explore-card explore-card-primary">
                    <div class="card-icon">
                        <i class="fas fa-vr-cardboard"></i>
                    </div>
                    <h3>360° Virtual Tours</h3>
                    <p>Immerse yourself in complete campus views with interactive 360-degree panoramas.</p>
                    <a href="{{ route('maddela.virtualtour') }}" class="explore-btn">
                        <span>Start Tour</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <div class="explore-card explore-card-secondary">
                    <div class="card-icon">
                        <i class="fas fa-map"></i>
                    </div>
                    <h3>Interactive Map Tours</h3>
                    <p>Navigate the campus with our interactive maps and point-of-interest markers.</p>
                    <a href="{{ route('maddela.mapTour') }}" class="explore-btn">
                        <span>View Maps</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <div class="explore-card explore-card-tertiary">
                    <div class="card-icon">
                        <i class="fas fa-images"></i>
                    </div>
                    <h3>Photo Gallery</h3>
                    <p>Browse beautiful photos showcasing the facilities and landscapes of our campus.</p>
                    <a href="{{ route('maddela.mapTour') }}" class="explore-btn">
                        <span>View Photos</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <div class="explore-card explore-card-info">
                    <div class="card-icon">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <h3>Campus Information</h3>
                    <p>Learn more about QSU Maddela's history, mission, and academic programs.</p>
                    <a href="{{ route('maddela.about') }}" class="explore-btn">
                        <span>Learn More</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="footer-content">
            <p>&copy; 2025 Quirino State University - Maddela Campus. All rights reserved.</p>
        </div>
    </footer>

    <!-- JS Libraries -->
    <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/pannellum/build/pannellum.js"></script>
    <script src="{{ asset('js/Maddela/MaddelaDashboard.js') }}"></script>

    <!-- Real-time Feedback Analytics Script -->
    <script>
        // Real-time feedback analytics updater
        const feedbackAnalytics = {
            updateStats: function() {
                fetch('/api/feedback-stats')
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Update the feedback counts
                            const goodCount = document.getElementById('good-count');
                            const averageCount = document.getElementById('average-count');
                            const poorCount = document.getElementById('poor-count');

                            if (goodCount) goodCount.textContent = data.good;
                            if (averageCount) averageCount.textContent = data.average;
                            if (poorCount) poorCount.textContent = data.poor;
                        }
                    })
                    .catch(error => {
                        console.error('Error updating feedback stats:', error);
                    });
            },

            init: function() {
                // Update stats immediately
                this.updateStats();

                // Update stats every 30 seconds
                setInterval(() => {
                    this.updateStats();
                }, 30000);
            }
        };

        // Initialize when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            feedbackAnalytics.init();
        });
    </script>
</body>
</html>
