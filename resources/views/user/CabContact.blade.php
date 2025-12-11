<!-- CabContact.blade.php - Updated with Modern Design -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - QSU Cabarroguis Virtual Tour</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/cabarroguis/CabContact.css') }}">
</head>
<body>

<!-- Particles Background -->
<div id="particles-js"></div>

<div class="overlay">
    <!-- Modern Glass Header -->
    <header class="glass-header">
        <div class="header-content">
            <div class="header-brand">
                <div class="brand-logos">
                    <img src="{{ asset('images/QSU_Logo-removebg.png') }}" alt="QSU Logo" class="brand-logo">
                    <img src="{{ asset('images/BagongPilipinas.png') }}" alt="PH Logo" class="brand-logo">
                </div>
                <div class="brand-text">
                    <h1>QSU Cabarroguis Contact</h1>
                </div>
            </div>

            <nav class="glass-nav">
                <a href="{{ route('cab.homepage') }}" class="nav-link">
                    <i class="fas fa-home"></i>
                    Home
                </a>
                <a href="{{ route('cab.virtualtour') }}" class="nav-link">
                    <i class="fas fa-compass"></i>
                    Virtual Gallery
                </a>
                <a href="{{ route('cab.feedback') }}" class="nav-link">
                    <i class="fas fa-comment-dots"></i>
                    Feedback
                </a>
                <a href="{{ route('cab.contact') }}" class="nav-link active">
                    <i class="fas fa-phone-alt"></i>
                    Contact Us
                </a>
            </nav>
            
            <a href="{{ route('landing.page') }}" class="glass-action">
                <i class="fas fa-arrow-left"></i>
                Back
            </a>
        </div>
    </header>

    <!-- Modern Main Content -->
    <main class="modern-main">
        <!-- Hero Section -->
        <section class="contact-hero fade-in">
            <div class="hero-content">
                <div class="hero-text">
                    <h1>Get In Touch</h1>
                    <p>Connect with Quirino State University - Cabarroguis Campus through various channels. We're here to assist you with any inquiries or support you may need.</p>
                    <div class="hero-stats">
                        <div class="stat-badge">
                            <i class="fas fa-clock"></i>
                            <span>Quick Response</span>
                        </div>
                        <div class="stat-badge">
                            <i class="fas fa-headset"></i>
                            <span>24/7 Support</span>
                        </div>
                        <div class="stat-badge">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Easy to Find</span>
                        </div>
                    </div>
                </div>
                <div class="hero-visual">
                    <div class="contact-illustration pulse">
                        <i class="fas fa-address-book"></i>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Information Section -->
        <section class="contact-section fade-in">
            <h2 class="section-title">Contact Information</h2>
            <p class="section-subtitle">Reach out to us through various channels</p>

            <div class="contact-grid" id="contactCards">
                @if($contacts->count() > 0)
                    @foreach($contacts as $contact)
                        <div class="contact-card fade-in" data-type="{{ strtolower($contact->type) }}">
                            <div class="card-icon-wrapper">
                                <div class="card-icon">
                                    @if(strtolower($contact->type) == 'facebook')
                                        <i class="fab fa-facebook-f"></i>
                                    @elseif(strtolower($contact->type) == 'email')
                                        <i class="fas fa-envelope"></i>
                                    @elseif(strtolower($contact->type) == 'mobile')
                                        <i class="fas fa-mobile-alt"></i>
                                    @elseif(strtolower($contact->type) == 'telephone')
                                        <i class="fas fa-phone"></i>
                                    @elseif(strtolower($contact->type) == 'location')
                                        <i class="fas fa-map-marker-alt"></i>
                                    @else
                                        <i class="fas fa-info-circle"></i>
                                    @endif
                                </div>
                            </div>
                            <div class="card-content">
                                <h3>{{ $contact->type }}</h3>
                                <p class="contact-value">
                                    @if(strtolower($contact->type) == 'facebook' || strtolower($contact->type) == 'email')
                                        <a href="{{ strtolower($contact->type) == 'email' ? 'mailto:' . $contact->value : $contact->value }}" 
                                           target="{{ strtolower($contact->type) == 'email' ? '_self' : '_blank' }}">
                                            {{ $contact->value }}
                                        </a>
                                    @elseif(in_array(strtolower($contact->type), ['mobile', 'telephone']))
                                        <a href="tel:{{ $contact->value }}">{{ $contact->value }}</a>
                                    @else
                                        {{ $contact->value }}
                                    @endif
                                </p>
                            </div>
                            <div class="card-action">
                                @if(strtolower($contact->type) == 'facebook')
                                    <a href="{{ $contact->value }}" target="_blank" class="action-btn">
                                        <i class="fas fa-external-link-alt"></i>
                                    </a>
                                @elseif(strtolower($contact->type) == 'email')
                                    <a href="mailto:{{ $contact->value }}" class="action-btn">
                                        <i class="fas fa-paper-plane"></i>
                                    </a>
                                @elseif(in_array(strtolower($contact->type), ['mobile', 'telephone']))
                                    <a href="tel:{{ $contact->value }}" class="action-btn">
                                        <i class="fas fa-phone"></i>
                                    </a>
                                @else
                                    <button class="action-btn" onclick="copyToClipboard('{{ $contact->value }}')">
                                        <i class="fas fa-copy"></i>
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="empty-state fade-in">
                        <div class="empty-icon">
                            <i class="fas fa-address-book"></i>
                        </div>
                        <h3>No Contact Information Available</h3>
                        <p>Contact details will be displayed here once they are added by the university administration.</p>
                        <div class="empty-action">
                            <p>For immediate assistance, please visit the campus directly.</p>
                        </div>
                    </div>
                @endif
            </div>
        </section>

        <!-- Campus Location Section -->
        <section class="location-section fade-in">
            <h2 class="section-title">Visit Our Campus</h2>
            <p class="section-subtitle">Find us at Quirino State University - Cabarroguis Campus</p>

            <div class="location-content">
                <div class="map-container">
                    <div class="map-frame">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3192.838497259078!2d121.52760467514526!3d16.504427684239964!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3390733e0ea3b3fb%3A0xb1b6bdfb215f6236!2sQuirino%20State%20University!5e1!3m2!1sen!2sph!4v1751466537039!5m2!1sen!2sph"
                            allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>
                
                <div class="location-info">
                    <div class="info-card fade-in">
                        <div class="info-icon">
                            <i class="fas fa-university"></i>
                        </div>
                        <div class="info-content">
                            <h4>Campus Location</h4>
                            <p>Quirino State University<br>Cabarroguis Campus<br>Quirino Province, Philippines</p>
                        </div>
                    </div>
                    
                    <div class="info-card fade-in">
                        <div class="info-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="info-content">
                            <h4>Office Hours</h4>
                            <p>Monday - Friday: 8:00 AM - 5:00 PM</p>
                        </div>
                    </div>
                    
                    <div class="info-card fade-in">
                        <div class="info-icon">
                            <i class="fas fa-info-circle"></i>
                        </div>
                        <div class="info-content">
                            <h4>Quick Info</h4>
                            <p>Feel free to visit our campus during office hours for any inquiries or assistance.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Modern Glass Footer -->
    <footer class="glass-footer">
        <div class="footer-content">
            <div class="footer-info">
                <div class="footer-logo">
                    <img src="{{ asset('images/QSU_Logo-removebg.png') }}" alt="QSU Logo" style="height: 40px;">
                </div>
                <p>&copy; 2025 Quirino State University - Cabarroguis Campus. All rights reserved.</p>
                <p>Proudly serving the community of Quirino Province</p>
            </div>
        </div>
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
<script src="{{ asset('js/cabarroguis/cabcontact.js') }}"></script>
</body>
</html>