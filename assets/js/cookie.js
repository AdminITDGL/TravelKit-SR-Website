/* TravelKit SR — GDPR cookie banner
 * States: unset → banner shown → "accepted" | "rejected"
 * Consent is stored in localStorage AND a cookie (so PHP can read it).
 */
(function () {
    'use strict';

    const banner = document.querySelector('[data-tk-cookie]');
    if (!banner) return;

    const KEY = 'tksr_consent';
    const stored = getCookie(KEY) || localStorage.getItem(KEY);
    if (!stored) banner.hidden = false;

    banner.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-tk-cookie-action]');
        if (!btn) return;

        const action = btn.dataset.tkCookieAction;
        if (action === 'accept') {
            setConsent('accepted');
            banner.hidden = true;
            // reload so analytics tags load with fresh consent
            setTimeout(() => window.location.reload(), 100);
        } else if (action === 'reject') {
            setConsent('rejected');
            banner.hidden = true;
        } else if (action === 'preferences') {
            // Preferences modal will land in Phase 2. For now: reject non-essential.
            setConsent('rejected');
            banner.hidden = true;
        }
    });

    function setConsent(value) {
        try { localStorage.setItem(KEY, value); } catch (e) { /* private mode */ }
        const oneYear = 60 * 60 * 24 * 365;
        document.cookie = `${KEY}=${value}; path=/; max-age=${oneYear}; SameSite=Lax`;
    }

    function getCookie(name) {
        const match = document.cookie.split('; ').find(c => c.startsWith(name + '='));
        return match ? match.split('=')[1] : null;
    }
})();
