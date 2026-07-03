<section class="tk-section" id="wat-is-entry-fee" aria-labelledby="tk-what-title">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-7">
                <span class="tk-section__eyebrow">Wat is de Entry Fee?</span>
                <h2 id="tk-what-title" class="tk-section__title">Uitleg van de Suriname Entry Fee</h2>

                <p>
                    De Suriname Entry Fee is een <strong>verplichte inreisbijdrage</strong> die iedere
                    reiziger vanaf 12 jaar bij binnenkomst in Suriname betaalt.
                </p>
                <p>
                    Het bedrag is <strong><?= tksr_e(tksr_price()) ?> per persoon</strong> en geldt voor
                    zowel toeristische als zakelijke reizen. De aanvraag moet vooraf online worden ingediend
                    bij de Surinaamse autoriteiten.
                </p>
                <p>
                    De Entry Fee is <strong>geen visum</strong>. Het is een aparte inreisbijdrage. Zonder
                    een geldige bevestiging kan de toegang tot Suriname worden geweigerd.
                </p>
                <p>
                    De opbrengst wordt gebruikt voor het onderhoud van toeristische voorzieningen,
                    natuurbeheer en het beheer van luchthavenfaciliteiten in Suriname.
                </p>

                <div class="tk-hero__cta" style="margin-top: var(--tk-space-6);">
                    <a href="<?= tksr_attr(tksr_whatsapp_link()) ?>"
                       class="tk-btn tk-btn--whatsapp"
                       target="_blank" rel="noopener noreferrer">
                        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                        <span>Direct beginnen</span>
                    </a>
                    <a href="<?= tksr_attr(tksr_url('#faq')) ?>"
                       class="tk-btn tk-btn--ghost">
                        Meer vragen? Ga naar FAQ
                    </a>
                </div>
            </div>

            <div class="col-lg-5">
                <aside class="tk-info-card" data-tk-reveal aria-labelledby="tk-info-card-title">
                    <div class="tk-info-card__head">
                        <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                        <span id="tk-info-card-title">Belangrijk om te weten</span>
                    </div>
                    <ul class="tk-info-card__list" role="list">
                        <li>
                            <span class="tk-info-card__key">Bedrag</span>
                            <span class="tk-info-card__val"><?= tksr_e(tksr_price()) ?> per persoon</span>
                        </li>
                        <li>
                            <span class="tk-info-card__key">Verplicht vanaf</span>
                            <span class="tk-info-card__val">12 jaar</span>
                        </li>
                        <li>
                            <span class="tk-info-card__key">Aanvraag</span>
                            <span class="tk-info-card__val">Vooraf, online</span>
                        </li>
                        <li>
                            <span class="tk-info-card__key">Geldig voor</span>
                            <span class="tk-info-card__val">Eén inreis</span>
                        </li>
                        <li>
                            <span class="tk-info-card__key">Bevestiging</span>
                            <span class="tk-info-card__val">Per e-mail</span>
                        </li>
                        <li>
                            <span class="tk-info-card__key">Verwerkingstijd</span>
                            <span class="tk-info-card__val">Meestal &lt; 24 uur</span>
                        </li>
                    </ul>
                </aside>
            </div>
        </div>
    </div>
</section>
