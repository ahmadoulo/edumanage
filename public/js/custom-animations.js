/**
 * Custom animations and interactions for the SMS School application
 */

document.addEventListener('DOMContentLoaded', function() {
    // Add entrance animations to cards
    animateCards();
    
    // Add hover effects to buttons
    enhanceButtons();
    
    // Add smooth scrolling
    enableSmoothScroll();
    
    // Add ripple effect to buttons
    addRippleEffect();
});

/**
 * Animate cards with staggered entrance
 */
function animateCards() {
    const cards = document.querySelectorAll('.card, .bg-white.rounded-lg, .bg-white.shadow-md');
    
    if (cards.length === 0) return;
    
    cards.forEach((card, index) => {
        // Add animation classes if not already present
        if (!card.classList.contains('animate-fade-in') && !card.classList.contains('animate-slide-in')) {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            
            // Stagger the animations
            setTimeout(() => {
                card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, 100 * index);
        }
        
        // Add hover effect if not already present
        if (!card.classList.contains('shadow-hover')) {
            card.classList.add('shadow-hover');
        }
    });
}

/**
 * Enhance buttons with hover and active states
 */
function enhanceButtons() {
    const buttons = document.querySelectorAll('button, .btn, a[href].bg-blue-600, a[href].bg-red-600, a[href].bg-green-600, a[href].bg-purple-600, a[href].bg-yellow-600, a[href].bg-indigo-600');
    
    buttons.forEach(button => {
        // Skip if already enhanced
        if (button.classList.contains('enhanced')) return;
        
        // Add transition class if not present
        if (!button.classList.contains('transition')) {
            button.classList.add('transition-all', 'duration-300');
        }
        
        // Add hover effect
        button.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
            
            // Get current box-shadow and enhance it
            const currentShadow = window.getComputedStyle(this).boxShadow;
            if (currentShadow && currentShadow !== 'none') {
                this.style.boxShadow = currentShadow.replace(/rgba\(0, 0, 0, (0\.\d+)\)/, (match, opacity) => {
                    return `rgba(0, 0, 0, ${Math.min(parseFloat(opacity) + 0.1, 0.3)})`;
                });
            } else {
                this.style.boxShadow = '0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06)';
            }
        });
        
        button.addEventListener('mouseleave', function() {
            this.style.transform = '';
            this.style.boxShadow = '';
        });
        
        // Add active effect
        button.addEventListener('mousedown', function() {
            this.style.transform = 'translateY(0)';
        });
        
        button.addEventListener('mouseup', function() {
            this.style.transform = 'translateY(-2px)';
        });
        
        // Mark as enhanced
        button.classList.add('enhanced');
    });
}

/**
 * Enable smooth scrolling for anchor links
 */
function enableSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const targetId = this.getAttribute('href');
            
            if (targetId === '#') return;
            
            const targetElement = document.querySelector(targetId);
            
            if (targetElement) {
                e.preventDefault();
                
                window.scrollTo({
                    top: targetElement.offsetTop - 100, // Offset for fixed header
                    behavior: 'smooth'
                });
            }
        });
    });
}

/**
 * Add ripple effect to buttons
 */
function addRippleEffect() {
    const buttons = document.querySelectorAll('button, .btn, a[href].bg-blue-600, a[href].bg-red-600, a[href].bg-green-600, a[href].bg-purple-600, a[href].bg-yellow-600, a[href].bg-indigo-600');
    
    buttons.forEach(button => {
        // Skip if already has ripple
        if (button.classList.contains('has-ripple')) return;
        
        button.classList.add('relative', 'overflow-hidden', 'has-ripple');
        
        button.addEventListener('click', function(e) {
            const rect = button.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            const ripple = document.createElement('span');
            ripple.classList.add('ripple');
            ripple.style.position = 'absolute';
            ripple.style.width = '0';
            ripple.style.height = '0';
            ripple.style.borderRadius = '50%';
            ripple.style.transform = 'translate(-50%, -50%)';
            ripple.style.backgroundColor = 'rgba(255, 255, 255, 0.3)';
            ripple.style.left = `${x}px`;
            ripple.style.top = `${y}px`;
            
            button.appendChild(ripple);
            
            // Animate the ripple
            ripple.animate(
                [
                    { width: '0', height: '0', opacity: 0.5 },
                    { width: '500px', height: '500px', opacity: 0 }
                ],
                {
                    duration: 600,
                    easing: 'ease-out'
                }
            );
            
            // Remove the ripple element after animation
            setTimeout(() => {
                ripple.remove();
            }, 600);
        });
    });
}
