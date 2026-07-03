/* TravelKit SR — Navigation: sticky state + mobile toggle */
(function () {
    'use strict';

    const header = document.querySelector('[data-tk-nav]');
    const toggle = document.querySelector('[data-tk-nav-toggle]');
    const menu   = document.getElementById('tk-nav-menu');

    if (header) {
        const onScroll = () => header.classList.toggle('is-scrolled', window.scrollY > 8);
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }

    if (!toggle || !menu) return;

    const closeMenu = () => {
        toggle.setAttribute('aria-expanded', 'false');
        toggle.setAttribute('aria-label', 'Menu openen');
        menu.classList.remove('is-open');
        document.body.style.overflow = '';
    };

    toggle.addEventListener('click', () => {
        const open = toggle.getAttribute('aria-expanded') === 'true';
        if (open) return closeMenu();
        toggle.setAttribute('aria-expanded', 'true');
        toggle.setAttribute('aria-label', 'Menu sluiten');
        menu.classList.add('is-open');
        document.body.style.overflow = 'hidden';
    });

    // Close on link click (mobile)
    menu.querySelectorAll('a').forEach(a => {
        a.addEventListener('click', () => {
            if (menu.classList.contains('is-open')) closeMenu();
        });
    });

    // Close on Escape
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && menu.classList.contains('is-open')) {
            closeMenu();
            toggle.focus();
        }
    });

    // Close on viewport resize past breakpoint
    let lastWidth = window.innerWidth;
    window.addEventListener('resize', () => {
        if (window.innerWidth >= 992 && lastWidth < 992) closeMenu();
        lastWidth = window.innerWidth;
    });
})();
