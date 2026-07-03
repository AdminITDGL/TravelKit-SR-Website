<?php
/**
 * Map placeholder.
 * Uses OpenStreetMap (no API key needed) centered on Netherlands.
 * Replace with a real Google Maps embed once a KvK-registered office address exists.
 */
?>
<section class="tk-section" id="kaart" aria-labelledby="tk-map-title">
    <div class="container">
        <header class="tk-section__header">
            <span class="tk-section__eyebrow">Kaart</span>
            <h2 id="tk-map-title" class="tk-section__title">Wij werken vanuit Nederland</h2>
            <p class="tk-section__subtitle">
                Onze service is beschikbaar voor reizigers uit heel Nederland.
            </p>
        </header>

        <div class="tk-map">
            <iframe
                title="Kaart van Nederland — serviceregio van TravelKit SR"
                src="https://www.openstreetmap.org/export/embed.html?bbox=3.31%2C50.75%2C7.22%2C53.55&amp;layer=mapnik"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                width="100%" height="440"></iframe>
            <div class="tk-map__badge">
                <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                <span>Serviceregio: Nederland</span>
            </div>
        </div>
    </div>
</section>
