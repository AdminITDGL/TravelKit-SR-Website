<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/seo.php';
require_once __DIR__ . '/../includes/schema.php';
require_once __DIR__ . '/data/loader.php';

$q      = tksr_clean_input((string)($_GET['q'] ?? ''));
$page   = max(1, (int)($_GET['page'] ?? 1));
$posts  = $q !== '' ? tksr_blog_search($q) : [];
$data   = tksr_blog_paginate($posts, $page, 9);
$searchUrl = tksr_blog_search_url($q);

tksr_seo_set([
    'title'     => ($q !== '' ? 'Zoekresultaten voor "' . $q . '"' : 'Zoeken in de blog') . ' | TravelKit SR',
    'description' => 'Zoek naar reisadvies, Entry Fee-updates en checklists in onze blog.',
    'canonical' => $searchUrl,
    'robots'    => 'noindex, follow',   // search-result pages shouldn't be indexed
]);

tksr_schema_add(tksr_schema_organization());
tksr_schema_add(tksr_schema_website());
tksr_schema_add(tksr_schema_breadcrumb([
    ['name' => 'Home', 'url' => tksr_url()],
    ['name' => 'Blog', 'url' => tksr_blog_index_url()],
    ['name' => 'Zoeken'],
]));

require_once __DIR__ . '/../includes/header.php';
?>

<?php tksr_component('page-hero', [
    'eyebrow'    => 'Blog',
    'title'      => $q !== '' ? 'Zoekresultaten voor "' . $q . '"' : 'Zoek in de blog',
    'subtitle'   => $q !== '' && !empty($posts)
                     ? count($posts) . ' resultaat' . (count($posts) === 1 ? '' : 'en') . ' gevonden'
                     : 'Typ een woord of onderwerp om onze artikelen te doorzoeken.',
    'breadcrumb' => [
        ['name' => 'Home', 'url' => tksr_url()],
        ['name' => 'Blog', 'url' => tksr_blog_index_url()],
        ['name' => 'Zoeken'],
    ],
    'secondary_cta_url'   => tksr_blog_index_url(),
    'secondary_cta_label' => 'Alle artikelen',
]); ?>

<section class="tk-section" id="blog-search">
    <div class="container">
        <div class="tk-blog-search-wrap">
            <?php tksr_component('blog-search-bar', ['query' => $q]); ?>
        </div>

        <div class="row g-5">
            <div class="col-lg-8">
                <?php if ($q === ''): ?>
                    <div class="tk-blog-empty" role="status">
                        <div class="tk-blog-empty__icon" aria-hidden="true">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </div>
                        <h3 class="tk-blog-empty__title">Waar wilt u naar zoeken?</h3>
                        <p class="tk-blog-empty__text">Vul hierboven een zoekterm in — bijvoorbeeld <em>paspoort</em>, <em>aanvraag</em> of <em>reisvoorbereiding</em>.</p>
                    </div>
                <?php elseif (empty($data['items'])): ?>
                    <?php tksr_component('blog-empty', [
                        'title'       => 'Geen artikelen gevonden',
                        'text'        => 'Wij vonden geen artikelen voor "' . $q . '". Probeer een andere zoekterm of blader door onze categorieën.',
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
                        'base_url'    => $searchUrl,
                    ]); ?>
                <?php endif; ?>
            </div>

            <div class="col-lg-4">
                <?php tksr_component('blog-sidebar'); ?>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
