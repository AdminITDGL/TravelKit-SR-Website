<section class="tk-hero" aria-labelledby="tk-hero-title">
    <div class="tk-hero__bg" aria-hidden="true">
        <div class="tk-hero__glow tk-hero__glow--blue"></div>
        <div class="tk-hero__glow tk-hero__glow--green"></div>
        <div class="tk-hero__glow tk-hero__glow--gold"></div>
    </div>

    <div class="container tk-hero__container">
        <div class="tk-hero__content">
            <span class="tk-hero__eyebrow">
                <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                Officiële Suriname Entry Fee aanvraag
            </span>

            <h1 id="tk-hero-title" class="tk-hero__title">
                Suriname Entry Fee
                <span class="tk-hero__title-accent">eenvoudig geregeld</span>
                — vanaf <?= tksr_e(tksr_price()) ?>
            </h1>

            <p class="tk-hero__subtitle">
                Wij verzorgen uw aanvraag persoonlijk via WhatsApp. Snelle verwerking,
                geen technisch gedoe en altijd op tijd geregeld voor uw vertrek naar Suriname.
            </p>

            <div class="tk-hero__cta">
                <a href="<?= tksr_attr(tksr_whatsapp_link()) ?>"
                   class="tk-btn tk-btn--whatsapp tk-btn--lg"
                   target="_blank" rel="noopener noreferrer"
                   aria-label="Start uw aanvraag via WhatsApp">
                    <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                    <span>Start via WhatsApp</span>
                </a>
                <a href="<?= tksr_attr(tksr_url('contact.php')) ?>"
                   class="tk-btn tk-btn--outline tk-btn--lg"
                   aria-label="Ga naar het contactformulier">
                    <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                    <span>Contactformulier</span>
                </a>
            </div>

            <ul class="tk-hero__trust" role="list">
                <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i>Persoonlijke begeleiding</li>
                <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i>Aanvraag binnen 1 werkdag</li>
                <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i>Nederlandstalig team</li>
                <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i>Vaste prijs, geen verrassingen</li>
            </ul>
        </div>

        <div class="tk-hero__visual" aria-hidden="true">
            <div class="tk-hero__card">
                <div class="tk-hero__card-header">
                    <i class="fa-solid fa-passport"></i>
                    <span>Entry Fee — Suriname</span>
                </div>
                <div class="tk-hero__card-row"><span>Bedrag</span><strong><?= tksr_e(tksr_price()) ?></strong></div>
                <div class="tk-hero__card-row"><span>Verwerking</span><strong>Binnen 24 uur</strong></div>
                <div class="tk-hero__card-row"><span>Begeleiding</span><strong>WhatsApp</strong></div>
                <div class="tk-hero__card-row tk-hero__card-row--status">
                    <span>Status</span>
                    <span class="tk-hero__card-badge">
                        <i class="fa-solid fa-check"></i>Klaar voor aanvraag
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>
