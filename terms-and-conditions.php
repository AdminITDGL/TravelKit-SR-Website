<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/seo.php';
require_once __DIR__ . '/includes/schema.php';

tksr_seo_set([
    'title'       => 'Algemene voorwaarden | TravelKit SR',
    'description' => 'De algemene voorwaarden van TravelKit SR — de spelregels van onze dienstverlening, uw rechten en onze verantwoordelijkheden.',
    'canonical'   => tksr_url('terms-and-conditions.php'),
    'robots'      => 'index, follow',
]);

tksr_schema_add(tksr_schema_organization());
tksr_schema_add(tksr_schema_website());
tksr_schema_add(tksr_schema_page('WebPage', 'Algemene voorwaarden — TravelKit SR', 'Voorwaarden voor het gebruik van de Suriname Entry Fee service van TravelKit SR.', tksr_url('terms-and-conditions.php')));
tksr_schema_add(tksr_schema_breadcrumb([
    ['name' => 'Home',                 'url' => tksr_url()],
    ['name' => 'Algemene voorwaarden', 'url' => tksr_url('terms-and-conditions.php')],
]));

require_once __DIR__ . '/includes/header.php';

$email = TKSR_EMAIL;
$waUrl = tksr_whatsapp_link();
$legal = TKSR_LEGAL_NAME;
$price = tksr_price();

$intro = <<<HTML
<p>Deze algemene voorwaarden gelden voor alle diensten van <strong>$legal</strong> (hierna 'TravelKit SR', 'wij'). Door gebruik te maken van onze service voor het aanvragen van de Suriname Entry Fee, gaat u akkoord met deze voorwaarden.</p>
<p>Wij hebben deze voorwaarden zo helder mogelijk geschreven, zodat u weet waar u aan toe bent — geen juridisch jargon zonder uitleg.</p>
HTML;

$sections = [
    ['title' => 'Definities', 'anchor' => 'definities', 'body' => <<<HTML
<p>In deze voorwaarden bedoelen wij met:</p>
<ul>
    <li><strong>TravelKit SR</strong> — $legal, aanbieder van de service.</li>
    <li><strong>Klant</strong> — de natuurlijke of rechtspersoon die de service afneemt.</li>
    <li><strong>Service</strong> — de begeleiding en het indienen van de Suriname Entry Fee-aanvraag door TravelKit SR namens de klant.</li>
    <li><strong>Entry Fee</strong> — de officiële inreisbijdrage die de Surinaamse autoriteiten heffen bij binnenkomst in Suriname.</li>
    <li><strong>Aanvraag</strong> — het geheel van gegevens en documenten dat wij namens u indienen bij de Surinaamse autoriteiten.</li>
</ul>
HTML],

    ['title' => 'Toepasselijkheid', 'anchor' => 'toepasselijkheid', 'body' => <<<HTML
<p>Deze voorwaarden zijn van toepassing op elke overeenkomst tussen TravelKit SR en de klant. Afwijkende afspraken gelden uitsluitend wanneer deze schriftelijk zijn bevestigd door TravelKit SR.</p>
HTML],

    ['title' => 'Totstandkoming van de overeenkomst', 'anchor' => 'overeenkomst', 'body' => <<<HTML
<p>De overeenkomst komt tot stand op het moment dat:</p>
<ul>
    <li>u ons via WhatsApp, e-mail of het contactformulier verzoekt om een Entry Fee-aanvraag te verzorgen, én</li>
    <li>wij de aanvraag bevestigen door u de betaalinformatie te sturen, én</li>
    <li>u de betaling voldoet.</li>
</ul>
<p>Alle communicatie kan via WhatsApp of e-mail plaatsvinden. Formele contracten op papier zijn niet vereist.</p>
HTML],

    ['title' => 'Prijs en betaling', 'anchor' => 'prijs', 'body' => <<<HTML
<p>Onze service kost <strong>$price per persoon</strong>. Dit bedrag is inclusief:</p>
<ul>
    <li>de officiële Entry Fee-bijdrage aan de Surinaamse autoriteiten;</li>
    <li>onze volledige service (aanvraag, controle, communicatie).</li>
</ul>
<p>Betaling gebeurt vooraf via een betaallink die wij u per e-mail sturen. Wij accepteren gangbare Nederlandse betaalmethoden zoals iDEAL. Uw aanvraag wordt pas ingediend nadat de betaling is voldaan.</p>
<p>Op verzoek versturen wij een factuur met btw-specificatie voor uw boekhouding.</p>
HTML],

    ['title' => 'Uitvoering van de dienst', 'anchor' => 'uitvoering', 'body' => <<<HTML
<p>Na ontvangst van uw betaling controleren wij uw gegevens handmatig en dienen wij uw aanvraag in bij de officiële Surinaamse Entry Fee-portal. Wij streven ernaar om aanvragen binnen één werkdag in te dienen.</p>
<p>De officiële bevestiging wordt door de Surinaamse autoriteiten uitgegeven. Wij sturen deze zo snel mogelijk aan u door zodra wij hem ontvangen. TravelKit SR is niet verantwoordelijk voor de doorlooptijd of het besluit van de Surinaamse autoriteiten zelf.</p>
HTML],

    ['title' => 'Verantwoordelijkheden van de klant', 'anchor' => 'verantwoordelijkheden-klant', 'body' => <<<HTML
<p>Voor een succesvolle aanvraag verwacht TravelKit SR van u:</p>
<ul>
    <li>dat u ons juiste, actuele en volledige informatie verstrekt;</li>
    <li>dat u tijdig een geldig paspoort en de gevraagde gegevens aanlevert;</li>
    <li>dat u wijzigingen in uw reisdata of paspoort tijdig meldt;</li>
    <li>dat u ons redelijkerwijs medewerking verleent bij het aanvraagproces.</li>
</ul>
<p>Onjuiste of te laat aangeleverde informatie kan de aanvraag vertragen of leiden tot afwijzing. In dat geval is TravelKit SR niet aansprakelijk.</p>
HTML],

    ['title' => 'Verantwoordelijkheden van TravelKit SR', 'anchor' => 'verantwoordelijkheden-travelkit', 'body' => <<<HTML
<p>TravelKit SR verplicht zich tegenover u om:</p>
<ul>
    <li>uw gegevens vertrouwelijk en veilig te behandelen;</li>
    <li>uw aanvraag zorgvuldig te controleren op fouten voordat wij deze indienen;</li>
    <li>uw aanvraag te verzorgen bij de Surinaamse autoriteiten;</li>
    <li>helder en tijdig te communiceren over de status van uw aanvraag;</li>
    <li>bereikbaar te blijven tot uw vertrekdatum voor eventuele vragen.</li>
</ul>
HTML],

    ['title' => 'Aansprakelijkheid', 'anchor' => 'aansprakelijkheid', 'body' => <<<HTML
<p>TravelKit SR is niet aansprakelijk voor:</p>
<ul>
    <li>afwijzingen door de Surinaamse autoriteiten;</li>
    <li>vertragingen veroorzaakt door onjuiste of onvolledige informatie van de klant;</li>
    <li>vertragingen of storingen bij de Surinaamse Entry Fee-portal;</li>
    <li>gevolgschade zoals gemiste vluchten, hotelboekingen of reisplannen;</li>
    <li>schade die niet in redelijkheid aan TravelKit SR kan worden toegerekend.</li>
</ul>
<p>Onze aansprakelijkheid is in alle gevallen beperkt tot maximaal de door u betaalde servicekosten.</p>
HTML],

    ['title' => 'Overmacht', 'anchor' => 'overmacht', 'body' => <<<HTML
<p>Bij overmacht zijn wij niet gehouden aan onze verplichtingen. Onder overmacht verstaan wij onder meer: technische storingen bij de Surinaamse portal, wijzigingen in Surinaamse wet- en regelgeving, natuurrampen, staking, oorlog, of overheidsmaatregelen die de dienstverlening onmogelijk maken.</p>
<p>Indien overmacht langer duurt dan een redelijke termijn kunnen beide partijen de overeenkomst ontbinden en wordt eventueel niet-geleverde service terugbetaald.</p>
HTML],

    ['title' => 'Herroepingsrecht', 'anchor' => 'herroepingsrecht', 'body' => <<<HTML
<p>Onze service betreft een digitale dienst die op uw verzoek direct wordt uitgevoerd. U gaat er bij opdracht mee akkoord dat de dienstverlening onmiddellijk start en dat u — zodra wij de aanvraag hebben ingediend — afstand doet van uw wettelijke herroepingsrecht van 14 dagen.</p>
<p>Zolang de aanvraag door ons nog niet is ingediend, kunt u kosteloos annuleren. In dat geval restitueren wij de door u betaalde servicekosten binnen 14 dagen. Zie ons volledige <a href="/refund-policy.php">restitutiebeleid</a>.</p>
HTML],

    ['title' => 'Klachten en geschillen', 'anchor' => 'klachten', 'body' => <<<HTML
<p>Heeft u een klacht? Meld deze zo snel mogelijk bij ons via <a href="mailto:$email">$email</a> of <a href="$waUrl" target="_blank" rel="noopener noreferrer">WhatsApp</a>. Wij nemen elke klacht serieus en reageren binnen 14 dagen met een voorstel tot oplossing.</p>
<p>Komen wij er samen niet uit? Dan kunt u het geschil voorleggen aan de bevoegde Nederlandse rechter.</p>
HTML],

    ['title' => 'Toepasselijk recht', 'anchor' => 'toepasselijk-recht', 'body' => <<<HTML
<p>Op alle overeenkomsten tussen TravelKit SR en de klant is uitsluitend Nederlands recht van toepassing. Geschillen worden voorgelegd aan de bevoegde Nederlandse rechter.</p>
HTML],
];
?>

<?php tksr_component('page-hero', [
    'eyebrow'    => 'Juridisch',
    'title'      => 'Algemene voorwaarden',
    'subtitle'   => 'De spelregels van onze dienstverlening — helder, eerlijk en zonder verstopte clausules.',
    'breadcrumb' => [
        ['name' => 'Home', 'url' => tksr_url()],
        ['name' => 'Algemene voorwaarden'],
    ],
    'secondary_cta_url'   => tksr_url('refund-policy.php'),
    'secondary_cta_label' => 'Naar restitutiebeleid',
]); ?>

<?php tksr_component('legal-content', [
    'intro'        => $intro,
    'sections'     => $sections,
    'last_updated' => '2 juli 2026',
]); ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
