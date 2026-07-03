<?php
/**
 * TravelKit SR — Contact page.
 * Two conversion paths: WhatsApp (primary) + contact form (secondary).
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/seo.php';
require_once __DIR__ . '/includes/schema.php';

tksr_seo_set([
    'title'       => 'Contact | Neem contact op met TravelKit SR | Suriname Entry Fee',
    'description' => 'Contact met TravelKit SR: WhatsApp, e-mail of contactformulier. Doorgaans binnen 30 minuten antwoord tijdens kantooruren. Persoonlijk en Nederlandstalig.',
    'canonical'   => tksr_url('contact.php'),
    'keywords'    => 'contact travelkit sr, suriname entry fee contact, whatsapp suriname entry fee, contactformulier suriname reis',
]);

// FAQ preview — contact-focused
$faqs = [
    ['q' => 'Hoe snel krijg ik antwoord?',
     'a' => 'Via WhatsApp doorgaans binnen 30 minuten tijdens werkdagen. E-mails en berichten via het contactformulier beantwoorden wij binnen één werkdag.'],
    ['q' => 'Kan ik ook in het weekend contact opnemen?',
     'a' => 'Zaterdag zijn wij bereikbaar van 10:00 tot 14:00. Op zondag is ons kantoor gesloten, maar WhatsApp-berichten worden gemonitord en zo snel mogelijk beantwoord.'],
    ['q' => 'Wat gebeurt er met mijn gegevens?',
     'a' => 'Uw gegevens worden versleuteld verwerkt en uitsluitend gebruikt om uw vraag te beantwoorden. Wij delen ze nooit met derden en handelen volledig AVG-conform.'],
    ['q' => 'Kan ik ook bellen in plaats van chatten?',
     'a' => 'Onze voorkeur ligt bij WhatsApp of e-mail voor directe verwerking. Voor complexe vragen plannen wij op verzoek graag een telefonisch overleg.'],
    ['q' => 'Werken jullie ook voor bedrijven?',
     'a' => 'Ja. Wij regelen aanvragen voor individuele zakenreizigers én voor bedrijven met meerdere medewerkers, inclusief facturatie op bedrijfsnaam.'],
    ['q' => 'Kunnen jullie met spoed helpen?',
     'a' => 'Vaak wel. Stuur direct een WhatsApp-bericht met uw vertrektijd — wij bekijken meteen wat haalbaar is en zijn eerlijk over de mogelijkheden.'],
];

// ---------------------------------------------------------------------
// JSON-LD graph: Organization + LocalBusiness + ContactPage + Breadcrumb + FAQPage
// ---------------------------------------------------------------------
tksr_schema_add(tksr_schema_organization());
tksr_schema_add(tksr_schema_local_business());
tksr_schema_add(tksr_schema_page(
    'ContactPage',
    'Contact — TravelKit SR',
    'Neem contact op met TravelKit SR via WhatsApp, e-mail of contactformulier voor uw Suriname Entry Fee aanvraag.',
    tksr_url('contact.php')
));
tksr_schema_add(tksr_schema_breadcrumb([
    ['name' => 'Home',    'url' => tksr_url()],
    ['name' => 'Contact', 'url' => tksr_url('contact.php')],
]));
tksr_schema_add(tksr_schema_faq($faqs));

require_once __DIR__ . '/includes/header.php';
?>

<?php tksr_component('page-hero', [
    'eyebrow'    => 'Contact',
    'title'      => 'Wij denken graag met u mee',
    'subtitle'   => 'Vraag uw Suriname Entry Fee aan, stel een vraag of laat ons met u meedenken over uw reis. Wij zijn snel bereikbaar via WhatsApp of het contactformulier.',
    'breadcrumb' => [
        ['name' => 'Home', 'url' => tksr_url()],
        ['name' => 'Contact'],
    ],
    'primary_cta_url'     => tksr_whatsapp_link(),
    'primary_cta_label'   => 'Direct via WhatsApp',
    'secondary_cta_url'   => '#contactformulier',
    'secondary_cta_label' => 'Naar contactformulier',
    'trust_bullets' => [
        'Antwoord doorgaans binnen 30 minuten',
        'Persoonlijk contact, geen chatbots',
        'Nederlandstalig team',
        'AVG-conform en versleuteld',
    ],
]); ?>

<?php tksr_component('contact-channels'); ?>
<?php tksr_component('contact-form'); ?>
<?php tksr_component('business-hours'); ?>
<?php tksr_component('service-region'); ?>
<?php tksr_component('office-map'); ?>
<?php tksr_component('faq-section', ['faqs' => $faqs]); ?>
<?php tksr_component('trust-badges'); ?>
<?php tksr_component('cta'); ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
