<?php
/**
 * Pricing card. Props (all optional):
 *   $included  string[]   list of what the price covers
 *   $excluded  string[]   list of what it doesn't (renders only when non-empty)
 */
$included = $included ?? [
    'Volledige aanvraag door ons team',
    'Controle van uw gegevens en documenten',
    'Persoonlijke begeleiding via WhatsApp',
    'Officiële bevestiging per e-mail',
    'Ondersteuning tot uw vertrekdatum',
    'Ook voor gezinnen en groepen',
];
$excluded = $excluded ?? [];
?>
<section class="tk-section tk-section--soft" id="prijs" aria-labelledby="tk-pricing-title">
    <div class="container">
        <header class="tk-section__header">
            <span class="tk-section__eyebrow">Transparante prijs</span>
            <h2 id="tk-pricing-title" class="tk-section__title">Eén vast tarief. Alles inbegrepen.</h2>
            <p class="tk-section__subtitle">
                Geen abonnement, geen verborgen kosten, geen verrassingen achteraf.
            </p>
        </header>

        <div class="tk-pricing">
            <div class="tk-pricing__card" data-tk-reveal>
                <div class="tk-pricing__ribbon">Meest gekozen</div>
                <div class="tk-pricing__head">
                    <span class="tk-pricing__label">Suriname Entry Fee aanvraag</span>
                    <div class="tk-pricing__amount">
                        <span class="tk-pricing__currency">€</span>
                        <span class="tk-pricing__value"><?= tksr_e((string)TKSR_PRICE) ?></span>
                        <span class="tk-pricing__unit">per persoon</span>
                    </div>
                    <p class="tk-pricing__note">
                        Inclusief de officiële Entry Fee én onze volledige service.
                    </p>
                </div>

                <ul class="tk-pricing__list" role="list">
                    <?php foreach ($included as $item): ?>
                        <li><i class="fa-solid fa-check" aria-hidden="true"></i><?= tksr_e($item) ?></li>
                    <?php endforeach; ?>
                </ul>

                <?php if (!empty($excluded)): ?>
                    <div class="tk-pricing__excluded">
                        <span class="tk-pricing__excluded-label">Niet inbegrepen</span>
                        <ul class="tk-pricing__excluded-list" role="list">
                            <?php foreach ($excluded as $item): ?>
                                <li><i class="fa-solid fa-xmark" aria-hidden="true"></i><?= tksr_e($item) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <div class="tk-pricing__cta">
                    <a href="<?= tksr_attr(tksr_whatsapp_link()) ?>"
                       class="tk-btn tk-btn--whatsapp tk-btn--lg tk-btn--block"
                       target="_blank" rel="noopener noreferrer">
                        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                        <span>Start uw aanvraag via WhatsApp</span>
                    </a>
                    <a href="<?= tksr_attr(tksr_url('contact.php')) ?>"
                       class="tk-btn tk-btn--ghost tk-btn--block">
                        Liever eerst een vraag stellen? Neem contact op
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
