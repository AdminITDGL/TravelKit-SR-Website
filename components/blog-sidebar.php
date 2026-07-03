<?php
/**
 * Blog sidebar. Contains search, recent posts, categories, newsletter placeholder, CTA.
 * Prop: $excludeSlug (string) — hide this slug from "Recent" (when on a single post).
 */
$excludeSlug = $excludeSlug ?? null;
$recent      = tksr_blog_recent(5, $excludeSlug);
$cats        = tksr_blog_categories();
?>
<aside class="tk-blog-sidebar" aria-label="Blog zijbalk">

    <!-- Search -->
    <section class="tk-blog-sidebar__block">
        <h3 class="tk-blog-sidebar__title">Zoeken</h3>
        <?php tksr_component('blog-search-bar'); ?>
    </section>

    <!-- Recent -->
    <section class="tk-blog-sidebar__block">
        <h3 class="tk-blog-sidebar__title">Recente artikelen</h3>
        <?php if (empty($recent)): ?>
            <p class="tk-blog-sidebar__empty">Er zijn nog geen artikelen gepubliceerd.</p>
        <?php else: ?>
            <ul class="tk-blog-sidebar__list" role="list">
                <?php foreach ($recent as $r): ?>
                    <li>
                        <a href="<?= tksr_attr(tksr_blog_post_url($r['slug'])) ?>">
                            <strong><?= tksr_e($r['title']) ?></strong>
                            <span><?= tksr_e(tksr_blog_format_date($r['date'] ?? '')) ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <!-- Categories -->
    <section class="tk-blog-sidebar__block">
        <h3 class="tk-blog-sidebar__title">Categorieën</h3>
        <ul class="tk-blog-sidebar__cats" role="list">
            <?php foreach ($cats as $slug => $c):
                $count = tksr_blog_category_count($slug);
            ?>
                <li>
                    <a href="<?= tksr_attr(tksr_blog_category_url($slug)) ?>">
                        <i class="<?= tksr_attr($c['icon'] ?? 'fa-solid fa-folder') ?>" aria-hidden="true"></i>
                        <span><?= tksr_e($c['name']) ?></span>
                        <span class="tk-blog-sidebar__count"><?= tksr_e((string)$count) ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <!-- Newsletter placeholder -->
    <section class="tk-blog-sidebar__block tk-blog-sidebar__newsletter">
        <h3 class="tk-blog-sidebar__title">Nieuwsbrief</h3>
        <p class="tk-blog-sidebar__text">
            Wij lanceren binnenkort een maandelijkse nieuwsbrief met reistips en Entry Fee-updates.
        </p>
        <form action="#" method="post" class="tk-blog-sidebar__form" onsubmit="return false;" aria-label="Nieuwsbrief-aanmelding — binnenkort beschikbaar">
            <label for="tk-newsletter-email" class="tk-sr-only">E-mailadres voor nieuwsbrief</label>
            <input type="email" id="tk-newsletter-email" class="tk-form__input" placeholder="uw@voorbeeld.nl" disabled>
            <button type="submit" class="tk-btn tk-btn--outline tk-btn--block" disabled>Binnenkort beschikbaar</button>
        </form>
    </section>

    <!-- CTA -->
    <section class="tk-blog-sidebar__block tk-blog-sidebar__cta">
        <h3 class="tk-blog-sidebar__title">Hulp nodig?</h3>
        <p>Wij verzorgen uw Suriname Entry Fee — vast tarief, persoonlijke begeleiding.</p>
        <a href="<?= tksr_attr(tksr_whatsapp_link()) ?>"
           class="tk-btn tk-btn--whatsapp tk-btn--block"
           target="_blank" rel="noopener noreferrer">
            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
            <span>Start via WhatsApp</span>
        </a>
    </section>
</aside>
