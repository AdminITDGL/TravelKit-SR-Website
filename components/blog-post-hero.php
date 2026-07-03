<?php
/**
 * Hero block for a single blog post.
 * Prop: $post (array).
 */
if (empty($post)) return;

$cat  = tksr_blog_category($post['category'] ?? '');
$read = tksr_blog_reading_time((string)($post['content'] ?? ''));
?>
<section class="tk-blog-post-hero" aria-labelledby="tk-blog-post-title">
    <div class="tk-blog-post-hero__bg" aria-hidden="true">
        <div class="tk-hero__glow tk-hero__glow--blue"></div>
        <div class="tk-hero__glow tk-hero__glow--green"></div>
    </div>

    <div class="container">
        <nav class="tk-page-hero__breadcrumb" aria-label="Kruimelpad">
            <ol>
                <li><a href="<?= tksr_attr(tksr_url()) ?>">Home</a><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></li>
                <li><a href="<?= tksr_attr(tksr_blog_index_url()) ?>">Blog</a><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></li>
                <?php if ($cat): ?>
                    <li><a href="<?= tksr_attr(tksr_blog_category_url($post['category'])) ?>"><?= tksr_e($cat['name']) ?></a><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></li>
                <?php endif; ?>
                <li><span aria-current="page"><?= tksr_e($post['title']) ?></span></li>
            </ol>
        </nav>

        <div class="tk-blog-post-hero__content">
            <?php if ($cat): ?>
                <a href="<?= tksr_attr(tksr_blog_category_url($post['category'])) ?>" class="tk-blog-post-hero__cat">
                    <i class="<?= tksr_attr($cat['icon'] ?? 'fa-solid fa-newspaper') ?>" aria-hidden="true"></i>
                    <?= tksr_e($cat['name']) ?>
                </a>
            <?php endif; ?>

            <h1 id="tk-blog-post-title" class="tk-blog-post-hero__title"><?= tksr_e($post['title']) ?></h1>

            <?php if (!empty($post['excerpt'])): ?>
                <p class="tk-blog-post-hero__excerpt"><?= tksr_e($post['excerpt']) ?></p>
            <?php endif; ?>

            <div class="tk-blog-post-hero__meta">
                <span><i class="fa-solid fa-user-tie" aria-hidden="true"></i><?= tksr_e($post['author'] ?? TKSR_LEGAL_NAME) ?></span>
                <span><i class="fa-solid fa-calendar" aria-hidden="true"></i><time datetime="<?= tksr_attr($post['date'] ?? '') ?>"><?= tksr_e(tksr_blog_format_date($post['date'] ?? '')) ?></time></span>
                <span><i class="fa-solid fa-clock" aria-hidden="true"></i><?= tksr_e((string)$read) ?> min. lezen</span>
                <?php if (!empty($post['modified']) && $post['modified'] !== ($post['date'] ?? '')): ?>
                    <span><i class="fa-solid fa-pen" aria-hidden="true"></i>Bijgewerkt <time datetime="<?= tksr_attr($post['modified']) ?>"><?= tksr_e(tksr_blog_format_date($post['modified'])) ?></time></span>
                <?php endif; ?>
            </div>

            <?php if (!empty($post['featured_image'])): ?>
                <figure class="tk-blog-post-hero__figure">
                    <img src="<?= tksr_attr($post['featured_image']) ?>"
                         alt="<?= tksr_attr($post['featured_image_alt'] ?? $post['title']) ?>"
                         data-tk-eager>
                </figure>
            <?php endif; ?>
        </div>
    </div>
</section>
