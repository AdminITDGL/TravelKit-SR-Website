<section class="tk-section tk-cta-final" aria-labelledby="tk-cta-title">
    <div class="container">
        <div class="tk-cta-final__card" data-tk-reveal>
            <span class="tk-section__eyebrow" style="background: rgba(255,255,255,.12); color: var(--tk-accent-300);">
                Klaar voor vertrek?
            </span>
            <h2 id="tk-cta-title" class="tk-cta-final__title">
                Regel uw Suriname Entry Fee vandaag nog
            </h2>
            <p class="tk-cta-final__text">
                Stuur ons een bericht via WhatsApp — wij helpen u binnen enkele minuten op weg.
                Vast tarief van <?= tksr_e(tksr_price()) ?> per persoon, inclusief volledige service.
            </p>
            <div class="tk-cta-final__actions">
                <a href="<?= tksr_attr(tksr_whatsapp_link()) ?>"
                   class="tk-btn tk-btn--whatsapp tk-btn--xl"
                   target="_blank" rel="noopener noreferrer">
                    <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                    <span>Start via WhatsApp</span>
                </a>
                <a href="<?= tksr_attr(tksr_url('contact.php')) ?>"
                   class="tk-btn tk-btn--outline tk-btn--xl">
                    Naar contactformulier
                </a>
            </div>
            <p class="tk-cta-final__note">
                <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                Beveiligd, discreet en zonder abonnement.
            </p>
        </div>
    </div>
</section>
