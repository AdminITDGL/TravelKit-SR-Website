<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/seo.php';
require_once __DIR__ . '/includes/schema.php';

tksr_seo_set([
    'title'       => 'AVG-verklaring | TravelKit SR',
    'description' => 'Formele AVG-verklaring van TravelKit SR — verwerkingsdoelen, categorieën gegevens, bewaartermijnen en uw rechten als betrokkene.',
    'canonical'   => tksr_url('gdpr.php'),
    'robots'      => 'index, follow',
]);

tksr_schema_add(tksr_schema_organization());
tksr_schema_add(tksr_schema_website());
tksr_schema_add(tksr_schema_page('WebPage', 'AVG-verklaring — TravelKit SR', 'Formele verklaring gegevensbescherming onder de Algemene verordening gegevensbescherming.', tksr_url('gdpr.php')));
tksr_schema_add(tksr_schema_breadcrumb([
    ['name' => 'Home',            'url' => tksr_url()],
    ['name' => 'AVG-verklaring',  'url' => tksr_url('gdpr.php')],
]));

require_once __DIR__ . '/includes/header.php';

$email = TKSR_EMAIL;
$legal = TKSR_LEGAL_NAME;

$intro = <<<HTML
<p>Deze AVG-verklaring bevat de formele informatie die wij verplicht moeten verstrekken onder de Algemene verordening gegevensbescherming (Verordening 2016/679). Voor een toegankelijkere versie in gewoon Nederlands verwijzen wij naar ons <a href="/privacy-policy.php">privacybeleid</a>.</p>
<p>Deze verklaring dekt alle verwerkingsactiviteiten van $legal in het kader van de Suriname Entry Fee-service.</p>
HTML;

$sections = [
    ['title' => 'Verwerkingsverantwoordelijke', 'anchor' => 'verantwoordelijke', 'body' => <<<HTML
<p>De verwerkingsverantwoordelijke in de zin van artikel 4 lid 7 AVG is:</p>
<ul>
    <li><strong>$legal</strong></li>
    <li>Gevestigd in Nederland</li>
    <li>E-mail: <a href="mailto:$email">$email</a></li>
</ul>
<p>Er is geen wettelijk verplichte Functionaris voor Gegevensbescherming (FG) aangesteld, omdat onze verwerking niet valt onder de verplichte gevallen van artikel 37 AVG. Voor privacy-gerelateerde vragen kunt u ons rechtstreeks bereiken via bovenstaand e-mailadres.</p>
HTML],

    ['title' => 'Doeleinden en rechtsgrondslagen', 'anchor' => 'doelen-grondslagen', 'body' => <<<HTML
<p>Wij verwerken persoonsgegevens voor de volgende doeleinden en op basis van de volgende rechtsgrondslagen (artikel 6 AVG):</p>
<table>
    <thead><tr><th>Doel</th><th>Rechtsgrondslag</th></tr></thead>
    <tbody>
        <tr><td>Uitvoering Entry Fee-aanvraag</td><td>Uitvoering overeenkomst (art. 6-1-b)</td></tr>
        <tr><td>Communicatie via WhatsApp / e-mail</td><td>Uitvoering overeenkomst (art. 6-1-b)</td></tr>
        <tr><td>Facturatie en boekhouding</td><td>Wettelijke verplichting (art. 6-1-c)</td></tr>
        <tr><td>Analytische cookies</td><td>Toestemming (art. 6-1-a)</td></tr>
        <tr><td>Marketingcookies en advertentiemeting</td><td>Toestemming (art. 6-1-a)</td></tr>
        <tr><td>Beveiliging tegen misbruik / fraude</td><td>Gerechtvaardigd belang (art. 6-1-f)</td></tr>
    </tbody>
</table>
HTML],

    ['title' => 'Categorieën van betrokkenen', 'anchor' => 'betrokkenen', 'body' => <<<HTML
<p>Wij verwerken persoonsgegevens van de volgende categorieën betrokkenen:</p>
<ul>
    <li>Websitebezoekers</li>
    <li>Klanten die een Entry Fee-aanvraag afnemen</li>
    <li>Contactpersonen bij zakelijke klanten</li>
    <li>Meereizende gezinsleden of groepsleden waarvoor een aanvraag wordt gedaan</li>
</ul>
HTML],

    ['title' => 'Categorieën van gegevens', 'anchor' => 'gegevens', 'body' => <<<HTML
<p>Per categorie verwerken wij:</p>
<h3>Identificatie- en contactgegevens</h3>
<ul>
    <li>Naam, e-mail, telefoonnummer, IP-adres</li>
</ul>
<h3>Identiteitsdocumenten</h3>
<ul>
    <li>Paspoortgegevens (naam, nummer, geldigheid, geboortedatum, nationaliteit)</li>
    <li>Foto van paspoort-informatiepagina</li>
</ul>
<h3>Reis- en aanvraaggegevens</h3>
<ul>
    <li>Vertrek- en terugkeerdatum, vluchtinformatie, reisdoel</li>
</ul>
<h3>Betaal- en factuurgegevens</h3>
<ul>
    <li>Betaalmethode, transactieverwijzing, factuuradres, btw-nummer (indien zakelijk)</li>
</ul>
<h3>Technische gegevens</h3>
<ul>
    <li>Browser, apparaat, IP-adres, tijdstempels, gebruiksstatistieken (bij consent)</li>
</ul>
<p>Wij verwerken géén bijzondere persoonsgegevens in de zin van artikel 9 AVG (zoals gezondheid, religie, of etnische afkomst).</p>
HTML],

    ['title' => 'Bewaartermijnen', 'anchor' => 'bewaar', 'body' => <<<HTML
<p>Wij hanteren de volgende bewaartermijnen:</p>
<table>
    <thead><tr><th>Categorie</th><th>Bewaartermijn</th><th>Grondslag</th></tr></thead>
    <tbody>
        <tr><td>Aanvraaggegevens</td><td>12 maanden</td><td>Redelijke termijn voor nazorg</td></tr>
        <tr><td>Financiële/boekhoudgegevens</td><td>7 jaar</td><td>Fiscale bewaarplicht</td></tr>
        <tr><td>Communicatie (WhatsApp/e-mail)</td><td>24 maanden</td><td>Klantenservice + geschillen</td></tr>
        <tr><td>Website-loggegevens</td><td>Max. 12 maanden</td><td>Beveiligingsdoeleinden</td></tr>
        <tr><td>Cookietoestemming</td><td>12 maanden</td><td>Wettelijke consent-registratie</td></tr>
    </tbody>
</table>
<p>Na verstrijken van deze termijnen worden gegevens veilig verwijderd of geanonimiseerd.</p>
HTML],

    ['title' => 'Ontvangers en verwerkers', 'anchor' => 'ontvangers', 'body' => <<<HTML
<p>Persoonsgegevens kunnen worden verstrekt aan of ingezien door:</p>
<ul>
    <li>Surinaamse autoriteiten (voor de aanvraag zelf)</li>
    <li>Betaaldienstverleners (voor betalingsverwerking)</li>
    <li>Hostingpartners (EU-gebaseerd, verwerker in de zin van artikel 28 AVG)</li>
    <li>E-mailverzenddiensten en analytische tools (bij consent, verwerker)</li>
    <li>Boekhoudsoftware (verwerker)</li>
    <li>Bevoegde autoriteiten indien wettelijk vereist</li>
</ul>
<p>Met alle verwerkers hebben wij verwerkersovereenkomsten in de zin van artikel 28 AVG afgesloten of zullen deze afsluiten vóór aanvang van de verwerking. Doorgifte naar landen buiten de EER vindt in principe niet plaats. Doorgifte naar Suriname beperkt zich tot de gegevens die strikt noodzakelijk zijn voor de Entry Fee-aanvraag en gebeurt onder passende waarborgen.</p>
HTML],

    ['title' => 'Uw rechten als betrokkene', 'anchor' => 'rechten', 'body' => <<<HTML
<p>Onder de AVG heeft u als betrokkene de volgende rechten:</p>
<ul>
    <li><strong>Recht op informatie</strong> (art. 13-14): wij informeren u over deze verwerking.</li>
    <li><strong>Recht op inzage</strong> (art. 15): u kunt een kopie van uw gegevens opvragen.</li>
    <li><strong>Recht op rectificatie</strong> (art. 16): onjuiste gegevens laten corrigeren.</li>
    <li><strong>Recht op verwijdering</strong> (art. 17): 'recht om vergeten te worden'.</li>
    <li><strong>Recht op beperking</strong> (art. 18): tijdelijke stopzetting van de verwerking.</li>
    <li><strong>Recht op overdraagbaarheid</strong> (art. 20): gegevens in machineleesbaar formaat.</li>
    <li><strong>Recht van bezwaar</strong> (art. 21): tegen verwerking op basis van gerechtvaardigd belang.</li>
    <li><strong>Recht om toestemming in te trekken</strong> (art. 7 lid 3): geldt niet met terugwerkende kracht.</li>
</ul>
<p>Verzoeken stuurt u naar <a href="mailto:$email">$email</a>. Wij reageren binnen 30 dagen (verlengbaar met 60 dagen bij complexe verzoeken, artikel 12 lid 3 AVG).</p>
HTML],

    ['title' => 'Klachten bij de Autoriteit Persoonsgegevens', 'anchor' => 'klachten', 'body' => <<<HTML
<p>Bent u van mening dat wij uw persoonsgegevens onjuist verwerken en komen wij er samen niet uit? Dan heeft u het recht een klacht in te dienen bij de Autoriteit Persoonsgegevens (AP), de Nederlandse toezichthouder:</p>
<ul>
    <li><strong>Autoriteit Persoonsgegevens</strong></li>
    <li>Postbus 93374, 2509 AJ Den Haag</li>
    <li>Website: <a href="https://autoriteitpersoonsgegevens.nl" target="_blank" rel="noopener noreferrer">autoriteitpersoonsgegevens.nl</a></li>
</ul>
HTML],
];
?>

<?php tksr_component('page-hero', [
    'eyebrow'    => 'Juridisch',
    'title'      => 'AVG-verklaring',
    'subtitle'   => 'Formele verklaring onder de Algemene verordening gegevensbescherming — met verwijzingen naar de relevante AVG-artikelen.',
    'breadcrumb' => [
        ['name' => 'Home', 'url' => tksr_url()],
        ['name' => 'AVG-verklaring'],
    ],
    'secondary_cta_url'   => tksr_url('privacy-policy.php'),
    'secondary_cta_label' => 'Naar privacybeleid',
]); ?>

<?php tksr_component('legal-content', [
    'intro'        => $intro,
    'sections'     => $sections,
    'last_updated' => '2 juli 2026',
]); ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
