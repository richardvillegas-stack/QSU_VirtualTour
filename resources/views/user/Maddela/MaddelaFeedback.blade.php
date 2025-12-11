<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QSU Maddela | Feedback</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/Maddela/MaddelaFeedback.css') }}">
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
                <h1>QSU Maddela Campus</h1>
            </div>

            <!-- Right Side (Nav + Back) -->
            <div class="header-right">
                <nav class="nav-bar">
                    <a href="{{ route('maddela.dashboard') }}"><i class="fas fa-home"></i> Home</a>
                    <a href="{{ route('maddela.virtualtour') }}"><i class="fas fa-vr-cardboard"></i> Virtual Tour</a>
                    <a href="{{ route('maddela.feedback') }}" class="active"><i class="fas fa-comment"></i> Feedback</a>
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
        <div class="feedback-wrapper">
            <!-- Feedback Form Card -->
            <div class="feedback-card">
                <div class="card-header">
                    <div class="header-icon">
                        <i class="fas fa-comment-medical"></i>
                    </div>
                    <h2>Share Your Experience</h2>
                    <p>Your feedback helps us improve our services</p>
                </div>

                @if(session('success'))
                    <div class="success-message" id="successMessage">
                        <i class="fas fa-check-circle"></i>
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle"></i>
                        {{ session('error') }}
                    </div>
                @endif

                <!-- SIMPLIFIED FORM -->
                <form action="{{ route('maddela.feedback.store') }}" method="POST" id="maddelaFeedbackForm" class="feedback-form">
                    @csrf

                    <div class="form-row">
                        <div class="input-group">
                            <label for="name"><i class="fas fa-user"></i> Full Name</label>
                            <input type="text" id="name" name="name" placeholder="Enter your full name" required value="{{ old('name') }}">
                        </div>

                        <div class="input-group">
                            <label for="email"><i class="fas fa-envelope"></i> Email Address</label>
                            <input type="email" id="email" name="email" placeholder="your.email@example.com" required value="{{ old('email') }}">
                        </div>
                    </div>

                    <div class="input-group">
                        <label for="department"><i class="fas fa-building"></i> Department/Office</label>
                        <select id="department" name="department_or_office" required>
                            <option value="">Choose department or office</option>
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
                    </div>

                    <div class="input-group">
                        <label for="subject"><i class="fas fa-tag"></i> Subject</label>
                        <input type="text" id="subject" name="subject" placeholder="Brief subject of your feedback" required value="{{ old('subject') }}">
                    </div>

                    <div class="input-group">
                        <label for="message"><i class="fas fa-edit"></i> Your Feedback</label>
                        <textarea id="message" name="message" placeholder="Tell us about your experience, suggestions, or concerns..." rows="5" required>{{ old('message') }}</textarea>
                    </div>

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
                    </div>

                    <button type="submit" class="submit-btn">
                        <i class="fas fa-paper-plane"></i>
                        Submit Feedback
                    </button>
                </form>
            </div>

            <!-- Right Side Info Panel -->
            <div class="info-panel">
                <div class="panel-content">
                    <h3>Why Your Feedback Matters</h3>
                    <div class="info-items">
                        <div class="info-item">
                            <i class="fas fa-chart-line"></i>
                            <div>
                                <h4>Improve Services</h4>
                                <p>Help us enhance campus facilities and services</p>
                            </div>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-users"></i>
                            <div>
                                <h4>Better Experience</h4>
                                <p>Create a better environment for students and staff</p>
                            </div>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-lightbulb"></i>
                            <div>
                                <h4>Share Ideas</h4>
                                <p>Your suggestions drive positive changes</p>
                            </div>
                        </div>
                    </div>

                    <div class="contact-info">
                        <h4>Need Immediate Assistance?</h4>
                        <p><i class="fas fa-phone"></i> {{ $contact->phone ?? '(078) 123-4567' }}</p>
                        <p><i class="fas fa-envelope"></i> {{ $contact->gmail ?? 'qsu.maddela@gmail.com' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <div class="footer-content">
            <p>&copy; 2025 Quirino State University - Maddela Campus. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
    <script src="{{ asset('js/Maddela/MaddelaFeedback.js') }}"></script>
</body>
</html>
