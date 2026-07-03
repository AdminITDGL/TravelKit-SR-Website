<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/seo.php';
require_once __DIR__ . '/../includes/schema.php';
require_once __DIR__ . '/data/loader.php';

$slug = tksr_clean_input((string)($_GET['slug'] ?? ''));
$cat  = $slug !== '' ? tksr_blog_category($slug) : null;

if (!$cat) {
    http_response_code(404);
    tksr_seo_set([
        'title'     => 'Categorie niet gevonden | TravelKit SR',
        'canonical' => tksr_blog_index_url(),
        'robots'    => 'noindex, follow',
    ]);
    require_once __DIR__ . '/../includes/header.php';
    ?>
    <?php tksr_component('page-hero', [
        'eyebrow'  => 'Blog',
        'title'    => 'Categorie niet gevonden',
        'subtitle' => 'De categorie die u zocht bestaat niet. Bekijk onze recente artikelen of blader door de beschikbare categorieën.',
        'breadcrumb' => [
            ['name' => 'Home', 'url' => tksr_url()],
            ['name' => 'Blog', 'url' => tksr_blog_index_url()],
            ['name' => 'Categorie niet gevonden'],
        ],
        'secondary_cta_url'   => tksr_blog_index_url(),
        'secondary_cta_label' => 'Terug naar blog',
    ]); ?>
    <section class="tk-section">
        <div class="container">
            <?php tksr_component('blog-empty', [
                'title'       => 'Bekijk een andere categorie',
                'text'        => 'Ga terug naar de blog om alle artikelen te bekijken.',
                'show_search' => true,
            ]); ?>
        </div>
    </section>
    <?php require_once __DIR__ . '/../includes/footer.php'; ?>
    <?php
    exit;
}

$page  = max(1, (int)($_GET['page'] ?? 1));
$posts = tksr_blog_by_category($slug);
$data  = tksr_blog_paginate($posts, $page, 9);
$catUrl = tksr_blog_category_url($slug);

tksr_seo_set([
    'title'       => $cat['name'] . ' — Blog | TravelKit SR',
    'description' => $cat['description'] ?? ('Artikelen in de categorie ' . $cat['name'] . '.'),
    'canonical'   => $catUrl,
]);

tksr_schema_add(tksr_schema_organization());
tksr_schema_add(tksr_schema_website());
tksr_schema_add(tksr_schema_page('CollectionPage', $cat['name'] . ' — TravelKit SR Blog', $cat['description'] ?? '', $catUrl));
tksr_schema_add(tksr_schema_breadcrumb([
    ['name' => 'Home', 'url' => tksr_url()],
    ['name' => 'Blog', 'url' => tksr_blog_index_url()],
    ['name' => $cat['name'], 'url' => $catUrl],
]));

require_once __DIR__ . '/../includes/header.php';
?>

<?php tksr_component('page-hero', [
    'eyebrow'    => 'Categorie',
    'title'      => $cat['name'],
    'subtitle'   => $cat['description'] ?? '',
    'breadcrumb' => [
        ['name' => 'Home', 'url' => tksr_url()],
        ['name' => 'Blog', 'url' => tksr_blog_index_url()],
        ['name' => $cat['name']],
    ],
    'secondary_cta_url'   => tksr_blog_index_url(),
    'secondary_cta_label' => 'Alle artikelen',
]); ?>

<section class="tk-section" id="blog-list">
    <div class="container">
        <div class="tk-blog-search-wrap">
            <?php tksr_component('blog-search-bar'); ?>
        </div>

        <div class="row g-5">
            <div class="col-lg-8">
                <?php if (empty($data['items'])): ?>
                    <?php tksr_component('blog-empty', [
                        'title'       => 'Nog geen artikelen in deze categorie',
                        'text'        => 'Wij vullen deze categorie binnenkort met nieuwe artikelen. Kom binnenkort terug.',
                        'show_search' => false,
                    ]); ?>
                <?php else: ?>
                    <div class="row g-4">
                        <?php foreach ($data['items'] as $post): ?>
                            <div class="col-md-6"><?php tksr_component('blog-card', ['post' => $post]); ?></div>
                        <?php endforeach; ?>
                    </div>
                    <?php tksr_component('blog-pagination', [
                        'page'        => $data['page'],
                        'total_pages' => $data['total_pages'],
                        'base_url'    => $catUrl,
                    ]); ?>
                <?php endif; ?>
            </div>
            <div class="col-lg-4">
                <?php tksr_component('blog-sidebar'); ?>
            </div>
        </div>
    </div>
</section>

<?php tksr_component('cta'); ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
