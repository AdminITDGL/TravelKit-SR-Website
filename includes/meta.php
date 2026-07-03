<?php
declare(strict_types=1);

/**
 * TravelKit SR — Technical meta tags (viewport, charset, favicons,
 * theme colour, preconnect / dns-prefetch).
 */

function tksr_render_meta(): void { ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="theme-color" content="<?= tksr_attr(TKSR_THEME_COLOR) ?>">
    <meta name="format-detection" content="telephone=no">
    <meta name="referrer" content="strict-origin-when-cross-origin">

    <?php if (TKSR_SEARCH_CONSOLE_VERIFY): ?>
        <meta name="google-site-verification" content="<?= tksr_attr(TKSR_SEARCH_CONSOLE_VERIFY) ?>">
    <?php endif; ?>

    <!-- Favicons — use logo as fallback until dedicated favicons are generated -->
    <link rel="icon"           type="image/png" sizes="32x32" href="<?= tksr_attr(tksr_asset('images/logo/logo-travelkit-sr.png')) ?>">
    <link rel="apple-touch-icon" sizes="180x180"              href="<?= tksr_attr(tksr_asset('images/logo/logo-travelkit-sr.png')) ?>">

    <!-- Performance — preconnect / dns-prefetch -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="dns-prefetch" href="https://wa.me">

    <?php if (TKSR_GA4_ID || TKSR_GTM_ID): ?>
        <link rel="preconnect" href="https://www.googletagmanager.com">
        <link rel="preconnect" href="https://www.google-analytics.com">
    <?php endif; ?>
<?php }
