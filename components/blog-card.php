<?php
/**
 * Blog post card for listing grids.
 * Prop: $post (array) — expects slug, title, excerpt, date, category, content (for reading time).
 */
if (empty($post) || !is_array($post)) return;

$cat  = tksr_blog_category($post['category'] ?? '');
$read = tksr_blog_reading_time((string)($post['content'] ?? ''));
$hasImg = !empty($post['featured_image']);
?>
<article class="tk-blog-card" data-tk-reveal>
    <a href="<?= tksr_attr(tksr_blog_post_url($post['slug'])) ?>" class="tk-blog-card__media" aria-hidden="true" tabindex="-1">
        <?php if ($hasImg): ?>
            <img src="<?= tksr_attr($post['featured_image']) ?>"
                 alt="<?= tksr_attr($post['featured_image_alt'] ?? $post['title']) ?>"
                 loading="lazy" decoding="async">
        <?php else: ?>
            <div class="tk-blog-card__placeholder">
                <i class="<?= tksr_attr($cat['icon'] ?? 'fa-solid fa-newspaper') ?>" aria-hidden="true"></i>
            </div>
        <?php endif; ?>
    </a>

    <div class="tk-blog-card__body">
        <?php if ($cat): ?>
            <a href="<?= tksr_attr(tksr_blog_category_url($post['category'])) ?>" class="tk-blog-card__cat">
                <?= tksr_e($cat['name']) ?>
            </a>
        <?php endif; ?>

        <h3 class="tk-blog-card__title">
            <a href="<?= tksr_attr(tksr_blog_post_url($post['slug'])) ?>"><?= tksr_e($post['title']) ?></a>
        </h3>

        <?php if (!empty($post['excerpt'])): ?>
            <p class="tk-blog-card__excerpt"><?= tksr_e($post['excerpt']) ?></p>
        <?php endif; ?>

        <div class="tk-blog-card__meta">
            <time datetime="<?= tksr_attr($post['date'] ?? '') ?>">
                <i class="fa-solid fa-calendar" aria-hidden="true"></i>
                <?= tksr_e(tksr_blog_format_date($post['date'] ?? '')) ?>
            </time>
            <span>
                <i class="fa-solid fa-clock" aria-hidden="true"></i>
                <?= tksr_e((string)$read) ?> min. lezen
            </span>
        </div>
    </div>
</article>
