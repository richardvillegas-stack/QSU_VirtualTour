<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QSU Maddela - Virtual Campus Experience</title>

    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/Maddela/MaddelaLandingPage.css') }}">
</head>
<body>

<!-- 360 Panorama Background -->
<iframe
    src="https://kuula.co/share/hzGcq?logo=1&info=1&fs=1&vr=0&zoom=1&thumbs=1"
    frameborder="0"
    allowfullscreen
    allow="autoplay; fullscreen"
    id="kuulaIframe">
</iframe>

<!-- Background Overlay -->
<div class="background-overlay"></div>

<!-- Particle Background -->
<div class="particles" id="particlesContainer"></div>

<!-- TEXT + BUTTON UI -->
<div class="landing-container">
    <div class="logo-container">
        <div class="logo">
            <i class="fas fa-school"></i>
        </div>
    </div>

    <h1>QSU Maddela Campus</h1>
    <p class="tagline">Discover our campus through immersive 360° virtual experiences</p>

    <div class="action-buttons">
        <button
            class="action-button primary"
            onclick="navigateToDashboard()"
            onmouseenter="playHoverSound()">
            <i class="fas fa-play-circle"></i>
            <span>Start Virtual Tour</span>
        </button>

        <button
            class="action-button secondary"
            onclick="navigateToMain()"
            onmouseenter="playHoverSound()">
            <i class="fas fa-arrow-left"></i>
            <span>Back to Main</span>
        </button>
    </div>

    <!-- Instructions -->
    <div class="instructions">
        <h3><i class="fas fa-info-circle"></i> How to Navigate</h3>
        <p>Drag to look around • Scroll to zoom • Click hotspots to explore</p>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>Quirino State University - Maddela Campus Virtual Tour &copy; 2025</p>
    </div>
</div>

<!-- JavaScript -->
<script>
function navigateToDashboard() {
    window.location.href = '{{ route("maddela.dashboard") }}';
}

function navigateToMain() {
    window.location.href = '{{ route("landing.page") }}';
}

function playHoverSound() {
    // Optional: Add hover sound effect
}
</script>
</body>
</html>
