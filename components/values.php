<?php
/**
 * Value cards. Each value has an FA6 icon class, a title and a short line.
 * Pass a $values array to override defaults.
 */
$values = $values ?? [
    ['icon' => 'fa-solid fa-shield-halved', 'title' => 'Betrouwbaarheid',      'text' => 'Beloftes die wij nakomen. Deadlines die wij respecteren.'],
    ['icon' => 'fa-solid fa-eye',           'title' => 'Transparantie',        'text' => 'Vaste prijs, duidelijke voorwaarden, geen verborgen kosten.'],
    ['icon' => 'fa-solid fa-heart',         'title' => 'Persoonlijke service', 'text' => 'Een vast aanspreekpunt dat uw situatie kent en snel reageert.'],
    ['icon' => 'fa-solid fa-bolt',          'title' => 'Snelheid',             'text' => 'Aanvragen die vandaag binnenkomen, gaan meestal vandaag nog de deur uit.'],
    ['icon' => 'fa-solid fa-lock',          'title' => 'Veiligheid',           'text' => 'Uw gegevens worden versleuteld opgeslagen en AVG-conform verwerkt.'],
];
?>
<section class="tk-section" aria-labelledby="tk-values-title">
    <div class="container">
        <header class="tk-section__header">
            <span class="tk-section__eyebrow">Onze waarden</span>
            <h2 id="tk-values-title" class="tk-section__title">Waar wij dagelijks op letten</h2>
            <p class="tk-section__subtitle">
                Deze vijf principes bepalen hoe wij elke aanvraag behandelen — zonder uitzondering.
            </p>
        </header>

        <div class="row g-4 tk-values">
            <?php foreach ($values as $i => $v): ?>
                <div class="col-md-6 col-lg">
                    <article class="tk-value" data-tk-reveal data-tk-delay="<?= tksr_e((string)($i % 4)) ?>">
                        <div class="tk-value__icon" aria-hidden="true">
                            <i class="<?= tksr_attr($v['icon']) ?>"></i>
                        </div>
                        <h3 class="tk-value__title"><?= tksr_e($v['title']) ?></h3>
                        <p class="tk-value__text"><?= tksr_e($v['text']) ?></p>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
