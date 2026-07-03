<div class="tk-cookie"
     id="tk-cookie"
     role="dialog"
     aria-labelledby="tk-cookie-title"
     aria-describedby="tk-cookie-desc"
     hidden
     data-tk-cookie>
    <div class="tk-cookie__inner">
        <div class="tk-cookie__content">
            <h2 id="tk-cookie-title" class="tk-cookie__title">Wij respecteren uw privacy</h2>
            <p id="tk-cookie-desc" class="tk-cookie__text">
                Wij gebruiken cookies om deze website goed te laten werken, uw ervaring te verbeteren en het gebruik anoniem te analyseren.
                U bepaalt zelf welke cookies u toestaat. Lees meer in ons
                <a href="<?= tksr_attr(tksr_url('cookie-policy.php')) ?>">cookiebeleid</a>.
            </p>
        </div>
        <div class="tk-cookie__actions">
            <button type="button" class="tk-btn tk-btn--ghost"   data-tk-cookie-action="reject">Alleen noodzakelijk</button>
            <button type="button" class="tk-btn tk-btn--outline" data-tk-cookie-action="preferences">Voorkeuren</button>
            <button type="button" class="tk-btn tk-btn--primary" data-tk-cookie-action="accept">Alles accepteren</button>
        </div>
    </div>
</div>
