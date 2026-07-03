<?php
/**
 * Category-grouped FAQ component.
 * Props:
 *   $groups (array) — each element:
 *     [
 *       'title'  => 'Algemeen',
 *       'anchor' => 'algemeen',
 *       'icon'   => 'fa-solid fa-circle-info',   // optional (FA classes)
 *       'faqs'   => [ ['q' => '...', 'a' => '...'], ... ]
 *     ]
 */
$groups = $groups ?? [];
if (empty($groups)) return;
?>
<section class="tk-section" id="alle-vragen" aria-labelledby="tk-faqgroups-title">
    <div class="container">
        <header class="tk-section__header">
            <span class="tk-section__eyebrow">Alle categorieën</span>
            <h2 id="tk-faqgroups-title" class="tk-section__title">Vind snel het antwoord op uw vraag</h2>
            <p class="tk-section__subtitle">
                Gecategoriseerd voor overzicht — spring direct naar het onderwerp dat u zoekt.
            </p>
        </header>

        <nav class="tk-faq-nav" aria-label="Categorieën">
            <ul>
                <?php foreach ($groups as $g): ?>
                    <li>
                        <a href="#<?= tksr_attr($g['anchor']) ?>">
                            <?php if (!empty($g['icon'])): ?>
                                <i class="<?= tksr_attr($g['icon']) ?>" aria-hidden="true"></i>
                            <?php endif; ?>
                            <?= tksr_e($g['title']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>

        <?php foreach ($groups as $gi => $g): ?>
            <article class="tk-faq-group" id="<?= tksr_attr($g['anchor']) ?>" aria-labelledby="tk-faqgroup-<?= tksr_e((string)$gi) ?>">
                <h3 class="tk-faq-group__title" id="tk-faqgroup-<?= tksr_e((string)$gi) ?>">
                    <?php if (!empty($g['icon'])): ?>
                        <i class="<?= tksr_attr($g['icon']) ?>" aria-hidden="true"></i>
                    <?php endif; ?>
                    <?= tksr_e($g['title']) ?>
                </h3>

                <div class="accordion tk-faq" id="tk-faq-accordion-<?= tksr_e((string)$gi) ?>">
                    <?php foreach ($g['faqs'] as $fi => $item):
                        $id = 'faq-' . $g['anchor'] . '-' . $fi;
                    ?>
                        <div class="accordion-item tk-faq__item">
                            <h4 class="accordion-header">
                                <button class="accordion-button collapsed tk-faq__button"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#<?= tksr_attr($id) ?>"
                                        aria-expanded="false"
                                        aria-controls="<?= tksr_attr($id) ?>">
                                    <?= tksr_e($item['q']) ?>
                                </button>
                            </h4>
                            <div id="<?= tksr_attr($id) ?>"
                                 class="accordion-collapse collapse"
                                 data-bs-parent="#tk-faq-accordion-<?= tksr_e((string)$gi) ?>">
                                <div class="accordion-body tk-faq__body">
                                    <?= tksr_e($item['a']) ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="tk-faq-group__cta">
                    <p>
                        Uw vraag over <em><?= tksr_e($g['title']) ?></em> niet gevonden?
                    </p>
                    <a href="<?= tksr_attr(tksr_whatsapp_link()) ?>"
                       class="tk-btn tk-btn--whatsapp"
                       target="_blank" rel="noopener noreferrer">
                        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                        <span>Stel uw vraag via WhatsApp</span>
                    </a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
