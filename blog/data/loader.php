<?php
declare(strict_types=1);

/**
 * TravelKit SR — Blog data loader.
 * Reads posts from /blog/data/posts/*.php.
 * Each post file must return an array with:
 *   slug, title, excerpt, category (category slug), date (YYYY-MM-DD),
 *   modified (YYYY-MM-DD), author, content (HTML string).
 *   Optional: featured_image, featured_image_alt, keywords, robots.
 */

// ---------------------------------------------------------------------
// Cache posts in memory so repeated calls don't re-glob the disk.
// ---------------------------------------------------------------------
function tksr_blog_all_posts(): array {
    static $cache = null;
    if ($cache !== null) return $cache;

    $dir = __DIR__ . '/posts';
    $cache = [];
    if (!is_dir($dir)) return $cache;

    foreach (glob($dir . '/*.php') ?: [] as $file) {
        $post = @include $file;
        if (is_array($post) && !empty($post['slug']) && !empty($post['title'])) {
            $cache[] = $post;
        }
    }

    usort($cache, fn($a, $b) => strcmp($b['date'] ?? '', $a['date'] ?? ''));
    return $cache;
}

function tksr_blog_find_by_slug(string $slug): ?array {
    foreach (tksr_blog_all_posts() as $p) {
        if (($p['slug'] ?? '') === $slug) return $p;
    }
    return null;
}

function tksr_blog_recent(int $limit = 5, ?string $excludeSlug = null): array {
    $posts = tksr_blog_all_posts();
    if ($excludeSlug) {
        $posts = array_values(array_filter($posts, fn($p) => ($p['slug'] ?? '') !== $excludeSlug));
    }
    return array_slice($posts, 0, $limit);
}

function tksr_blog_by_category(string $catSlug): array {
    return array_values(array_filter(
        tksr_blog_all_posts(),
        fn($p) => ($p['category'] ?? '') === $catSlug
    ));
}

function tksr_blog_search(string $q): array {
    $q = mb_strtolower(trim($q), 'UTF-8');
    if ($q === '') return [];
    return array_values(array_filter(tksr_blog_all_posts(), function ($p) use ($q) {
        $hay = mb_strtolower(($p['title'] ?? '') . ' ' . ($p['excerpt'] ?? '') . ' ' . strip_tags((string)($p['content'] ?? '')), 'UTF-8');
        return str_contains($hay, $q);
    }));
}

function tksr_blog_related(array $post, int $limit = 3): array {
    $slug = $post['slug'] ?? '';
    $cat  = $post['category'] ?? '';
    // Prefer same category, then fall back to any recent.
    $same = array_values(array_filter(tksr_blog_all_posts(), fn($p) => ($p['category'] ?? '') === $cat && ($p['slug'] ?? '') !== $slug));
    $out  = array_slice($same, 0, $limit);
    if (count($out) < $limit) {
        $extra = tksr_blog_recent($limit + 1, $slug);
        foreach ($extra as $p) {
            if (count($out) >= $limit) break;
            $isDup = false;
            foreach ($out as $o) { if ($o['slug'] === $p['slug']) { $isDup = true; break; } }
            if (!$isDup) $out[] = $p;
        }
    }
    return $out;
}

// ---------------------------------------------------------------------
// Reading time — Dutch avg. ~220 WPM
// ---------------------------------------------------------------------
function tksr_blog_reading_time(string $html): int {
    $text = strip_tags($html);
    $words = str_word_count($text);
    return max(1, (int) ceil($words / 220));
}

// ---------------------------------------------------------------------
// Extract h2/h3 headings for TOC.
// ---------------------------------------------------------------------
function tksr_blog_extract_headings(string $html): array {
    if (!preg_match_all('/<h([23])[^>]*>(.*?)<\/h\1>/i', $html, $matches, PREG_SET_ORDER)) return [];
    $out = [];
    foreach ($matches as $m) {
        $text = trim(strip_tags($m[2]));
        if ($text === '') continue;
        $out[] = [
            'level' => (int)$m[1],
            'text'  => $text,
            'slug'  => tksr_slugify($text),
        ];
    }
    return $out;
}

// ---------------------------------------------------------------------
// Inject id="…" onto h2/h3 so the TOC anchors work.
// ---------------------------------------------------------------------
function tksr_blog_inject_heading_ids(string $html): string {
    return preg_replace_callback(
        '/<h([23])(\s[^>]*)?>(.*?)<\/h\1>/i',
        function ($m) {
            $level = $m[1];
            $attrs = $m[2] ?? '';
            $inner = $m[3];
            // Skip if id already present
            if (preg_match('/\bid\s*=/i', $attrs)) return $m[0];
            $slug = tksr_slugify(strip_tags($inner));
            return "<h{$level}{$attrs} id=\"{$slug}\">{$inner}</h{$level}>";
        },
        $html
    ) ?: $html;
}

// ---------------------------------------------------------------------
// Inject a WhatsApp CTA card after the first H2 of the post.
// ---------------------------------------------------------------------
function tksr_blog_inject_cta(string $html): string {
    $cta = '<aside class="tk-blog-cta" role="complementary">'
         . '<div class="tk-blog-cta__body">'
         . '<h3>Persoonlijke hulp bij uw Entry Fee?</h3>'
         . '<p>Ons Nederlandse team regelt uw Suriname Entry Fee snel en foutloos. Vast tarief van ' . htmlspecialchars(tksr_price(), ENT_QUOTES, 'UTF-8') . ' per persoon.</p>'
         . '</div>'
         . '<a href="' . htmlspecialchars(tksr_whatsapp_link(), ENT_QUOTES, 'UTF-8') . '" class="tk-btn tk-btn--whatsapp" target="_blank" rel="noopener noreferrer">'
         . '<i class="fa-brands fa-whatsapp" aria-hidden="true"></i><span>Start via WhatsApp</span></a>'
         . '</aside>';

    $pos = stripos($html, '</h2>');
    if ($pos === false) return $html . $cta;
    return substr($html, 0, $pos + 5) . $cta . substr($html, $pos + 5);
}

// ---------------------------------------------------------------------
// Pagination helper.
// ---------------------------------------------------------------------
function tksr_blog_paginate(array $posts, int $page, int $perPage = 9): array {
    $total = count($posts);
    $totalPages = (int) max(1, ceil($total / $perPage));
    $page = max(1, min($page, $totalPages));
    $offset = ($page - 1) * $perPage;
    return [
        'items'       => array_slice($posts, $offset, $perPage),
        'total'       => $total,
        'page'        => $page,
        'per_page'    => $perPage,
        'total_pages' => $totalPages,
    ];
}

// ---------------------------------------------------------------------
// Categories accessors (from /blog/data/categories.php).
// ---------------------------------------------------------------------
function tksr_blog_categories(): array {
    static $cats = null;
    if ($cats === null) {
        $file = __DIR__ . '/categories.php';
        $cats = is_file($file) ? (include $file) : [];
        if (!is_array($cats)) $cats = [];
    }
    return $cats;
}

function tksr_blog_category(string $slug): ?array {
    $cats = tksr_blog_categories();
    return $cats[$slug] ?? null;
}

function tksr_blog_category_count(string $slug): int {
    return count(tksr_blog_by_category($slug));
}

// ---------------------------------------------------------------------
// URL builders (query-string based; Apache rewrites via .htaccess in prod).
// ---------------------------------------------------------------------
function tksr_blog_index_url(): string {
    return tksr_url('blog/');
}

function tksr_blog_post_url(string $slug): string {
    return tksr_url('blog/post.php?slug=' . urlencode($slug));
}

function tksr_blog_category_url(string $slug): string {
    return tksr_url('blog/category.php?slug=' . urlencode($slug));
}

function tksr_blog_search_url(string $q = ''): string {
    return tksr_url('blog/search.php' . ($q !== '' ? '?q=' . urlencode($q) : ''));
}

// ---------------------------------------------------------------------
// Dutch date formatter — "2 juli 2026"
// ---------------------------------------------------------------------
function tksr_blog_format_date(string $isoDate): string {
    if ($isoDate === '') return '';
    $months = ['', 'januari','februari','maart','april','mei','juni','juli','augustus','september','oktober','november','december'];
    $ts = strtotime($isoDate);
    if (!$ts) return $isoDate;
    return (int)date('j', $ts) . ' ' . $months[(int)date('n', $ts)] . ' ' . date('Y', $ts);
}
