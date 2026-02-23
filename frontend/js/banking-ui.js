// Banking System - Enhanced UI/UX Features
class BankingUI {
    constructor() {
        this.init();
    }

    init() {
        this.setupAnimations();
        this.setupInteractiveElements();
        this.setupBankingFeatures();
        this.loadBankingImages();
    }

    // Setup CSS animations and transitions
    setupAnimations() {
        // Add animated classes to elements on page load
        setTimeout(() => {
            this.animatePageElements();
        }, 100);

        // Add scroll animations
        window.addEventListener('scroll', this.handleScrollAnimations.bind(this));
    }

    animatePageElements() {
        const elements = document.querySelectorAll('.card, .stat-card, .transaction-item, .btn');
        elements.forEach((element, index) => {
            setTimeout(() => {
                element.classList.add('animated', 'fadeInUp');
            }, index * 100);
        });
    }

    handleScrollAnimations() {
        const elements = document.querySelectorAll('.card, .stat-card, .transaction-item');
        elements.forEach(element => {
            const rect = element.getBoundingClientRect();
            const isVisible = rect.top < window.innerHeight && rect.bottom >= 0;
            
            if (isVisible && !element.classList.contains('animated')) {
                element.classList.add('animated', 'fadeInUp');
            }
        });
    }

    // Setup interactive banking elements
    setupInteractiveElements() {
        // Add ripple effect to buttons
        document.addEventListener('click', this.addRippleEffect.bind(this));

        // Add hover effects to banking cards
        document.addEventListener('mouseenter', (e) => {
            if (e.target.closest('.card, .stat-card, .transaction-item')) {
                const element = e.target.closest('.card, .stat-card, .transaction-item');
                element.style.transform = 'translateY(-5px)';
            }
        });

        document.addEventListener('mouseleave', (e) => {
            if (e.target.closest('.card, .stat-card, .transaction-item')) {
                const element = e.target.closest('.card, .stat-card, .transaction-item');
                element.style.transform = 'translateY(0)';
            }
        });
    }

    addRippleEffect(e) {
        const button = e.target.closest('.btn');
        if (!button) return;

        const ripple = document.createElement('span');
        ripple.classList.add('ripple');
        
        const rect = button.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const x = e.clientX - rect.left - size / 2;
        const y = e.clientY - rect.top - size / 2;
        
        ripple.style.width = ripple.style.height = size + 'px';
        ripple.style.left = x + 'px';
        ripple.style.top = y + 'px';
        
        button.appendChild(ripple);
        
        setTimeout(() => {
            ripple.remove();
        }, 600);
    }

    // Setup banking-specific features
    setupBankingFeatures() {
        this.setupBalanceAnimation();
        this.setupTransactionUpdates();
        this.setupSecurityFeatures();
    }

    setupBalanceAnimation() {
        // Animate balance displays
        const balanceElements = document.querySelectorAll('.balance-amount, .stat-value');
        balanceElements.forEach(element => {
            this.animateBalance(element);
        });
    }

    animateBalance(element) {
        const finalValue = element.textContent;
        const cleanValue = finalValue.replace(/[^\d.-]/g, '');
        const numValue = parseFloat(cleanValue);
        
        if (isNaN(numValue)) return;
        
        let current = 0;
        const increment = numValue / 50;
        const duration = 1000;
        const stepTime = duration / 50;
        
        const timer = setInterval(() => {
            current += increment;
            if (current >= numValue) {
                current = numValue;
                clearInterval(timer);
            }
            element.textContent = finalValue.replace(cleanValue, current.toFixed(2));
        }, stepTime);
    }

    setupTransactionUpdates() {
        // Simulate real-time transaction updates
        setInterval(() => {
            this.simulateTransactionUpdate();
        }, 10000);
    }

    simulateTransactionUpdate() {
        // Add subtle animation to transaction list
        const transactionItems = document.querySelectorAll('.transaction-item');
        if (transactionItems.length > 0) {
            const randomItem = transactionItems[Math.floor(Math.random() * transactionItems.length)];
            randomItem.style.animation = 'pulse 0.5s ease-in-out';
            setTimeout(() => {
                randomItem.style.animation = '';
            }, 500);
        }
    }

    setupSecurityFeatures() {
        // Add security-related animations
        this.setupSessionTimeoutWarning();
        this.setupSecureConnectionIndicator();
    }

    setupSessionTimeoutWarning() {
        // Simulate session timeout warning
        setTimeout(() => {
            if (Math.random() > 0.7) { // 30% chance of showing warning
                showToast('Session will expire soon. Activity detected.', 'info', 3000);
            }
        }, 300000); // 5 minutes
    }

    setupSecureConnectionIndicator() {
        // Add secure connection animation
        const secureIndicators = document.querySelectorAll('.secure-connection, .ssl-indicator');
        secureIndicators.forEach(indicator => {
            indicator.classList.add('pulse');
        });
    }

    // Load and display banking images
    loadBankingImages() {
        this.preloadImages();
        this.setupImageAnimations();
    }

    preloadImages() {
        // Preload important banking images
        const bankingImages = [
            'img/logo.png',
            'img/banking-bg.jpg',
            'img/secure-icon.svg',
            'img/transaction-icon.png'
        ];

        bankingImages.forEach(src => {
            const img = new Image();
            img.src = src;
        });
    }

    setupImageAnimations() {
        // Add floating animation to banking logos and icons
        const bankingIcons = document.querySelectorAll('.banking-icon, .financial-icon, .service-icon');
        bankingIcons.forEach((icon, index) => {
            icon.classList.add('floating');
            icon.style.animationDelay = `${index * 0.5}s`;
        });
    }

    // Enhanced navigation features
    setupEnhancedNavigation() {
        // Add smooth scrolling to anchor links
        document.addEventListener('click', (e) => {
            const link = e.target.closest('a[href^="#"]');
            if (link) {
                e.preventDefault();
                const targetId = link.getAttribute('href');
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    targetElement.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    }

    // Banking dashboard animations
    animateDashboard() {
        const dashboardElements = document.querySelectorAll('.dashboard-grid > div');
        dashboardElements.forEach((element, index) => {
            setTimeout(() => {
                element.style.opacity = '0';
                element.style.transform = 'translateY(20px)';
                element.style.transition = 'all 0.5s ease';
                
                setTimeout(() => {
                    element.style.opacity = '1';
                    element.style.transform = 'translateY(0)';
                }, 50);
            }, index * 100);
        });
    }

    // Update UI based on user activity
    updateUserActivity() {
        // Add active state indicators
        const navLinks = document.querySelectorAll('.nav-link');
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                navLinks.forEach(l => l.classList.remove('active'));
                link.classList.add('active');
            });
        });
    }

    // Setup form enhancements
    setupFormEnhancements() {
        // Add floating labels to forms
        const inputs = document.querySelectorAll('input, textarea, select');
        inputs.forEach(input => {
            input.addEventListener('focus', this.handleInputFocus);
            input.addEventListener('blur', this.handleInputBlur);
        });
    }

    handleInputFocus(e) {
        const parent = e.target.parentElement;
        const label = parent.querySelector('label');
        if (label) {
            label.style.transform = 'translateY(-20px)';
            label.style.fontSize = '0.8rem';
        }
    }

    handleInputBlur(e) {
        if (!e.target.value) {
            const parent = e.target.parentElement;
            const label = parent.querySelector('label');
            if (label) {
                label.style.transform = 'translateY(0)';
                label.style.fontSize = '1rem';
            }
        }
    }
}

// Initialize banking UI when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    const bankingUI = new BankingUI();
    
    // Expose to global scope for other scripts
    window.BankingUI = bankingUI;
});

// Banking-specific utility functions
class BankingUtils {
    // Format currency with animations
    static formatCurrencyAnimated(amount, currency = 'NGN', element) {
        const formatter = new Intl.NumberFormat('en-US', {
            style: 'currency',
            currency: currency,
            minimumFractionDigits: 2
        });
        
        const finalValue = formatter.format(amount);
        
        if (element) {
            // Animate the currency change
            element.style.opacity = '0.7';
            element.textContent = finalValue;
            
            setTimeout(() => {
                element.style.opacity = '1';
                element.style.transition = 'opacity 0.3s ease';
            }, 100);
        }
        
        return finalValue;
    }

    // Validate banking-specific inputs
    static validateAccountNumber(accountNumber) {
        // Nigerian account numbers are typically 10 digits
        const regex = /^\d{10}$/;
        return regex.test(accountNumber.toString());
    }

    static validateBVN(bvn) {
        // BVN is 11 digits
        const regex = /^\d{11}$/;
        return regex.test(bvn.toString());
    }

    static validatePhone(phone) {
        // Nigerian phone number format
        const regex = /^(\+234|0)[789]\d{9}$/;
        return regex.test(phone.toString());
    }

    // Generate banking-specific random data
    static generateAccountNumber() {
        return Math.floor(1000000000 + Math.random() * 9000000000).toString();
    }

    static generateReferenceNumber() {
        return 'REF' + Date.now().toString().slice(-8) + Math.floor(Math.random() * 1000);
    }
}

// Export for use in other modules
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { BankingUI, BankingUtils };
}