<?php
/**
 * Related articles grid, shown below a single post.
 * Prop: $related (array of post arrays).
 */
$related = $related ?? [];
if (empty($related)) return;
?>
<section class="tk-section tk-section--soft" aria-labelledby="tk-related-title">
    <div class="container">
        <header class="tk-section__header">
            <span class="tk-section__eyebrow">Meer lezen</span>
            <h2 id="tk-related-title" class="tk-section__title">Gerelateerde artikelen</h2>
        </header>
        <div class="row g-4">
            <?php foreach ($related as $r): ?>
                <div class="col-md-6 col-lg-4">
                    <?php tksr_component('blog-card', ['post' => $r]); ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
