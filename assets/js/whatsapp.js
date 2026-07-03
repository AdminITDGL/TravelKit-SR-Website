/* TravelKit SR — Hide floating WhatsApp when footer is in view
 * Prevents overlap with footer content on mobile.
 */
(function () {
    'use strict';
    const btn    = document.querySelector('[data-tk-whatsapp]');
    const footer = document.querySelector('.tk-footer');
    if (!btn || !footer || !('IntersectionObserver' in window)) return;

    const io = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            btn.classList.toggle('is-hidden', entry.isIntersecting);
        });
    }, { threshold: 0.05 });

    io.observe(footer);
})();
