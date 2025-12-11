<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QSU Virtual Campus Tour</title>
    
    <!-- Pannellum CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/UserLandingPage.css') }}">
    
    <!-- Pannellum JS -->
    <script src="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.js"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<!-- 360° Panorama Background - THIS MUST BE INTERACTIVE -->
<div id="panorama"></div>

<!-- Interactive Zone Overlay - Allows panorama interaction -->
<div class="interactive-zone"></div>

<!-- Main Content - FLOATS OVER but doesn't block interaction -->
<div class="content-container">
    
    <!-- Logo and Title Row -->
    <div class="logo-title-row">
        <div class="logos-container">
            <img src="{{ asset('images/QSU_Logo-removebg.png') }}" alt="QSU Logo" class="logo qsu-logo">
            <img src="{{ asset('images/BagongPilipinas.png') }}" alt="Bagong Pilipinas" class="logo bp-logo">
        </div>
        <div class="title-container">
            <h1 class="main-title">Quirino State University</h1>
            <h2 class="subtitle">Virtual Campus Tour 2025</h2>
        </div>
    </div>

    <!-- Description -->
    <div class="description-section">
        <p class="description-text">
            Explore Quirino State University like never before. 
            Drag to look around, scroll to zoom, and click campus buttons 
            to begin your virtual tour.
        </p>
    </div>

    <!-- Campus Buttons -->
    <div class="campus-buttons">
        <button class="campus-btn cabarroguis" onclick="navigateToCampus('{{ route('cab.dashboard') }}')">
            <div class="btn-icon">
                <i class="fas fa-landmark"></i>
            </div>
            <div class="btn-content">
                <h3>Cabarroguis</h3>
                <p>Main Campus</p>
            </div>
            <div class="btn-arrow">
                <i class="fas fa-arrow-right"></i>
            </div>
        </button>

        <button class="campus-btn maddela" onclick="navigateToCampus('{{ route('maddela.dashboard') }}')">
            <div class="btn-icon">
                <i class="fas fa-school"></i>
            </div>
            <div class="btn-content">
                <h3>Maddela</h3>
                <p>Satellite Campus</p>
            </div>
            <div class="btn-arrow">
                <i class="fas fa-arrow-right"></i>
            </div>
        </button>
    </div>

    <!-- Interactive Hint -->
    <div class="interactive-hint">
        <div class="hint-item">
            <i class="fas fa-arrows-alt"></i>
            <span>Drag background to look around</span>
        </div>
        <div class="hint-item">
            <i class="fas fa-search-plus"></i>
            <span>Scroll on background to zoom</span>
        </div>
    </div>
</div>

<!-- Interactive Controls -->
<div class="interactive-controls">
    <button class="control-btn" onclick="resetView()" title="Reset View">
        <i class="fas fa-redo"></i>
    </button>
    <button class="control-btn" onclick="toggleAutoRotate()" title="Toggle Auto Rotation">
        <i class="fas fa-sync-alt"></i>
    </button>
</div>

<!-- JavaScript -->
<script src="{{ asset('js/UserLandingPage.js') }}"></script>
</body>
</html>