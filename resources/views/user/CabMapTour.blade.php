<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QSU | Interactive Map Tours</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/cabarroguis/CabMapTour.css') }}">
</head>
<body>


    <!-- Header -->
    <header class="tour-header">
        <div class="container">
            <nav class="tour-nav">
                <a href="{{ route('cab.homepage') }}" class="nav-back">
                    <i class="fas fa-arrow-left"></i>
                    <span>Back to Homepage</span>
                </a>
            </nav>
            <div class="header-content">
                <span class="header-badge">Interactive Tour</span>
                <h1>QSU Cabarroguis Campus</h1>
                <p>Explore our beautiful campus through immersive 360° virtual tours</p>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="modern-main">
        <!-- Kuula Map Section -->
        <section class="map-section">
            @if($tours->isNotEmpty() && $tours->first()->kuulaEmbedCode)
                <div class="kuula-container-wrapper">
                    <!-- Main Kuula Container -->
                    <div class="kuula-container-full">
                        <iframe id="main-kuula-iframe"
                                src="{{ $tours->first()->kuulaEmbedCode }}"
                                frameborder="0"
                                allowfullscreen
                                allow="fullscreen; vr"
                                style="width: 100%; height: 100%; border: none;">
                        </iframe>
                    </div>
                </div>
            @else
                <div class="empty-map-state">
                    <div class="empty-icon">
                        <i class="fas fa-map"></i>
                    </div>
                    <h3>No map tours available</h3>
                    <p>Map tours are currently being prepared. Please check back later.</p>
                </div>
            @endif
        </section>
    </main>



    <!-- Footer -->
    <footer class="tour-footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-brand">
                    <div class="footer-logo">
                        <img src="{{ asset('images/QSU_Logo-removebg.png') }}" alt="QSU Logo" class="footer-logo-img">
                        <div class="footer-text">
                            <h4>QSU Cabarroguis Campus</h4>
                            <p>Interactive Map Exploration</p>
                        </div>
                    </div>
                </div>

                <div class="footer-links">
                    <div class="link-group">
                        <h4>Quick Links</h4>
                        <a href="#">Privacy Policy</a>
                        <a href="#">Terms of Service</a>
                        <a href="#">Accessibility</a>
                        <a href="#">Help Center</a>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; 2025 Quirino State University. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/cabarroguis/CabMaptour.js') }}"></script>
</body>
</html>