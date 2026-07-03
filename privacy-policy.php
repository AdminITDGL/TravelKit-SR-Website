<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/seo.php';
require_once __DIR__ . '/includes/schema.php';

tksr_seo_set([
    'title'       => 'Privacybeleid | TravelKit SR',
    'description' => 'Ons privacybeleid legt uit welke persoonsgegevens wij verwerken, waarvoor wij ze gebruiken en welke rechten u heeft onder de AVG.',
    'canonical'   => tksr_url('privacy-policy.php'),
    'robots'      => 'index, follow',
]);

tksr_schema_add(tksr_schema_organization());
tksr_schema_add(tksr_schema_website());
tksr_schema_add(tksr_schema_page('WebPage', 'Privacybeleid — TravelKit SR', 'Overzicht van hoe TravelKit SR persoonsgegevens verwerkt onder de AVG.', tksr_url('privacy-policy.php')));
tksr_schema_add(tksr_schema_breadcrumb([
    ['name' => 'Home',         'url' => tksr_url()],
    ['name' => 'Privacybeleid','url' => tksr_url('privacy-policy.php')],
]));

require_once __DIR__ . '/includes/header.php';

$email = TKSR_EMAIL;
$waUrl = tksr_whatsapp_link();
$legal = TKSR_LEGAL_NAME;

$intro = <<<HTML
<p><strong>$legal</strong> (hierna 'TravelKit SR', 'wij', 'ons') hecht groot belang aan uw privacy. Op deze pagina leest u welke persoonsgegevens wij verzamelen wanneer u onze website gebruikt of onze service afneemt, waarvoor wij deze gegevens gebruiken en welke rechten u heeft onder de Algemene verordening gegevensbescherming (AVG).</p>
<p>Dit privacybeleid geldt voor alle bezoekers en klanten van travelkitsr.nl.</p>
HTML;

$sections = [
    ['title' => 'Wie zijn wij', 'anchor' => 'wie-zijn-wij', 'body' => <<<HTML
<p>De verantwoordelijke voor de verwerking van uw persoonsgegevens is:</p>
<ul>
    <li><strong>$legal</strong></li>
    <li>E-mail: <a href="mailto:$email">$email</a></li>
    <li>Gevestigd in Nederland</li>
</ul>
<p>Voor vragen over dit privacybeleid kunt u altijd contact met ons opnemen via WhatsApp of e-mail.</p>
HTML],

    ['title' => 'Welke persoonsgegevens verwerken wij', 'anchor' => 'welke-gegevens', 'body' => <<<HTML
<p>Wij verwerken uitsluitend gegevens die u zelf aan ons verstrekt of die nodig zijn voor uw aanvraag.</p>
<h3>Contactgegevens</h3>
<ul>
    <li>Voor- en achternaam</li>
    <li>E-mailadres</li>
    <li>Telefoonnummer (indien opgegeven)</li>
</ul>
<h3>Aanvraaggegevens</h3>
<ul>
    <li>Paspoortgegevens (naam, nummer, geldigheid, geboortedatum, nationaliteit)</li>
    <li>Reisgegevens (vertrekdatum, terugkeerdatum, eventuele vluchtinformatie)</li>
    <li>Foto van uw paspoort-informatiepagina</li>
</ul>
<h3>Technische gegevens</h3>
<ul>
    <li>IP-adres</li>
    <li>Type browser en apparaat</li>
    <li>Bezochte pagina's en tijdsstempels (alleen bij cookietoestemming)</li>
</ul>
<h3>Communicatiegegevens</h3>
<ul>
    <li>Inhoud van berichten via WhatsApp, e-mail of het contactformulier</li>
</ul>
HTML],

    ['title' => 'Waarom verwerken wij deze gegevens', 'anchor' => 'doeleinden', 'body' => <<<HTML
<p>Wij gebruiken uw gegevens uitsluitend voor de volgende doeleinden:</p>
<ul>
    <li><strong>Uitvoering van uw Entry Fee-aanvraag</strong> — het invullen, indienen en opvolgen van uw officiële aanvraag bij de Surinaamse autoriteiten.</li>
    <li><strong>Communicatie met u</strong> — via WhatsApp, e-mail of telefoon over uw aanvraag of vraag.</li>
    <li><strong>Facturatie en boekhouding</strong> — het opstellen van betaalverzoeken, facturen en administratieve verplichtingen.</li>
    <li><strong>Verbetering van onze website</strong> — geanonimiseerde analyse van websitegebruik (alleen bij cookietoestemming).</li>
    <li><strong>Wettelijke verplichtingen</strong> — het naleven van fiscale, financiële en juridische bewaarplichten.</li>
</ul>
HTML],

    ['title' => 'Rechtsgrondslag voor de verwerking', 'anchor' => 'rechtsgrondslag', 'body' => <<<HTML
<p>Wij verwerken uw gegevens op basis van de volgende AVG-rechtsgronden:</p>
<ul>
    <li><strong>Uitvoering van een overeenkomst</strong> — voor het leveren van de Entry Fee-service.</li>
    <li><strong>Toestemming</strong> — voor het plaatsen van analytische of marketingcookies en optionele communicatie.</li>
    <li><strong>Wettelijke verplichting</strong> — voor fiscale bewaartermijnen (zoals de zeven jaar boekhoudplicht).</li>
    <li><strong>Gerechtvaardigd belang</strong> — voor het beveiligen van onze systemen en het voorkomen van misbruik.</li>
</ul>
HTML],

    ['title' => 'Delen met derden', 'anchor' => 'derden', 'body' => <<<HTML
<p>Wij delen uw gegevens uitsluitend met partijen die noodzakelijk zijn voor de uitvoering van uw aanvraag of voor wettelijke verplichtingen:</p>
<ul>
    <li><strong>Surinaamse autoriteiten</strong> — voor de officiële Entry Fee-aanvraag. Dit is de kernstap van onze dienstverlening.</li>
    <li><strong>Betaaldienstverleners</strong> — voor de afhandeling van uw betaling via iDEAL of andere Nederlandse betaalmethoden.</li>
    <li><strong>Hostingpartner</strong> — voor de beveiligde opslag van website- en aanvraaggegevens (Nederlandse of EU-gebaseerde partij).</li>
    <li><strong>E-mailverzenddienst</strong> — voor communicatie met u via e-mail.</li>
    <li><strong>Boekhoudsoftware</strong> — voor facturatie en administratieve verwerking.</li>
</ul>
<p>Wij verkopen of verhuren uw gegevens nooit aan derden voor marketingdoeleinden.</p>
HTML],

    ['title' => 'Bewaartermijnen', 'anchor' => 'bewaartermijnen', 'body' => <<<HTML
<p>Wij bewaren uw persoonsgegevens niet langer dan noodzakelijk:</p>
<ul>
    <li><strong>Aanvraaggegevens</strong> — 12 maanden na afronding van uw aanvraag, voor eventuele vervolgvragen.</li>
    <li><strong>Financiële en boekhoudgegevens</strong> — zeven (7) jaar, conform de wettelijke fiscale bewaarplicht.</li>
    <li><strong>Communicatie (WhatsApp, e-mail)</strong> — 24 maanden, tenzij u eerder om verwijdering verzoekt.</li>
    <li><strong>Website-loggegevens</strong> — maximaal 12 maanden.</li>
    <li><strong>Cookievoorkeuren</strong> — 12 maanden vanaf het geven van uw toestemming.</li>
</ul>
HTML],

    ['title' => 'Beveiliging', 'anchor' => 'beveiliging', 'body' => <<<HTML
<p>Wij nemen passende technische en organisatorische maatregelen om uw gegevens te beschermen:</p>
<ul>
    <li>SSL/TLS-versleuteling voor alle communicatie via de website</li>
    <li>Beveiligde opslag bij Nederlandse of EU-gebaseerde hostingpartners</li>
    <li>Toegang tot persoonsgegevens beperkt tot geautoriseerde medewerkers</li>
    <li>Regelmatige back-ups en beveiligingsupdates</li>
    <li>Meldplicht datalekken conform de AVG</li>
</ul>
HTML],

    ['title' => 'Cookies en tracking', 'anchor' => 'cookies', 'body' => <<<HTML
<p>Wij gebruiken cookies om onze website goed te laten werken en — met uw toestemming — het gebruik anoniem te analyseren. Analytische en marketingcookies plaatsen wij pas nadat u expliciet akkoord bent gegaan via de cookiebanner.</p>
<p>Een volledig overzicht van alle cookies vindt u in ons <a href="/cookie-policy.php">cookiebeleid</a>.</p>
HTML],

    ['title' => 'Uw rechten onder de AVG', 'anchor' => 'uw-rechten', 'body' => <<<HTML
<p>U heeft de volgende rechten met betrekking tot uw persoonsgegevens:</p>
<ul>
    <li><strong>Recht op inzage</strong> — u kunt opvragen welke gegevens wij van u verwerken.</li>
    <li><strong>Recht op rectificatie</strong> — onjuiste of onvolledige gegevens laten aanvullen of corrigeren.</li>
    <li><strong>Recht op verwijdering</strong> — uw gegevens laten wissen wanneer verdere verwerking niet meer nodig is.</li>
    <li><strong>Recht op beperking</strong> — de verwerking van uw gegevens tijdelijk laten stopzetten.</li>
    <li><strong>Recht op overdraagbaarheid</strong> — een kopie van uw gegevens ontvangen in een gangbaar bestandsformaat.</li>
    <li><strong>Recht van bezwaar</strong> — bezwaar maken tegen verwerking op basis van gerechtvaardigd belang.</li>
    <li><strong>Recht om toestemming in te trekken</strong> — verleende toestemming op elk moment intrekken (geldt niet met terugwerkende kracht).</li>
    <li><strong>Recht om een klacht in te dienen</strong> — bij de Autoriteit Persoonsgegevens.</li>
</ul>
<p>Wilt u een van deze rechten uitoefenen? Stuur een verzoek naar <a href="mailto:$email">$email</a>. Wij reageren binnen 30 dagen.</p>
HTML],

    ['title' => 'Wijzigingen van dit beleid', 'anchor' => 'wijzigingen', 'body' => <<<HTML
<p>Wij kunnen dit privacybeleid van tijd tot tijd aanpassen wanneer onze dienstverlening, wetgeving of technologie dit vereist. Bij belangrijke wijzigingen informeren wij u actief. De datum bovenaan deze pagina geeft aan wanneer het beleid voor het laatst is bijgewerkt.</p>
HTML],

    ['title' => 'Contact en klachten', 'anchor' => 'contact', 'body' => <<<HTML
<p>Heeft u vragen of klachten over de verwerking van uw persoonsgegevens? Neem eerst contact met ons op — wij lossen het graag samen op:</p>
<ul>
    <li>E-mail: <a href="mailto:$email">$email</a></li>
    <li>WhatsApp: <a href="$waUrl" target="_blank" rel="noopener noreferrer">Stuur een bericht</a></li>
</ul>
<p>Komen wij er niet uit? Dan heeft u het recht om een klacht in te dienen bij de Autoriteit Persoonsgegevens (AP), de Nederlandse toezichthouder voor privacywetgeving. Meer informatie vindt u op <a href="https://autoriteitpersoonsgegevens.nl" target="_blank" rel="noopener noreferrer">autoriteitpersoonsgegevens.nl</a>.</p>
HTML],
];
?>

<?php tksr_component('page-hero', [
    'eyebrow'    => 'Juridisch',
    'title'      => 'Privacybeleid',
    'subtitle'   => 'Zo verwerken wij uw persoonsgegevens — helder uitgelegd en volledig AVG-conform.',
    'breadcrumb' => [
        ['name' => 'Home', 'url' => tksr_url()],
        ['name' => 'Privacybeleid'],
    ],
    'secondary_cta_url'   => tksr_url('contact.php'),
    'secondary_cta_label' => 'Neem contact op',
]); ?>

<?php tksr_component('legal-content', [
    'intro'        => $intro,
    'sections'     => $sections,
    'last_updated' => '2 juli 2026',
]); ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
