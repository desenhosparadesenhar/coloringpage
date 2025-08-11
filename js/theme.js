/**
 * ColoringHub Theme JavaScript
<<<<<<< HEAD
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

=======
 *
 * @package ColoringHub
 * @version 1.0.0
 */

(function () {
  "use strict";

  // Initialize when DOM is ready
  document.addEventListener("DOMContentLoaded", function () {
    initMobileMenu();
    initSmoothScrolling();
    initSearchEnhancements();
    initAccessibility();
    initImageOptimizations();
    initPerformanceOptimizations();
  });

  /**
   * Enhanced Mobile Menu Toggle with Touch Support
   */
  function initMobileMenu() {
    const menuToggle = document.querySelector(".menu-toggle");
    const navigation = document.querySelector(".main-navigation");
    let isAnimating = false;

    // Debug: Log elements to console
    console.log("Menu Toggle Element:", menuToggle);
    console.log("Navigation Element:", navigation);

    if (menuToggle && navigation) {
      // Enhanced click/touch handler
      menuToggle.addEventListener("click", function (e) {
        e.preventDefault();
        e.stopPropagation();

        if (isAnimating) return;

        const isExpanded = menuToggle.getAttribute("aria-expanded") === "true";
        const newState = !isExpanded;

        toggleMenu(newState);
      });

      // Touch handlers for better mobile experience
      let touchStartY = 0;
      let touchEndY = 0;

      navigation.addEventListener(
        "touchstart",
        function (e) {
          touchStartY = e.changedTouches[0].screenY;
        },
        { passive: true },
      );

      navigation.addEventListener(
        "touchend",
        function (e) {
          touchEndY = e.changedTouches[0].screenY;
          handleSwipeGesture();
        },
        { passive: true },
      );

      function handleSwipeGesture() {
        const swipeThreshold = 50;
        const swipeDistance = touchStartY - touchEndY;

        // Swipe up to close menu
        if (
          swipeDistance > swipeThreshold &&
          navigation.classList.contains("active")
        ) {
          closeMenu();
        }
      }

      // Enhanced outside click detection
      document.addEventListener("click", function (e) {
        if (
          navigation.classList.contains("active") &&
          !menuToggle.contains(e.target) &&
          !navigation.contains(e.target)
        ) {
          closeMenu();
        }
      });

      // Keyboard navigation
      document.addEventListener("keydown", function (e) {
        if (e.key === "Escape" && navigation.classList.contains("active")) {
          closeMenu();
          menuToggle.focus();
        }

        // Tab trapping when menu is open
        if (e.key === "Tab" && navigation.classList.contains("active")) {
          trapTabInMenu(e);
        }
      });

      // Responsive handling
      let resizeTimeout;
      window.addEventListener("resize", function () {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(() => {
          if (window.innerWidth >= 768) {
            closeMenu();
          }
        }, 150);
      });

      // Menu item click handling
      navigation.addEventListener("click", function (e) {
        if (e.target.tagName === "A") {
          // Add slight delay for visual feedback
          setTimeout(() => {
            closeMenu();
          }, 150);
        }
      });

      function toggleMenu(newState) {
        isAnimating = true;

        // Update states with force
        if (newState) {
          navigation.classList.add("active");
          menuToggle.classList.add("active");
          document.body.classList.add("menu-open");
        } else {
          navigation.classList.remove("active");
          menuToggle.classList.remove("active");
          document.body.classList.remove("menu-open");
        }
        menuToggle.setAttribute("aria-expanded", newState);

        // Focus management
        if (newState) {
          const firstLink = navigation.querySelector("a");
          if (firstLink) {
            // Delay focus to allow animation
            setTimeout(() => {
              firstLink.focus();
            }, 300);
          }
        } else {
          menuToggle.focus();
        }

        // Reset animation flag
        setTimeout(() => {
          isAnimating = false;
        }, 400);

        // Announce to screen readers
        announceMenuState(newState);
      }

      function closeMenu() {
        if (navigation.classList.contains("active")) {
          toggleMenu(false);
        }
      }

      function trapTabInMenu(e) {
        const focusableElements = navigation.querySelectorAll(
          'a, button, [tabindex]:not([tabindex="-1"])',
        );
        const firstElement = focusableElements[0];
        const lastElement = focusableElements[focusableElements.length - 1];

        if (e.shiftKey) {
          if (document.activeElement === firstElement) {
            e.preventDefault();
            lastElement.focus();
          }
        } else {
          if (document.activeElement === lastElement) {
            e.preventDefault();
            firstElement.focus();
          }
        }
      }

      function announceMenuState(isOpen) {
        const message = isOpen
          ? "Navigation menu opened"
          : "Navigation menu closed";

        // Create temporary announcement for screen readers
        const announcement = document.createElement("div");
        announcement.setAttribute("aria-live", "polite");
        announcement.setAttribute("aria-atomic", "true");
        announcement.className = "screen-reader-text";
        announcement.textContent = message;
        document.body.appendChild(announcement);

        setTimeout(() => {
          document.body.removeChild(announcement);
        }, 1000);
      }

      // Global access for debugging
      window.ColoringHub = window.ColoringHub || {};
      window.ColoringHub.closeMenu = closeMenu;
    } else {
      console.warn(
        "Mobile menu elements not found. MenuToggle:",
        menuToggle,
        "Navigation:",
        navigation,
      );

      // Try again after a short delay in case elements are loaded dynamically
      setTimeout(() => {
        const delayedMenuToggle = document.querySelector(".menu-toggle");
        const delayedNavigation = document.querySelector(".main-navigation");

        if (delayedMenuToggle && delayedNavigation) {
          console.log("Found elements on retry, reinitializing...");
          initMobileMenu();
        }
      }, 1000);
    }
  }

  /**
   * Smooth Scrolling for Anchor Links
   */
  function initSmoothScrolling() {
    const anchorLinks = document.querySelectorAll('a[href^="#"]');

    anchorLinks.forEach((link) => {
      link.addEventListener("click", function (e) {
        const href = this.getAttribute("href");
        if (href === "#") return;

        const target = document.querySelector(href);
        if (target) {
          e.preventDefault();

          const headerHeight =
            document.querySelector(".site-header")?.offsetHeight || 0;
          const targetPosition =
            target.getBoundingClientRect().top +
            window.pageYOffset -
            headerHeight -
            20;

          window.scrollTo({
            top: targetPosition,
            behavior: "smooth",
          });
        }
      });
    });
  }

  /**
   * Search Form Enhancements
   */
  function initSearchEnhancements() {
    const searchForms = document.querySelectorAll(".search-form");

    searchForms.forEach((form) => {
      const input = form.querySelector('input[type="search"]');

      if (input) {
        // Clear search on escape
        input.addEventListener("keydown", function (e) {
          if (e.key === "Escape") {
            this.value = "";
            this.blur();
          }
        });

        // Auto-focus on search forms when appropriate
        if (
          window.location.pathname.includes("/search/") ||
          window.location.search.includes("s=")
        ) {
          input.focus();
        }

        // Add loading state to search button
        form.addEventListener("submit", function () {
          const button = form.querySelector("button");
          if (button) {
            button.style.opacity = "0.7";
            button.style.pointerEvents = "none";
          }
        });
      }
    });

    // Handle tag badge clicks
    const tagBadges = document.querySelectorAll(".tag-badge");
    tagBadges.forEach((badge) => {
      badge.addEventListener("keydown", function (e) {
        if (e.key === "Enter" || e.key === " ") {
          e.preventDefault();
          this.click();
        }
      });
    });
  }

  /**
   * Accessibility Enhancements
   */
  function initAccessibility() {
    // Skip link functionality
    const skipLink = document.querySelector(".skip-link");
    if (skipLink) {
      skipLink.addEventListener("focus", function () {
        this.classList.add("focused");
      });

      skipLink.addEventListener("blur", function () {
        this.classList.remove("focused");
      });
    }

    // Improve focus visibility for keyboard navigation
    document.addEventListener("keydown", function (e) {
      if (e.key === "Tab") {
        document.body.classList.add("using-keyboard");
      }
    });

    document.addEventListener("mousedown", function () {
      document.body.classList.remove("using-keyboard");
    });

    // Enhanced card interactions
    const cards = document.querySelectorAll(".card");
    cards.forEach((card) => {
      card.addEventListener("keydown", function (e) {
        if (e.key === "Enter" || e.key === " ") {
          const link = this.querySelector("h3 a, .btn");
          if (link) {
            e.preventDefault();
            link.click();
          }
        }
      });
    });
  }

  /**
   * Image Optimizations
   */
  function initImageOptimizations() {
    // Lazy loading fallback for older browsers
    if (!("loading" in HTMLImageElement.prototype)) {
      const lazyImages = document.querySelectorAll('img[loading="lazy"]');

      if ("IntersectionObserver" in window) {
        const imageObserver = new IntersectionObserver(
          (entries, observer) => {
            entries.forEach((entry) => {
              if (entry.isIntersecting) {
                const img = entry.target;
                if (img.dataset.src) {
                  img.src = img.dataset.src;
                  img.removeAttribute("data-src");
                }
                img.classList.add("loaded");
                observer.unobserve(img);
              }
            });
          },
          {
            rootMargin: "50px 0px",
          },
        );

        lazyImages.forEach((img) => imageObserver.observe(img));
      } else {
        // Fallback for very old browsers
        lazyImages.forEach((img) => {
          if (img.dataset.src) {
            img.src = img.dataset.src;
            img.removeAttribute("data-src");
          }
          img.classList.add("loaded");
        });
      }
    }

    // Add loading animations to images
    const images = document.querySelectorAll("img");
    images.forEach((img) => {
      if (!img.complete) {
        img.style.opacity = "0";
        img.style.transition = "opacity 0.3s ease";

        img.addEventListener("load", function () {
          this.style.opacity = "1";
        });
      }
    });
  }

  /**
   * Mobile-First Performance Optimizations
   */
  function initPerformanceOptimizations() {
    // Throttle scroll events with better mobile performance
    let ticking = false;
    let lastScrollY = 0;

    function updateOnScroll() {
      const currentScrollY = window.pageYOffset;

      // Mobile-specific scroll optimizations
      if (window.innerWidth < 768) {
        // Hide/show header on scroll for mobile
        const header = document.querySelector(".site-header");
        if (header) {
          if (currentScrollY > lastScrollY && currentScrollY > 100) {
            header.style.transform = "translateY(-100%)";
          } else {
            header.style.transform = "translateY(0)";
          }
        }
      }

      lastScrollY = currentScrollY;
      ticking = false;
    }

    // Use passive listeners for better performance
    window.addEventListener(
      "scroll",
      function () {
        if (!ticking) {
          requestAnimationFrame(updateOnScroll);
          ticking = true;
        }
      },
      { passive: true },
    );

    // Intelligent preloading based on device capabilities
    const connectionType = navigator.connection?.effectiveType;
    const isSlowConnection =
      connectionType === "slow-2g" || connectionType === "2g";

    if (!isSlowConnection) {
      preloadImportantResources();
    }

    // Touch event optimizations
    initTouchOptimizations();

    // Mobile-specific optimizations
    if (window.innerWidth < 768) {
      initMobileSpecificOptimizations();
    }
  }

  function preloadImportantResources() {
    const importantLinks = document.querySelectorAll(
      'a[href^="/"], a[href^="' + window.location.origin + '"]',
    );

    if ("IntersectionObserver" in window) {
      const linkObserver = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              const link = entry.target;
              const href = link.href;

              // Create prefetch link
              if (href && !document.querySelector(`link[href="${href}"]`)) {
                const prefetchLink = document.createElement("link");
                prefetchLink.rel = "prefetch";
                prefetchLink.href = href;
                document.head.appendChild(prefetchLink);
              }

              linkObserver.unobserve(link);
            }
          });
        },
        {
          rootMargin: "200px",
        },
      );

      importantLinks.forEach((link) => {
        if (link.hostname === window.location.hostname) {
          linkObserver.observe(link);
        }
      });
    }
  }

  function initTouchOptimizations() {
    // Add touch-friendly hover states
    const interactiveElements = document.querySelectorAll(
      ".btn, .card, .tag-badge",
    );

    interactiveElements.forEach((element) => {
      element.addEventListener(
        "touchstart",
        function () {
          this.classList.add("touch-active");
        },
        { passive: true },
      );

      element.addEventListener(
        "touchend",
        function () {
          setTimeout(() => {
            this.classList.remove("touch-active");
          }, 150);
        },
        { passive: true },
      );
    });

    // Prevent 300ms click delay on mobile
    if ("ontouchstart" in window) {
      document.addEventListener("touchstart", function () {}, {
        passive: true,
      });
    }
  }

  function initMobileSpecificOptimizations() {
    // Mobile viewport height adjustment
    const updateViewportHeight = () => {
      const vh = window.innerHeight * 0.01;
      document.documentElement.style.setProperty("--vh", `${vh}px`);
    };

    updateViewportHeight();
    window.addEventListener("resize", updateViewportHeight, { passive: true });
    window.addEventListener("orientationchange", updateViewportHeight, {
      passive: true,
    });

    // Reduce animations on low-end devices
    if (navigator.hardwareConcurrency && navigator.hardwareConcurrency < 4) {
      document.documentElement.classList.add("reduce-motion");
    }

    // Memory management for mobile
    let idleTimer;
    const cleanupOnIdle = () => {
      // Clean up unused elements after 30 seconds of inactivity
      clearTimeout(idleTimer);
      idleTimer = setTimeout(() => {
        // Remove unnecessary DOM elements
        const unnecessaryElements = document.querySelectorAll("[data-cleanup]");
        unnecessaryElements.forEach((el) => el.remove());
      }, 30000);
    };

    document.addEventListener("touchstart", cleanupOnIdle, { passive: true });
    document.addEventListener("scroll", cleanupOnIdle, { passive: true });
  }

  /**
   * Card hover effects
   */
  function initCardEffects() {
    const cards = document.querySelectorAll(".card");

    cards.forEach((card) => {
      card.addEventListener("mouseenter", function () {
        this.style.transform = "translateY(-4px)";
      });

      card.addEventListener("mouseleave", function () {
        this.style.transform = "translateY(0)";
      });
    });
  }

  /**
   * Form enhancements
   */
  function initFormEnhancements() {
    const forms = document.querySelectorAll("form");

    forms.forEach((form) => {
      form.addEventListener("submit", function (e) {
        const requiredFields = form.querySelectorAll("[required]");
        let hasErrors = false;

        requiredFields.forEach((field) => {
          if (!field.value.trim()) {
            hasErrors = true;
            field.classList.add("error");
            field.setAttribute("aria-invalid", "true");
          } else {
            field.classList.remove("error");
            field.setAttribute("aria-invalid", "false");
          }
        });

        if (hasErrors) {
          e.preventDefault();

          // Focus first error field
          const firstError = form.querySelector(".error");
          if (firstError) {
            firstError.focus();
          }
        }
      });
    });
  }

  /**
   * Back to top functionality
   */
  function initBackToTop() {
    // Create back to top button
    const backToTop = document.createElement("button");
    backToTop.innerHTML = "↑";
    backToTop.setAttribute("aria-label", "Back to top");
    backToTop.classList.add("back-to-top");
    backToTop.style.cssText = `
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            width: 3rem;
            height: 3rem;
            border-radius: 50%;
            background: linear-gradient(135deg, #8b5cf6, #ec4899);
            color: white;
            border: none;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 1000;
            font-size: 1.25rem;
            font-weight: bold;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        `;

    document.body.appendChild(backToTop);

    // Show/hide based on scroll position
    window.addEventListener("scroll", function () {
      if (window.pageYOffset > 300) {
        backToTop.style.opacity = "1";
        backToTop.style.visibility = "visible";
      } else {
        backToTop.style.opacity = "0";
        backToTop.style.visibility = "hidden";
      }
    });

    // Scroll to top on click
    backToTop.addEventListener("click", function () {
      window.scrollTo({
        top: 0,
        behavior: "smooth",
      });
    });
  }

  // Initialize additional features
  initCardEffects();
  initFormEnhancements();
  initBackToTop();

  // Backup mobile menu handler in case WordPress isn't fully loaded
  initBackupMobileMenu();

  // Simple fallback for mobile menu
  initSimpleMobileMenu();

  // Global utility functions
  window.ColoringHub = {
    closeMenu: function () {
      const navigation = document.querySelector(".main-navigation");
      const menuToggle = document.querySelector(".menu-toggle");

      if (navigation && menuToggle) {
        navigation.classList.remove("active");
        menuToggle.classList.remove("active");
        menuToggle.setAttribute("aria-expanded", "false");
        document.body.classList.remove("menu-open");
      }
    },

    scrollToElement: function (selector) {
      const element = document.querySelector(selector);
      if (element) {
        const headerHeight =
          document.querySelector(".site-header")?.offsetHeight || 0;
        const targetPosition =
          element.getBoundingClientRect().top +
          window.pageYOffset -
          headerHeight -
          20;

        window.scrollTo({
          top: targetPosition,
          behavior: "smooth",
        });
      }
    },
  };

  /**
   * ColoringHub specific functions for download tracking and page functionality
   */

  // Increment download count for coloring pages
  window.coloringHubIncrementDownload = function (postId) {
    if (!postId || typeof coloringhub_ajax === "undefined") return;

    const formData = new FormData();
    formData.append("action", "increment_download_count");
    formData.append("post_id", postId);
    formData.append("nonce", coloringhub_ajax.nonce);

    fetch(coloringhub_ajax.ajax_url, {
      method: "POST",
      body: formData,
    })
      .then((response) => response.json())
      .then((data) => {
        if (data.success) {
          // Update download count displays on the page
          const countElements = document.querySelectorAll(
            `[data-download-count="${postId}"]`,
          );
          countElements.forEach((element) => {
            element.textContent = data.data.formatted_count;
          });
        }
      })
      .catch((error) => {
        console.error("Error tracking download:", error);
      });
  };

  // Track page views for analytics
  window.coloringHubTrackPageView = function (postId) {
    if (!postId || typeof coloringhub_ajax === "undefined") return;

    const formData = new FormData();
    formData.append("action", "track_page_view");
    formData.append("post_id", postId);
    formData.append("nonce", coloringhub_ajax.nonce);

    fetch(coloringhub_ajax.ajax_url, {
      method: "POST",
      body: formData,
    }).catch((error) => {
      console.error("Error tracking page view:", error);
    });
  };

  // Initialize favorites functionality
  function initializeFavorites() {
    const favoriteButtons = document.querySelectorAll(".btn-favorite");

    favoriteButtons.forEach((button) => {
      button.addEventListener("click", function (e) {
        e.preventDefault();
        e.stopPropagation();

        this.classList.toggle("favorited");

        // Save to localStorage
        const postId = this.dataset.postId;
        const favorites = JSON.parse(
          localStorage.getItem("coloringhub_favorites") || "[]",
        );

        if (this.classList.contains("favorited")) {
          if (!favorites.includes(postId)) {
            favorites.push(postId);
          }
        } else {
          const index = favorites.indexOf(postId);
          if (index > -1) {
            favorites.splice(index, 1);
          }
        }

        localStorage.setItem(
          "coloringhub_favorites",
          JSON.stringify(favorites),
        );
      });
    });

    // Load existing favorites
    const favorites = JSON.parse(
      localStorage.getItem("coloringhub_favorites") || "[]",
    );
    favorites.forEach((postId) => {
      const button = document.querySelector(`[data-post-id="${postId}"]`);
      if (button) {
        button.classList.add("favorited");
      }
    });
  }

  // Enhanced search functionality
  function enhancedSearch() {
    const searchForms = document.querySelectorAll('form[role="search"]');

    searchForms.forEach((form) => {
      const input = form.querySelector('input[type="search"]');

      if (input) {
        // Add search history
        input.addEventListener("focus", function () {
          // Future: Show search history dropdown
        });

        // Enhanced search submission
        form.addEventListener("submit", function (e) {
          const searchTerm = input.value.trim();
          if (searchTerm) {
            // Save to search history
            const searchHistory = JSON.parse(
              localStorage.getItem("coloringhub_search_history") || "[]",
            );
            if (!searchHistory.includes(searchTerm)) {
              searchHistory.unshift(searchTerm);
              // Keep only last 10 searches
              searchHistory.splice(10);
              localStorage.setItem(
                "coloringhub_search_history",
                JSON.stringify(searchHistory),
              );
            }
          }
        });
      }
    });
  }

  // Initialize coloring page specific features
  document.addEventListener("DOMContentLoaded", function () {
    initializeFavorites();
    enhancedSearch();

    // Track page view for single coloring pages
    if (document.body.classList.contains("single-coloring_page")) {
      const postId = document.querySelector("[data-post-id]")?.dataset.postId;
      if (postId) {
        setTimeout(() => {
          coloringHubTrackPageView(postId);
        }, 2000); // Track after 2 seconds to ensure genuine views
      }
    }
  });

  /**
   * Enhanced Mobile Menu Handler
   * This provides a comprehensive mobile menu system
   */
  function initBackupMobileMenu() {
    // Enhanced click listener for hamburger menu button
    document.addEventListener("click", function (e) {
      const menuToggle = e.target.closest(".menu-toggle");

      if (menuToggle) {
        e.preventDefault();
        e.stopPropagation();

        const navigation =
          document.querySelector(".main-navigation") ||
          document.querySelector("#site-navigation");

        if (navigation) {
          const isActive = navigation.classList.contains("active");
          const newState = !isActive;

          // Toggle menu state with force
          if (newState) {
            navigation.classList.add("active");
            menuToggle.classList.add("active");
            document.body.classList.add("menu-open");
          } else {
            navigation.classList.remove("active");
            menuToggle.classList.remove("active");
            document.body.classList.remove("menu-open");
          }

          menuToggle.setAttribute("aria-expanded", newState);

          console.log("Mobile menu toggled:", newState ? "opened" : "closed");
        } else {
          console.error("Navigation element not found!");
        }
      }
    });

    // Enhanced mobile menu item click handler
    document.addEventListener("click", function (e) {
      if (e.target.matches(".main-navigation a")) {
        // Close mobile menu when a link is clicked
        setTimeout(() => {
          const navigation = document.querySelector(".main-navigation");
          const menuToggle = document.querySelector(".menu-toggle");

          if (navigation && navigation.classList.contains("active")) {
            navigation.classList.remove("active");
            if (menuToggle) {
              menuToggle.classList.remove("active");
              menuToggle.setAttribute("aria-expanded", "false");
            }
            document.body.classList.remove("menu-open");
          }
        }, 150);
      }
    });

    // Close menu when clicking outside
    document.addEventListener("click", function (e) {
      const navigation = document.querySelector(".main-navigation.active");
      const menuToggle = document.querySelector(".menu-toggle");

      if (
        navigation &&
        !navigation.contains(e.target) &&
        !e.target.closest(".menu-toggle")
      ) {
        navigation.classList.remove("active");
        if (menuToggle) {
          menuToggle.classList.remove("active");
          menuToggle.setAttribute("aria-expanded", "false");
        }
        document.body.classList.remove("menu-open");
      }
    });

    // Close menu on escape key
    document.addEventListener("keydown", function (e) {
      if (e.key === "Escape") {
        const navigation = document.querySelector(".main-navigation.active");
        const menuToggle = document.querySelector(".menu-toggle");

        if (navigation) {
          navigation.classList.remove("active");
          if (menuToggle) {
            menuToggle.classList.remove("active");
            menuToggle.setAttribute("aria-expanded", "false");
            menuToggle.focus();
          }
          document.body.classList.remove("menu-open");
        }
      }
    });
  }

  /**
   * Simple Mobile Menu Handler - Fallback
   */
  function initSimpleMobileMenu() {
    // Simple event delegation for mobile menu toggle
    document.body.addEventListener("click", function (e) {
      if (
        e.target.matches(".menu-toggle") ||
        e.target.closest(".menu-toggle")
      ) {
        e.preventDefault();

        const nav = document.querySelector(".main-navigation");
        const toggle = document.querySelector(".menu-toggle");

        if (nav && toggle) {
          const isOpen = nav.classList.contains("active");

          if (isOpen) {
            // Close menu
            nav.classList.remove("active");
            toggle.classList.remove("active");
            document.body.classList.remove("menu-open");
            toggle.setAttribute("aria-expanded", "false");
          } else {
            // Open menu
            nav.classList.add("active");
            toggle.classList.add("active");
            document.body.classList.add("menu-open");
            toggle.setAttribute("aria-expanded", "true");
          }
        }
      }
    });
  }
>>>>>>> e5e28ad976096815fdf3b78c2603136e1c5fa4ae
})();
