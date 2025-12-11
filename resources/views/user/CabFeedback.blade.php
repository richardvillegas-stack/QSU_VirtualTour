<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QSU | Feedback</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/cabarroguis/cabfeedback.css') }}">
</head>
<body>
    <!-- Animated Background -->
    <div class="animated-bg"></div>
    
    <!-- Floating Particles -->
    <div class="particles"></div>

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
                    <h1>QSU Virtual Tour</h1>
                    <p class="brand-subtitle">Feedback & Analytics</p>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="glass-nav">
                <a href="{{ route('cab.homepage') }}" class="nav-link">
                    <i class="fas fa-home"></i>
                    <span>Home</span>
                </a>
                <a href="{{ route('cab.virtualtour') }}" class="nav-link">
                    <i class="fas fa-vr-cardboard"></i>
                    <span>Virtual Gallery</span>
                </a>
                <a href="{{ route('cab.feedback') }}" class="nav-link active">
                    <i class="fas fa-chart-bar"></i>
                    <span>Feedback</span>
                </a>
                <a href="{{ route('cab.contact') }}" class="nav-link">
                    <i class="fas fa-headset"></i>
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

    <!-- Main Content -->
    <main class="modern-main">
        <!-- Hero Section -->
        <section class="hero-section">
            <div class="hero-content">
                <div class="hero-badge">
                    <i class="fas fa-comment-medical"></i>
                    <span>Share Your Experience</span>
                </div>
                
                <h1 class="hero-title">
                    Your Feedback
                    <span class="gradient-text">Matters</span>
                </h1>
                
                <p class="hero-subtitle">
                    Help us improve QSU Cabarroguis Campus by sharing your thoughts, suggestions, and experiences
                </p>
                
                <div class="hero-stats">
                    <div class="stat-card">
                        <div class="stat-number">{{ $totalFeedbacks ?? '248' }}</div>
                        <div class="stat-label">Total Feedbacks</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">{{ $averageRating ?? '4.7' }}</div>
                        <div class="stat-label">Avg. Rating</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">{{ $responseRate ?? '92' }}%</div>
                        <div class="stat-label">Response Rate</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Feedback Section -->
        <section class="feedback-section">
            <div class="feedback-wrapper">
                <!-- Feedback Form Card -->
                <div class="glass-card feedback-form-card">
                    <div class="card-header">
                        <div class="header-icon">
                            <i class="fas fa-pen-alt"></i>
                        </div>
                        <h2 class="card-title">Submit Your Feedback</h2>
                        <p class="card-subtitle">Share your thoughts with us</p>
                    </div>

                    <!-- Messages -->
                    @if(session('success'))
                        <div class="glass-message success" id="successMessage">
                            <i class="fas fa-check-circle"></i>
                            <div>
                                <h4>Thank You!</h4>
                                <p>{{ session('success') }}</p>
                            </div>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="glass-message error">
                            <i class="fas fa-exclamation-circle"></i>
                            <div>
                                <h4>Oops!</h4>
                                <p>{{ session('error') }}</p>
                            </div>
                        </div>
                    @endif

                    <!-- Feedback Form -->
                    <form action="{{ route('cab.feedback.store') }}" method="POST" id="cabFeedbackForm" class="feedback-form">
                        @csrf
                        
                        <!-- Name & Email Row -->
                        <div class="form-row">
                            <div class="input-group">
                                <label for="name">
                                    <i class="fas fa-user"></i>
                                    Full Name
                                </label>
                                <input type="text" id="name" name="name" 
                                       placeholder="Enter your full name" 
                                       required value="{{ old('name') }}"
                                       class="glass-input">
                            </div>
                            
                            <div class="input-group">
                                <label for="email">
                                    <i class="fas fa-envelope"></i>
                                    Email Address
                                </label>
                                <input type="email" id="email" name="email" 
                                       placeholder="your.email@example.com" 
                                       required value="{{ old('email') }}"
                                       class="glass-input">
                            </div>
                        </div>

                        <!-- Department - Fixed Dropdown -->
                        <div class="input-group">
                            <label for="department">
                                <i class="fas fa-building"></i>
                                Department/Office
                            </label>
                            <div class="custom-select-wrapper">
                                <select id="department" name="department_or_office" required class="glass-select">
                                    <option value="" disabled selected>Choose department or office</option>
                                    <option value="BSE" {{ old('department_or_office') == 'BSE' ? 'selected' : '' }}>BSE</option>
                                    <option value="MIDWIFERY" {{ old('department_or_office') == 'MIDWIFERY' ? 'selected' : '' }}>MIDWIFERY</option>
                                    <option value="BSENTREP" {{ old('department_or_office') == 'BSENTREP' ? 'selected' : '' }}>BSENTREP</option>
                                    <option value="BSBA" {{ old('department_or_office') == 'BSBA' ? 'selected' : '' }}>BSBA</option>
                                    <option value="BAELS" {{ old('department_or_office') == 'BAELS' ? 'selected' : '' }}>BAELS</option>
                                    <option value="BSCS" {{ old('department_or_office') == 'BSCS' ? 'selected' : '' }}>BSCS</option>
                                    <option value="BEED" {{ old('department_or_office') == 'BEED' ? 'selected' : '' }}>BEED</option>
                                    <option value="BSHM" {{ old('department_or_office') == 'BSHM' ? 'selected' : '' }}>BSHM</option>
                                    <option value="OSAS" {{ old('department_or_office') == 'OSAS' ? 'selected' : '' }}>OSAS</option>
                                    <option value="SPORTS" {{ old('department_or_office') == 'SPORTS' ? 'selected' : '' }}>SPORTS</option>
                                    <option value="STUDENT GOVERNMENT" {{ old('department_or_office') == 'STUDENT GOVERNMENT' ? 'selected' : '' }}>STUDENT GOVERNMENT</option>
                                    <option value="RDET" {{ old('department_or_office') == 'RDET' ? 'selected' : '' }}>RDET</option>
                                    <option value="FACULTY" {{ old('department_or_office') == 'FACULTY' ? 'selected' : '' }}>FACULTY</option>
                                    <option value="REGISTRAR" {{ old('department_or_office') == 'REGISTRAR' ? 'selected' : '' }}>REGISTRAR</option>
                                    <option value="GUIDANCE OFFICE" {{ old('department_or_office') == 'GUIDANCE OFFICE' ? 'selected' : '' }}>GUIDANCE OFFICE</option>
                                    <option value="MARKETING" {{ old('department_or_office') == 'MARKETING' ? 'selected' : '' }}>MARKETING</option>
                                    <option value="CLINIC" {{ old('department_or_office') == 'CLINIC' ? 'selected' : '' }}>CLINIC</option>
                                    <option value="LIBRARY" {{ old('department_or_office') == 'LIBRARY' ? 'selected' : '' }}>LIBRARY</option>
                                </select>
                                <div class="select-arrow">
                                    <i class="fas fa-chevron-down"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Subject -->
                        <div class="input-group">
                            <label for="subject">
                                <i class="fas fa-tag"></i>
                                Subject
                            </label>
                            <input type="text" id="subject" name="subject" 
                                   placeholder="Brief subject of your feedback" 
                                   required value="{{ old('subject') }}"
                                   class="glass-input">
                        </div>

                        <!-- Message -->
                        <div class="input-group">
                            <label for="message">
                                <i class="fas fa-edit"></i>
                                Your Feedback
                            </label>
                            <textarea id="message" name="message" 
                                      placeholder="Tell us about your experience, suggestions, or concerns..." 
                                      rows="5" required class="glass-textarea">{{ old('message') }}</textarea>
                            <div class="char-counter">
                                <span id="char-count">0</span> / 1000 characters
                            </div>
                        </div>

                        <!-- RESTORED ORIGINAL STAR RATING WITH VISUAL ENHANCEMENTS -->
                        <div class="rating-section">
                            <label class="rating-label">
                                <i class="fas fa-star"></i>
                                How would you rate your experience?
                            </label>
                            <div class="star-rating">
                                <input type="radio" id="star1" name="rating" value="1" required {{ old('rating') == '1' ? 'checked' : '' }}>
                                <label for="star1" title="Poor - 1 star">
                                    <i class="fas fa-star"></i>
                                    <span>1</span>
                                </label>
                                <input type="radio" id="star2" name="rating" value="2" required {{ old('rating') == '2' ? 'checked' : '' }}>
                                <label for="star2" title="Fair - 2 stars">
                                    <i class="fas fa-star"></i>
                                    <span>2</span>
                                </label>
                                <input type="radio" id="star3" name="rating" value="3" required {{ old('rating') == '3' ? 'checked' : '' }}>
                                <label for="star3" title="Good - 3 stars">
                                    <i class="fas fa-star"></i>
                                    <span>3</span>
                                </label>
                                <input type="radio" id="star4" name="rating" value="4" required {{ old('rating') == '4' ? 'checked' : '' }}>
                                <label for="star4" title="Very Good - 4 stars">
                                    <i class="fas fa-star"></i>
                                    <span>4</span>
                                </label>
                                <input type="radio" id="star5" name="rating" value="5" required {{ old('rating') == '5' ? 'checked' : '' }}>
                                <label for="star5" title="Excellent - 5 stars">
                                    <i class="fas fa-star"></i>
                                    <span>5</span>
                                </label>
                            </div>
                            <div class="rating-scale">
                                <span>Poor</span>
                                <span>Excellent</span>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="glass-submit-btn">
                            <i class="fas fa-paper-plane"></i>
                            Submit Feedback
                        </button>
                    </form>
                </div>

                <!-- Info Panel -->
                <div class="info-panel">
                    <div class="panel-content">
                        <h3>Why Your Feedback Matters</h3>
                        
                        <div class="info-items">
                            <div class="info-item">
                                <div class="item-icon">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                                <div class="item-content">
                                    <h4>Improve Services</h4>
                                    <p>Help us enhance campus facilities and services</p>
                                </div>
                            </div>
                            
                            <div class="info-item">
                                <div class="item-icon">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div class="item-content">
                                    <h4>Better Experience</h4>
                                    <p>Create a better environment for students and staff</p>
                                </div>
                            </div>
                            
                            <div class="info-item">
                                <div class="item-icon">
                                    <i class="fas fa-lightbulb"></i>
                                </div>
                                <div class="item-content">
                                    <h4>Share Ideas</h4>
                                    <p>Your suggestions drive positive changes</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="contact-card">
                            <div class="card-icon">
                                <i class="fas fa-headset"></i>
                            </div>
                            <div class="card-content">
                                <h4>Need Immediate Assistance?</h4>
                                <p><i class="fas fa-phone"></i> (078) 123-4567</p>
                                <p><i class="fas fa-envelope"></i> feedback@qsu.edu.ph</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Modern Footer -->
    <footer class="glass-footer">
        <div class="footer-content">
            <div class="footer-brand">
                <div class="footer-logos">
                    <img src="{{ asset('images/QSU_Logo-removebg.png') }}" alt="QSU Logo" class="footer-logo">
                </div>
                <div class="footer-text">
                    <h4>QSU Virtual Tour</h4>
                    <p>Cabarroguis Campus Experience</p>
                </div>
            </div>

            <div class="footer-links">
                <a href="{{ route('cab.homepage') }}">
                    <i class="fas fa-home"></i>
                    Home
                </a>
                <a href="{{ route('cab.virtualtour') }}">
                    <i class="fas fa-vr-cardboard"></i>
                    Tours
                </a>
                <a href="{{ route('cab.feedback') }}">
                    <i class="fas fa-chart-bar"></i>
                    Feedback
                </a>
                <a href="{{ route('cab.contact') }}">
                    <i class="fas fa-phone"></i>
                    Contact
                </a>
            </div>

            <div class="footer-copyright">
                <p>&copy; 2025 Quirino State University - Cabarroguis Campus.</p>
                <p>All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/cabarroguis/cabfeedback.js') }}"></script>
</body>
</html>