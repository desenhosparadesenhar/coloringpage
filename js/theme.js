/**
 * ColoringHub Theme JavaScript
 * Handles mobile navigation and interactive elements
 */

(function() {
    'use strict';

    // Wait for DOM to be ready
    document.addEventListener('DOMContentLoaded', function() {
        initMobileNavigation();
        initSearchForm();
        initAccessibility();
        initTouchOptimizations();
    });

    /**
     * Initialize Mobile Navigation
     */
    function initMobileNavigation() {
        const menuToggle = document.querySelector('.menu-toggle');
        const navigation = document.querySelector('.main-navigation');
        const body = document.body;
        
        if (!menuToggle || !navigation) {
            return;
        }

        // Toggle mobile menu
        menuToggle.addEventListener('click', function() {
            const isExpanded = menuToggle.getAttribute('aria-expanded') === 'true';
            
            // Toggle aria-expanded
            menuToggle.setAttribute('aria-expanded', !isExpanded);
            
            // Toggle classes
            menuToggle.classList.toggle('active');
            navigation.classList.toggle('active');
            body.classList.toggle('menu-open');
            
            // Focus management
            if (!isExpanded) {
                // Menu is opening, focus on first menu item
                const firstLink = navigation.querySelector('a');
                if (firstLink) {
                    setTimeout(() => firstLink.focus(), 100);
                }
            }
        });

        // Close menu when clicking menu links
        const menuLinks = navigation.querySelectorAll('a');
        menuLinks.forEach(link => {
            link.addEventListener('click', function() {
                closeMobileMenu();
            });
        });

        // Close menu when clicking outside
        document.addEventListener('click', function(event) {
            if (!navigation.contains(event.target) && !menuToggle.contains(event.target)) {
                closeMobileMenu();
            }
        });

        // Close menu on escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && navigation.classList.contains('active')) {
                closeMobileMenu();
                menuToggle.focus();
            }
        });

        // Handle resize
        let resizeTimer;
        window.addEventListener('resize', function() {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function() {
                if (window.innerWidth >= 768) {
                    closeMobileMenu();
                }
            }, 150);
        });

        function closeMobileMenu() {
            menuToggle.setAttribute('aria-expanded', 'false');
            menuToggle.classList.remove('active');
            navigation.classList.remove('active');
            body.classList.remove('menu-open');
        }
    }

    /**
     * Initialize Search Form
     */
    function initSearchForm() {
        const searchForm = document.querySelector('.search-form');
        if (!searchForm) return;

        const searchInput = searchForm.querySelector('input[type="search"]');
        const searchButton = searchForm.querySelector('button');

        if (searchInput && searchButton) {
            // Enhance search form submission
            searchForm.addEventListener('submit', function(event) {
                const query = searchInput.value.trim();
                if (!query) {
                    event.preventDefault();
                    searchInput.focus();
                }
            });

            // Add loading state to search button
            searchForm.addEventListener('submit', function() {
                searchButton.style.opacity = '0.7';
                searchButton.disabled = true;
            });
        }
    }

    /**
     * Initialize Accessibility Features
     */
    function initAccessibility() {
        // Skip link functionality
        const skipLink = document.querySelector('.skip-link');
        if (skipLink) {
            skipLink.addEventListener('click', function(event) {
                const target = document.querySelector(skipLink.getAttribute('href'));
                if (target) {
                    event.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth' });
                    target.focus();
                }
            });
        }

        // Improve focus visibility for keyboard navigation
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Tab') {
                document.body.classList.add('keyboard-navigation');
            }
        });

        document.addEventListener('mousedown', function() {
            document.body.classList.remove('keyboard-navigation');
        });
    }

    /**
     * Initialize Touch Optimizations
     */
    function initTouchOptimizations() {
        // Add touch classes for better mobile interaction
        const touchElements = document.querySelectorAll('.btn, .card, .tag-badge');
        
        touchElements.forEach(element => {
            element.addEventListener('touchstart', function() {
                this.classList.add('touch-active');
            });
            
            element.addEventListener('touchend', function() {
                setTimeout(() => {
                    this.classList.remove('touch-active');
                }, 150);
            });
            
            element.addEventListener('touchcancel', function() {
                this.classList.remove('touch-active');
            });
        });
    }

    /**
     * Initialize Smooth Scrolling for Anchor Links
     */
    function initSmoothScrolling() {
        const anchorLinks = document.querySelectorAll('a[href^="#"]');
        
        anchorLinks.forEach(link => {
            link.addEventListener('click', function(event) {
                const targetId = this.getAttribute('href');
                const targetElement = document.querySelector(targetId);
                
                if (targetElement) {
                    event.preventDefault();
                    
                    const headerHeight = document.querySelector('.site-header').offsetHeight;
                    const targetPosition = targetElement.offsetTop - headerHeight - 20;
                    
                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                }
            });
        });
    }

    /**
     * Initialize Responsive Images
     */
    function initResponsiveImages() {
        // Lazy loading for images (if needed)
        if ('IntersectionObserver' in window) {
            const images = document.querySelectorAll('img[data-src]');
            
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src;
                        img.classList.remove('lazy');
                        imageObserver.unobserve(img);
                    }
                });
            });
            
            images.forEach(img => imageObserver.observe(img));
        }
    }

    // Initialize additional features
    initSmoothScrolling();
    initResponsiveImages();

})();
