(() => {
    const menuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');

    const closeMenu = () => {
        if (!menuButton || !mobileMenu) return;
        mobileMenu.classList.remove('is-open');
        mobileMenu.setAttribute('inert', '');
        menuButton.setAttribute('aria-expanded', 'false');
        menuButton.setAttribute('aria-label', 'Ouvrir le menu');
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

    const revealTargets = document.querySelectorAll(
        '.cb-section-head, .cb-card, .cb-story-row, .cb-mosaic__tile, .cb-territory-row, .site-main .motion-reveal'
    );
    if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const observer = new IntersectionObserver((entries, currentObserver) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('is-revealed');
            currentObserver.unobserve(entry.target);
        });
    }, { threshold: 0.08, rootMargin: '0px 0px -30px 0px' });

    revealTargets.forEach((element, index) => {
        element.classList.add('public-reveal');
        element.style.setProperty('--reveal-delay', `${Math.min(index % 4, 3) * 65}ms`);
        observer.observe(element);
    });
})();
