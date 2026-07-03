<?php
/**
 * Breadcrumb component.
 * Usage:
 *   tksr_include('breadcrumbs', ['items' => [
 *       ['name' => 'Home', 'url' => tksr_url()],
 *       ['name' => 'Over ons'],
 *   ]]);
 */
if (empty($items) || !is_array($items)) return;
?>
<nav class="tk-breadcrumb" aria-label="Kruimelpad">
    <div class="container">
        <ol class="tk-breadcrumb__list">
            <?php foreach ($items as $i => $item):
                $isLast = ($i === array_key_last($items));
            ?>
                <li class="tk-breadcrumb__item">
                    <?php if (!$isLast && !empty($item['url'])): ?>
                        <a href="<?= tksr_attr($item['url']) ?>"><?= tksr_e($item['name']) ?></a>
                        <i class="fa-solid fa-chevron-right tk-breadcrumb__sep" aria-hidden="true"></i>
                    <?php else: ?>
                        <span aria-current="page"><?= tksr_e($item['name']) ?></span>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</nav>
