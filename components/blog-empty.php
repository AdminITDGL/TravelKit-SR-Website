<?php
/**
 * Empty state for blog listing / search / category pages.
 * Props:
 *   $title (string) — heading
 *   $text  (string) — body
 *   $show_search (bool) — show a search form
 */
$title       = $title       ?? 'Nog geen artikelen';
$text        = $text        ?? 'Wij werken aan de eerste artikelen. Kom binnenkort terug of stel uw vraag direct via WhatsApp.';
$show_search = $show_search ?? false;
?>
<div class="tk-blog-empty" role="status">
    <div class="tk-blog-empty__icon" aria-hidden="true">
        <i class="fa-solid fa-newspaper"></i>
    </div>
    <h3 class="tk-blog-empty__title"><?= tksr_e($title) ?></h3>
    <p class="tk-blog-empty__text"><?= tksr_e($text) ?></p>

    <?php if ($show_search): ?>
        <div class="tk-blog-empty__search">
            <?php tksr_component('blog-search-bar'); ?>
        </div>
    <?php endif; ?>

    <div class="tk-blog-empty__actions">
        <a href="<?= tksr_attr(tksr_blog_index_url()) ?>" class="tk-btn tk-btn--outline">
            <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
            <span>Terug naar blog</span>
        </a>
        <a href="<?= tksr_attr(tksr_whatsapp_link()) ?>"
           class="tk-btn tk-btn--whatsapp"
           target="_blank" rel="noopener noreferrer">
            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
            <span>Stel uw vraag via WhatsApp</span>
        </a>
    </div>
</div>
