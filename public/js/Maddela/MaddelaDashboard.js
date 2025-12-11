/* =======================
   USER DASHBOARD SCRIPT
   ======================= */
(function() {
    /* =======================
       GLOBAL VARIABLES
       ======================= */
    let currentSlide = 0;
    let slideInterval;

    /* =======================
       PARTICLES.JS INIT
       ======================= */
    function initParticles() {
        if (!window.particlesJS) {
            console.warn("Particles.js not loaded");
            return;
        }

        // Background particles
        particlesJS('particles-js', {
            particles: {
                number: { value: 35 },
                color: { value: "#d4af37" },
                shape: { type: "circle" },
                opacity: { value: 0.2, random: true },
                size: { value: 3, random: true },
                line_linked: {
                    enable: true,
                    distance: 120,
                    color: "#d4af37",
                    opacity: 0.1,
                    width: 1
                },
                move: {
                    enable: true,
                    speed: 1,
                    direction: "none",
                    random: true,
                    straight: false,
                    out_mode: "out",
                    bounce: false
                }
            },
            interactivity: {
                detect_on: "canvas",
                events: {
                    onhover: { enable: true, mode: "grab" },
                    onclick: { enable: true, mode: "push" },
                    resize: true
                }
            },
            retina_detect: true
        });
    }

    /* =======================
       HERO ANIMATION
       ======================= */
    function animateHero() {
        const heroTitle = document.querySelector(".hero-text h1");
        const heroDesc = document.querySelector(".hero-text p");
        const heroButton = document.querySelector(".hero-text .cta-button");

        if (!heroTitle || !heroDesc || !heroButton) {
            console.warn("Hero elements not found");
            return;
        }

        [heroTitle, heroDesc, heroButton].forEach(el => {
            el.style.opacity = 0;
            el.style.transform = "translateY(20px)";
        });

        setTimeout(() => {
            heroTitle.style.transition = "opacity 1s ease, transform 1s ease";
            heroDesc.style.transition = "opacity 1s ease 0.3s, transform 1s ease 0.3s";
            heroButton.style.transition = "opacity 1s ease 0.6s, transform 1s ease 0.6s";

            heroTitle.style.opacity = 1;
            heroTitle.style.transform = "translateY(0)";
            heroDesc.style.opacity = 1;
            heroDesc.style.transform = "translateY(0)";
            heroButton.style.opacity = 1;
            heroButton.style.transform = "translateY(0)";
        }, 500);
    }

    /* =======================
       360° PANORAMA INIT
       ======================= */
    function init360Panorama() {
        const pano360 = document.getElementById('pano-360');
        if (!pano360) {
            console.warn("360 panorama container not found");
            return;
        }

        try {
            pannellum.viewer('pano-360', {
                type: "equirectangular",
                panorama: panoramaImage,
                autoLoad: true,
                autoRotate: -2,
                showZoomCtrl: true,
                compass: false,
                pitch: 0,
                yaw: 0,
                hfov: 110,
                dragMode: "move",
                onError: function() {
                    // Fallback to sample image if custom image fails
                    pannellum.viewer('pano-360', {
                        type: "equirectangular",
                        panorama: "https://pannellum.org/images/alma.jpg",
                        autoLoad: true,
                        autoRotate: -2,
                        showZoomCtrl: true,
                        compass: false,
                        pitch: 0,
                        yaw: 0,
                        hfov: 110,
                        dragMode: "move"
                    });
                }
            });
        } catch (error) {
            console.error("Pannellum initialization error:", error);
        }
    }

    /* =======================
       SLIDER INIT
       ======================= */
    function initSlider() {
        const slider = document.querySelector('.slider');
        const slides = document.querySelectorAll('.slide');
        const prevBtn = document.querySelector('.prev-btn');
        const nextBtn = document.querySelector('.next-btn');
        const dotsContainer = document.querySelector('.slider-dots');
        const currentSlideElement = document.getElementById('current-slide');
        const totalSlidesElement = document.getElementById('total-slides');

        if (!slider || slides.length === 0) {
            console.warn("Slider elements not found");
            return;
        }

        const slideCount = slides.length;
        const dots = [];

        // Update slide counter
        function updateSlideCounter() {
            if (currentSlideElement) {
                currentSlideElement.textContent = currentSlide + 1;
            }
            if (totalSlidesElement) {
                totalSlidesElement.textContent = slideCount;
            }
        }

        // Create dots if they don't exist
        if (dotsContainer && dotsContainer.children.length === 0) {
            slides.forEach((_, i) => {
                const dot = document.createElement('div');
                dot.classList.add('dot');
                if (i === 0) dot.classList.add('active');
                dot.addEventListener('click', () => goToSlide(i));
                dotsContainer.appendChild(dot);
                dots.push(dot);
            });
        } else {
            // Use existing dots
            dotsContainer.querySelectorAll('.dot').forEach(dot => {
                dots.push(dot);
                dot.addEventListener('click', () => {
                    const index = parseInt(dot.getAttribute('data-index'));
                    goToSlide(index);
                });
            });
        }

        function goToSlide(n) {
            currentSlide = n;
            updateSlider();
            updateSlideCounter();
        }

        function nextSlide() {
            currentSlide = (currentSlide + 1) % slideCount;
            updateSlider();
            updateSlideCounter();
        }

        function prevSlide() {
            currentSlide = (currentSlide - 1 + slideCount) % slideCount;
            updateSlider();
            updateSlideCounter();
        }

        function updateSlider() {
            slider.style.transform = `translateX(-${currentSlide * 100}%)`;
            slides.forEach((s, i) => s.classList.toggle('active', i === currentSlide));
            
            if (dots.length > 0) {
                dots.forEach((d, i) => d.classList.toggle('active', i === currentSlide));
            }
        }

        // Add event listeners
        if (prevBtn) prevBtn.addEventListener('click', prevSlide);
        if (nextBtn) nextBtn.addEventListener('click', nextSlide);

        // Set up auto-rotation
        if (slideInterval) clearInterval(slideInterval);
        slideInterval = setInterval(nextSlide, 5000);

        // Pause on hover
        const sliderContainer = document.querySelector('.slider-container');
        if (sliderContainer) {
            sliderContainer.addEventListener('mouseenter', () => {
                if (slideInterval) clearInterval(slideInterval);
            });
            
            sliderContainer.addEventListener('mouseleave', () => {
                if (slideInterval) clearInterval(slideInterval);
                slideInterval = setInterval(nextSlide, 5000);
            });
        }

        // Initialize first slide
        updateSlider();
        updateSlideCounter();
    }

    /* =======================
       REAL-TIME FEEDBACK REFRESH
       ======================= */
    function refreshFeedback() {
        const goodElement = document.getElementById('good-count');
        const averageElement = document.getElementById('average-count');
        const poorElement = document.getElementById('poor-count');
        
        if (!goodElement || !averageElement || !poorElement) {
            console.warn("Feedback elements not found");
            return;
        }

        function updateFeedback() {
            // Fetch real-time data from server
            fetch('/superadmin/feedback-counts')
                .then(res => {
                    if (!res.ok) throw new Error('Network response was not ok');
                    return res.json();
                })
                .then(data => {
                    // Animate number changes
                    animateNumberChange(goodElement, data.good || 0);
                    animateNumberChange(averageElement, data.average || 0);
                    animateNumberChange(poorElement, data.poor || 0);
                })
                .catch(error => {
                    console.warn('Failed to fetch feedback counts:', error);
                    // Keep current values if fetch fails
                });
        }

        function animateNumberChange(element, newValue) {
            const currentValue = parseInt(element.textContent);
            if (currentValue === newValue) return;

            const duration = 1000;
            const startTime = performance.now();
            const startValue = currentValue;

            function updateNumber(currentTime) {
                const elapsed = currentTime - startTime;
                const progress = Math.min(elapsed / duration, 1);
                
                // Easing function for smooth animation
                const easeOutQuart = 1 - Math.pow(1 - progress, 4);
                const current = Math.floor(startValue + (newValue - startValue) * easeOutQuart);
                
                element.textContent = current;

                if (progress < 1) {
                    requestAnimationFrame(updateNumber);
                } else {
                    element.textContent = newValue;
                }
            }

            requestAnimationFrame(updateNumber);
        }

        // Update immediately and set interval for real-time updates
        updateFeedback();
        setInterval(updateFeedback, 10000); // Update every 10 seconds
    }

    /* =======================
       ENHANCED CARD ANIMATIONS
       ======================= */
    function initCardAnimations() {
        const cards = document.querySelectorAll('.dashboard-card, .about-card');
        
        cards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-8px)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    }

    /* =======================
       INIT EVERYTHING
       ======================= */
    function initAll() {
        initParticles();
        animateHero();
        init360Panorama();
        initSlider();
        refreshFeedback();
        initCardAnimations();
        
        console.log("UserDashboard initialized successfully");
    }

    // Wait for DOM to be fully loaded
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAll);
    } else {
        initAll();
    }

})();