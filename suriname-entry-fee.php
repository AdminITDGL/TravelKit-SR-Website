<?php
/**
 * TravelKit SR — Suriname Entry Fee landing page.
 * Primary SEO target + Google Ads landing page.
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/seo.php';
require_once __DIR__ . '/includes/schema.php';

// ---------------------------------------------------------------------
// SEO overrides — title/desc tuned for CTR at the € 59 + speed + NL angle
// ---------------------------------------------------------------------
tksr_seo_set([
    'title'       => 'Suriname Entry Fee aanvragen | Snel & persoonlijk vanaf € 59',
    'description' => 'Regel uw Suriname Entry Fee via TravelKit SR. Persoonlijke Nederlandse begeleiding, bevestiging binnen 1 werkdag, vast tarief van € 59 per persoon.',
    'canonical'   => tksr_url('suriname-entry-fee.php'),
    'keywords'    => 'suriname entry fee, suriname entry fee aanvragen, entry fee suriname, suriname inreisbijdrage, suriname reisdocumenten, suriname toeristenkaart, suriname aanvraag, entry fee suriname prijs, entry fee suriname nederland',
]);

// ---------------------------------------------------------------------
// FAQs (17) — kept here so schema.org FAQPage matches visible copy
// ---------------------------------------------------------------------
$faqs = [
    ['q' => 'Wat is de Suriname Entry Fee precies?',
     'a' => 'De Entry Fee is een verplichte inreisbijdrage van € 59 die iedere reiziger vanaf 12 jaar aan de Surinaamse autoriteiten betaalt vóór of bij binnenkomst. De aanvraag verloopt via een officiële online portal. TravelKit SR verzorgt deze aanvraag voor u — inclusief het bedrag, dus geen aparte betaling naderhand.'],
    ['q' => 'Voor wie is de Entry Fee verplicht?',
     'a' => 'De Entry Fee geldt voor toeristen en zakenreizigers vanaf 12 jaar die Suriname binnenkomen. Kinderen jonger dan 12 zijn vrijgesteld. Personen met bepaalde nationaliteits- of verblijfsstatussen kunnen uitgezonderd zijn — wij helpen u graag controleren of het ook voor u geldt.'],
    ['q' => 'Wat kost de Suriname Entry Fee via TravelKit SR?',
     'a' => 'Bij TravelKit SR betaalt u € 59 per persoon. Dit bedrag is inclusief de officiële Entry Fee-bijdrage én onze volledige service: aanvraag, controle en persoonlijke begeleiding. Geen abonnement, geen verborgen kosten.'],
    ['q' => 'Hoe lang duurt de aanvraag?',
     'a' => 'Meestal dienen wij uw aanvraag binnen één werkdag in. U ontvangt de bevestiging vaak dezelfde dag per e-mail. Wij adviseren om minstens 5 werkdagen vóór vertrek contact op te nemen zodat er ruimte is voor aanvullingen of controlevragen.'],
    ['q' => 'Welke documenten heb ik nodig?',
     'a' => 'U levert een geldig paspoort aan (nog geldig bij aankomst in Suriname), uw reisdata, uw e-mailadres en een duidelijke foto van de informatiepagina van uw paspoort. Vluchtgegevens zijn handig maar niet altijd verplicht.'],
    ['q' => 'Wanneer moet ik de Entry Fee aanvragen?',
     'a' => 'Zo vroeg mogelijk. Praktisch gezien is 5 tot 14 dagen voor vertrek ideaal. Ook last-minute aanvragen kunnen wij vaak nog helpen — neem in dat geval direct contact op via WhatsApp voor de mogelijkheden.'],
    ['q' => 'Hoe ontvang ik mijn bevestiging?',
     'a' => 'U ontvangt de officiële bevestiging per e-mail. Print deze uit of bewaar hem op uw telefoon. Bij aankomst in Suriname toont u de bevestiging als hier om gevraagd wordt.'],
    ['q' => 'Is de Entry Fee hetzelfde als een visum?',
     'a' => 'Nee. De Entry Fee is een aparte inreisbijdrage, geen visum. Nederlanders hebben voor een toeristisch bezoek doorgaans geen apart visum nodig, maar de Entry Fee is wél verplicht. Voor lange verblijven of specifieke doeleinden gelden andere regels — wij helpen u bij twijfel.'],
    ['q' => 'Wat als mijn aanvraag wordt afgewezen?',
     'a' => 'In het zeldzame geval dat de Surinaamse autoriteiten uw aanvraag afwijzen, ontvangt u onze servicekosten volledig terug. Wij lichten de reden toe en helpen u met de vervolgstappen — bijvoorbeeld het corrigeren van gegevens en het opnieuw indienen.'],
    ['q' => 'Kunnen kinderen ook een Entry Fee aanvragen?',
     'a' => 'Ja. Kinderen vanaf 12 jaar hebben een eigen Entry Fee nodig. Kinderen jonger dan 12 zijn vrijgesteld. Wij regelen ook aanvragen voor gezinnen tegelijk — één contactmoment, alles in één keer geregeld.'],
    ['q' => 'Kan ik de Entry Fee ook zelf aanvragen?',
     'a' => 'Ja, dat kan via de officiële online portal van de Surinaamse autoriteiten. Wat wij toevoegen is persoonlijke controle, foutcorrectie en Nederlandstalige begeleiding — zodat u niet zelf hoeft uit te zoeken hoe het proces werkt en zeker weet dat uw aanvraag klopt.'],
    ['q' => 'Wat gebeurt er met mijn persoonsgegevens?',
     'a' => 'Uw gegevens worden versleuteld verwerkt en uitsluitend gebruikt voor uw Entry Fee-aanvraag. Wij delen ze nooit met derden buiten de Surinaamse autoriteiten en verwerken alles volledig AVG-conform.'],
    ['q' => 'Ik reis binnen 48 uur — kunt u nog helpen?',
     'a' => 'Vaak wel. Stuur direct een bericht via WhatsApp met uw reisgegevens. Wij bekijken meteen wat mogelijk is en communiceren eerlijk over de haalbaarheid — geen valse hoop.'],
    ['q' => 'Is er een terugbetaling als ik mijn reis annuleer?',
     'a' => 'De officiële Entry Fee-bijdrage kan doorgaans niet worden terugbetaald zodra deze is ingediend bij de Surinaamse autoriteiten. Als uw aanvraag door ons nog niet is ingediend, kunnen wij onze servicekosten wel restitueren. Bekijk ons volledige restitutiebeleid voor de exacte voorwaarden.'],
    ['q' => 'Kan ik een groep of gezin in één keer aanmelden?',
     'a' => 'Zeker. Wij verwerken meerdere personen tegelijk in één aanvraagproces. U hoeft niet iedere persoon apart bij ons te melden — één contactpersoon en één set gegevens is voldoende. Zo bespaart u tijd en houdt u het overzicht.'],
    ['q' => 'Werkt TravelKit SR ook voor zakenreizigers?',
     'a' => 'Ja. Zakenreizigers hebben dezelfde Entry Fee-verplichting als toeristen. Wij regelen aanvragen voor individuele zakenreizen én voor bedrijven met meerdere medewerkers — inclusief factuur op bedrijfsnaam.'],
    ['q' => 'Ontvang ik een factuur voor mijn boekhouding?',
     'a' => 'Ja, op verzoek versturen wij een factuur inclusief btw-specificatie per e-mail. Vermeld dit gewoon bij uw aanvraag via WhatsApp of het contactformulier — wij zorgen dat u de factuur binnen enkele werkdagen ontvangt.'],
];

// ---------------------------------------------------------------------
// JSON-LD graph: Organization + WebSite + Service + Breadcrumb + FAQPage
// ---------------------------------------------------------------------
tksr_schema_add(tksr_schema_organization());
tksr_schema_add(tksr_schema_website());
tksr_schema_add(tksr_schema_service(
    'Suriname Entry Fee aanvraag',
    'Persoonlijke begeleiding bij het aanvragen van de Suriname Entry Fee. Inclusief handmatige controle van uw gegevens, officiële indiening en bevestiging per e-mail.',
    TKSR_PRICE
));
tksr_schema_add(tksr_schema_breadcrumb([
    ['name' => 'Home',               'url' => tksr_url()],
    ['name' => 'Suriname Entry Fee', 'url' => tksr_url('suriname-entry-fee.php')],
]));
tksr_schema_add(tksr_schema_faq($faqs));

require_once __DIR__ . '/includes/header.php';

// ---------------------------------------------------------------------
// Page-specific content for reusable components
// ---------------------------------------------------------------------
$whyItems = [
    ['icon' => 'fa-solid fa-shield-halved', 'title' => 'Fouten voorkomen',         'text' => 'Wij controleren elke aanvraag handmatig op typefouten en verkeerde gegevens.'],
    ['icon' => 'fa-solid fa-bolt',          'title' => 'Snelle verwerking',        'text' => 'Uw aanvraag wordt doorgaans binnen één werkdag ingediend.'],
    ['icon' => 'fa-solid fa-language',      'title' => 'Nederlandstalige service', 'text' => 'Volledig in het Nederlands, van eerste bericht tot bevestiging.'],
    ['icon' => 'fa-solid fa-tag',           'title' => 'Vaste, transparante prijs','text' => '€ 59 per persoon inclusief onze service. Geen verborgen kosten.'],
    ['icon' => 'fa-brands fa-whatsapp',     'title' => 'Directe WhatsApp-hulp',    'text' => 'Vragen tijdens uw reis? Wij blijven bereikbaar tot uw vertrek.'],
    ['icon' => 'fa-solid fa-user-check',    'title' => 'Ervaring met het proces',  'text' => 'Wij kennen de Surinaamse portal en regels — geen verrassingen.'],
];

$processSteps = [
    ['icon' => 'fa-solid fa-comments',        'title' => 'U neemt contact op',        'text' => 'Via WhatsApp of het contactformulier. Vertel ons wanneer u reist.'],
    ['icon' => 'fa-solid fa-passport',        'title' => 'U levert uw gegevens aan',  'text' => 'Foto van uw paspoort en enkele reisgegevens — wij vragen alleen wat nodig is.'],
    ['icon' => 'fa-solid fa-clipboard-check', 'title' => 'Wij controleren alles',     'text' => 'Ons team controleert uw gegevens handmatig op juistheid en volledigheid.'],
    ['icon' => 'fa-solid fa-file-signature',  'title' => 'Wij dienen de aanvraag in', 'text' => 'Officiële indiening bij de Surinaamse autoriteiten — u hoeft niets te doen.'],
    ['icon' => 'fa-solid fa-plane-departure', 'title' => 'U bent klaar voor vertrek', 'text' => 'U ontvangt de officiële bevestiging per e-mail. Wij blijven bereikbaar tot uw reis.'],
];

$pricingIncluded = [
    'Volledige aanvraag door ons team',
    'Handmatige controle van uw gegevens en documenten',
    'Persoonlijke begeleiding via WhatsApp',
    'Officiële bevestiging per e-mail',
    'Ondersteuning tot uw vertrekdatum',
    'Ook voor gezinnen en groepen',
    'Inclusief de officiële Entry Fee-bijdrage aan Suriname',
];

$pricingExcluded = [
    'Vluchttickets naar Suriname',
    'Verblijfaccommodatie en overige reisboekingen',
    'Reisverzekering',
    'Extra visa of vergunningen buiten de standaard Entry Fee',
];
?>

<?php tksr_component('page-hero', [
    'eyebrow'       => 'Officiële Suriname Entry Fee aanvraag',
    'title'         => 'Suriname Entry Fee aanvragen — snel, foutloos en persoonlijk',
    'subtitle'      => 'Wij verzorgen uw aanvraag persoonlijk via WhatsApp. Van eerste vraag tot officiële bevestiging: één contactpersoon, één vast tarief, geen onduidelijkheid.',
    'breadcrumb'    => [
        ['name' => 'Home', 'url' => tksr_url()],
        ['name' => 'Suriname Entry Fee'],
    ],
    'trust_bullets' => [
        'Vast tarief van € 59 per persoon',
        'Bevestiging binnen 1 werkdag',
        'Volledig in het Nederlands',
        'Persoonlijke WhatsApp-begeleiding',
    ],
]); ?>

<?php tksr_component('entry-fee-what'); ?>
<?php tksr_component('entry-fee-who'); ?>
<?php tksr_component('why-choose', ['items' => $whyItems]); ?>
<?php tksr_component('how-we-help', ['steps' => $processSteps]); ?>
<?php tksr_component('documents'); ?>
<?php tksr_component('processing-time'); ?>
<?php tksr_component('pricing', ['included' => $pricingIncluded, 'excluded' => $pricingExcluded]); ?>
<?php tksr_component('trust-badges'); ?>
<?php tksr_component('faq-section', ['faqs' => $faqs]); ?>
<?php tksr_component('cta'); ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
