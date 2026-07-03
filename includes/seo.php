<?php
declare(strict_types=1);

/**
 * TravelKit SR — SEO helpers.
 * Pages call tksr_seo_set([...]) BEFORE including header.php to override defaults.
 */

$GLOBALS['tksr_seo'] = [
    'title'        => 'Suriname Entry Fee aanvragen | Snel geregeld door TravelKit SR',
    'description'  => 'Vraag uw Suriname Entry Fee aan bij TravelKit SR. Persoonlijke begeleiding via WhatsApp, bevestiging binnen 1 werkdag, vanaf € 59 per persoon.',
    'keywords'     => 'suriname entry fee, entry fee suriname aanvragen, suriname toeristenkaart, suriname reizen, entry fee suriname nederland',
    'canonical'    => tksr_current_url(),
    'robots'       => 'index, follow, max-image-preview:large, max-snippet:-1',
    'og_image'     => TKSR_SITE_URL . TKSR_OG_DEFAULT,
    'og_type'      => 'website',
    'twitter_card' => 'summary_large_image',
    'author'       => TKSR_LEGAL_NAME,
    'publisher'    => TKSR_LEGAL_NAME,
];

function tksr_seo_set(array $data): void {
    $GLOBALS['tksr_seo'] = array_merge($GLOBALS['tksr_seo'], $data);
}

function tksr_seo(string $key, string $default = ''): string {
    return (string)($GLOBALS['tksr_seo'][$key] ?? $default);
}

function tksr_render_seo(): void { ?>
    <title><?= tksr_e(tksr_seo('title')) ?></title>
    <meta name="description" content="<?= tksr_attr(tksr_seo('description')) ?>">
    <meta name="keywords"    content="<?= tksr_attr(tksr_seo('keywords')) ?>">
    <meta name="author"      content="<?= tksr_attr(tksr_seo('author')) ?>">
    <meta name="publisher"   content="<?= tksr_attr(tksr_seo('publisher')) ?>">
    <meta name="robots"      content="<?= tksr_attr(tksr_seo('robots')) ?>">
    <link rel="canonical" href="<?= tksr_attr(tksr_seo('canonical')) ?>">

    <!-- Open Graph -->
    <meta property="og:site_name"   content="<?= tksr_attr(TKSR_SITE_NAME) ?>">
    <meta property="og:title"       content="<?= tksr_attr(tksr_seo('title')) ?>">
    <meta property="og:description" content="<?= tksr_attr(tksr_seo('description')) ?>">
    <meta property="og:url"         content="<?= tksr_attr(tksr_seo('canonical')) ?>">
    <meta property="og:type"        content="<?= tksr_attr(tksr_seo('og_type')) ?>">
    <meta property="og:locale"      content="<?= tksr_attr(TKSR_LOCALE) ?>">
    <meta property="og:image"       content="<?= tksr_attr(tksr_seo('og_image')) ?>">
    <meta property="og:image:alt"   content="<?= tksr_attr(tksr_seo('title')) ?>">

    <!-- Twitter Card -->
    <meta name="twitter:card"        content="<?= tksr_attr(tksr_seo('twitter_card')) ?>">
    <meta name="twitter:title"       content="<?= tksr_attr(tksr_seo('title')) ?>">
    <meta name="twitter:description" content="<?= tksr_attr(tksr_seo('description')) ?>">
    <meta name="twitter:image"       content="<?= tksr_attr(tksr_seo('og_image')) ?>">

    <!-- Hreflang — Dutch only in Phase 1, x-default reserved for expansion -->
    <link rel="alternate" hreflang="nl-nl"    href="<?= tksr_attr(tksr_seo('canonical')) ?>">
    <link rel="alternate" hreflang="x-default" href="<?= tksr_attr(tksr_seo('canonical')) ?>">
<?php }
