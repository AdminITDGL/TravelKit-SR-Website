<?php
/**
 * Customer-journey component: 5 numbered steps with icons.
 * Pass $steps to override defaults.
 */
$steps = $steps ?? [
    ['icon' => 'fa-solid fa-comments',              'title' => 'U neemt contact op',            'text' => 'Via WhatsApp of het contactformulier. Vertel ons wanneer u reist.'],
    ['icon' => 'fa-solid fa-clipboard-check',       'title' => 'Wij controleren uw gegevens',   'text' => 'Persoonlijke controle op paspoort, reisdata en juistheid.'],
    ['icon' => 'fa-solid fa-file-signature',        'title' => 'Wij bereiden uw aanvraag voor', 'text' => 'Alle velden zorgvuldig ingevuld volgens de Surinaamse eisen.'],
    ['icon' => 'fa-solid fa-paper-plane',           'title' => 'Wij dienen de aanvraag in',     'text' => 'Officiële indiening bij de autoriteiten — u hoeft niets te doen.'],
    ['icon' => 'fa-solid fa-envelope-circle-check', 'title' => 'U ontvangt uw bevestiging',     'text' => 'Per e-mail, klaar om mee te reizen. Wij blijven bereikbaar tot uw vertrek.'],
];
?>
<section class="tk-section" aria-labelledby="tk-journey-title">
    <div class="container">
        <header class="tk-section__header">
            <span class="tk-section__eyebrow">Hoe wij helpen</span>
            <h2 id="tk-journey-title" class="tk-section__title">Van eerste bericht tot bevestiging</h2>
            <p class="tk-section__subtitle">
                Vijf duidelijke stappen. Bij elke stap houden wij u persoonlijk op de hoogte.
            </p>
        </header>

        <ol class="tk-journey" role="list">
            <?php foreach ($steps as $i => $step):
                $num = $i + 1;
            ?>
                <li class="tk-journey__step" data-tk-reveal data-tk-delay="<?= tksr_e((string)($i % 4)) ?>">
                    <span class="tk-journey__number" aria-hidden="true"><?= tksr_e((string)$num) ?></span>
                    <div class="tk-journey__icon">
                        <i class="<?= tksr_attr($step['icon']) ?>" aria-hidden="true"></i>
                    </div>
                    <h3 class="tk-journey__title"><?= tksr_e($step['title']) ?></h3>
                    <p class="tk-journey__text"><?= tksr_e($step['text']) ?></p>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>
