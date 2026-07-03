<?php
/**
 * Placeholder testimonials — swap in real reviews when available.
 * Names/cities kept realistic and Dutch-native.
 */
$testimonials = $testimonials ?? [
    ['name' => 'Sanne V.',      'city' => 'Amsterdam', 'quote' => 'Binnen een uur alles geregeld via WhatsApp. Precies wat ik nodig had voor onze reis — een aanrader.'],
    ['name' => 'Rick B.',       'city' => 'Rotterdam', 'quote' => 'Snelle service en heldere uitleg. Geen zorgen meer over de aanvraag zelf — TravelKit SR heeft het volledig geregeld.'],
    ['name' => 'Fatima el H.',  'city' => 'Den Haag',  'quote' => 'Ik zag door de bomen het bos niet meer. Zij loodsten mij vriendelijk door alle stappen heen.'],
];
?>
<section class="tk-section" aria-labelledby="tk-testimonials-title">
    <div class="container">
        <header class="tk-section__header">
            <span class="tk-section__eyebrow">Wat reizigers zeggen</span>
            <h2 id="tk-testimonials-title" class="tk-section__title">Beoordelingen van onze klanten</h2>
        </header>

        <div class="row g-4">
            <?php foreach ($testimonials as $i => $t): ?>
                <div class="col-md-6 col-lg-4">
                    <figure class="tk-testimonial" data-tk-reveal data-tk-delay="<?= tksr_e((string)$i) ?>">
                        <div class="tk-testimonial__rating" aria-label="Beoordeling: 5 van de 5 sterren">
                            <?php for ($s = 0; $s < 5; $s++): ?>
                                <i class="fa-solid fa-star" aria-hidden="true"></i>
                            <?php endfor; ?>
                        </div>
                        <blockquote class="tk-testimonial__quote">
                            <p>&ldquo;<?= tksr_e($t['quote']) ?>&rdquo;</p>
                        </blockquote>
                        <figcaption class="tk-testimonial__author">
                            <span class="tk-testimonial__name"><?= tksr_e($t['name']) ?></span>
                            <span class="tk-testimonial__city"><?= tksr_e($t['city']) ?></span>
                        </figcaption>
                    </figure>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
