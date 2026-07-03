    </main>

    <footer class="tk-footer" role="contentinfo">
        <div class="container">
            <div class="row g-5 tk-footer__grid">

                <div class="col-lg-4">
                    <a href="<?= tksr_attr(tksr_url()) ?>" class="tk-footer__brand" aria-label="TravelKit SR — home">
                        <img src="<?= tksr_attr(tksr_asset('images/logo/logo-travelkit-sr.png')) ?>"
                             alt="TravelKit SR"
                             width="241" height="100"
                             loading="lazy">
                    </a>
                    <p class="tk-footer__tagline">
                        Wij regelen uw Suriname Entry Fee snel en zorgvuldig.
                        Persoonlijke begeleiding via WhatsApp — van eerste vraag tot bevestiging.
                    </p>
                </div>

                <div class="col-6 col-lg-2">
                    <h3 class="tk-footer__title">Menu</h3>
                    <ul class="tk-footer__list" role="list">
                        <li><a href="<?= tksr_attr(tksr_url()) ?>">Home</a></li>
                        <li><a href="<?= tksr_attr(tksr_url('suriname-entry-fee.php')) ?>">Suriname Entry Fee</a></li>
                        <li><a href="<?= tksr_attr(tksr_url('#werkwijze')) ?>">Werkwijze</a></li>
                        <li><a href="<?= tksr_attr(tksr_url('#prijs')) ?>">Prijs</a></li>
                        <li><a href="<?= tksr_attr(tksr_url('blog/')) ?>">Blog</a></li>
                        <li><a href="<?= tksr_attr(tksr_url('faq.php')) ?>">Veelgestelde vragen</a></li>
                        <li><a href="<?= tksr_attr(tksr_url('about.php')) ?>">Over ons</a></li>
                        <li><a href="<?= tksr_attr(tksr_url('contact.php')) ?>">Contact</a></li>
                    </ul>
                </div>

                <div class="col-6 col-lg-2">
                    <h3 class="tk-footer__title">Juridisch</h3>
                    <ul class="tk-footer__list" role="list">
                        <li><a href="<?= tksr_attr(tksr_url('privacy-policy.php')) ?>">Privacybeleid</a></li>
                        <li><a href="<?= tksr_attr(tksr_url('terms-and-conditions.php')) ?>">Algemene voorwaarden</a></li>
                        <li><a href="<?= tksr_attr(tksr_url('refund-policy.php')) ?>">Restitutiebeleid</a></li>
                        <li><a href="<?= tksr_attr(tksr_url('cookie-policy.php')) ?>">Cookiebeleid</a></li>
                        <li><a href="<?= tksr_attr(tksr_url('gdpr.php')) ?>">AVG-verklaring</a></li>
                    </ul>
                </div>

                <div class="col-lg-4">
                    <h3 class="tk-footer__title">Contact</h3>
                    <ul class="tk-footer__contact" role="list">
                        <li>
                            <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                            <a href="mailto:<?= tksr_attr(TKSR_EMAIL) ?>"><?= tksr_e(TKSR_EMAIL) ?></a>
                        </li>
                        <li>
                            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                            <a href="<?= tksr_attr(tksr_whatsapp_link()) ?>" target="_blank" rel="noopener noreferrer">
                                Start via WhatsApp
                            </a>
                        </li>
                    </ul>
                    <div class="tk-footer__social" aria-label="Volg TravelKit SR">
                        <a href="#" aria-label="TravelKit SR op Facebook" class="tk-footer__social-icon">
                            <i class="fa-brands fa-facebook-f" aria-hidden="true"></i>
                        </a>
                        <a href="#" aria-label="TravelKit SR op Instagram" class="tk-footer__social-icon">
                            <i class="fa-brands fa-instagram" aria-hidden="true"></i>
                        </a>
                        <a href="#" aria-label="TravelKit SR op LinkedIn" class="tk-footer__social-icon">
                            <i class="fa-brands fa-linkedin-in" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="tk-footer__bottom">
                <p>© <?= tksr_e(tksr_year()) ?> <?= tksr_e(TKSR_LEGAL_NAME) ?>. Alle rechten voorbehouden.</p>
                <p class="tk-footer__meta">
                    <?php if (TKSR_KVK): ?>KvK <?= tksr_e(TKSR_KVK) ?><?php if (TKSR_VAT): ?> · <?php endif; endif; ?>
                    <?php if (TKSR_VAT): ?>BTW <?= tksr_e(TKSR_VAT) ?><?php endif; ?>
                </p>
            </div>
        </div>
    </footer>

    <?php require_once __DIR__ . '/whatsapp.php'; ?>
    <?php require_once __DIR__ . '/cookie-banner.php'; ?>

    <!-- Bootstrap bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
            crossorigin="anonymous" defer></script>

    <!-- TravelKit SR JS bundle -->
    <script src="<?= tksr_attr(tksr_asset('js/performance.js')) ?>" defer></script>
    <script src="<?= tksr_attr(tksr_asset('js/navigation.js')) ?>" defer></script>
    <script src="<?= tksr_attr(tksr_asset('js/whatsapp.js')) ?>"  defer></script>
    <script src="<?= tksr_attr(tksr_asset('js/animations.js')) ?>" defer></script>
    <script src="<?= tksr_attr(tksr_asset('js/forms.js')) ?>"      defer></script>
    <script src="<?= tksr_attr(tksr_asset('js/cookie.js')) ?>"     defer></script>
    <script src="<?= tksr_attr(tksr_asset('js/main.js')) ?>"       defer></script>
</body>
</html>
