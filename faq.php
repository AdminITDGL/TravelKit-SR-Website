<?php
/**
 * TravelKit SR — Veelgestelde vragen.
 * Central FAQ page. All content categorised for scannability + SEO topical depth.
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/seo.php';
require_once __DIR__ . '/includes/schema.php';

tksr_seo_set([
    'title'       => 'Veelgestelde vragen | Suriname Entry Fee | TravelKit SR',
    'description' => 'Alle antwoorden over de Suriname Entry Fee — aanvraag, prijs, verwerking, documenten, restitutie en meer. 39 vragen beantwoord in duidelijk Nederlands.',
    'canonical'   => tksr_url('faq.php'),
    'keywords'    => 'veelgestelde vragen suriname entry fee, faq suriname reis, entry fee vragen, suriname entry fee uitleg, suriname reisdocumenten faq',
]);

// ---------------------------------------------------------------------
// FAQ content — 10 categories, 39 questions total.
// Same array is reused for visible copy AND the FAQPage JSON-LD schema.
// ---------------------------------------------------------------------
$groups = [
    [
        'title'  => 'Algemeen',
        'anchor' => 'algemeen',
        'icon'   => 'fa-solid fa-circle-info',
        'faqs'   => [
            ['q' => 'Wat doet TravelKit SR precies?',
             'a' => 'TravelKit SR is een Nederlands serviceteam dat reizigers helpt bij het correct aanvragen van de Suriname Entry Fee. Wij nemen het uitzoekwerk over: gegevens controleren, aanvraag indienen bij de Surinaamse autoriteiten en persoonlijke begeleiding tot uw vertrek.'],
            ['q' => 'Is TravelKit SR een officiële partij van de Surinaamse overheid?',
             'a' => 'Nee. Wij zijn een onafhankelijk Nederlands bedrijf. Wij helpen u met het indienen van uw aanvraag bij de officiële Surinaamse Entry Fee-portal. De aanvraag zelf wordt beoordeeld door de Surinaamse autoriteiten.'],
            ['q' => 'In welke taal is de service beschikbaar?',
             'a' => 'Onze volledige service is in het Nederlands. Van eerste bericht tot bevestiging communiceren wij in uw eigen taal — geen taalbarrière, geen misverstanden.'],
            ['q' => 'Kan ik ook telefonisch contact opnemen?',
             'a' => 'Onze voorkeur is WhatsApp of e-mail, omdat wij dan direct antwoord kunnen geven en uw gegevens veilig kunnen ontvangen. Voor complexe vragen plannen wij op verzoek graag een telefonisch overleg.'],
        ],
    ],
    [
        'title'  => 'Entry Fee',
        'anchor' => 'entry-fee',
        'icon'   => 'fa-solid fa-passport',
        'faqs'   => [
            ['q' => 'Wat is de Suriname Entry Fee?',
             'a' => 'De Entry Fee is een verplichte inreisbijdrage van € 59 die iedere reiziger vanaf 12 jaar aan de Surinaamse autoriteiten betaalt vóór of bij binnenkomst in Suriname. De aanvraag moet vooraf online worden ingediend.'],
            ['q' => 'Waarom bestaat de Entry Fee?',
             'a' => 'De opbrengst wordt gebruikt voor het onderhoud van toeristische voorzieningen, natuurbeheer en luchthavenfaciliteiten in Suriname. Het is onderdeel van het bredere toeristisch beleid van het land.'],
            ['q' => 'Is de Entry Fee een visum?',
             'a' => 'Nee, het is een aparte inreisbijdrage. Nederlanders hebben voor een toeristisch bezoek doorgaans geen apart visum nodig, maar de Entry Fee is wél verplicht. Voor lange verblijven of specifieke doeleinden gelden andere regels.'],
            ['q' => 'Wanneer moet de Entry Fee betaald worden?',
             'a' => 'Vóór uw inreis in Suriname. Zonder een geldige bevestiging kan de toegang bij aankomst worden geweigerd. Wij regelen de betaling als onderdeel van uw aanvraag.'],
        ],
    ],
    [
        'title'  => 'Voor wie',
        'anchor' => 'voor-wie',
        'icon'   => 'fa-solid fa-users',
        'faqs'   => [
            ['q' => 'Wie heeft de Entry Fee nodig?',
             'a' => 'Toeristen, zakenreizigers en familiebezoekers vanaf 12 jaar hebben de Entry Fee nodig bij inreis in Suriname. Het geldt voor de meeste bezoekers uit Nederland.'],
            ['q' => 'Zijn kinderen vrijgesteld?',
             'a' => 'Ja, kinderen jonger dan 12 jaar zijn vrijgesteld van de Entry Fee. Voor kinderen vanaf 12 jaar is een eigen aanvraag verplicht.'],
            ['q' => 'Ik heb een Surinaams paspoort — moet ik betalen?',
             'a' => 'Houders van een geldig Surinaams paspoort zijn doorgaans vrijgesteld. Twijfelt u of dit ook voor uw situatie geldt? Stuur ons een bericht en wij controleren het specifiek voor u.'],
            ['q' => 'Geldt de Entry Fee ook voor transit-reizigers?',
             'a' => 'Voor een korte tussenlanding zonder Suriname binnen te gaan geldt de Entry Fee doorgaans niet. Verlaat u de luchthaven of blijft u langer op Surinaams grondgebied, dan is de aanvraag wél verplicht.'],
        ],
    ],
    [
        'title'  => 'Documenten',
        'anchor' => 'documenten',
        'icon'   => 'fa-solid fa-folder-open',
        'faqs'   => [
            ['q' => 'Welke documenten heb ik nodig?',
             'a' => 'Een geldig paspoort (nog geldig bij aankomst in Suriname), uw reisdata, uw e-mailadres en een duidelijke foto van de informatiepagina van uw paspoort.'],
            ['q' => 'Hoe moet ik de paspoortfoto aanleveren?',
             'a' => 'Een goed leesbare foto van de informatiepagina — alle vier de hoeken zichtbaar, geen weerspiegeling of vlekken. U kunt de foto veilig sturen via WhatsApp of e-mail.'],
            ['q' => 'Heb ik mijn vliegticket nodig voor de aanvraag?',
             'a' => 'Handig, maar niet altijd verplicht. Vluchtgegevens versnellen soms de verwerking, maar wij kunnen ook zonder een reeds geboekt ticket aan de slag met uw aanvraag.'],
            ['q' => 'Moet mijn paspoort nog een bepaalde tijd geldig zijn?',
             'a' => 'Uw paspoort moet minimaal geldig zijn op de datum van aankomst in Suriname. Wij adviseren een geldigheid van minstens zes maanden vanaf uw vertrekdatum om onverwachte problemen te voorkomen.'],
        ],
    ],
    [
        'title'  => 'Verwerkingstijd',
        'anchor' => 'verwerkingstijd',
        'icon'   => 'fa-solid fa-clock',
        'faqs'   => [
            ['q' => 'Hoe lang duurt de aanvraag?',
             'a' => 'Meestal dienen wij uw aanvraag binnen één werkdag in. De officiële bevestiging ontvangt u vaak dezelfde dag per e-mail.'],
            ['q' => 'Wanneer kan ik het beste aanvragen?',
             'a' => 'Tussen 5 en 14 dagen voor vertrek is ideaal. Zo is er tijd voor eventuele aanvullingen zonder dat u onder tijdsdruk staat.'],
            ['q' => 'Kan ik ook op de dag zelf aanvragen?',
             'a' => 'Vaak wel, maar dat hangt af van de verwerkingscapaciteit op dat moment. Stuur direct een WhatsApp-bericht met uw vertrektijd — wij zijn eerlijk over wat haalbaar is.'],
            ['q' => 'Hoe weet ik dat mijn aanvraag geregeld is?',
             'a' => 'Zodra u de officiële bevestiging per e-mail ontvangt, is uw aanvraag rond. Wij informeren u zodra deze binnen is en houden u tussentijds op de hoogte via WhatsApp.'],
        ],
    ],
    [
        'title'  => 'Betaling',
        'anchor' => 'betaling',
        'icon'   => 'fa-solid fa-credit-card',
        'faqs'   => [
            ['q' => 'Hoe betaal ik voor de service?',
             'a' => 'Wij versturen na uw aanvraag een betaallink per e-mail. U betaalt eenvoudig via iDEAL of een andere gangbare Nederlandse betaalmethode.'],
            ['q' => 'Wanneer moet ik betalen?',
             'a' => 'U betaalt voordat wij uw aanvraag officieel indienen. Zo weet u zeker dat alles rond is en kunnen wij direct aan de slag.'],
            ['q' => 'Kan ik ook per factuur betalen?',
             'a' => 'Op verzoek versturen wij een factuur — handig voor bedrijven of zakenreizigers. Vermeld dit gewoon bij uw aanvraag en wij regelen het.'],
            ['q' => 'Is betaling in termijnen mogelijk?',
             'a' => 'Omdat het om een eenmalige aanvraag gaat, werken wij niet met termijnbetalingen. U betaalt éénmalig € 59 per persoon, inclusief onze service.'],
        ],
    ],
    [
        'title'  => 'Restitutie',
        'anchor' => 'restitutie',
        'icon'   => 'fa-solid fa-rotate-left',
        'faqs'   => [
            ['q' => 'Krijg ik mijn geld terug als ik mijn reis annuleer?',
             'a' => 'De officiële Entry Fee-bijdrage kan doorgaans niet worden terugbetaald zodra deze is ingediend. Als uw aanvraag door ons nog niet is ingediend, kunnen wij onze servicekosten wel restitueren. Bekijk ons volledige restitutiebeleid voor de exacte voorwaarden.'],
            ['q' => 'Wat gebeurt er als mijn aanvraag wordt afgewezen?',
             'a' => 'In het zeldzame geval van afwijzing ontvangt u onze servicekosten volledig terug. Wij lichten de reden toe en helpen u met de vervolgstappen, zoals het corrigeren van gegevens en het opnieuw indienen.'],
            ['q' => 'Kan ik mijn aanvraag wijzigen na indiening?',
             'a' => 'Kleine wijzigingen zoals de reisdatum kunnen soms worden aangepast. Neem direct contact op via WhatsApp zodat wij snel kunnen handelen — hoe eerder u het meldt, hoe meer opties er zijn.'],
        ],
    ],
    [
        'title'  => 'Reisvereisten',
        'anchor' => 'reisvereisten',
        'icon'   => 'fa-solid fa-plane',
        'faqs'   => [
            ['q' => 'Heb ik naast de Entry Fee ook een visum nodig?',
             'a' => 'Voor een toeristisch bezoek doorgaans niet, maar dit hangt af van uw nationaliteit, verblijfsduur en reisdoel. Bij twijfel helpen wij u graag om dit te controleren.'],
            ['q' => 'Zijn er verplichte vaccinaties?',
             'a' => 'Suriname kan afhankelijk van uw reisplan (bijvoorbeeld het binnenland) specifieke vaccinaties adviseren. Raadpleeg het GGD-reisadvies of uw huisarts voor de actuele informatie die past bij uw reis.'],
            ['q' => 'Moet ik een reisverzekering hebben?',
             'a' => 'Een reisverzekering is niet verplicht voor de Entry Fee, maar wij raden dit sterk aan — vooral vanwege eventuele medische zorg tijdens uw verblijf.'],
            ['q' => 'Wat neem ik mee naar de luchthaven?',
             'a' => 'Uw paspoort, de bevestiging van de Entry Fee (uitgeprint of digitaal), uw vliegticket en eventuele bewijsstukken van uw verblijf zoals een hotelboeking.'],
        ],
    ],
    [
        'title'  => 'Paspoort',
        'anchor' => 'paspoort',
        'icon'   => 'fa-solid fa-book',
        'faqs'   => [
            ['q' => 'Wat als mijn paspoort binnenkort verloopt?',
             'a' => 'Uw paspoort moet minimaal geldig zijn tot uw aankomstdatum in Suriname. Wij adviseren een geldigheid van zes maanden of langer om zeker te zijn dat er geen problemen ontstaan bij vertrek of aankomst.'],
            ['q' => 'Kan ik met een identiteitskaart naar Suriname reizen?',
             'a' => 'Nee. Voor een reis naar Suriname is een geldig paspoort verplicht — een Nederlandse identiteitskaart is niet voldoende.'],
            ['q' => 'Wat als ik een nieuw paspoort krijg na de aanvraag?',
             'a' => 'Neem direct contact op. Uw Entry Fee moet in dat geval worden aangepast aan het nieuwe paspoortnummer om problemen bij aankomst te voorkomen.'],
            ['q' => 'Hoe stuur ik veilig een foto van mijn paspoort?',
             'a' => 'Wij ontvangen graag een duidelijke foto via WhatsApp of e-mail. Uw gegevens worden versleuteld verwerkt en uitsluitend gebruikt voor uw aanvraag — nooit gedeeld met derden.'],
        ],
    ],
    [
        'title'  => 'Klantenservice',
        'anchor' => 'klantenservice',
        'icon'   => 'fa-solid fa-headset',
        'faqs'   => [
            ['q' => 'Wanneer zijn jullie bereikbaar?',
             'a' => 'Onze WhatsApp-ondersteuning is doorgaans actief tijdens Nederlandse kantooruren (maandag tot en met vrijdag). Buiten deze tijden ontvangt u zo snel mogelijk antwoord — vaak nog dezelfde avond.'],
            ['q' => 'Hoe snel krijg ik antwoord?',
             'a' => 'Via WhatsApp doorgaans binnen 30 minuten tijdens werkdagen. E-mails beantwoorden wij binnen één werkdag.'],
            ['q' => 'Bij wie kan ik terecht na mijn vertrek?',
             'a' => 'Wij blijven bereikbaar tot uw vertrekdatum. Loopt u tijdens uw reis nog tegen een vraag aan? Stuur ons gerust een bericht — wij helpen waar wij kunnen.'],
            ['q' => 'Kan ik zonder aanvraag alleen een vraag stellen?',
             'a' => 'Zeker. Wij beantwoorden vragen kosteloos, ook als u nog niet zeker weet of u onze service wilt gebruiken. Duidelijkheid vooraf is voor iedereen prettig.'],
        ],
    ],
];

// ---------------------------------------------------------------------
// Flatten for the FAQPage schema (Google reads mainEntity).
// ---------------------------------------------------------------------
$allFaqs = [];
foreach ($groups as $g) {
    foreach ($g['faqs'] as $f) {
        $allFaqs[] = $f;
    }
}

// ---------------------------------------------------------------------
// JSON-LD graph
// ---------------------------------------------------------------------
tksr_schema_add(tksr_schema_organization());
tksr_schema_add(tksr_schema_website());
tksr_schema_add(tksr_schema_breadcrumb([
    ['name' => 'Home',               'url' => tksr_url()],
    ['name' => 'Veelgestelde vragen','url' => tksr_url('faq.php')],
]));
tksr_schema_add(tksr_schema_faq($allFaqs));

require_once __DIR__ . '/includes/header.php';
?>

<?php tksr_component('page-hero', [
    'eyebrow'       => 'Veelgestelde vragen',
    'title'         => 'Alles over de Suriname Entry Fee — beantwoord',
    'subtitle'      => 'Duidelijke antwoorden op de meest gestelde vragen over de Entry Fee, uw aanvraag en onze werkwijze. Vindt u uw vraag niet? Stel hem persoonlijk via WhatsApp.',
    'breadcrumb'    => [
        ['name' => 'Home', 'url' => tksr_url()],
        ['name' => 'Veelgestelde vragen'],
    ],
    'trust_bullets' => [
        '39 antwoorden verdeeld over 10 categorieën',
        'Persoonlijke hulp via WhatsApp',
        'Volledig in het Nederlands',
        'Altijd bereikbaar tot uw vertrek',
    ],
]); ?>

<?php tksr_component('faq-groups', ['groups' => $groups]); ?>
<?php tksr_component('trust-badges'); ?>
<?php tksr_component('cta'); ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
