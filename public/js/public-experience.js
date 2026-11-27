(() => {
    const menuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');

    const closeMenu = () => {
        if (!menuButton || !mobileMenu) return;
        menuButton.setAttribute('aria-expanded', 'false');
        menuButton.setAttribute('aria-label', 'Ouvrir le menu');
        mobileMenu.classList.remove('is-open');
        mobileMenu.setAttribute('inert', '');
    };

    if (menuButton && mobileMenu) {
        menuButton.addEventListener('click', () => {
            const open = mobileMenu.classList.toggle('is-open');
            mobileMenu.toggleAttribute('inert', !open);
            menuButton.setAttribute('aria-expanded', String(open));
            menuButton.setAttribute('aria-label', open ? 'Fermer le menu' : 'Ouvrir le menu');
        });
        mobileMenu.querySelectorAll('a').forEach((link) => link.addEventListener('click', closeMenu));
        document.addEventListener('click', (event) => {
            if (!mobileMenu.contains(event.target) && !menuButton.contains(event.target)) closeMenu();
        });
        document.addEventListener('keydown', (event) => { if (event.key === 'Escape') closeMenu(); });
    }

    const nav = document.querySelector('.site-nav');
    const progressBar = document.getElementById('cb-scroll-progress');

    const onScroll = () => {
        const scrollY = window.scrollY;
        nav?.classList.toggle('is-scrolled', scrollY > 12);

        if (progressBar) {
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const pct = docHeight > 0 ? Math.min(100, (scrollY / docHeight) * 100) : 0;
            progressBar.style.width = `${pct}%`;
        }
    };

    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });

    document.querySelectorAll('.site-main video[autoplay]').forEach((video) => {
        video.muted = true;
        video.defaultMuted = true;
        const playSilently = () => video.play().catch(() => {});
        if (video.readyState >= 2) playSilently();
        else video.addEventListener('loadeddata', playSilently, { once: true });
    });

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reducedMotion || !('IntersectionObserver' in window)) return;

    // Animated count-up for hero & stat numbers
    const animateCount = (el) => {
        const raw = el.textContent.trim();
        if (!/^\d+$/.test(raw)) return;
        const target = parseInt(raw, 10);
        if (target <= 0 || target > 99999) return;

        const duration = 900;
        const start = performance.now();
        const step = (now) => {
            const progress = Math.min(1, (now - start) / duration);
            const eased = 1 - Math.pow(1 - progress, 3);
            el.textContent = String(Math.round(target * eased));
            if (progress < 1) requestAnimationFrame(step);
            else el.textContent = String(target);
        };
        requestAnimationFrame(step);
    };

    const countObserver = new IntersectionObserver((entries, obs) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            animateCount(entry.target);
            obs.unobserve(entry.target);
        });
    }, { threshold: 0.4 });

    document.querySelectorAll('.cb-cover .tabular-nums, .cb-page-hero__stat .tabular-nums').forEach((el) => {
        countObserver.observe(el);
    });

    // Staggered scroll reveal across all public pages
    const revealTargets = document.querySelectorAll(
        '.cb-section-head, .cb-card, .cb-story-row, .cb-mosaic__tile, .cb-territory-row, .cb-index-bar, .site-main blockquote, .site-main .motion-reveal'
    );

    const observer = new IntersectionObserver((entries, currentObserver) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('is-revealed');
            currentObserver.unobserve(entry.target);
        });
    }, { threshold: 0.06, rootMargin: '0px 0px -24px 0px' });

    revealTargets.forEach((element, index) => {
        element.classList.add('public-reveal');
        element.style.setProperty('--reveal-delay', `${Math.min(index % 4, 3) * 65}ms`);
        observer.observe(element);
    });
})();
