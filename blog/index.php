<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/seo.php';
require_once __DIR__ . '/../includes/schema.php';
require_once __DIR__ . '/data/loader.php';

$page  = max(1, (int)($_GET['page'] ?? 1));
$posts = tksr_blog_all_posts();
$data  = tksr_blog_paginate($posts, $page, 9);

tksr_seo_set([
    'title'       => 'Blog | Reisadvies & Entry Fee-tips voor Suriname | TravelKit SR',
    'description' => 'Praktische reisadvies, Entry Fee-updates en checklists voor uw reis naar Suriname. Blog van TravelKit SR — geschreven vanuit Nederland.',
    'canonical'   => tksr_url('blog/'),
    'keywords'    => 'suriname reisadvies blog, entry fee blog, suriname reistips, travelkit sr blog',
]);

tksr_schema_add(tksr_schema_organization());
tksr_schema_add(tksr_schema_website());
tksr_schema_add(tksr_schema_blog());
tksr_schema_add(tksr_schema_breadcrumb([
    ['name' => 'Home', 'url' => tksr_url()],
    ['name' => 'Blog', 'url' => tksr_blog_index_url()],
]));

require_once __DIR__ . '/../includes/header.php';
?>

<?php tksr_component('page-hero', [
    'eyebrow'    => 'Blog',
    'title'      => 'Reisadvies & Entry Fee-tips voor Suriname',
    'subtitle'   => 'Praktische inzichten, actuele updates en heldere uitleg — geschreven voor Nederlandse reizigers naar Suriname.',
    'breadcrumb' => [
        ['name' => 'Home', 'url' => tksr_url()],
        ['name' => 'Blog'],
    ],
    'secondary_cta_url'   => '#blog-list',
    'secondary_cta_label' => 'Bekijk artikelen',
]); ?>

<section class="tk-section" id="blog-list" aria-labelledby="tk-blog-list-title">
    <div class="container">
        <h2 id="tk-blog-list-title" class="tk-sr-only">Artikelen</h2>

        <div class="tk-blog-search-wrap">
            <?php tksr_component('blog-search-bar'); ?>
        </div>

        <div class="row g-5">
            <div class="col-lg-8">
                <?php if (empty($data['items'])): ?>
                    <?php tksr_component('blog-empty', [
                        'title'       => 'Onze eerste artikelen komen eraan',
                        'text'        => 'Wij werken aan reisadvies, Entry Fee-updates en praktische checklists. Kom binnenkort terug — of stel uw vraag direct via WhatsApp.',
                        'show_search' => false,
                    ]); ?>
                <?php else: ?>
                    <div class="row g-4">
                        <?php foreach ($data['items'] as $post): ?>
                            <div class="col-md-6">
                                <?php tksr_component('blog-card', ['post' => $post]); ?>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <?php tksr_component('blog-pagination', [
                        'page'        => $data['page'],
                        'total_pages' => $data['total_pages'],
                        'base_url'    => tksr_blog_index_url(),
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
