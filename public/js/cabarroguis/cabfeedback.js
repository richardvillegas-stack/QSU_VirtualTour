// Feedback Form JavaScript - Original Functionality with Visual Enhancements
document.addEventListener('DOMContentLoaded', function() {
    console.log('Feedback page loaded');
    
    // Initialize all components
    initParticles();
    initStarRating(); // Original star rating functionality
    initCharCounter();
    initFormValidation();
    initSuccessMessage();
    initAnimations();
    initDropdown();
});

// 1. Particles Background
function initParticles() {
    const container = document.querySelector('.particles');
    if (!container) return;
    
    for (let i = 0; i < 25; i++) {
        const particle = document.createElement('div');
        particle.className = 'particle';
        
        const size = Math.random() * 15 + 5;
        const left = Math.random() * 100;
        const delay = Math.random() * 20;
        const duration = Math.random() * 20 + 10;
        
        particle.style.width = `${size}px`;
        particle.style.height = `${size}px`;
        particle.style.left = `${left}%`;
        particle.style.animationDelay = `${delay}s`;
        particle.style.animationDuration = `${duration}s`;
        
        container.appendChild(particle);
    }
}

// 2. ORIGINAL STAR RATING FUNCTIONALITY WITH VISUAL ENHANCEMENTS
function initStarRating() {
    const stars = document.querySelectorAll('.star-rating label');
    const starInputs = document.querySelectorAll('.star-rating input[type="radio"]');
    
    if (!stars.length || !starInputs.length) {
        console.warn('Star rating elements not found');
        return;
    }
    
    console.log('Initializing original star rating system');
    
    // Function to highlight stars
    function highlightStars(rating) {
        stars.forEach((star, index) => {
            const starNumber = index + 1;
            
            if (starNumber <= rating) {
                // Enhanced visual feedback
                star.style.background = 'rgba(99, 102, 241, 0.15)';
                star.style.borderColor = 'var(--primary)';
                star.style.boxShadow = '0 4px 15px rgba(99, 102, 241, 0.2)';
                star.querySelector('i').style.transform = 'scale(1.1)';
            } else {
                // Reset to default
                star.style.background = 'rgba(255, 255, 255, 0.03)';
                star.style.borderColor = 'transparent';
                star.style.boxShadow = 'none';
                star.querySelector('i').style.transform = 'scale(1)';
            }
        });
    }
    
    // Function to reset stars to default state
    function resetStars() {
        stars.forEach(star => {
            star.style.background = 'rgba(255, 255, 255, 0.03)';
            star.style.borderColor = 'transparent';
            star.style.boxShadow = 'none';
            star.querySelector('i').style.transform = 'scale(1)';
        });
    }
    
    // Check for existing selection (from form validation or old data)
    const checkedInput = document.querySelector('.star-rating input[type="radio"]:checked');
    if (checkedInput) {
        console.log('Found existing rating:', checkedInput.value);
        highlightStars(parseInt(checkedInput.value));
    }
    
    // Add hover effects to stars
    stars.forEach(star => {
        star.addEventListener('mouseenter', function() {
            const rating = parseInt(this.getAttribute('for').replace('star', ''));
            console.log('Hovering over rating:', rating);
            
            // Preview highlight
            highlightStars(rating);
            
            // Add subtle scale effect
            this.style.transform = 'translateY(-4px) scale(1.05)';
        });
        
        star.addEventListener('mouseleave', function() {
            const checkedInput = document.querySelector('.star-rating input[type="radio"]:checked');
            
            // Reset transform
            this.style.transform = 'translateY(0) scale(1)';
            
            // Restore to selected state or default
            if (checkedInput) {
                highlightStars(parseInt(checkedInput.value));
            } else {
                resetStars();
            }
        });
        
        star.addEventListener('click', function() {
            const rating = parseInt(this.getAttribute('for').replace('star', ''));
            console.log('Rating selected:', rating);
            
            // Visual feedback on click
            this.style.animation = 'starPop 0.3s ease';
            setTimeout(() => {
                this.style.animation = '';
            }, 300);
            
            // Ensure the input is checked
            const input = document.getElementById(this.getAttribute('for'));
            if (input) {
                input.checked = true;
                highlightStars(rating);
            }
        });
    });
    
    // Add change event listeners to inputs (for form submission compatibility)
    starInputs.forEach(input => {
        input.addEventListener('change', function() {
            const rating = parseInt(this.value);
            console.log('Input changed to rating:', rating);
            highlightStars(rating);
        });
    });
    
    // Add star pop animation if not present
    if (!document.querySelector('#star-pop-animation')) {
        const style = document.createElement('style');
        style.id = 'star-pop-animation';
        style.textContent = `
            @keyframes starPop {
                0% { transform: translateY(0) scale(1); }
                50% { transform: translateY(-6px) scale(1.15); }
                100% { transform: translateY(-4px) scale(1.05); }
            }
        `;
        document.head.appendChild(style);
    }
    
    console.log('Original star rating system initialized with visual enhancements');
}

// 3. Character Counter
function initCharCounter() {
    const textarea = document.querySelector('textarea[name="message"]');
    const charCount = document.getElementById('char-count');
    
    if (!textarea || !charCount) return;
    
    function updateCounter() {
        const length = textarea.value.length;
        charCount.textContent = length;
        
        if (length > 800) {
            charCount.style.color = '#ef4444';
            charCount.style.fontWeight = '600';
        } else if (length > 500) {
            charCount.style.color = '#f59e0b';
            charCount.style.fontWeight = '500';
        } else {
            charCount.style.color = 'var(--text-light)';
            charCount.style.fontWeight = '400';
        }
    }
    
    updateCounter();
    textarea.addEventListener('input', updateCounter);
}

// 4. Form Validation
function initFormValidation() {
    const form = document.getElementById('cabFeedbackForm');
    if (!form) return;
    
    form.addEventListener('submit', function(e) {
        console.log('Form submission started');
        
        let isValid = true;
        const errors = [];
        
        // Department validation
        const department = document.getElementById('department');
        if (!department || !department.value) {
            isValid = false;
            errors.push('Department is required');
            if (department) {
                department.style.borderColor = '#ef4444';
            }
        } else {
            if (department) {
                department.style.borderColor = 'var(--primary)';
            }
        }
        
        // Rating validation
        const rating = document.querySelector('input[name="rating"]:checked');
        if (!rating) {
            isValid = false;
            errors.push('Rating is required');
            const ratingSection = document.querySelector('.rating-section');
            if (ratingSection) {
                ratingSection.style.borderColor = '#ef4444';
                ratingSection.style.background = 'rgba(239, 68, 68, 0.1)';
            }
        } else {
            const ratingSection = document.querySelector('.rating-section');
            if (ratingSection) {
                ratingSection.style.borderColor = 'var(--primary)';
                ratingSection.style.background = 'var(--bg-glass)';
            }
        }
        
        if (!isValid) {
            e.preventDefault();
            console.error('Form validation failed:', errors);
            
            // Show alert
            alert('Please fill in all required fields:\n' + errors.join('\n'));
            
            return false;
        }
        
        // Show loading state
        const submitBtn = form.querySelector('.glass-submit-btn');
        if (submitBtn) {
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';
            submitBtn.disabled = true;
            
            setTimeout(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 10000);
        }
    });
}

// 5. Success Message
function initSuccessMessage() {
    const successMessage = document.getElementById('successMessage');
    if (!successMessage) return;
    
    setTimeout(() => {
        successMessage.style.opacity = '0';
        successMessage.style.transition = 'opacity 0.5s ease';
        setTimeout(() => {
            successMessage.style.display = 'none';
        }, 500);
    }, 5000);
}

// 6. Animations
function initAnimations() {
    // Fade in form
    const form = document.getElementById('cabFeedbackForm');
    if (form) {
        form.style.opacity = '0';
        form.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            form.style.transition = 'all 0.6s ease';
            form.style.opacity = '1';
            form.style.transform = 'translateY(0)';
        }, 300);
    }
    
    // Ripple effect for buttons
    const buttons = document.querySelectorAll('.glass-submit-btn, .glass-action');
    buttons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            const ripple = document.createElement('span');
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;
            
            ripple.style.cssText = `
                position: absolute;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.3);
                transform: scale(0);
                animation: ripple 0.6s linear;
                width: ${size}px;
                height: ${size}px;
                top: ${y}px;
                left: ${x}px;
                pointer-events: none;
            `;
            
            if (getComputedStyle(this).position === 'static') {
                this.style.position = 'relative';
                this.style.overflow = 'hidden';
            }
            
            this.appendChild(ripple);
            
            setTimeout(() => {
                ripple.remove();
            }, 600);
        });
    });
    
    // Add ripple animation
    if (!document.querySelector('#ripple-animation')) {
        const style = document.createElement('style');
        style.id = 'ripple-animation';
        style.textContent = `
            @keyframes ripple {
                to {
                    transform: scale(4);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
    }
}

// 7. Dropdown Enhancement
function initDropdown() {
    const select = document.getElementById('department');
    const arrow = document.querySelector('.select-arrow');
    
    if (!select || !arrow) return;
    
    select.addEventListener('focus', function() {
        this.style.borderColor = 'var(--primary)';
        arrow.style.color = 'var(--primary)';
        arrow.style.transform = 'translateY(-50%) rotate(180deg)';
    });
    
    select.addEventListener('blur', function() {
        this.style.borderColor = 'var(--glass-border)';
        arrow.style.color = 'var(--text-secondary)';
        arrow.style.transform = 'translateY(-50%)';
    });
    
    select.addEventListener('change', function() {
        if (this.value) {
            this.style.borderColor = 'var(--primary)';
        }
    });
    
    arrow.addEventListener('click', function() {
        select.focus();
    });
}

// Initialize when page is fully loaded
window.addEventListener('load', function() {
    console.log('Page fully loaded');
});