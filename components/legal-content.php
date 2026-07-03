<?php
/**
 * Legal page renderer with sticky TOC + section body.
 * Props (all developer-authored → rendered as HTML, not escaped):
 *   $intro         string  opening paragraph(s)
 *   $sections      array   [['title'=>'', 'anchor'=>'', 'body'=>'<HTML>'], ...]
 *   $last_updated  string  "2 juli 2026"
 */
$intro        = $intro        ?? '';
$sections     = $sections     ?? [];
$last_updated = $last_updated ?? '';
?>
<section class="tk-section" aria-labelledby="tk-legal-title">
    <div class="container">
        <div class="row g-5">

            <aside class="col-lg-4 col-xl-3">
                <nav class="tk-legal-toc" aria-label="Inhoudsopgave">
                    <h2 class="tk-legal-toc__title">Inhoudsopgave</h2>
                    <ol>
                        <?php foreach ($sections as $s): ?>
                            <li><a href="#<?= tksr_attr($s['anchor']) ?>"><?= tksr_e($s['title']) ?></a></li>
                        <?php endforeach; ?>
                    </ol>
                    <?php if ($last_updated): ?>
                        <p class="tk-legal-toc__meta">
                            <i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i>
                            Laatst bijgewerkt: <?= tksr_e($last_updated) ?>
                        </p>
                    <?php endif; ?>
                </nav>
            </aside>

            <article class="col-lg-8 col-xl-9">
                <?php if ($intro): ?>
                    <div class="tk-legal__intro"><?= $intro ?></div>
                <?php endif; ?>

                <?php foreach ($sections as $s): ?>
                    <section id="<?= tksr_attr($s['anchor']) ?>" class="tk-legal__section">
                        <h2 class="tk-legal__section-title"><?= tksr_e($s['title']) ?></h2>
                        <div class="tk-legal__body"><?= $s['body'] ?></div>
                    </section>
                <?php endforeach; ?>

                <div class="tk-legal__contact">
                    <h3>Vragen over dit document?</h3>
                    <p>
                        Neem contact met ons op via
                        <a href="mailto:<?= tksr_attr(TKSR_EMAIL) ?>"><?= tksr_e(TKSR_EMAIL) ?></a>
                        of stuur een bericht via
                        <a href="<?= tksr_attr(tksr_whatsapp_link()) ?>" target="_blank" rel="noopener noreferrer">WhatsApp</a>.
                        Wij helpen u graag verder.
                    </p>
                </div>
            </article>

        </div>
    </div>
</section>
