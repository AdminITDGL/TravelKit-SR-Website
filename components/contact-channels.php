<section class="tk-section" aria-labelledby="tk-channels-title">
    <div class="container">
        <header class="tk-section__header">
            <span class="tk-section__eyebrow">Kies uw kanaal</span>
            <h2 id="tk-channels-title" class="tk-section__title">Zo bereikt u ons het snelst</h2>
            <p class="tk-section__subtitle">
                Drie manieren om contact op te nemen — kies wat het beste bij u past.
            </p>
        </header>

        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <article class="tk-channel tk-channel--whatsapp" data-tk-reveal>
                    <div class="tk-channel__icon"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i></div>
                    <h3 class="tk-channel__title">Direct via WhatsApp</h3>
                    <p class="tk-channel__text">
                        De snelste route. Doorgaans binnen 30 minuten antwoord tijdens werkdagen —
                        ideaal voor korte vragen of last-minute aanvragen.
                    </p>
                    <a href="<?= tksr_attr(tksr_whatsapp_link()) ?>"
                       class="tk-btn tk-btn--whatsapp tk-btn--block"
                       target="_blank" rel="noopener noreferrer">
                        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                        <span>Open WhatsApp</span>
                    </a>
                </article>
            </div>

            <div class="col-md-6 col-lg-4">
                <article class="tk-channel" data-tk-reveal data-tk-delay="1">
                    <div class="tk-channel__icon"><i class="fa-solid fa-envelope" aria-hidden="true"></i></div>
                    <h3 class="tk-channel__title">Per e-mail</h3>
                    <p class="tk-channel__text">
                        Handig voor langere vragen, bijlagen of zakelijke correspondentie.
                        Antwoord binnen één werkdag.
                    </p>
                    <a href="mailto:<?= tksr_attr(TKSR_EMAIL) ?>"
                       class="tk-btn tk-btn--outline tk-btn--block">
                        <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                        <span><?= tksr_e(TKSR_EMAIL) ?></span>
                    </a>
                </article>
            </div>

            <div class="col-md-6 col-lg-4">
                <article class="tk-channel" data-tk-reveal data-tk-delay="2">
                    <div class="tk-channel__icon"><i class="fa-solid fa-building" aria-hidden="true"></i></div>
                    <h3 class="tk-channel__title">Kantoorinformatie</h3>
                    <p class="tk-channel__text">
                        Wij werken vanuit Nederland en bedienen reizigers uit heel het land.
                        Bezoek uitsluitend op afspraak.
                    </p>
                    <a href="#contactformulier"
                       class="tk-btn tk-btn--ghost tk-btn--block">
                        <i class="fa-solid fa-arrow-down" aria-hidden="true"></i>
                        <span>Naar formulier</span>
                    </a>
                </article>
            </div>
        </div>
    </div>
</section>
