// Navbar JavaScript - Enhanced with Active Menu Highlighting

(function() {
    'use strict';

    const menuToggle = document.getElementById('menuToggle');
    const mobileMenu = document.getElementById('mobileMenu');
    const closeBtn = document.getElementById('closeBtn');
    const mobileMenuLinks = mobileMenu ? mobileMenu.querySelectorAll('a') : [];
    const navbar = document.querySelector('.navbar');
    const navbarLinks = document.querySelectorAll('.navbar-menu a');

    // Set active menu item based on current URL
    function setActiveMenuItem() {
        const currentPath = window.location.pathname;
        const currentUrl = currentPath.replace(/\/$/, '') || '/';
        
        navbarLinks.forEach(function(link) {
            link.classList.remove('active');
            link.removeAttribute('aria-current');
            
            try {
                const linkUrl = new URL(link.href);
                const linkPath = linkUrl.pathname.replace(/\/$/, '') || '/';
                
                // Check if current URL matches link
                if (currentUrl === linkPath) {
                    link.classList.add('active');
                    link.setAttribute('aria-current', 'page');
                } else if (currentUrl !== '/' && linkPath !== '/' && currentUrl.startsWith(linkPath)) {
                    link.classList.add('active');
                    link.setAttribute('aria-current', 'page');
                }
            } catch(e) {
                // Fallback for relative URLs
                const linkPath = link.getAttribute('href');
                if (linkPath && (currentUrl === linkPath || currentUrl.includes(linkPath))) {
                    link.classList.add('active');
                    link.setAttribute('aria-current', 'page');
                }
            }
        });

        // Also set active for mobile menu
        mobileMenuLinks.forEach(function(link) {
            link.classList.remove('active');
            
            try {
                const linkUrl = new URL(link.href);
                const linkPath = linkUrl.pathname.replace(/\/$/, '') || '/';
                
                if (currentUrl === linkPath) {
                    link.classList.add('active');
                } else if (currentUrl !== '/' && linkPath !== '/' && currentUrl.startsWith(linkPath)) {
                    link.classList.add('active');
                }
            } catch(e) {
                const linkPath = link.getAttribute('href');
                if (linkPath && (currentUrl === linkPath || currentUrl.includes(linkPath))) {
                    link.classList.add('active');
                }
            }
        });
    }

    // Initialize active menu
    setActiveMenuItem();

    // Open mobile menu
    if (menuToggle) {
        menuToggle.addEventListener('click', function() {
            if (mobileMenu) {
                mobileMenu.classList.add('active');
                menuToggle.classList.add('active');
                document.body.style.overflow = 'hidden';
            }
        });
    }

    // Close mobile menu
    if (closeBtn) {
        closeBtn.addEventListener('click', function() {
            if (mobileMenu) {
                mobileMenu.classList.remove('active');
                if (menuToggle) menuToggle.classList.remove('active');
                document.body.style.overflow = '';
            }
        });
    }

    // Close mobile menu when clicking on a link
    mobileMenuLinks.forEach(function(link) {
        link.addEventListener('click', function() {
            if (mobileMenu) {
                mobileMenu.classList.remove('active');
                if (menuToggle) menuToggle.classList.remove('active');
                document.body.style.overflow = '';
            }
        });
    });

    // Close mobile menu when clicking outside
    if (mobileMenu) {
        document.addEventListener('click', function(event) {
            const isClickInsideMenu = mobileMenu.contains(event.target);
            const isClickOnToggle = menuToggle && menuToggle.contains(event.target);
            
            if (!isClickInsideMenu && !isClickOnToggle && mobileMenu.classList.contains('active')) {
                mobileMenu.classList.remove('active');
                if (menuToggle) menuToggle.classList.remove('active');
                document.body.style.overflow = '';
            }
        });
    }

    // Navbar scroll effect
    if (navbar) {
        let lastScroll = 0;
        const isHomepage = navbar.classList.contains('homepage-navbar');
        
        window.addEventListener('scroll', function() {
            const currentScroll = window.pageYOffset;
            
            if (currentScroll > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
            
            // Special logo shrink effect for homepage
            if (isHomepage) {
                const logo = document.getElementById('navbarLogo');
                if (logo) {
                    // Smooth transition based on scroll position
                    const scrollPercent = Math.min(currentScroll / 200, 1); // Shrink over first 200px
                    if (currentScroll > 0) {
                        navbar.classList.add('scrolled');
                    } else {
                        navbar.classList.remove('scrolled');
                    }
                }
            }
            
            lastScroll = currentScroll;
        });
        
        // Set initial state for homepage
        if (isHomepage && window.pageYOffset === 0) {
            navbar.classList.remove('scrolled');
        }
    }

    // Update active menu on navigation
    window.addEventListener('popstate', setActiveMenuItem);

})();
