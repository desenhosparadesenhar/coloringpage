/**
 * ColoringHub Theme JavaScript
 * 
 * @package ColoringHub
 * @version 1.0.0
 */

(function() {
    'use strict';

    // Initialize when DOM is loaded
    document.addEventListener('DOMContentLoaded', function() {
        initMobileMenu();
        initDownloadTracking();
        initFavorites();
        initSmoothScroll();
    });

    /**
     * Mobile Menu Functionality
     */
    function initMobileMenu() {
        const mobileToggle = document.querySelector('.mobile-menu-toggle');
        const mobileMenu = document.querySelector('.mobile-menu');
        
        if (mobileToggle && mobileMenu) {
            mobileToggle.addEventListener('click', function() {
                mobileMenu.classList.toggle('active');
                mobileToggle.classList.toggle('active');
                document.body.classList.toggle('mobile-menu-open');
            });

            // Close mobile menu when clicking outside
            document.addEventListener('click', function(e) {
                if (!mobileToggle.contains(e.target) && !mobileMenu.contains(e.target)) {
                    mobileMenu.classList.remove('active');
                    mobileToggle.classList.remove('active');
                    document.body.classList.remove('mobile-menu-open');
                }
            });
        }
    }

    /**
     * Download Tracking
     */
    function initDownloadTracking() {
        const downloadButtons = document.querySelectorAll('.download-pdf, .download-btn');
        
        downloadButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                const postId = this.getAttribute('data-post-id') || getPostIdFromUrl();
                if (postId) {
                    trackDownload(postId);
                }
            });
        });
    }

    function trackDownload(postId) {
        if (typeof coloringHubAjax === 'undefined') {
            return;
        }
        
        fetch(coloringHubAjax.ajaxurl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams({
                action: 'increment_download_count',
                post_id: postId,
                nonce: coloringHubAjax.nonce
            })
        }).then(response => response.json())
          .then(data => {
              if (data.success) {
                  // Update download count on page if element exists
                  const countElement = document.querySelector('.download-count span');
                  if (countElement && data.data.new_count) {
                      countElement.textContent = formatNumber(data.data.new_count);
                  }
              }
          })
          .catch(error => console.log('Download tracking error:', error));
    }

    function getPostIdFromUrl() {
        const bodyClass = document.body.className;
        const match = bodyClass.match(/postid-(\d+)/);
        return match ? match[1] : null;
    }

    /**
     * Favorites Functionality
     */
    function initFavorites() {
        const favoriteButtons = document.querySelectorAll('.btn-favorite');
        
        favoriteButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const postId = this.getAttribute('data-post-id') || getPostIdFromUrl();
                if (postId) {
                    toggleFavorite(postId, this);
                }
            });
        });
    }

    function toggleFavorite(postId, button) {
        const favorites = getFavorites();
        const isFavorited = favorites.includes(postId);
        
        if (isFavorited) {
            removeFavorite(postId);
            button.classList.remove('favorited');
        } else {
            addFavorite(postId);
            button.classList.add('favorited');
        }
        
        // Add visual feedback
        button.style.transform = 'scale(1.2)';
        setTimeout(() => {
            button.style.transform = '';
        }, 200);
    }

    function getFavorites() {
        const favorites = localStorage.getItem('coloringhub_favorites');
        return favorites ? JSON.parse(favorites) : [];
    }

    function addFavorite(postId) {
        const favorites = getFavorites();
        if (!favorites.includes(postId)) {
            favorites.push(postId);
            localStorage.setItem('coloringhub_favorites', JSON.stringify(favorites));
        }
    }

    function removeFavorite(postId) {
        const favorites = getFavorites();
        const index = favorites.indexOf(postId);
        if (index > -1) {
            favorites.splice(index, 1);
            localStorage.setItem('coloringhub_favorites', JSON.stringify(favorites));
        }
    }

    /**
     * Smooth Scrolling for Anchor Links
     */
    function initSmoothScroll() {
        const anchorLinks = document.querySelectorAll('a[href^="#"]');
        
        anchorLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                if (href === '#') return;
                
                const target = document.querySelector(href);
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    }

    /**
     * Utility Functions
     */
    function formatNumber(num) {
        if (num >= 1000000) {
            return (num / 1000000).toFixed(1) + 'M';
        } else if (num >= 1000) {
            return (num / 1000).toFixed(1) + 'K';
        }
        return num.toString();
    }

    /**
     * Global Functions
     */
    window.coloringHubIncrementDownload = function(postId) {
        trackDownload(postId);
    };

    window.coloringHubToggleFavorite = function(postId) {
        const button = document.querySelector(`.btn-favorite[data-post-id="${postId}"]`) ||
                      document.querySelector('.btn-favorite');
        if (button) {
            toggleFavorite(postId, button);
        }
    };

})();

/**
 * Initialize favorites on page load
 */
document.addEventListener('DOMContentLoaded', function() {
    const favorites = JSON.parse(localStorage.getItem('coloringhub_favorites') || '[]');
    const currentPostId = document.body.className.match(/postid-(\d+)/);
    
    if (currentPostId && favorites.includes(currentPostId[1])) {
        const favoriteButtons = document.querySelectorAll('.btn-favorite');
        favoriteButtons.forEach(button => button.classList.add('favorited'));
    }
});
