<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/seo.php';
require_once __DIR__ . '/includes/schema.php';

tksr_seo_set([
    'title'       => 'Restitutiebeleid | TravelKit SR',
    'description' => 'Wanneer krijgt u geld terug bij TravelKit SR? Helder overzicht van restitutievoorwaarden voor servicekosten en Entry Fee-bijdrage.',
    'canonical'   => tksr_url('refund-policy.php'),
    'robots'      => 'index, follow',
]);

tksr_schema_add(tksr_schema_organization());
tksr_schema_add(tksr_schema_website());
tksr_schema_add(tksr_schema_page('WebPage', 'Restitutiebeleid — TravelKit SR', 'Voorwaarden voor terugbetaling van servicekosten en Entry Fee-bijdrage.', tksr_url('refund-policy.php')));
tksr_schema_add(tksr_schema_breadcrumb([
    ['name' => 'Home',            'url' => tksr_url()],
    ['name' => 'Restitutiebeleid','url' => tksr_url('refund-policy.php')],
]));

require_once __DIR__ . '/includes/header.php';

$email = TKSR_EMAIL;
$waUrl = tksr_whatsapp_link();
$price = tksr_price();

$intro = <<<HTML
<p>Bij TravelKit SR geloven wij in duidelijkheid. Op deze pagina leggen wij uit wanneer u recht heeft op restitutie, hoe u een verzoek indient en welke uitzonderingen gelden.</p>
<p>Wij maken een belangrijk onderscheid tussen <strong>onze servicekosten</strong> en de <strong>officiële Entry Fee-bijdrage aan Suriname</strong>. Voor beide gelden andere voorwaarden.</p>
HTML;

$sections = [
    ['title' => 'Onze servicekosten', 'anchor' => 'servicekosten', 'body' => <<<HTML
<p>Onze servicekosten dekken de begeleiding, controle en het indienen van uw aanvraag. Voor deze kosten gelden de restitutievoorwaarden zoals hieronder beschreven.</p>
<p>Het totaalbedrag van $price per persoon bestaat uit twee onderdelen: onze servicecomponent en de officiële Entry Fee-bijdrage. Bij een verzoek tot restitutie beoordelen wij per situatie welk deel terugbetaald kan worden.</p>
HTML],

    ['title' => 'Officiële Entry Fee-bijdrage', 'anchor' => 'entry-fee-bijdrage', 'body' => <<<HTML
<p>De officiële Entry Fee-bijdrage wordt door de Surinaamse autoriteiten geïnd zodra uw aanvraag is ingediend. Deze bijdrage kan doorgaans niet worden terugbetaald zodra de indiening heeft plaatsgevonden — dit is een besluit van de Surinaamse overheid, waar wij geen invloed op hebben.</p>
<p>Als uw aanvraag nog niet is ingediend, is restitutie van dit deel wél mogelijk.</p>
HTML],

    ['title' => 'Restitutie bij afwijzing door de autoriteiten', 'anchor' => 'afwijzing', 'body' => <<<HTML
<p>In het zeldzame geval dat de Surinaamse autoriteiten uw aanvraag afwijzen:</p>
<ul>
    <li>ontvangt u <strong>onze servicekosten volledig terug</strong>;</li>
    <li>de officiële Entry Fee-bijdrage volgt het beleid van de Surinaamse autoriteiten — wij bemiddelen namens u waar mogelijk;</li>
    <li>wij lichten de reden toe en helpen u kosteloos met de vervolgstappen (correctie en opnieuw indienen).</li>
</ul>
HTML],

    ['title' => 'Restitutie bij annulering vóór indiening', 'anchor' => 'annulering-voor-indiening', 'body' => <<<HTML
<p>Zolang uw aanvraag nog <strong>niet</strong> is ingediend bij de Surinaamse autoriteiten, kunt u kosteloos annuleren. In dat geval:</p>
<ul>
    <li>ontvangt u het volledige bedrag terug;</li>
    <li>gebeurt dit binnen 14 dagen na uw annuleringsverzoek;</li>
    <li>op dezelfde betaalmethode als waarmee u betaalde.</li>
</ul>
HTML],

    ['title' => 'Restitutie na indiening', 'anchor' => 'na-indiening', 'body' => <<<HTML
<p>Als wij uw aanvraag al hebben ingediend, is restitutie van de officiële Entry Fee-bijdrage in principe niet mogelijk. Onze servicekosten kunnen in specifieke gevallen wel worden terugbetaald, bijvoorbeeld bij:</p>
<ul>
    <li>ernstige nalatigheid van onze kant;</li>
    <li>het niet leveren van de overeengekomen begeleiding;</li>
    <li>onmogelijkheid tot uitvoering door omstandigheden buiten uw invloed (zoals technische storingen bij de portal die wij niet kunnen oplossen).</li>
</ul>
<p>Elke situatie wordt individueel beoordeeld — neem contact met ons op om uw situatie te bespreken.</p>
HTML],

    ['title' => 'Restitutie aanvragen', 'anchor' => 'aanvragen', 'body' => <<<HTML
<p>Een restitutieverzoek indient u eenvoudig:</p>
<ul>
    <li>Stuur een bericht naar <a href="mailto:$email">$email</a> of via <a href="$waUrl" target="_blank" rel="noopener noreferrer">WhatsApp</a>;</li>
    <li>Vermeld uw naam, aanvraagreferentie en de reden van uw verzoek;</li>
    <li>Wij reageren binnen 5 werkdagen met een beslissing;</li>
    <li>Bij toekenning volgt de terugbetaling binnen 14 dagen.</li>
</ul>
HTML],

    ['title' => 'Uitzonderingen', 'anchor' => 'uitzonderingen', 'body' => <<<HTML
<p>Restitutie is niet mogelijk in de volgende situaties:</p>
<ul>
    <li>Als de klant zelf onjuiste of misleidende informatie heeft verstrekt;</li>
    <li>Bij annulering na goedkeuring van de aanvraag door de Surinaamse autoriteiten;</li>
    <li>Bij annulering vanwege een gewijzigd reisplan wanneer wij de aanvraag al hebben ingediend;</li>
    <li>Bij misbruik van de service (bijvoorbeeld herhaalde annuleringen zonder legitieme reden).</li>
</ul>
<p>Twijfelt u of uw situatie in aanmerking komt? Neem contact op — wij denken graag mee.</p>
HTML],
];
?>

<?php tksr_component('page-hero', [
    'eyebrow'    => 'Juridisch',
    'title'      => 'Restitutiebeleid',
    'subtitle'   => 'Wanneer u geld terug krijgt, hoe u dat aanvraagt en welke uitzonderingen gelden.',
    'breadcrumb' => [
        ['name' => 'Home', 'url' => tksr_url()],
        ['name' => 'Restitutiebeleid'],
    ],
    'secondary_cta_url'   => tksr_url('terms-and-conditions.php'),
    'secondary_cta_label' => 'Algemene voorwaarden',
]); ?>

<?php tksr_component('legal-content', [
    'intro'        => $intro,
    'sections'     => $sections,
    'last_updated' => '2 juli 2026',
]); ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
