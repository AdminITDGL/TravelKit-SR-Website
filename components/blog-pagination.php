<?php
/**
 * Blog pagination controls.
 * Props:
 *   $page (int), $total_pages (int), $base_url (string — the current page URL without ?page=).
 */
$page = (int)($page ?? 1);
$total_pages = (int)($total_pages ?? 1);
$base_url = $base_url ?? tksr_blog_index_url();
if ($total_pages <= 1) return;

$makeUrl = function (int $p) use ($base_url): string {
    $sep = str_contains($base_url, '?') ? '&' : '?';
    return $p <= 1 ? $base_url : $base_url . $sep . 'page=' . $p;
};
?>
<nav class="tk-blog-pagination" aria-label="Paginering">
    <?php if ($page > 1): ?>
        <a href="<?= tksr_attr($makeUrl($page - 1)) ?>" class="tk-blog-pagination__prev" rel="prev">
            <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
            <span>Vorige</span>
        </a>
    <?php endif; ?>

    <ol class="tk-blog-pagination__list" role="list">
        <?php for ($i = 1; $i <= $total_pages; $i++):
            $isCurrent = $i === $page;
        ?>
            <li>
                <?php if ($isCurrent): ?>
                    <span class="tk-blog-pagination__num is-active" aria-current="page"><?= tksr_e((string)$i) ?></span>
                <?php else: ?>
                    <a href="<?= tksr_attr($makeUrl($i)) ?>" class="tk-blog-pagination__num"><?= tksr_e((string)$i) ?></a>
                <?php endif; ?>
            </li>
        <?php endfor; ?>
    </ol>

    <?php if ($page < $total_pages): ?>
        <a href="<?= tksr_attr($makeUrl($page + 1)) ?>" class="tk-blog-pagination__next" rel="next">
            <span>Volgende</span>
            <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        </a>
    <?php endif; ?>
</nav>
