<?php
/**
 * Contact form. Reads $_GET['status'] to show success / error banners.
 * Posts to /api/contact.php with CSRF + honeypot + GDPR consent.
 */
$status = $_GET['status'] ?? '';
$code   = $_GET['code']   ?? '';
$fields = array_filter(explode(',', $_GET['fields'] ?? ''));
$errorMessages = [
    'csrf'       => 'Uw sessie is verlopen. Vernieuw de pagina en probeer het opnieuw.',
    'gdpr'       => 'U moet akkoord gaan met het privacybeleid om uw bericht te versturen.',
    'validation' => 'Enkele velden zijn niet correct ingevuld. Controleer de gemarkeerde velden hieronder.',
    'ratelimit'  => 'U heeft recent meerdere berichten verstuurd. Probeer het over enkele minuten opnieuw.',
];
?>
<section class="tk-section tk-section--soft" id="contactformulier" aria-labelledby="tk-form-title">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9 col-xl-8">
                <header class="tk-section__header">
                    <span class="tk-section__eyebrow">Contactformulier</span>
                    <h2 id="tk-form-title" class="tk-section__title">Stuur ons een bericht</h2>
                    <p class="tk-section__subtitle">
                        Vul het formulier in — wij nemen doorgaans binnen één werkdag contact op.
                        Voor snelle vragen adviseren wij WhatsApp.
                    </p>
                </header>

                <?php if ($status === 'success'): ?>
                    <div class="tk-alert tk-alert--success" role="status">
                        <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                        <div>
                            <strong>Bedankt voor uw bericht.</strong>
                            <p>Wij hebben uw aanvraag ontvangen en nemen zo snel mogelijk contact met u op — meestal binnen één werkdag.</p>
                        </div>
                    </div>
                <?php elseif ($status === 'error' && isset($errorMessages[$code])): ?>
                    <div class="tk-alert tk-alert--error" role="alert">
                        <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
                        <div>
                            <strong>Uw bericht kon niet worden verstuurd.</strong>
                            <p><?= tksr_e($errorMessages[$code]) ?></p>
                        </div>
                    </div>
                <?php endif; ?>

                <form method="post"
                      action="<?= tksr_attr(tksr_url('api/contact.php')) ?>"
                      class="tk-form"
                      novalidate
                      data-tk-form
                      aria-describedby="tk-form-help">

                    <input type="hidden" name="csrf" value="<?= tksr_attr(tksr_csrf_token()) ?>">

                    <!-- Honeypot — hidden from users, catches bots -->
                    <div class="tk-form__honeypot" aria-hidden="true">
                        <label for="website">Website (laat leeg)</label>
                        <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="tk-form__label">
                                Naam <span class="tk-form__req" aria-hidden="true">*</span>
                            </label>
                            <input type="text"
                                   id="name" name="name"
                                   class="tk-form__input <?= in_array('name', $fields, true) ? 'is-invalid' : '' ?>"
                                   required minlength="2" maxlength="120"
                                   autocomplete="name"
                                   placeholder="Voor- en achternaam"
                                   aria-required="true">
                            <span class="tk-form__error" id="err-name">Vul uw volledige naam in.</span>
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="tk-form__label">
                                E-mailadres <span class="tk-form__req" aria-hidden="true">*</span>
                            </label>
                            <input type="email"
                                   id="email" name="email"
                                   class="tk-form__input <?= in_array('email', $fields, true) ? 'is-invalid' : '' ?>"
                                   required maxlength="180"
                                   autocomplete="email"
                                   placeholder="uw@voorbeeld.nl"
                                   aria-required="true">
                            <span class="tk-form__error" id="err-email">Vul een geldig e-mailadres in.</span>
                        </div>

                        <div class="col-md-6">
                            <label for="phone" class="tk-form__label">Telefoonnummer</label>
                            <input type="tel"
                                   id="phone" name="phone"
                                   class="tk-form__input"
                                   maxlength="30"
                                   autocomplete="tel"
                                   placeholder="+31 6 12345678"
                                   pattern="[0-9+\-\s()]{6,}">
                            <span class="tk-form__hint">Optioneel — handig voor snelle WhatsApp-follow-up.</span>
                        </div>

                        <div class="col-md-6">
                            <label for="travel_date" class="tk-form__label">Geplande reisdatum</label>
                            <input type="date"
                                   id="travel_date" name="travel_date"
                                   class="tk-form__input"
                                   min="<?= tksr_attr(date('Y-m-d')) ?>">
                            <span class="tk-form__hint">Optioneel — helpt ons voorrang te bepalen.</span>
                        </div>

                        <div class="col-12">
                            <label for="message" class="tk-form__label">
                                Uw bericht <span class="tk-form__req" aria-hidden="true">*</span>
                            </label>
                            <textarea id="message" name="message"
                                      class="tk-form__input tk-form__textarea <?= in_array('message', $fields, true) ? 'is-invalid' : '' ?>"
                                      required minlength="10" maxlength="5000"
                                      rows="6"
                                      placeholder="Vertel ons kort waarmee wij u kunnen helpen — bijvoorbeeld met hoeveel personen u reist en wanneer."
                                      aria-required="true"></textarea>
                            <span class="tk-form__error" id="err-message">Uw bericht moet minimaal 10 tekens bevatten.</span>
                        </div>

                        <div class="col-12">
                            <div class="tk-form__check">
                                <input class="tk-form__checkbox"
                                       type="checkbox"
                                       id="gdpr" name="gdpr" required value="1"
                                       aria-required="true">
                                <label for="gdpr">
                                    Ik ga akkoord met het
                                    <a href="<?= tksr_attr(tksr_url('privacy-policy.php')) ?>" target="_blank" rel="noopener">privacybeleid</a>
                                    en de verwerking van mijn gegevens voor het beantwoorden van deze aanvraag.
                                    <span class="tk-form__req" aria-hidden="true">*</span>
                                </label>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="tk-form__actions">
                                <button type="submit" class="tk-btn tk-btn--primary tk-btn--lg">
                                    <i class="fa-solid fa-paper-plane" aria-hidden="true"></i>
                                    <span>Bericht versturen</span>
                                </button>
                                <a href="<?= tksr_attr(tksr_whatsapp_link()) ?>"
                                   class="tk-btn tk-btn--whatsapp tk-btn--lg"
                                   target="_blank" rel="noopener noreferrer">
                                    <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                                    <span>Liever WhatsApp</span>
                                </a>
                            </div>
                            <p class="tk-form__help" id="tk-form-help">
                                <i class="fa-solid fa-lock" aria-hidden="true"></i>
                                Uw gegevens worden versleuteld verzonden en uitsluitend gebruikt voor deze aanvraag.
                            </p>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
