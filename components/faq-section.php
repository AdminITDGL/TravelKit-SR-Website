<?php
$faqs = $faqs ?? [
    ['q' => 'Wat is de Suriname Entry Fee?',
     'a' => 'De Entry Fee is een verplichte bijdrage van € 59 die iedere reiziger vanaf 12 jaar betaalt bij binnenkomst in Suriname. De aanvraag moet vooraf online worden ingediend.'],
    ['q' => 'Hoe snel is mijn aanvraag geregeld?',
     'a' => 'De aanvraag zelf verzorgen wij doorgaans binnen één werkdag. U ontvangt de officiële bevestiging vaak dezelfde dag per e-mail.'],
    ['q' => 'Wat als mijn reisdatum verandert?',
     'a' => 'Stuur ons direct een bericht via WhatsApp. Wij passen uw aanvraag aan of dienen zo nodig een nieuwe in — kosteloos zolang de aanvraag nog niet is ingediend.'],
    ['q' => 'Krijg ik mijn geld terug als de aanvraag wordt afgewezen?',
     'a' => 'In het zeldzame geval dat de autoriteiten uw aanvraag afwijzen, ontvangt u onze servicekosten volledig terug. Zie ons restitutiebeleid voor de details.'],
    ['q' => 'Moeten kinderen ook een Entry Fee betalen?',
     'a' => 'Ja, kinderen vanaf 12 jaar hebben een eigen Entry Fee nodig. Wij verzorgen ook aanvragen voor gezinnen en groepen tegelijk.'],
    ['q' => 'Waarom TravelKit SR kiezen in plaats van zelf regelen?',
     'a' => 'Wij kennen het proces, controleren op fouten en zorgen dat uw aanvraag correct wordt ingediend. Geen zorgen over formulieren, taal of betalingsproblemen — u wordt persoonlijk begeleid.'],
];
?>
<section class="tk-section tk-section--soft" id="faq" aria-labelledby="tk-faq-title">
    <div class="container">
        <header class="tk-section__header">
            <span class="tk-section__eyebrow">Veelgestelde vragen</span>
            <h2 id="tk-faq-title" class="tk-section__title">
                Antwoord op de vragen die reizigers ons stellen
            </h2>
            <p class="tk-section__subtitle">
                Staat uw vraag er niet tussen? Wij helpen u graag persoonlijk via WhatsApp.
            </p>
        </header>

        <div class="accordion tk-faq" id="tk-faq-accordion">
            <?php foreach ($faqs as $i => $item):
                $id = 'faq-item-' . $i;
            ?>
                <div class="accordion-item tk-faq__item">
                    <h3 class="accordion-header">
                        <button class="accordion-button collapsed tk-faq__button"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#<?= tksr_attr($id) ?>"
                                aria-expanded="false"
                                aria-controls="<?= tksr_attr($id) ?>">
                            <?= tksr_e($item['q']) ?>
                        </button>
                    </h3>
                    <div id="<?= tksr_attr($id) ?>"
                         class="accordion-collapse collapse"
                         data-bs-parent="#tk-faq-accordion">
                        <div class="accordion-body tk-faq__body">
                            <?= tksr_e($item['a']) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="tk-faq__footer">
            <a href="<?= tksr_attr(tksr_url('faq.php')) ?>" class="tk-btn tk-btn--outline">
                Alle vragen bekijken
            </a>
            <a href="<?= tksr_attr(tksr_whatsapp_link()) ?>"
               class="tk-btn tk-btn--whatsapp"
               target="_blank" rel="noopener noreferrer">
                <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                Stel uw vraag via WhatsApp
            </a>
        </div>
    </div>
</section>
