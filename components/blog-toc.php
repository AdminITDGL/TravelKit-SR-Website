<?php
/**
 * Sticky Table of Contents for single-post pages.
 * Prop: $headings (array) — from tksr_blog_extract_headings().
 */
$headings = $headings ?? [];
if (empty($headings)) return;
?>
<nav class="tk-blog-toc" aria-label="Inhoudsopgave">
    <h3 class="tk-blog-toc__title">Inhoudsopgave</h3>
    <ol>
        <?php foreach ($headings as $h): ?>
            <li class="tk-blog-toc__item tk-blog-toc__item--h<?= tksr_e((string)$h['level']) ?>">
                <a href="#<?= tksr_attr($h['slug']) ?>"><?= tksr_e($h['text']) ?></a>
            </li>
        <?php endforeach; ?>
    </ol>
</nav>
