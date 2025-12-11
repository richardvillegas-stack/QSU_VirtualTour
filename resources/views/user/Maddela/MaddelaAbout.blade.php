<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - QSU Maddela</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css">
    
    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset('css/Maddela/about.css') }}">
</head>
<body>
    <!-- Header with Navigation -->
    <header class="header-container">
        <div class="header-left">
            <div class="logo-group">
                <img src="{{ asset('images/BagongPilipinas.png') }}" alt="Bagong Pilipinas" class="logo-bagong">
                <img src="{{ asset('images/QSU_Logo-removebg.png') }}" alt="QSU Logo" class="logo-main">
            </div>
            <div class="header-text">
                <h1>QSU Maddela</h1>
                <span class="subtitle">Virtual Campus Experience</span>
            </div>
        </div>
        <div class="header-right">
            <nav class="nav-bar">
                <a href="{{ route('maddela.dashboard') }}" class="nav-link">
                    <i class="fas fa-home"></i>
                    <span>Home</span>
                </a>
                <a href="{{ route('maddela.virtualtour') }}" class="nav-link">
                    <i class="fas fa-vr-cardboard"></i>
                    <span>Virtual Tour</span>
                </a>
                <a href="{{ route('maddela.mapTour') }}" class="nav-link">
                    <i class="fas fa-map-marked-alt"></i>
                    <span>Map Tour</span>
                </a>
                <a href="{{ route('maddela.feedback') }}" class="nav-link">
                    <i class="fas fa-star"></i>
                    <span>Feedback</span>
                </a>
                <a href="{{ route('maddela.about') }}" class="nav-link active">
                    <i class="fas fa-info-circle"></i>
                    <span>About</span>
                </a>
            </nav>

            <!-- Back Button -->
            <a href="{{ route('maddela.dashboard') }}" class="back-button">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Home</span>
            </a>
        </div>
    </header>

    <!-- Main Content -->
    <div class="container">
        <!-- Hero Section -->
        <section class="about-hero">
            <div class="hero-content">
                <h1>About QSU Maddela</h1>
                <p class="hero-subtitle">Discover our campus, our mission, and our commitment to excellence in education and innovation</p>
            </div>
        </section>

        <!-- Image Slider -->
        <section class="slider-section">
            <div class="section-header">
                <h2>Campus Gallery</h2>
                <p class="section-subtitle">Explore our state-of-the-art facilities and vibrant campus life</p>
            </div>
            <div class="slider-container">
                <div class="swiper">
                    <div class="swiper-wrapper">
                        <!-- Slide 1 -->
                        <div class="swiper-slide">
                            <img src="https://images.unsplash.com/photo-1562774053-701939374585?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Campus Building">
                            <div class="slide-content">
                                <h3>Modern Campus Facilities</h3>
                                <p>State-of-the-art learning environments designed for student success</p>
                            </div>
                        </div>
                        <!-- Slide 2 -->
                        <div class="swiper-slide">
                            <img src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Students Learning">
                            <div class="slide-content">
                                <h3>Quality Education</h3>
                                <p>Dedicated faculty members providing exceptional learning experiences</p>
                            </div>
                        </div>
                        <!-- Slide 3 -->
                        <div class="swiper-slide">
                            <img src="https://images.unsplash.com/photo-1541339907198-e08756dedf3f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Campus Life">
                            <div class="slide-content">
                                <h3>Vibrant Campus Life</h3>
                                <p>Building strong community connections and student engagement</p>
                            </div>
                        </div>
                        <!-- Slide 4 -->
                        <div class="swiper-slide">
                            <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Technology">
                            <div class="slide-content">
                                <h3>Innovation & Technology</h3>
                                <p>Preparing students for the future with cutting-edge resources</p>
                            </div>
                        </div>
                    </div>
                    <!-- Navigation buttons -->
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                    <!-- Pagination -->
                    <div class="swiper-pagination"></div>
                </div>
            </div>
        </section>

        <!-- Mission & Vision Section -->
        <section class="mission-vision-section">
            <div class="section-header">
                <h2>Our Foundation</h2>
                <p class="section-subtitle">Building futures through quality education and innovation</p>
            </div>
            <div class="mv-grid">
                <div class="mv-card vision-card">
                    <div class="card-header">
                        <div class="card-icon">
                            <i class="fas fa-eye"></i>
                        </div>
                        <h3>Our Vision</h3>
                    </div>
                    <div class="card-content">
                        <p class="justified-text">A premier university in academic and technological excellence by 2025, producing globally competitive and morally upright graduates who will lead in their respective fields and contribute to nation-building through innovative solutions and sustainable practices.</p>
                    </div>
                </div>

                <div class="mv-card mission-card">
                    <div class="card-header">
                        <div class="card-icon">
                            <i class="fas fa-bullseye"></i>
                        </div>
                        <h3>Our Mission</h3>
                    </div>
                    <div class="card-content">
                        <p class="justified-text">QSU is committed to produce competent and responsible professionals through quality instruction, innovative researches, sustainable extension programs, and responsive production initiatives that address the needs of the community and industry while fostering a culture of excellence and integrity.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- About & Objectives Section -->
        <section class="about-objectives-section">
            <div class="content-grid">
                <!-- About Us Card -->
                <div class="content-card about-card">
                    <div class="card-header">
                        <div class="card-icon">
                            <i class="fas fa-university"></i>
                        </div>
                        <h3>About Our Campus</h3>
                    </div>
                    <div class="card-content">
                        <p class="justified-text">Quirino State University - Maddela Campus is committed to providing quality education through innovative approaches and modern technology. Our campus offers a conducive learning environment with state-of-the-art facilities and dedicated faculty members who are experts in their respective fields.</p>
                        <p class="justified-text">We believe in nurturing not just academic excellence but also character development, ensuring our students become well-rounded individuals ready to face global challenges. Our comprehensive programs are designed to equip students with the knowledge, skills, and values needed to succeed in their chosen careers.</p>
                    </div>
                </div>

                <!-- Objectives Card -->
                <div class="content-card objectives-card">
                    <div class="card-header">
                        <div class="card-icon">
                            <i class="fas fa-flag"></i>
                        </div>
                        <h3>Our Objectives</h3>
                    </div>
                    <div class="card-content">
                        <div class="objectives-list">
                            <div class="objective-item">
                                <i class="fas fa-check-circle"></i>
                                <span>Deliver quality education through innovative teaching methodologies</span>
                            </div>
                            <div class="objective-item">
                                <i class="fas fa-check-circle"></i>
                                <span>Conduct relevant research and extension programs</span>
                            </div>
                            <div class="objective-item">
                                <i class="fas fa-check-circle"></i>
                                <span>Promote sustainable community development</span>
                            </div>
                            <div class="objective-item">
                                <i class="fas fa-check-circle"></i>
                                <span>Foster a culture of excellence and integrity</span>
                            </div>
                            <div class="objective-item">
                                <i class="fas fa-check-circle"></i>
                                <span>Provide accessible education through technology</span>
                            </div>
                            <div class="objective-item">
                                <i class="fas fa-check-circle"></i>
                                <span>Develop globally competitive graduates</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section class="contact-section">
            <div class="section-header">
                <h2>Contact Information</h2>
                <p class="section-subtitle">Get in touch with us through various channels</p>
            </div>
            <div class="contact-grid">
                <!-- Location -->
                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="contact-content">
                        <h4>Visit Our Campus</h4>
                        <p class="contact-description">Come and experience our campus firsthand</p>
                        <div class="contact-details">
                            <p class="contact-detail">Quirino State University</p>
                            <p class="contact-detail">Maddela Campus</p>
                            <p class="contact-detail">Maddela, Quirino, Philippines</p>
                        </div>
                    </div>
                </div>

                <!-- Email -->
                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="contact-content">
                        <h4>Email Us</h4>
                        <p class="contact-description">Send us your inquiries and feedback</p>
                        <div class="contact-details">
                            <p class="contact-detail">qsu.maddela@gmail.com</p>
                            <p class="contact-detail">info@qsu.edu.ph</p>
                        </div>
                    </div>
                </div>

                <!-- Phone -->
                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div class="contact-content">
                        <h4>Call Us</h4>
                        <p class="contact-description">Available during office hours</p>
                        <div class="contact-details">
                            <p class="contact-detail">(078) 123-4567</p>
                            <p class="contact-detail">(078) 765-4321</p>
                        </div>
                    </div>
                </div>

                <!-- Website & Social -->
                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="fas fa-globe"></i>
                    </div>
                    <div class="contact-content">
                        <h4>Connect Online</h4>
                        <p class="contact-description">Follow us on social media</p>
                        <div class="contact-details">
                            <p class="contact-detail">www.qsu.edu.ph</p>
                        </div>
                        <div class="social-links">
                            <a href="https://facebook.com/QSUMaddela" class="social-link fb" target="_blank">
                                <i class="fab fa-facebook-f"></i>
                                <span>Facebook Page</span>
                            </a>
                            <a href="#" class="social-link twitter">
                                <i class="fab fa-twitter"></i>
                                <span>Twitter</span>
                            </a>
                            <a href="#" class="social-link instagram">
                                <i class="fab fa-instagram"></i>
                                <span>Instagram</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-main">
                <div class="footer-logo">
                    <img src="{{ asset('images/QSU_Logo-removebg.png') }}" alt="QSU Logo" class="footer-logo-img">
                </div>
                <div class="footer-info">
                    <h3>QSU Maddela Campus</h3>
                    <p class="footer-subtitle">Virtual Campus Experience Platform</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p class="copyright">&copy; 2025 QSU Maddela Virtual Tour. All rights reserved.</p>
                <p class="campus-name">Quirino State University - Maddela Campus</p>
            </div>
        </div>
    </footer>

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    
    <!-- JavaScript File -->
    <script src="{{ asset('js/Maddela/about.js') }}"></script>
</body>
</html>