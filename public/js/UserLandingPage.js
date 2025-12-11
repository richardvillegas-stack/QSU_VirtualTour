// Global variables
let viewer = null;
let autoRotate = true;
let isInteracting = false;

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Initialize 360 panorama FIRST
    initPanorama();
    
    // Initialize interactive elements
    initInteractiveElements();
    
    // Setup panorama interaction listeners
    setupPanoramaListeners();
    
    // Initialize audio
    initAudio();
    
    // Handle window resize
    window.addEventListener('resize', handleResize);
    
    // Setup idle detection for auto-rotate
    setupIdleDetection();
});

// Initialize 360° Panorama - SIMPLIFIED VERSION
function initPanorama() {
    try {
        viewer = pannellum.viewer('panorama', {
            type: "equirectangular",
            panorama: "/images/360/CAFE_360.jpg",
            autoLoad: true,
            autoRotate: autoRotate,
            autoRotateInactivityDelay: 3000,
            autoRotateStopDelay: 30000,
            autoRotateSpeed: 0.2,
            compass: false,
            showZoomCtrl: true,  // ENABLE ZOOM CONTROLS
            showFullscreenCtrl: false,
            mouseZoom: true,     // ENABLE MOUSE ZOOM
            draggable: true,     // ENABLE DRAGGING
            disableKeyboardCtrl: false,
            showControls: true,  // SHOW CONTROLS
            hfov: 100,
            minHfov: 50,
            maxHfov: 150,
            pitch: 0,
            yaw: 180,
            hotSpotDebug: false,
            backgroundColor: [0, 0, 0],
            orientationOnByDefault: false,
            touchControls: true,
            onLoad: function() {
                console.log("360 panorama loaded successfully");
                console.log("Panorama viewer initialized with full interactivity");
                console.log("Dragging: " + viewer.getConfig().draggable);
                console.log("Mouse zoom: " + viewer.getConfig().mouseZoom);
                
                // Force enable interactivity
                forceEnableInteractivity();
                
                // Show success message
                showInteractionHint();
            },
            onError: function(error) {
                console.error("Failed to load panorama:", error);
                // Fallback to static image
                document.getElementById('panorama').style.background = 
                    'url(/images/360/CAFE_360.jpg) center/cover no-repeat';
            }
        });
        
    } catch (error) {
        console.error("Pannellum initialization error:", error);
    }
}

// FORCE ENABLE INTERACTIVITY
function forceEnableInteractivity() {
    const panorama = document.getElementById('panorama');
    if (!panorama) return;
    
    // Remove any styles that might block interaction
    panorama.style.pointerEvents = 'auto';
    panorama.style.cursor = 'grab';
    
    // Make sure all child elements are also interactive
    const pannellumContainer = panorama.querySelector('.pnlm-container');
    if (pannellumContainer) {
        pannellumContainer.style.pointerEvents = 'auto';
        pannellumContainer.style.cursor = 'grab';
    }
    
    // Add direct event listeners to ensure interactivity
    panorama.addEventListener('mousedown', function(e) {
        if (!e.target.closest('.campus-btn') && 
            !e.target.closest('.control-btn') &&
            !e.target.closest('.hint-item')) {
            // This is a panorama interaction
            isInteracting = true;
            this.style.cursor = 'grabbing';
            console.log("Panorama drag started");
        }
    });
    
    panorama.addEventListener('mouseup', function() {
        isInteracting = false;
        this.style.cursor = 'grab';
    });
    
    // Mouse wheel for zoom
    panorama.addEventListener('wheel', function(e) {
        e.preventDefault();
        
        if (!viewer) return;
        
        const delta = e.deltaY > 0 ? -15 : 15;
        const currentHfov = viewer.getHfov();
        const newHfov = Math.max(50, Math.min(150, currentHfov + delta));
        
        viewer.setHfov(newHfov);
        
        // Show zoom feedback
        showZoomFeedback(delta > 0 ? 'zoom-in' : 'zoom-out');
        
        console.log("Zoomed: " + (delta > 0 ? "in" : "out"));
    }, { passive: false });
    
    console.log("Forced interactivity enabled");
}

// Setup panorama listeners
function setupPanoramaListeners() {
    const panorama = document.getElementById('panorama');
    if (!panorama) return;
    
    // Track interaction state
    panorama.addEventListener('mousedown', function() {
        isInteracting = true;
    });
    
    document.addEventListener('mouseup', function() {
        isInteracting = false;
    });
    
    // Touch support
    panorama.addEventListener('touchstart', function() {
        isInteracting = true;
    });
    
    panorama.addEventListener('touchend', function() {
        isInteracting = false;
    });
}

// Show zoom feedback
function showZoomFeedback(type) {
    let feedback = document.querySelector('.zoom-feedback');
    if (!feedback) {
        feedback = document.createElement('div');
        feedback.className = 'zoom-feedback';
        feedback.style.cssText = `
            position: fixed;
            bottom: 100px;
            left: 50%;
            transform: translateX(-50%) translateY(10px);
            background: rgba(30, 64, 175, 0.9);
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            font-size: 14px;
            font-weight: 500;
            z-index: 1000;
            opacity: 0;
            transition: opacity 0.3s, transform 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            pointer-events: none;
        `;
        document.body.appendChild(feedback);
    }
    
    const icon = type === 'zoom-in' ? 'fa-search-plus' : 'fa-search-minus';
    feedback.innerHTML = `<i class="fas ${icon}"></i> ${type === 'zoom-in' ? 'Zoomed In' : 'Zoomed Out'}`;
    
    feedback.style.opacity = '1';
    feedback.style.transform = 'translateX(-50%) translateY(0)';
    
    setTimeout(() => {
        feedback.style.opacity = '0';
        feedback.style.transform = 'translateX(-50%) translateY(10px)';
    }, 1000);
}

// Show interaction hint
function showInteractionHint() {
    if (window.innerWidth > 768) {
        setTimeout(() => {
            const hint = document.createElement('div');
            hint.className = 'interaction-hint-overlay';
            hint.style.cssText = `
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.5);
                z-index: 100;
                display: flex;
                align-items: center;
                justify-content: center;
                opacity: 0;
                animation: hintFadeIn 0.5s ease-out forwards;
                pointer-events: none;
            `;
            
            hint.innerHTML = `
                <div style="
                    background: rgba(255, 255, 255, 0.95);
                    padding: 30px;
                    border-radius: 20px;
                    text-align: center;
                    max-width: 400px;
                    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
                    pointer-events: auto;
                ">
                    <i class="fas fa-hand-pointer" style="
                        font-size: 2rem;
                        color: #1e40af;
                        margin-bottom: 15px;
                        display: block;
                    "></i>
                    <h3 style="
                        color: #1e293b;
                        margin-bottom: 10px;
                        font-size: 1.2rem;
                    ">Interactive 360° View</h3>
                    <p style="
                        color: #475569;
                        margin-bottom: 10px;
                        font-size: 0.95rem;
                    "><strong>Drag</strong> to look around</p>
                    <p style="
                        color: #475569;
                        margin-bottom: 15px;
                        font-size: 0.95rem;
                    "><strong>Scroll</strong> to zoom in/out</p>
                    <button onclick="this.parentElement.parentElement.remove()" style="
                        background: #1e40af;
                        color: white;
                        border: none;
                        padding: 8px 20px;
                        border-radius: 20px;
                        cursor: pointer;
                        font-size: 0.9rem;
                    ">
                        Start Exploring!
                    </button>
                </div>
            `;
            
            document.body.appendChild(hint);
            
            // Add CSS for animation
            const style = document.createElement('style');
            style.textContent = `
                @keyframes hintFadeIn {
                    from { opacity: 0; }
                    to { opacity: 1; }
                }
                @keyframes hintFadeOut {
                    from { opacity: 1; }
                    to { opacity: 0; }
                }
            `;
            document.head.appendChild(style);
        }, 1000);
    }
}

// Control functions
function resetView() {
    if (viewer) {
        viewer.setPitch(0);
        viewer.setYaw(180);
        viewer.setHfov(100);
        playClickSound();
        showFeedback('View Reset', 'fa-redo');
        console.log("View reset to default");
    }
}

function toggleAutoRotate() {
    autoRotate = !autoRotate;
    if (viewer) {
        if (autoRotate) {
            viewer.startAutoRotate();
        } else {
            viewer.stopAutoRotate();
        }
    }
    
    const icon = document.querySelector('.control-btn:nth-child(2) i');
    if (icon) {
        icon.style.color = autoRotate ? '#3b82f6' : '#ffffff';
    }
    
    playClickSound();
    showFeedback(autoRotate ? 'Auto Rotation On' : 'Auto Rotation Off', 'fa-sync-alt');
    console.log("Auto rotate: " + (autoRotate ? "ON" : "OFF"));
}

// Show feedback message
function showFeedback(message, iconClass) {
    let feedback = document.querySelector('.control-feedback');
    if (!feedback) {
        feedback = document.createElement('div');
        feedback.className = 'control-feedback';
        feedback.style.cssText = `
            position: fixed;
            bottom: 100px;
            right: 30px;
            background: rgba(30, 64, 175, 0.9);
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            font-size: 14px;
            font-weight: 500;
            z-index: 1000;
            opacity: 0;
            transform: translateY(10px);
            transition: opacity 0.3s, transform 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            pointer-events: none;
        `;
        document.body.appendChild(feedback);
    }
    
    feedback.innerHTML = `<i class="fas ${iconClass}"></i> ${message}`;
    feedback.style.opacity = '1';
    feedback.style.transform = 'translateY(0)';
    
    setTimeout(() => {
        feedback.style.opacity = '0';
        feedback.style.transform = 'translateY(10px)';
    }, 1500);
}

// Initialize interactive elements
function initInteractiveElements() {
    // Add click effects to campus buttons
    const campusButtons = document.querySelectorAll('.campus-btn');
    campusButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.stopPropagation(); // Prevent event from reaching panorama
            playClickSound();
            createRippleEffect(e, this);
            
            // Add loading state
            const originalHTML = this.innerHTML;
            this.innerHTML = `
                <div class="btn-icon">
                    <i class="fas fa-spinner fa-spin"></i>
                </div>
                <div class="btn-content">
                    <h3>Loading...</h3>
                    <p>Please wait</p>
                </div>
                <div class="btn-arrow">
                    <i class="fas fa-spinner fa-spin"></i>
                </div>
            `;
            this.disabled = true;
            
            // Get URL from onclick attribute
            const onclickAttr = this.getAttribute('onclick');
            const urlMatch = onclickAttr.match(/'([^']+)'/);
            
            if (urlMatch) {
                setTimeout(() => {
                    window.location.href = urlMatch[1];
                }, 800);
            }
        });
        
        button.addEventListener('mouseenter', function(e) {
            e.stopPropagation();
            playHoverSound();
        });
        
        // Add keyboard support
        button.setAttribute('tabindex', '0');
        
        button.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                this.click();
            }
            
            if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') {
                e.preventDefault();
                const buttons = document.querySelectorAll('.campus-btn');
                const currentIndex = Array.from(buttons).indexOf(this);
                let nextIndex;
                
                if (e.key === 'ArrowRight') {
                    nextIndex = (currentIndex + 1) % buttons.length;
                } else {
                    nextIndex = (currentIndex - 1 + buttons.length) % buttons.length;
                }
                
                buttons[nextIndex].focus();
            }
        });
    });
}

// Navigation function
function navigateToCampus(url) {
    playClickSound();
    
    // Smooth transition effect
    document.body.style.opacity = '0.95';
    document.body.style.transition = 'opacity 0.3s ease';
    
    setTimeout(() => {
        window.location.href = url;
    }, 500);
}

// Initialize audio
function initAudio() {
    const hoverSound = document.createElement('audio');
    hoverSound.id = 'hoverSound';
    hoverSound.preload = 'auto';
    hoverSound.innerHTML = '<source src="https://assets.mixkit.co/sfx/preview/mixkit-select-click-1109.mp3" type="audio/mpeg">';
    hoverSound.volume = 0.2;
    
    const clickSound = document.createElement('audio');
    clickSound.id = 'clickSound';
    clickSound.preload = 'auto';
    clickSound.innerHTML = '<source src="https://assets.mixkit.co/sfx/preview/mixkit-arcade-game-jump-coin-216.mp3" type="audio/mpeg">';
    clickSound.volume = 0.3;
    
    document.body.appendChild(hoverSound);
    document.body.appendChild(clickSound);
}

// Audio functions
function playHoverSound() {
    try {
        const sound = document.getElementById('hoverSound');
        if (sound) {
            sound.currentTime = 0;
            sound.play().catch(() => {});
        }
    } catch (error) {}
}

function playClickSound() {
    try {
        const sound = document.getElementById('clickSound');
        if (sound) {
            sound.currentTime = 0;
            sound.play().catch(() => {});
        }
    } catch (error) {}
}

// Ripple effect for buttons
function createRippleEffect(event, element) {
    const ripple = document.createElement('span');
    const rect = element.getBoundingClientRect();
    const size = Math.max(rect.width, rect.height);
    const x = event.clientX - rect.left - size / 2;
    const y = event.clientY - rect.top - size / 2;
    
    ripple.style.cssText = `
        position: absolute;
        width: ${size}px;
        height: ${size}px;
        left: ${x}px;
        top: ${y}px;
        border-radius: 50%;
        background: rgba(59, 130, 246, 0.3);
        transform: scale(0);
        animation: ripple-animation 0.6s ease-out;
        pointer-events: none;
        z-index: 1;
    `;
    
    if (!document.querySelector('style#ripple-animation')) {
        const style = document.createElement('style');
        style.id = 'ripple-animation';
        style.textContent = `
            @keyframes ripple-animation {
                to {
                    transform: scale(2);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
    }
    
    element.style.position = 'relative';
    element.style.overflow = 'hidden';
    element.appendChild(ripple);
    
    setTimeout(() => ripple.remove(), 600);
}

// Handle window resize
function handleResize() {
    if (viewer) {
        viewer.resize();
    }
}

// Setup idle detection for auto-rotate
function setupIdleDetection() {
    let idleTimeout;
    
    function resetIdleTimer() {
        clearTimeout(idleTimeout);
        if (viewer && autoRotate) {
            viewer.stopAutoRotate();
        }
        
        idleTimeout = setTimeout(() => {
            if (viewer && autoRotate) {
                viewer.startAutoRotate();
            }
        }, 3000);
    }
    
    ['mousemove', 'keydown', 'touchstart', 'click'].forEach(event => {
        document.addEventListener(event, resetIdleTimer);
    });
    
    resetIdleTimer();
}

// Clean up
window.addEventListener('beforeunload', function() {
    if (viewer) {
        viewer.destroy();
    }
});

// Update hints for touch devices
if ('ontouchstart' in window) {
    document.addEventListener('DOMContentLoaded', function() {
        const hints = document.querySelector('.interactive-hint');
        if (hints) {
            hints.innerHTML = `
                <div class="hint-item">
                    <i class="fas fa-hand-pointer"></i>
                    <span>Swipe to look around</span>
                </div>
                <div class="hint-item">
                    <i class="fas fa-search-plus"></i>
                    <span>Pinch to zoom</span>
                </div>
            `;
        }
    });
}

// DEBUG: Log interactivity status
console.log("Page loaded - 360° panorama should be fully interactive");
console.log("Click and drag on the background to rotate");
console.log("Scroll on the background to zoom");