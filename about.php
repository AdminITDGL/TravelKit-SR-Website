<?php
/**
 * TravelKit SR — Over ons (About Us).
 * Answers one question: "Waarom kan ik TravelKit SR vertrouwen met mijn aanvraag?"
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/seo.php';
require_once __DIR__ . '/includes/schema.php';

// ---------------------------------------------------------------------
// SEO overrides
// ---------------------------------------------------------------------
tksr_seo_set([
    'title'       => 'Over TravelKit SR | Uw partner voor de Suriname Entry Fee',
    'description' => 'Leer TravelKit SR kennen: een Nederlands team dat u persoonlijk begeleidt bij de Suriname Entry Fee. Betrouwbaar, transparant en met een vaste prijs van € 59.',
    'canonical'   => tksr_url('about.php'),
    'keywords'    => 'over travelkit sr, suriname entry fee bedrijf, entry fee service nederland, suriname reisexperts, over ons travelkit',
]);

// ---------------------------------------------------------------------
// FAQ — kept here so schema.org FAQPage stays in sync with visible copy
// ---------------------------------------------------------------------
$faqs = [
    ['q' => 'Zijn jullie een officiële partij van de Surinaamse overheid?',
     'a' => 'Nee, wij zijn een onafhankelijk Nederlands serviceteam. Wij helpen u met het indienen van uw aanvraag bij de officiële Surinaamse Entry Fee-portal. De aanvraag zelf wordt beoordeeld door de Surinaamse autoriteiten.'],
    ['q' => 'Waar is TravelKit SR gevestigd?',
     'a' => 'TravelKitSR Ltd is een Nederlands bedrijf. Wij bedienen reizigers uit heel Nederland en zijn tijdens werkdagen bereikbaar via WhatsApp en e-mail.'],
    ['q' => 'Waarom zou ik jullie gebruiken in plaats van het zelf te regelen?',
     'a' => 'U kunt het zeker zelf doen. Maar één foutje in uw gegevens vertraagt uw aanvraag — en soms uw reis. Wij zorgen dat het in één keer goed gaat en dat u persoonlijk begeleid wordt bij vragen.'],
    ['q' => 'Hoe gaan jullie om met mijn persoonsgegevens?',
     'a' => 'Uw gegevens worden veilig en volledig AVG-conform verwerkt. Wij gebruiken ze uitsluitend om uw aanvraag te verzorgen en delen ze nooit met derden.'],
    ['q' => 'Kan ik jullie altijd bereiken?',
     'a' => 'Onze WhatsApp-ondersteuning is doorgaans tijdens Nederlandse kantooruren actief (maandag tot en met vrijdag). Buiten deze tijden ontvangt u zo snel mogelijk antwoord — vaak nog dezelfde avond.'],
    ['q' => 'Wat gebeurt er als mijn aanvraag wordt afgewezen?',
     'a' => 'In het zeldzame geval dat de Surinaamse autoriteiten uw aanvraag afwijzen, ontvangt u onze servicekosten volledig terug. Wij lichten de reden toe en helpen u met de vervolgstappen.'],
];

// ---------------------------------------------------------------------
// JSON-LD graph: Organization + WebSite + AboutPage + Breadcrumb + FAQPage
// ---------------------------------------------------------------------
tksr_schema_add(tksr_schema_organization());
tksr_schema_add(tksr_schema_website());
tksr_schema_add(tksr_schema_page(
    'AboutPage',
    'Over TravelKit SR',
    'Achtergrond, missie en werkwijze van TravelKit SR — het Nederlandse team dat reizigers helpt bij de Suriname Entry Fee aanvraag.',
    tksr_url('about.php')
));
tksr_schema_add(tksr_schema_breadcrumb([
    ['name' => 'Home',     'url' => tksr_url()],
    ['name' => 'Over ons', 'url' => tksr_url('about.php')],
]));
tksr_schema_add(tksr_schema_faq($faqs));

require_once __DIR__ . '/includes/header.php';
?>

<?php tksr_component('page-hero', [
    'eyebrow'    => 'Over TravelKit SR',
    'title'      => 'Uw Suriname Entry Fee, geregeld door mensen die het proces kennen',
    'subtitle'   => 'Wij zijn een Nederlands team dat gespecialiseerd is in de Suriname Entry Fee. Snel, persoonlijk en zonder verrassingen — zoals goede service in Nederland hoort te zijn.',
    'breadcrumb' => [
        ['name' => 'Home',     'url' => tksr_url()],
        ['name' => 'Over ons'],
    ],
]); ?>

<?php tksr_component('story'); ?>
<?php tksr_component('mission-vision'); ?>
<?php tksr_component('values'); ?>
<?php tksr_component('why-choose'); ?>
<?php tksr_component('how-we-help'); ?>
<?php tksr_component('trust-badges'); ?>
<?php tksr_component('faq-section', ['faqs' => $faqs]); ?>
<?php tksr_component('cta'); ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
