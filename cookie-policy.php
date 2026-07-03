<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/seo.php';
require_once __DIR__ . '/includes/schema.php';

tksr_seo_set([
    'title'       => 'Cookiebeleid | TravelKit SR',
    'description' => 'Ons cookiebeleid legt uit welke cookies wij gebruiken, waarom, en hoe u uw voorkeuren kunt beheren.',
    'canonical'   => tksr_url('cookie-policy.php'),
    'robots'      => 'index, follow',
]);

tksr_schema_add(tksr_schema_organization());
tksr_schema_add(tksr_schema_website());
tksr_schema_add(tksr_schema_page('WebPage', 'Cookiebeleid — TravelKit SR', 'Overzicht van cookies die TravelKit SR plaatst en hoe u ze kunt beheren.', tksr_url('cookie-policy.php')));
tksr_schema_add(tksr_schema_breadcrumb([
    ['name' => 'Home',        'url' => tksr_url()],
    ['name' => 'Cookiebeleid','url' => tksr_url('cookie-policy.php')],
]));

require_once __DIR__ . '/includes/header.php';

$email = TKSR_EMAIL;

$intro = <<<HTML
<p>Op travelkitsr.nl gebruiken wij cookies en vergelijkbare technieken om de website goed te laten werken, uw gebruikservaring te verbeteren en — met uw toestemming — het gebruik anoniem te analyseren. Op deze pagina leest u precies welke cookies wij plaatsen en waarom.</p>
HTML;

$sections = [
    ['title' => 'Wat zijn cookies', 'anchor' => 'wat-zijn-cookies', 'body' => <<<HTML
<p>Cookies zijn kleine tekstbestanden die door uw browser worden opgeslagen wanneer u een website bezoekt. Ze helpen websites onthouden wie u bent, welke voorkeuren u heeft en hoe u de site gebruikt.</p>
<p>Cookies bevatten geen virussen of schadelijke software. U bepaalt zelf welke categorieën cookies u toestaat via onze cookiebanner en de instellingen van uw browser.</p>
HTML],

    ['title' => 'Welke cookies gebruiken wij', 'anchor' => 'welke-cookies', 'body' => <<<HTML
<p>Wij verdelen cookies in drie categorieën:</p>

<h3>1. Noodzakelijke cookies (altijd geplaatst)</h3>
<p>Deze cookies zijn essentieel voor het functioneren van de website. Zonder deze cookies kunnen wij bijvoorbeeld geen formulieren beveiligen tegen misbruik.</p>
<table>
    <thead><tr><th>Cookie</th><th>Doel</th><th>Bewaartijd</th></tr></thead>
    <tbody>
        <tr><td><code>PHPSESSID</code></td><td>Sessie-identificatie voor formulier- en CSRF-beveiliging</td><td>Sessie</td></tr>
        <tr><td><code>tksr_consent</code></td><td>Onthoudt uw cookiekeuze</td><td>12 maanden</td></tr>
    </tbody>
</table>

<h3>2. Analytische cookies (alleen na toestemming)</h3>
<p>Deze cookies helpen ons begrijpen hoe bezoekers de website gebruiken, zodat wij de ervaring kunnen verbeteren. IP-adressen worden geanonimiseerd.</p>
<table>
    <thead><tr><th>Cookie</th><th>Doel</th><th>Bewaartijd</th></tr></thead>
    <tbody>
        <tr><td><code>_ga</code>, <code>_ga_*</code></td><td>Google Analytics 4 — websitegebruik</td><td>24 maanden</td></tr>
        <tr><td><code>_gid</code></td><td>Google Analytics — sessieidentificatie</td><td>24 uur</td></tr>
    </tbody>
</table>

<h3>3. Marketingcookies (alleen na toestemming)</h3>
<p>Deze cookies gebruiken wij voor het meten van advertentiecampagnes en het aanbieden van relevante advertenties.</p>
<table>
    <thead><tr><th>Cookie</th><th>Doel</th><th>Bewaartijd</th></tr></thead>
    <tbody>
        <tr><td><code>_gcl_au</code></td><td>Google Ads — conversieattributie</td><td>3 maanden</td></tr>
        <tr><td><code>_fbp</code></td><td>Meta Pixel — advertentietracking</td><td>3 maanden</td></tr>
    </tbody>
</table>
HTML],

    ['title' => 'Cookies van derden', 'anchor' => 'derden', 'body' => <<<HTML
<p>Wij maken gebruik van externe diensten die zelf cookies of vergelijkbare gegevens kunnen verzamelen wanneer u onze website bezoekt:</p>
<ul>
    <li><strong>Google Fonts</strong> — voor de lettertypen op onze website. Google kan uw IP-adres registreren bij het laden van lettertypen. Meer info in het <a href="https://policies.google.com/privacy" target="_blank" rel="noopener noreferrer">privacybeleid van Google</a>.</li>
    <li><strong>Google Analytics 4</strong> — voor geanonimiseerde websitestatistieken (alleen na toestemming).</li>
    <li><strong>Google Tag Manager</strong> — voor het beheren van meetscripts (alleen na toestemming).</li>
    <li><strong>Google Ads</strong> — voor conversiemeting van advertentiecampagnes (alleen na toestemming).</li>
    <li><strong>Meta Pixel (Facebook)</strong> — voor advertentiemeting (alleen na toestemming).</li>
    <li><strong>Bootstrap en Font Awesome (CDN)</strong> — voor stijlen en iconen. Deze partijen kunnen technische verbindingen registreren zonder persoonlijke identificatie.</li>
    <li><strong>OpenStreetMap</strong> — voor de kaart op onze contactpagina. Uw IP-adres wordt tijdens het laden van de kaart bekend bij OpenStreetMap.</li>
</ul>
HTML],

    ['title' => 'Cookies beheren', 'anchor' => 'beheren', 'body' => <<<HTML
<p>U bepaalt zelf welke cookies u accepteert. Bij uw eerste bezoek verschijnt onze cookiebanner met drie keuzes:</p>
<ul>
    <li><strong>Alle cookies accepteren</strong> — inclusief analytische en marketingcookies.</li>
    <li><strong>Voorkeuren aanpassen</strong> — kies zelf welke categorieën u toestaat.</li>
    <li><strong>Alleen noodzakelijk</strong> — alleen cookies die technisch nodig zijn.</li>
</ul>
<p>U kunt uw browser ook zo instellen dat cookies worden geweigerd of verwijderd. Hoe u dit doet, verschilt per browser:</p>
<ul>
    <li><a href="https://support.google.com/chrome/answer/95647" target="_blank" rel="noopener noreferrer">Google Chrome</a></li>
    <li><a href="https://support.mozilla.org/nl/kb/cookies-verwijderen-informatie-websites-verwijderen" target="_blank" rel="noopener noreferrer">Mozilla Firefox</a></li>
    <li><a href="https://support.apple.com/nl-nl/guide/safari/sfri11471/mac" target="_blank" rel="noopener noreferrer">Apple Safari</a></li>
    <li><a href="https://support.microsoft.com/nl-nl/microsoft-edge" target="_blank" rel="noopener noreferrer">Microsoft Edge</a></li>
</ul>
<p>Let op: als u alle cookies uitschakelt, kunnen sommige onderdelen van onze website mogelijk niet goed werken.</p>
HTML],

    ['title' => 'Toestemming intrekken', 'anchor' => 'intrekken', 'body' => <<<HTML
<p>U kunt uw eerder gegeven toestemming op elk moment intrekken door de cookies via uw browser te verwijderen. Bij uw volgende bezoek verschijnt onze cookiebanner opnieuw en kunt u een nieuwe keuze maken.</p>
HTML],

    ['title' => 'Contact', 'anchor' => 'contact-cookies', 'body' => <<<HTML
<p>Vragen over ons cookiegebruik? Stuur ons een bericht via <a href="mailto:$email">$email</a>. Voor meer informatie over hoe wij uw persoonsgegevens verwerken verwijzen wij u naar ons <a href="/privacy-policy.php">privacybeleid</a>.</p>
HTML],
];
?>

<?php tksr_component('page-hero', [
    'eyebrow'    => 'Juridisch',
    'title'      => 'Cookiebeleid',
    'subtitle'   => 'Welke cookies wij plaatsen, waarom en hoe u uw voorkeuren beheert.',
    'breadcrumb' => [
        ['name' => 'Home', 'url' => tksr_url()],
        ['name' => 'Cookiebeleid'],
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
