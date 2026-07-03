<?php
/**
 * Reusable interior-page hero.
 * Props:
 *   $eyebrow  (string)  small label above the title
 *   $title    (string)  H1
 *   $subtitle (string)  supporting paragraph
 *   $breadcrumb (array) [['name' => 'Home', 'url' => tksr_url()], ['name' => 'Over ons']]
 *   $primary_cta_url / $primary_cta_label
 *   $secondary_cta_url / $secondary_cta_label
 */
$eyebrow             = $eyebrow             ?? '';
$title               = $title               ?? '';
$subtitle            = $subtitle            ?? '';
$breadcrumb          = $breadcrumb          ?? [];
$primary_cta_url     = $primary_cta_url     ?? tksr_whatsapp_link();
$primary_cta_label   = $primary_cta_label   ?? 'Start via WhatsApp';
$secondary_cta_url   = $secondary_cta_url   ?? tksr_url('contact.php');
$secondary_cta_label = $secondary_cta_label ?? 'Neem contact op';
$trust_bullets       = $trust_bullets       ?? [];
?>
<section class="tk-page-hero" aria-labelledby="tk-page-hero-title">
    <div class="tk-page-hero__bg" aria-hidden="true">
        <div class="tk-hero__glow tk-hero__glow--blue"></div>
        <div class="tk-hero__glow tk-hero__glow--green"></div>
    </div>

    <div class="container">
        <?php if (!empty($breadcrumb)): ?>
            <nav class="tk-page-hero__breadcrumb" aria-label="Kruimelpad">
                <ol>
                    <?php foreach ($breadcrumb as $i => $item):
                        $isLast = ($i === array_key_last($breadcrumb));
                    ?>
                        <li>
                            <?php if (!$isLast && !empty($item['url'])): ?>
                                <a href="<?= tksr_attr($item['url']) ?>"><?= tksr_e($item['name']) ?></a>
                                <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                            <?php else: ?>
                                <span aria-current="page"><?= tksr_e($item['name']) ?></span>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ol>
            </nav>
        <?php endif; ?>

        <div class="tk-page-hero__content">
            <?php if ($eyebrow): ?>
                <span class="tk-page-hero__eyebrow"><?= tksr_e($eyebrow) ?></span>
            <?php endif; ?>
            <h1 id="tk-page-hero-title" class="tk-page-hero__title"><?= tksr_e($title) ?></h1>
            <?php if ($subtitle): ?>
                <p class="tk-page-hero__subtitle"><?= tksr_e($subtitle) ?></p>
            <?php endif; ?>
            <div class="tk-page-hero__cta">
                <a href="<?= tksr_attr($primary_cta_url) ?>"
                   class="tk-btn tk-btn--whatsapp tk-btn--lg"
                   target="_blank" rel="noopener noreferrer">
                    <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                    <span><?= tksr_e($primary_cta_label) ?></span>
                </a>
                <a href="<?= tksr_attr($secondary_cta_url) ?>"
                   class="tk-btn tk-btn--outline tk-btn--lg">
                    <?= tksr_e($secondary_cta_label) ?>
                </a>
            </div>

            <?php if (!empty($trust_bullets)): ?>
                <ul class="tk-page-hero__trust" role="list">
                    <?php foreach ($trust_bullets as $b): ?>
                        <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i><?= tksr_e($b) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</section>
