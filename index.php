<?php
/**
 * TravelKit SR — Homepage.
 * Composes the reusable includes + components into a single production page.
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/seo.php';
require_once __DIR__ . '/includes/schema.php';

// ---------------------------------------------------------------------
// SEO overrides for the homepage
// ---------------------------------------------------------------------
tksr_seo_set([
    'title'       => 'Suriname Entry Fee aanvragen | Snel geregeld door TravelKit SR',
    'description' => 'Vraag uw Suriname Entry Fee aan bij TravelKit SR. Persoonlijke begeleiding via WhatsApp, bevestiging binnen 1 werkdag, vanaf € 59 per persoon.',
    'canonical'   => tksr_url(),
]);

// ---------------------------------------------------------------------
// FAQs — shared with JSON-LD FAQPage schema
// ---------------------------------------------------------------------
$faqs = [
    ['q' => 'Wat is de Suriname Entry Fee?',
     'a' => 'De Entry Fee is een verplichte bijdrage van € 59 die iedere reiziger vanaf 12 jaar betaalt bij binnenkomst in Suriname. De aanvraag moet vooraf online worden ingediend.'],
    ['q' => 'Hoe snel is mijn aanvraag geregeld?',
     'a' => 'De aanvraag zelf verzorgen wij doorgaans binnen één werkdag. U ontvangt de officiële bevestiging vaak dezelfde dag per e-mail.'],
    ['q' => 'Wat als mijn reisdatum verandert?',
     'a' => 'Stuur ons direct een bericht via WhatsApp. Wij passen uw aanvraag aan of dienen zo nodig een nieuwe in — kosteloos zolang de aanvraag nog niet is ingediend.'],
    ['q' => 'Krijg ik mijn geld terug als de aanvraag wordt afgewezen?',
     'a' => 'In het zeldzame geval dat de autoriteiten uw aanvraag afwijzen, ontvangt u onze servicekosten volledig terug. Zie ons restitutiebeleid voor de details.'],
    ['q' => 'Moeten kinderen ook een Entry Fee betalen?',
     'a' => 'Ja, kinderen vanaf 12 jaar hebben een eigen Entry Fee nodig. Wij verzorgen ook aanvragen voor gezinnen en groepen tegelijk.'],
    ['q' => 'Waarom TravelKit SR kiezen in plaats van zelf regelen?',
     'a' => 'Wij kennen het proces, controleren op fouten en zorgen dat uw aanvraag correct wordt ingediend. Geen zorgen over formulieren, taal of betalingsproblemen — u wordt persoonlijk begeleid.'],
];

// ---------------------------------------------------------------------
// JSON-LD graph — Organization, WebSite, Service, Breadcrumb, FAQPage
// ---------------------------------------------------------------------
tksr_schema_add(tksr_schema_organization());
tksr_schema_add(tksr_schema_website());
tksr_schema_add(tksr_schema_service(
    'Suriname Entry Fee aanvraag',
    'Persoonlijke begeleiding bij het aanvragen van de Suriname Entry Fee, inclusief foutencontrole en bevestiging via e-mail.',
    TKSR_PRICE
));
tksr_schema_add(tksr_schema_breadcrumb([
    ['name' => 'Home', 'url' => tksr_url()],
]));
tksr_schema_add(tksr_schema_faq($faqs));

require_once __DIR__ . '/includes/header.php';
?>

<?php tksr_component('hero'); ?>
<?php tksr_component('features'); ?>
<?php tksr_component('process'); ?>
<?php tksr_component('why-us'); ?>
<?php tksr_component('pricing'); ?>
<?php tksr_component('documents'); ?>
<?php tksr_component('faq-section', ['faqs' => $faqs]); ?>
<?php tksr_component('testimonial'); ?>
<?php tksr_component('trust-badges'); ?>
<?php tksr_component('cta'); ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
