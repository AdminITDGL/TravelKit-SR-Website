<header class="tk-header" role="banner" data-tk-nav>
    <nav class="tk-nav" role="navigation" aria-label="Hoofdmenu">
        <div class="container tk-nav__container">

            <a href="<?= tksr_attr(tksr_url()) ?>" class="tk-nav__brand" aria-label="TravelKit SR — home">
                <img src="<?= tksr_attr(tksr_asset('images/logo/logo-travelkit-sr.png')) ?>"
                     alt="TravelKit SR — Suriname Entry Fee service"
                     width="173" height="72"
                     class="tk-nav__logo"
                     data-tk-eager>
            </a>

            <button type="button"
                    class="tk-nav__toggle"
                    aria-controls="tk-nav-menu"
                    aria-expanded="false"
                    aria-label="Menu openen"
                    data-tk-nav-toggle>
                <span class="tk-nav__toggle-bar"></span>
                <span class="tk-nav__toggle-bar"></span>
                <span class="tk-nav__toggle-bar"></span>
            </button>

            <div class="tk-nav__menu" id="tk-nav-menu">
                <ul class="tk-nav__list" role="list">
                    <li>
                        <a class="tk-nav__link<?= tksr_is_current('home') ? ' is-active' : '' ?>"
                           href="<?= tksr_attr(tksr_url()) ?>"
                           <?= tksr_is_current('home') ? 'aria-current="page"' : '' ?>>Home</a>
                    </li>
                    <li>
                        <a class="tk-nav__link<?= tksr_is_current('suriname-entry-fee') ? ' is-active' : '' ?>"
                           href="<?= tksr_attr(tksr_url('suriname-entry-fee.php')) ?>"
                           <?= tksr_is_current('suriname-entry-fee') ? 'aria-current="page"' : '' ?>>Suriname Entry Fee</a>
                    </li>
                    <li>
                        <a class="tk-nav__link<?= str_contains(tksr_current_path(), '/blog') ? ' is-active' : '' ?>"
                           href="<?= tksr_attr(tksr_url('blog/')) ?>">Blog</a>
                    </li>
                    <li>
                        <a class="tk-nav__link<?= tksr_is_current('faq') ? ' is-active' : '' ?>"
                           href="<?= tksr_attr(tksr_url('faq.php')) ?>"
                           <?= tksr_is_current('faq') ? 'aria-current="page"' : '' ?>>FAQ</a>
                    </li>
                    <li>
                        <a class="tk-nav__link<?= tksr_is_current('about') ? ' is-active' : '' ?>"
                           href="<?= tksr_attr(tksr_url('about.php')) ?>"
                           <?= tksr_is_current('about') ? 'aria-current="page"' : '' ?>>Over ons</a>
                    </li>
                    <li>
                        <a class="tk-nav__link<?= tksr_is_current('contact') ? ' is-active' : '' ?>"
                           href="<?= tksr_attr(tksr_url('contact.php')) ?>"
                           <?= tksr_is_current('contact') ? 'aria-current="page"' : '' ?>>Contact</a>
                    </li>
                </ul>

                <a href="<?= tksr_attr(tksr_whatsapp_link()) ?>"
                   class="tk-btn tk-btn--whatsapp tk-nav__cta"
                   target="_blank" rel="noopener noreferrer"
                   aria-label="Start een WhatsApp-gesprek met TravelKit SR">
                    <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                    <span>Start via WhatsApp</span>
                </a>
            </div>
        </div>
    </nav>
</header>
