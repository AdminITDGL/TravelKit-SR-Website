<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/seo.php';
require_once __DIR__ . '/includes/schema.php';

http_response_code(404);

tksr_seo_set([
    'title'       => 'Pagina niet gevonden (404) | TravelKit SR',
    'description' => 'De pagina die u zocht is verplaatst of bestaat niet meer. Bekijk onze homepage of stel uw vraag direct via WhatsApp.',
    'canonical'   => tksr_current_url(),
    'robots'      => 'noindex, follow',
]);

tksr_schema_add(tksr_schema_organization());
tksr_schema_add(tksr_schema_website());

require_once __DIR__ . '/includes/header.php';
?>

<?php tksr_component('page-hero', [
    'eyebrow'             => 'Foutcode 404',
    'title'               => 'Deze pagina bestaat helaas niet',
    'subtitle'            => 'De pagina die u zocht is verplaatst, hernoemd of nooit gepubliceerd. Wij helpen u snel op de juiste plek.',
    'breadcrumb'          => [
        ['name' => 'Home', 'url' => tksr_url()],
        ['name' => 'Pagina niet gevonden'],
    ],
    'primary_cta_url'     => tksr_url(),
    'primary_cta_label'   => 'Terug naar home',
    'secondary_cta_url'   => tksr_whatsapp_link(),
    'secondary_cta_label' => 'Stel uw vraag via WhatsApp',
]); ?>

<section class="tk-section">
    <div class="container">
        <div class="tk-blog-empty" role="status">
            <div class="tk-blog-empty__icon">
                <i class="fa-solid fa-map-location-dot"></i>
            </div>
            <h3 class="tk-blog-empty__title">Handige startpunten</h3>
            <p class="tk-blog-empty__text">
                Waarschijnlijk vindt u wat u zoekt via een van onderstaande pagina's.
                Anders helpt ons team u persoonlijk verder via WhatsApp.
            </p>
            <div class="tk-blog-empty__actions">
                <a href="<?= tksr_attr(tksr_url()) ?>" class="tk-btn tk-btn--primary">Homepage</a>
                <a href="<?= tksr_attr(tksr_url('suriname-entry-fee.php')) ?>" class="tk-btn tk-btn--outline">Suriname Entry Fee</a>
                <a href="<?= tksr_attr(tksr_url('faq.php')) ?>" class="tk-btn tk-btn--outline">Veelgestelde vragen</a>
                <a href="<?= tksr_attr(tksr_url('blog/')) ?>" class="tk-btn tk-btn--outline">Blog</a>
                <a href="<?= tksr_attr(tksr_url('contact.php')) ?>" class="tk-btn tk-btn--outline">Contact</a>
            </div>
        </div>
    </div>
</section>

<?php tksr_component('cta'); ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
