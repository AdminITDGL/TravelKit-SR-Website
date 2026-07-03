<?php
declare(strict_types=1);

/**
 * TravelKit SR — Analytics loader.
 * Only outputs tags when the visitor has explicitly given cookie consent.
 * Consent is stored client-side (localStorage) and mirrored to a Lax cookie
 * `tksr_consent` — set by /assets/js/cookie.js.
 */

function tksr_has_consent(): bool {
    return (($_COOKIE['tksr_consent'] ?? '') === 'accepted');
}

function tksr_render_analytics_head(): void {
    if (!tksr_has_consent()) return;

    // Google Tag Manager (preferred — handles GA4, Meta, etc.)
    if (TKSR_GTM_ID): ?>
        <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','<?= tksr_attr(TKSR_GTM_ID) ?>');</script>
    <?php endif;

    // GA4 direct (only when GTM is not configured)
    if (TKSR_GA4_ID && !TKSR_GTM_ID): ?>
        <script async src="https://www.googletagmanager.com/gtag/js?id=<?= tksr_attr(TKSR_GA4_ID) ?>"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', '<?= tksr_attr(TKSR_GA4_ID) ?>', { anonymize_ip: true });
        </script>
    <?php endif;

    // Meta Pixel
    if (TKSR_META_PIXEL_ID): ?>
        <script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init','<?= tksr_attr(TKSR_META_PIXEL_ID) ?>');fbq('track','PageView');</script>
    <?php endif;
}

function tksr_render_analytics_body(): void {
    if (!tksr_has_consent() || !TKSR_GTM_ID) return; ?>
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?= tksr_attr(TKSR_GTM_ID) ?>" height="0" width="0" style="display:none;visibility:hidden" title="Google Tag Manager"></iframe></noscript>
<?php }
