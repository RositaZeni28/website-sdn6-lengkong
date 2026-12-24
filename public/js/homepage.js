/**
 * SD Negeri 6 Lengkong — Homepage JavaScript
 * Menyediakan: navbar scroll effect, mobile menu toggle, AOS-like animations
 */

document.addEventListener('DOMContentLoaded', function () {

    // ============================================================
    // 1. NAVBAR — Scroll Effect
    // ============================================================
    const navbar = document.getElementById('main-navbar');

    function handleNavbarScroll() {
        if (window.scrollY > 60) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    }

    window.addEventListener('scroll', handleNavbarScroll, { passive: true });
    handleNavbarScroll(); // run on load

    // ============================================================
    // 2. MOBILE MENU — Toggle
    // ============================================================
    const toggleBtn   = document.getElementById('navbar-toggle');
    const menu        = document.getElementById('navbar-menu');
    const overlay     = document.getElementById('mobile-overlay');

    function openMenu() {
        menu.classList.add('open');
        overlay.classList.add('active');
        toggleBtn.classList.add('active');
        toggleBtn.setAttribute('aria-expanded', 'true');
        document.body.style.overflow = 'hidden';
    }

    function closeMenu() {
        menu.classList.remove('open');
        overlay.classList.remove('active');
        toggleBtn.classList.remove('active');
        toggleBtn.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
    }

    toggleBtn.addEventListener('click', function () {
        const isOpen = menu.classList.contains('open');
        isOpen ? closeMenu() : openMenu();
    });

    overlay.addEventListener('click', closeMenu);

    // Close mobile menu when a nav link is clicked
    menu.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', closeMenu);
    });

    // Close on Escape key
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeMenu();
    });

    // ============================================================
    // 3. SMOOTH SCROLL for anchor links
    // ============================================================
    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
        anchor.addEventListener('click', function (e) {
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;

            const target = document.querySelector(targetId);
            if (target) {
                e.preventDefault();
                const navbarHeight = navbar ? navbar.offsetHeight : 80;
                const topPos = target.getBoundingClientRect().top + window.scrollY - navbarHeight - 8;

                window.scrollTo({
                    top: topPos,
                    behavior: 'smooth'
                });
            }
        });
    });

    // ============================================================
    // 4. AOS-LIKE SCROLL ANIMATIONS
    // Using IntersectionObserver for performance
    // ============================================================
    const aosElements = document.querySelectorAll('[data-aos]');

    if ('IntersectionObserver' in window && aosElements.length > 0) {
        const aosObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('aos-animate');
                    aosObserver.unobserve(entry.target); // animate only once
                }
            });
        }, {
            threshold: 0.12,
            rootMargin: '0px 0px -40px 0px'
        });

        aosElements.forEach(function (el) {
            aosObserver.observe(el);
        });
    } else {
        // Fallback: just show all elements
        aosElements.forEach(function (el) {
            el.classList.add('aos-animate');
        });
    }

    // ============================================================
    // 5. ACTIVE NAV LINK — Highlight on scroll
    // ============================================================
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.nav-link[href^="#"]');

    function updateActiveNavLink() {
        const scrollPos = window.scrollY + navbar.offsetHeight + 20;

        sections.forEach(function (section) {
            const top    = section.offsetTop;
            const bottom = top + section.offsetHeight;

            if (scrollPos >= top && scrollPos < bottom) {
                const id = section.getAttribute('id');
                navLinks.forEach(function (link) {
                    link.classList.remove('active');
                    if (link.getAttribute('href') === '#' + id) {
                        link.classList.add('active');
                    }
                });
            }
        });
    }

    window.addEventListener('scroll', updateActiveNavLink, { passive: true });

    // ============================================================
    // 6. HERO STATS — Count-up Animation
    // ============================================================
    const statNumbers = document.querySelectorAll('.stat-number');

    function animateCountUp(el) {
        const text   = el.textContent.trim();
        const match  = text.match(/^(\d+)(\+)?/);
        if (!match) return;

        const target  = parseInt(match[1], 10);
        const suffix  = match[2] || '';
        const duration = 1200;
        const start    = performance.now();

        function update(now) {
            const elapsed  = now - start;
            const progress = Math.min(elapsed / duration, 1);
            // Ease out cubic
            const eased    = 1 - Math.pow(1 - progress, 3);
            const current  = Math.floor(eased * target);

            el.textContent = current + suffix;

            if (progress < 1) {
                requestAnimationFrame(update);
            } else {
                el.textContent = target + suffix;
            }
        }

        requestAnimationFrame(update);
    }

    if ('IntersectionObserver' in window && statNumbers.length > 0) {
        const statsObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    animateCountUp(entry.target);
                    statsObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        statNumbers.forEach(function (el) {
            statsObserver.observe(el);
        });
    }

});
