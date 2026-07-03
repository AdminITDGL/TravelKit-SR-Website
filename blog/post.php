<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/seo.php';
require_once __DIR__ . '/../includes/schema.php';
require_once __DIR__ . '/data/loader.php';

$slug = tksr_clean_input((string)($_GET['slug'] ?? ''));
$post = $slug !== '' ? tksr_blog_find_by_slug($slug) : null;

if (!$post) {
    // 404 — post not found
    http_response_code(404);
    tksr_seo_set([
        'title'       => 'Artikel niet gevonden | TravelKit SR',
        'description' => 'Het gevraagde blogartikel is niet gevonden. Bekijk onze recente artikelen of ga terug naar de blog.',
        'canonical'   => tksr_url('blog/'),
        'robots'      => 'noindex, follow',
    ]);
    require_once __DIR__ . '/../includes/header.php';
    ?>
    <?php tksr_component('page-hero', [
        'eyebrow'    => '404',
        'title'      => 'Dit artikel bestaat niet (meer)',
        'subtitle'   => 'De pagina die u zocht is verplaatst of verwijderd. Bekijk onze recente artikelen of stel uw vraag via WhatsApp.',
        'breadcrumb' => [
            ['name' => 'Home', 'url' => tksr_url()],
            ['name' => 'Blog', 'url' => tksr_blog_index_url()],
            ['name' => 'Niet gevonden'],
        ],
        'secondary_cta_url'   => tksr_blog_index_url(),
        'secondary_cta_label' => 'Terug naar blog',
    ]); ?>

    <section class="tk-section">
        <div class="container">
            <?php tksr_component('blog-empty', [
                'title'       => 'Zoek verder in de blog',
                'text'        => 'Misschien vindt u wat u zocht via onderstaande zoekfunctie of onze categorieën.',
                'show_search' => true,
            ]); ?>
        </div>
    </section>

    <?php require_once __DIR__ . '/../includes/footer.php'; ?>
    <?php
    exit;
}

// --- Post found — render full article ---------------------------------
$readingTime = tksr_blog_reading_time((string)$post['content']);
$content     = tksr_blog_inject_heading_ids((string)$post['content']);
$content     = tksr_blog_inject_cta($content);
$headings    = tksr_blog_extract_headings((string)$post['content']);
$related     = tksr_blog_related($post, 3);
$postUrl     = tksr_blog_post_url($post['slug']);

tksr_seo_set([
    'title'       => $post['title'] . ' | Blog | TravelKit SR',
    'description' => $post['excerpt'] ?? '',
    'canonical'   => $postUrl,
    'og_type'     => 'article',
    'keywords'    => $post['keywords'] ?? '',
    'robots'      => $post['robots'] ?? 'index, follow, max-image-preview:large, max-snippet:-1',
    'og_image'    => !empty($post['featured_image']) ? TKSR_SITE_URL . $post['featured_image'] : TKSR_SITE_URL . TKSR_OG_DEFAULT,
]);

tksr_schema_add(tksr_schema_organization());
tksr_schema_add(tksr_schema_website());
tksr_schema_add(tksr_schema_blog_posting($post));
tksr_schema_add(tksr_schema_breadcrumb([
    ['name' => 'Home', 'url' => tksr_url()],
    ['name' => 'Blog', 'url' => tksr_blog_index_url()],
    ['name' => $post['title'], 'url' => $postUrl],
]));

require_once __DIR__ . '/../includes/header.php';
?>

<?php tksr_component('blog-post-hero', ['post' => $post]); ?>

<section class="tk-section tk-blog-post-section">
    <div class="container">
        <div class="row g-5">

            <aside class="col-lg-3 order-lg-1">
                <?php tksr_component('blog-toc', ['headings' => $headings]); ?>
            </aside>

            <div class="col-lg-6 order-lg-2">
                <article class="tk-blog-post">
                    <div class="tk-blog-post__body">
                        <?= $content ?>
                    </div>

                    <?php tksr_component('blog-share', [
                        'url'   => $postUrl,
                        'title' => $post['title'],
                    ]); ?>
                </article>
            </div>

            <aside class="col-lg-3 order-lg-3">
                <?php tksr_component('blog-sidebar', ['excludeSlug' => $post['slug']]); ?>
            </aside>

        </div>
    </div>
</section>

<?php tksr_component('blog-related', ['related' => $related]); ?>
<?php tksr_component('cta'); ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
