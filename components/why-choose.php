<?php
/**
 * "Why choose us" — 6-item benefit grid. Reuses .tk-feature card styles.
 * Pass $items to override defaults.
 */
$items = $items ?? [
    ['icon' => 'fa-solid fa-headset',       'title' => 'Professionele ondersteuning', 'text' => 'Een ervaren team dat de Surinaamse regels dagelijks volgt en toepast.'],
    ['icon' => 'fa-solid fa-bolt',          'title' => 'Snelle hulp',                 'text' => 'Reactie via WhatsApp doorgaans binnen 30 minuten tijdens werkdagen.'],
    ['icon' => 'fa-solid fa-tag',           'title' => 'Betaalbare service',          'text' => 'Eén vast tarief van € 59 per persoon, volledige service inbegrepen.'],
    ['icon' => 'fa-solid fa-list-check',    'title' => 'Eenvoudig proces',            'text' => 'U levert uw gegevens aan, wij nemen alles daarna van u over.'],
    ['icon' => 'fa-brands fa-whatsapp',     'title' => 'WhatsApp-support',            'text' => 'Direct contact op het kanaal dat u toch al dagelijks gebruikt.'],
    ['icon' => 'fa-solid fa-users',         'title' => 'Ervaren team',                'text' => 'Reisdienstverlening met oog voor detail en waarde voor de klant.'],
];
?>
<section class="tk-section tk-section--soft" aria-labelledby="tk-choose-title">
    <div class="container">
        <header class="tk-section__header">
            <span class="tk-section__eyebrow">Waarom TravelKit SR</span>
            <h2 id="tk-choose-title" class="tk-section__title">Zes redenen om samen te werken met ons team</h2>
            <p class="tk-section__subtitle">
                Kies voor duidelijkheid, snelheid en persoonlijke aandacht — van eerste vraag tot vertrek.
            </p>
        </header>

        <div class="row g-4">
            <?php foreach ($items as $i => $item): ?>
                <div class="col-md-6 col-lg-4">
                    <article class="tk-feature" data-tk-reveal data-tk-delay="<?= tksr_e((string)($i % 4)) ?>">
                        <div class="tk-feature__icon">
                            <i class="<?= tksr_attr($item['icon']) ?>" aria-hidden="true"></i>
                        </div>
                        <h3 class="tk-feature__title"><?= tksr_e($item['title']) ?></h3>
                        <p class="tk-feature__text"><?= tksr_e($item['text']) ?></p>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
