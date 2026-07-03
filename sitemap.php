<?php
declare(strict_types=1);

/**
 * Dynamic XML sitemap.
 * Served as /sitemap.xml via .htaccess rewrite.
 * Auto-discovers blog posts + categories.
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/blog/data/loader.php';

header('Content-Type: application/xml; charset=utf-8');
header('X-Robots-Tag: noindex');   // sitemap itself shouldn't be indexed

echo '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;

$today = date('Y-m-d');

// --- Core pages ------------------------------------------------------
$pages = [
    ['url' => tksr_url(),                              'priority' => '1.0',  'changefreq' => 'weekly',  'lastmod' => $today],
    ['url' => tksr_url('suriname-entry-fee.php'),      'priority' => '0.95', 'changefreq' => 'weekly',  'lastmod' => $today],
    ['url' => tksr_url('faq.php'),                     'priority' => '0.8',  'changefreq' => 'monthly', 'lastmod' => $today],
    ['url' => tksr_url('blog/'),                       'priority' => '0.8',  'changefreq' => 'weekly',  'lastmod' => $today],
    ['url' => tksr_url('about.php'),                   'priority' => '0.7',  'changefreq' => 'monthly', 'lastmod' => $today],
    ['url' => tksr_url('contact.php'),                 'priority' => '0.7',  'changefreq' => 'monthly', 'lastmod' => $today],
    ['url' => tksr_url('privacy-policy.php'),          'priority' => '0.3',  'changefreq' => 'yearly',  'lastmod' => $today],
    ['url' => tksr_url('cookie-policy.php'),           'priority' => '0.3',  'changefreq' => 'yearly',  'lastmod' => $today],
    ['url' => tksr_url('terms-and-conditions.php'),    'priority' => '0.3',  'changefreq' => 'yearly',  'lastmod' => $today],
    ['url' => tksr_url('refund-policy.php'),           'priority' => '0.3',  'changefreq' => 'yearly',  'lastmod' => $today],
    ['url' => tksr_url('gdpr.php'),                    'priority' => '0.3',  'changefreq' => 'yearly',  'lastmod' => $today],
];
?>
<urlset xmlns="http://www.sitemaps.org/schemas/0.9">
<?php foreach ($pages as $p): ?>
    <url>
        <loc><?= htmlspecialchars($p['url']) ?></loc>
        <lastmod><?= htmlspecialchars($p['lastmod']) ?></lastmod>
        <changefreq><?= htmlspecialchars($p['changefreq']) ?></changefreq>
        <priority><?= htmlspecialchars($p['priority']) ?></priority>
    </url>
<?php endforeach; ?>

<?php
// --- Blog categories (only include categories that have at least 1 post) --
foreach (tksr_blog_categories() as $slug => $cat):
    if (tksr_blog_category_count($slug) === 0) continue;
?>
    <url>
        <loc><?= htmlspecialchars(tksr_blog_category_url($slug)) ?></loc>
        <lastmod><?= htmlspecialchars($today) ?></lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.7</priority>
    </url>
<?php endforeach; ?>

<?php
// --- Blog posts --------------------------------------------------------
foreach (tksr_blog_all_posts() as $post):
    $lastmod = $post['modified'] ?? $post['date'] ?? $today;
?>
    <url>
        <loc><?= htmlspecialchars(tksr_blog_post_url($post['slug'])) ?></loc>
        <lastmod><?= htmlspecialchars($lastmod) ?></lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.6</priority>
    </url>
<?php endforeach; ?>
</urlset>
