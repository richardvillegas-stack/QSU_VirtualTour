// Enhanced particles configuration
particlesJS("particles-js", {
    particles: {
        number: { 
            value: 40, 
            density: { 
                enable: true, 
                value_area: 800 
            } 
        },
        color: { 
            value: "#d4af37" 
        },
        shape: { 
            type: "circle" 
        },
        opacity: { 
            value: 0.2, 
            random: true 
        },
        size: { 
            value: 3, 
            random: true 
        },
        line_linked: {
            enable: true,
            distance: 150,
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
            onhover: { 
                enable: true, 
                mode: "grab" 
            },
            onclick: { 
                enable: true, 
                mode: "push" 
            },
            resize: true
        }
    },
    retina_detect: true
});

document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('maddelaFeedbackForm');
    const successMessage = document.getElementById('successMessage');
    const inputs = form.querySelectorAll('input, select, textarea');
    
    console.log("Feedback form loaded successfully");

    // Enhanced form animation
    form.style.opacity = '0';
    form.style.transform = 'translateY(20px)';
    
    setTimeout(() => {
        form.style.transition = 'all 0.6s ease';
        form.style.opacity = '1';
        form.style.transform = 'translateY(0)';
    }, 300);

    // Add input focus effects
    inputs.forEach(input => {
        const inputGroup = input.closest('.input-group');
        
        input.addEventListener('focus', function() {
            inputGroup.style.transform = 'translateY(-2px)';
        });
        
        input.addEventListener('blur', function() {
            inputGroup.style.transform = 'translateY(0)';
        });
    });

    // Enhanced form submission
    form.addEventListener('submit', function(e) {
        console.log("Form submission started");
        
        // Add loading state
        const submitBtn = form.querySelector('.submit-btn');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting Feedback...';
        submitBtn.disabled = true;
        
        // Let the form submit naturally - remove any prevention
        console.log("Form submitted successfully");
    });

    // Enhanced star rating interaction
    const stars = form.querySelectorAll('.star-rating label');
    stars.forEach(star => {
        star.addEventListener('mouseenter', function() {
            const rating = this.htmlFor.replace('star', '');
            highlightStars(rating);
        });
        
        star.addEventListener('mouseleave', function() {
            const checkedStar = form.querySelector('input[name="rating"]:checked');
            if (checkedStar) {
                highlightStars(checkedStar.value);
            } else {
                resetStars();
            }
        });
        
        star.addEventListener('click', function() {
            const rating = this.htmlFor.replace('star', '');
            console.log("Rating selected:", rating);
            highlightStars(rating);
        });
    });

    function highlightStars(rating) {
        stars.forEach((star, index) => {
            const starNumber = index + 1; // Fixed: now 1-5 from left to right
            if (starNumber <= rating) {
                star.style.background = 'rgba(212, 175, 55, 0.15)';
                star.querySelector('i').style.color = '#d4af37';
                star.querySelector('span').style.color = '#2d3748';
                star.style.transform = 'scale(1.05)';
            } else {
                star.style.background = 'transparent';
                star.querySelector('i').style.color = '#e2e8f0';
                star.querySelector('span').style.color = '#718096';
                star.style.transform = 'scale(1)';
            }
        });
    }

    function resetStars() {
        stars.forEach(star => {
            star.style.background = 'transparent';
            star.querySelector('i').style.color = '#e2e8f0';
            star.querySelector('span').style.color = '#718096';
            star.style.transform = 'scale(1)';
        });
    }

    // Auto-hide success message after 5 seconds
    if (successMessage) {
        setTimeout(() => {
            successMessage.style.opacity = '0';
            successMessage.style.transition = 'opacity 0.5s ease';
            setTimeout(() => {
                successMessage.style.display = 'none';
            }, 500);
        }, 5000);
    }

    // Character counter for textarea
    const textarea = form.querySelector('textarea');
    const charCounter = document.createElement('div');
    charCounter.className = 'char-counter';
    charCounter.style.cssText = `
        text-align: right;
        font-size: 0.8rem;
        color: var(--text-light);
        margin-top: 0.5rem;
    `;
    textarea.parentNode.appendChild(charCounter);

    textarea.addEventListener('input', function() {
        const length = this.value.length;
        charCounter.textContent = `${length} characters`;
        
        if (length > 500) {
            charCounter.style.color = '#e53e3e';
        } else if (length > 300) {
            charCounter.style.color = '#d69e2e';
        } else {
            charCounter.style.color = 'var(--text-light)';
        }
    });
});