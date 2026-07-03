/* TravelKit SR — Performance nudges
 * Adds native lazy-loading to below-the-fold images that don't opt in via markup.
 * Hero and header images are excluded (they should load eagerly).
 */
(function () {
    'use strict';
    const excluded = 'img[data-tk-eager], .tk-hero img, .tk-nav__brand img';
    document.querySelectorAll('img:not([loading])').forEach(img => {
        if (img.matches(excluded)) return;
        img.loading  = 'lazy';
        img.decoding = 'async';
    });
})();
