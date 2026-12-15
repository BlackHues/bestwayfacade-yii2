// Navbar JavaScript - Active Menu Highlighting, Scroll State & Mobile Drawer

(function() {
    'use strict';

    const menuToggle = document.getElementById('menuToggle');
    const mobileMenu = document.getElementById('mobileMenu');
    const mobileBackdrop = document.getElementById('mobileMenuBackdrop');
    const closeBtn = document.getElementById('closeBtn');
    const mobileMenuLinks = mobileMenu ? mobileMenu.querySelectorAll('a') : [];
    const navbar = document.querySelector('.navbar');
    const navbarLinks = document.querySelectorAll('.navbar-menu a');

    function setActiveMenuItem() {
        const currentUrl = window.location.pathname.replace(/\/$/, '') || '/';

        function markLinks(links) {
            links.forEach(function(link) {
                link.classList.remove('active');
                link.removeAttribute('aria-current');

                try {
                    const linkPath = new URL(link.href).pathname.replace(/\/$/, '') || '/';
                    if (currentUrl === linkPath || (currentUrl !== '/' && linkPath !== '/' && currentUrl.startsWith(linkPath))) {
                        link.classList.add('active');
                        link.setAttribute('aria-current', 'page');
                    }
                } catch (e) {
                    const href = link.getAttribute('href');
                    if (href && (currentUrl === href || (href !== '/' && currentUrl.includes(href)))) {
                        link.classList.add('active');
                        link.setAttribute('aria-current', 'page');
                    }
                }
            });
        }

        markLinks(navbarLinks);
        markLinks(mobileMenuLinks);
    }

    function openMobileMenu() {
        if (!mobileMenu) return;
        mobileMenu.classList.add('active');
        if (mobileBackdrop) mobileBackdrop.classList.add('active');
        if (menuToggle) menuToggle.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeMobileMenu() {
        if (!mobileMenu) return;
        mobileMenu.classList.remove('active');
        if (mobileBackdrop) mobileBackdrop.classList.remove('active');
        if (menuToggle) menuToggle.classList.remove('active');
        document.body.style.overflow = '';
    }

    setActiveMenuItem();

    if (menuToggle) {
        menuToggle.addEventListener('click', function() {
            if (mobileMenu && mobileMenu.classList.contains('active')) {
                closeMobileMenu();
            } else {
                openMobileMenu();
            }
        });
    }

    if (closeBtn) closeBtn.addEventListener('click', closeMobileMenu);
    if (mobileBackdrop) mobileBackdrop.addEventListener('click', closeMobileMenu);
    mobileMenuLinks.forEach(function(link) {
        link.addEventListener('click', closeMobileMenu);
    });

    if (navbar) {
        function updateNavbarOnScroll() {
            if (window.pageYOffset > 30) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        }

        window.addEventListener('scroll', updateNavbarOnScroll, { passive: true });
        updateNavbarOnScroll();
    }

    window.addEventListener('popstate', setActiveMenuItem);
})();
