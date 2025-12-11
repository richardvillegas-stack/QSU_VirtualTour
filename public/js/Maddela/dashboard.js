// Initialize AOS
AOS.init({
    duration: 800,
    once: true,
    offset: 100
});

// Panorama configuration
let viewer;
let autoRotate = true;

// Fallback image
const fallbackImage = 'https://cdn.jsdelivr.net/gh/EricPorter/panellum@master/example/ciudad.jpg';

class VirtualTour {
    constructor() {
        this.currentPanorama = 0;
        this.init();
    }

    init() {
        this.createPanoramaViewer();
        this.setupEventListeners();
        this.setupSmoothScrolling();
        this.setupClickEffects();
    }

    createPanoramaViewer() {
        const panoramaElement = document.getElementById('panorama');
        
        viewer = pannellum.viewer('panorama', {
            "type": "equirectangular",
            "panorama": fallbackImage,
            "autoLoad": true,
            "autoRotate": autoRotate,
            "autoRotateInactivityDelay": 3000,
            "autoRotateStopDelay": 0,
            "compass": false,
            "showZoomCtrl": false,
            "showFullscreenCtrl": false,
            "mouseZoom": true,
            "draggable": true,
            "disableKeyboardCtrl": false,
            "preview": "",
            "hotSpotDebug": false,
            "hotSpots": this.getHotspots(),
            "hfov": 100,
            "maxHfov": 120,
            "minHfov": 50
        });

        this.enhanceViewerStyles();
    }

    getHotspots() {
        return [
            {
                "pitch": -2,
                "yaw": 120,
                "type": "info",
                "text": "Main Building Entrance",
                "URL": "{{ route('maddela.virtualtour') }}"
            },
            {
                "pitch": -5,
                "yaw": 200,
                "type": "info",
                "text": "Campus Garden",
                "URL": "{{ route('maddela.virtualtour') }}"
            },
            {
                "pitch": 10,
                "yaw": 300,
                "type": "info",
                "text": "Student Center",
                "URL": "{{ route('maddela.virtualtour') }}"
            }
        ];
    }

    enhanceViewerStyles() {
        const style = document.createElement('style');
        style.textContent = `
            .pnlm-hotspot {
                background: rgba(37, 99, 235, 0.8);
                border: 2px solid white;
                border-radius: 50%;
                width: 18px !important;
                height: 18px !important;
                transition: all 0.3s ease;
            }
            .pnlm-hotspot:hover {
                background: rgba(245, 158, 11, 0.9);
                transform: scale(1.2);
            }
            .pnlm-tooltip {
                background: rgba(30, 41, 59, 0.95) !important;
                backdrop-filter: blur(10px);
                border: none !important;
                border-radius: 8px !important;
                color: white !important;
                font-family: 'Inter', sans-serif !important;
                padding: 8px 12px !important;
                font-size: 0.9rem !important;
            }
            #panorama .pnlm-container {
                cursor: grab;
            }
            #panorama .pnlm-container:active {
                cursor: grabbing;
            }
            #panorama {
                position: fixed !important;
                top: 0 !important;
                left: 0 !important;
                width: 100% !important;
                height: 100% !important;
                z-index: -1 !important;
            }
        `;
        document.head.appendChild(style);
    }

    setupEventListeners() {
        // Zoom controls
        document.getElementById('zoomIn').addEventListener('click', () => {
            viewer.setHfov(Math.max(viewer.getHfov() - 10, 50));
        });

        document.getElementById('zoomOut').addEventListener('click', () => {
            viewer.setHfov(Math.min(viewer.getHfov() + 10, 120));
        });

        // Auto rotate toggle
        document.getElementById('autoRotate').addEventListener('click', () => {
            autoRotate = !autoRotate;
            viewer.setAutoRotate(autoRotate);
            document.getElementById('autoRotate').classList.toggle('active', autoRotate);
        });

        // Fullscreen
        document.getElementById('fullscreen').addEventListener('click', () => {
            this.toggleFullscreen();
        });

        // Keyboard controls
        document.addEventListener('keydown', (e) => {
            this.handleKeyboardControls(e);
        });

        // Mouse wheel zoom
        document.getElementById('panorama').addEventListener('wheel', (e) => {
            e.preventDefault();
            const delta = e.deltaY > 0 ? 10 : -10;
            viewer.setHfov(Math.max(50, Math.min(120, viewer.getHfov() + delta)));
        });
    }

    setupSmoothScrolling() {
        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    }

    setupClickEffects() {
        // Add ripple effect to buttons and cards
        const interactiveElements = document.querySelectorAll('.cta-button, .control-btn, .feature-card, .mv-card');
        
        interactiveElements.forEach(element => {
            element.addEventListener('click', function(e) {
                // Ripple effect
                const ripple = document.createElement('span');
                const rect = this.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                const x = e.clientX - rect.left - size / 2;
                const y = e.clientY - rect.top - size / 2;
                
                ripple.style.cssText = `
                    width: ${size}px;
                    height: ${size}px;
                    left: ${x}px;
                    top: ${y}px;
                    background: rgba(37, 99, 235, 0.3);
                    position: absolute;
                    border-radius: 50%;
                    transform: scale(0);
                    animation: ripple 0.6s linear;
                    pointer-events: none;
                `;
                
                this.style.position = 'relative';
                this.style.overflow = 'hidden';
                this.appendChild(ripple);
                
                setTimeout(() => {
                    ripple.remove();
                }, 600);
            });
        });

        // Add CSS for ripple effect
        if (!document.querySelector('#ripple-styles')) {
            const rippleStyle = document.createElement('style');
            rippleStyle.id = 'ripple-styles';
            rippleStyle.textContent = `
                @keyframes ripple {
                    to {
                        transform: scale(4);
                        opacity: 0;
                    }
                }
            `;
            document.head.appendChild(rippleStyle);
        }
    }

    toggleFullscreen() {
        const panorama = document.getElementById('panorama');
        if (!document.fullscreenElement) {
            if (panorama.requestFullscreen) {
                panorama.requestFullscreen();
            } else if (panorama.webkitRequestFullscreen) {
                panorama.webkitRequestFullscreen();
            } else if (panorama.msRequestFullscreen) {
                panorama.msRequestFullscreen();
            }
        } else {
            if (document.exitFullscreen) {
                document.exitFullscreen();
            } else if (document.webkitExitFullscreen) {
                document.webkitExitFullscreen();
            } else if (document.msExitFullscreen) {
                document.msExitFullscreen();
            }
        }
    }

    handleKeyboardControls(e) {
        const moveAmount = 5;
        switch(e.key) {
            case 'ArrowUp':
                viewer.setPitch(viewer.getPitch() + moveAmount);
                break;
            case 'ArrowDown':
                viewer.setPitch(viewer.getPitch() - moveAmount);
                break;
            case 'ArrowLeft':
                viewer.setYaw(viewer.getYaw() - moveAmount);
                break;
            case 'ArrowRight':
                viewer.setYaw(viewer.getYaw() + moveAmount);
                break;
            case '+':
            case '=':
                viewer.setHfov(Math.max(viewer.getHfov() - 10, 50));
                break;
            case '-':
                viewer.setHfov(Math.min(viewer.getHfov() + 10, 120));
                break;
            case 'r':
            case 'R':
                autoRotate = !autoRotate;
                viewer.setAutoRotate(autoRotate);
                document.getElementById('autoRotate').classList.toggle('active', autoRotate);
                break;
        }
    }
}

// Initialize the virtual tour when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    new VirtualTour();
});

// Handle page visibility changes
document.addEventListener('visibilitychange', () => {
    if (viewer && document.hidden) {
        viewer.setAutoRotate(false);
    } else if (viewer && autoRotate) {
        viewer.setAutoRotate(true);
    }
});

// Handle window resize
window.addEventListener('resize', () => {
    if (viewer) {
        viewer.resize();
    }
});