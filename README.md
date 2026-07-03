# TravelKit SR — Website

> Premium international SEO website that helps Dutch travellers apply for the **Suriname Entry Fee** — quickly, affordably, and with personal assistance.

- **Company:** TravelKitSR Ltd
- **Repository:** [TravelKit-SR-Website](https://github.com/AdminITDGL/TravelKit-SR-Website)
- **Language of the site:** 100 % Dutch (`nl_NL`)
- **Primary lead channel:** WhatsApp
- **Secondary lead channel:** Contact form
- **Payment in Phase 1:** none — lead generation only

---

## 1. Project Goals

| Priority | Goal | KPI |
|----------|------|-----|
| P0 | Convert Dutch travellers into WhatsApp leads | WhatsApp click-through rate |
| P1 | Convert visitors into contact-form enquiries | Form submissions / session |
| P2 | Rank organically for Dutch keywords around *"Suriname entry fee"*, *"Suriname visum"*, *"Suriname toeristenkaart"* | GSC impressions & positions |
| P3 | Build trust as a professional, government-service-grade provider | Bounce rate, time on page, reviews |

---

## 2. Technology Stack

| Layer | Choice | Rationale |
|-------|--------|-----------|
| Server-side | **PHP 8.3+** | Mature, cPanel-friendly, no build step needed |
| Markup | HTML5 (semantic) | Accessibility + SEO |
| Styling | **CSS3** + **Bootstrap 5.3** + design-tokens (`assets/css/design-system.css`) | Utility scaffolding + brand system |
| Scripting | **Vanilla JavaScript** | Zero-dependency, fastest LCP/INP |
| Icons | **Font Awesome** (free) | Broad glyph set, low cost |
| Database | MySQL (Phase 2) | Ready when leads → CRM migration begins |
| Web server | Apache 2.4 (cPanel) | Matches production host |
| VCS | Git → GitHub | Single source of truth |

> **Never assume Vercel or any JS-first host.** Deployment target is **cPanel + Apache**.

---

## 3. Folder Structure

```
TravelKit-SR-Website/
├── index.php                    # Homepage (Phase 2)
├── .htaccess                    # HTTPS, caching, security, clean URLs
├── .gitignore
├── .env.example                 # Copy to .env for local
├── README.md
│
├── assets/
│   ├── css/
│   │   ├── design-system.css    # Design tokens (single source of truth)
│   │   └── style.css            # Global styles (Phase 2)
│   ├── js/
│   │   └── main.js              # Site-wide JS (Phase 2)
│   ├── img/
│   │   ├── logo/                # Brand marks
│   │   ├── icons/               # Custom SVG icons
│   │   ├── hero/                # Hero visuals
│   │   └── og/                  # Open Graph / social share
│   └── fonts/                   # Self-hosted font fallbacks (if any)
│
├── includes/                    # PHP partials (protected by .htaccess)
│   ├── config/
│   │   ├── config.php           # App config loader (reads .env)
│   │   ├── constants.php        # Global constants (URLs, contacts)
│   │   └── smtp.php             # SMTP creds (gitignored)
│   ├── components/              # Reusable UI partials
│   │   ├── header.php
│   │   ├── footer.php
│   │   ├── nav.php
│   │   ├── hero.php
│   │   ├── cta-whatsapp.php     # Floating WhatsApp button
│   │   ├── contact-form.php
│   │   ├── testimonial-card.php
│   │   ├── faq-accordion.php
│   │   ├── trust-badges.php
│   │   ├── breadcrumb.php
│   │   └── ...
│   └── helpers/                 # Pure PHP utilities
│       ├── seo.php              # Meta / OG / hreflang helpers
│       ├── schema.php           # JSON-LD builders (Phase 2)
│       ├── security.php         # CSRF, sanitisation
│       ├── mail.php             # SMTP wrapper
│       └── url.php              # Canonical / slug helpers
│
├── pages/                       # Landing / secondary pages (Phase 2)
│   ├── over-ons.php
│   ├── contact.php
│   ├── suriname-entry-fee.php
│   ├── veelgestelde-vragen.php
│   ├── privacy.php
│   └── voorwaarden.php
│
├── blog/                        # Editorial content (Phase 2)
│   └── [slug].php
│
├── admin/                       # Simple lead viewer (Phase 2)
├── api/                         # Form endpoints, WhatsApp deep-link, etc.
├── data/                        # CSV fallback for leads, cached JSON
├── logs/                        # PHP + application logs (gitignored)
│
└── .github/
    └── workflows/               # CI: lint, deploy-to-cPanel via FTP/SSH
```

---

## 4. Design System (summary — full tokens in `assets/css/design-system.css`)

### 4.1 Brand colours (from logo)

| Role | Hex | Where |
|------|-----|-------|
| **Primary** — Deep Ocean Blue | `#0F2C5E` | Headings, primary CTAs, header, links |
| **Secondary** — Suriname Green | `#2FA84F` | Success states, "Start aanvraag" CTAs, WhatsApp accents |
| **Accent** — Sunlit Gold | `#F5A623` | Highlights, hover states, badges, ratings |
| Tertiary tint — Sky | `#B8E4F2` | Section backgrounds, soft accents |
| Surface | `#FFFFFF` / `#F7FAFC` / `#EEF4F9` | Page bg, soft bg, subtle bg |
| Text | `#1F2937` / `#6B7280` / `#0F2C5E` | Body / muted / strong |
| Border | `#E5E7EB` / `#D1D5DB` | Default / strong |

Full 50–900 scales are defined for primary, secondary, accent, and neutrals.

### 4.2 Typography

- **Headings** — [Manrope](https://fonts.google.com/specimen/Manrope) 700 / 800
- **Body** — [Inter](https://fonts.google.com/specimen/Inter) 400 / 500 / 600

Both cover **Latin Extended** — safe for Dutch diacritics (ë, ï, é, ü).
Load with `display=swap`, preconnect to `fonts.gstatic.com`.

### 4.3 Spacing (4 px grid)

Tokens `--tk-space-1 … --tk-space-32` — see design-system.css.

### 4.4 Border radius

| Token | Value | Used for |
|-------|-------|----------|
| `--tk-radius-md` | 10 px | Inputs |
| `--tk-radius-lg` | 14 px | Small cards |
| `--tk-radius-xl` | 20 px | Feature cards |
| `--tk-radius-pill` | 999 px | Buttons |

### 4.5 Shadows

Layered, blue-tinted (`rgba(15,44,94,…)`) — feels premium, not generic gray. Six levels: `xs`, `sm`, `md`, `lg`, `xl`, `focus`.

### 4.6 Buttons

| Variant | Background | Text | Use case |
|---------|-----------|------|----------|
| **Primary** | Deep Blue | White | Main page CTA (*"Vraag nu aan"*) |
| **Secondary** | Suriname Green | White | *"Start via WhatsApp"* |
| **Accent** | Sunlit Gold | Deep Blue | Promotional / limited-time |
| **Outline** | Transparent + blue border | Deep Blue | Tertiary actions |
| **Ghost** | Transparent | Deep Blue | In-line / text links |

All buttons: pill radius, `--tk-shadow-sm`, 220 ms ease transition, elevated `--tk-shadow-md` on hover, focus ring `--tk-shadow-focus`.

### 4.7 Forms

- Input radius: `--tk-radius-md`
- Border: `--tk-border` → `--tk-border-focus` on focus + focus ring
- Label above input (never placeholder-only — accessibility)
- Inline validation with green (success) / red (error) semantic tokens
- All fields have `<label>`, `aria-describedby` for help text, and error text linked via `aria-invalid`

### 4.8 Icon usage

- **Font Awesome free** for UI glyphs (chevrons, checks, phone, WhatsApp)
- **Custom SVG** in `assets/img/icons/` for brand-specific iconography (passport, entry-fee, Suriname map, plane, luggage — derived from logo motifs)
- Never use raster icons
- Icon size scale: `16 / 20 / 24 / 32 / 48 px`

### 4.9 Responsive breakpoints (align with Bootstrap 5.3)

| Name | Min width |
|------|-----------|
| xs | 0 |
| sm | 576 px |
| md | 768 px |
| lg | 992 px |
| xl | 1200 px |
| xxl | 1400 px |

Mobile-first. Container max width: `1200 px`, wide: `1320 px`.

---

## 5. Architecture

### 5.1 Rendering model

- Server-rendered PHP (no SPA, no hydration).
- Each URL maps to a single `.php` file (or router include in Phase 2).
- All pages start with:

  ```php
  <?php require __DIR__ . '/includes/config/config.php'; ?>
  <?php require __DIR__ . '/includes/components/header.php'; ?>
  ...
  <?php require __DIR__ . '/includes/components/footer.php'; ?>
  ```

- **No inline CSS, no inline JS** except critical above-the-fold styles.

### 5.2 Reusable PHP components

| Component | Responsibility |
|-----------|---------------|
| `header.php` | `<head>`, meta, CSS, opening `<body>`, top-nav |
| `nav.php` | Navigation menu (mobile + desktop) |
| `hero.php` | Configurable hero block (title, subtitle, CTA slots) |
| `footer.php` | Footer nav, KvK info, legal, closing scripts |
| `cta-whatsapp.php` | Floating WhatsApp bubble (fixed, z-index high) |
| `contact-form.php` | Contact + CSRF + honeypot + reCAPTCHA slot |
| `faq-accordion.php` | FAQ block with schema-friendly markup |
| `testimonial-card.php` | Single review card |
| `trust-badges.php` | Payment / SSL / KvK / review-platform badges |
| `breadcrumb.php` | Breadcrumb trail (SEO + UX) |
| `seo-meta.php` | Meta title/description/canonical/OG/hreflang/JSON-LD |

Components accept a `$props` array — kept simple, no framework.

### 5.3 Reusable Bootstrap components (customised via CSS variables)

Bootstrap 5.3 provides the grid, utilities, and unopinionated primitives; **branding overrides** live in `design-system.css`. Recommended primitives:

- `.container` / `.row` / `.col-*` — grid
- `.navbar` — top nav
- `.card` — content cards
- `.accordion` — FAQ
- `.modal` — WhatsApp / lead modal
- `.form-control`, `.form-label`, `.form-check`, `.input-group`
- `.btn` (heavily overridden — see §4.6)
- Utility classes (`.d-*`, `.gap-*`, `.text-*`) — used sparingly, never for brand colours

### 5.4 SEO architecture

- One `<h1>` per page, meta-title ≤ 60 chars, meta-description 140–160 chars.
- Canonical URL on every page.
- `hreflang="nl-NL"` + `x-default` set (only Dutch in Phase 1 — but structure ready for `en`, `de`, `fr`).
- **JSON-LD schema** helpers (Phase 2): `Organization`, `LocalBusiness`, `BreadcrumbList`, `FAQPage`, `Service`, `Review`.
- `robots.txt` + XML sitemap generated in Phase 2.
- Clean URLs (`.php` hidden via `.htaccess`).
- Semantic HTML5 landmarks (`<header> <nav> <main> <article> <section> <aside> <footer>`).
- Core Web Vitals targets: **LCP < 2.0 s**, **INP < 200 ms**, **CLS < 0.05**.
- All images: WebP with JPG fallback, explicit `width`/`height`, `loading="lazy"` below the fold, `fetchpriority="high"` for hero.
- Font loading via `preconnect` + `display=swap` — no FOIT.

### 5.5 Future scalability

- **Phase 2 — CMS-lite:** move page copy to JSON/DB, admin panel edits without deploy.
- **Phase 3 — Multilingual:** English / German / French — folder-per-locale (`/en/`, `/de/`, `/fr/`) with shared components.
- **Phase 4 — Payments:** add Stripe / Mollie iDEAL when the government API allows on-behalf-of submissions.
- **Phase 5 — CRM integration:** push leads to HubSpot / Pipedrive via `/api/leads` webhook.
- **Blog engine:** flat-file Markdown → PHP renderer (no DB required to start).
- **Design tokens** stay stable — adding locales/pages never requires a rebrand.

---

## 6. Coding Standards

- **PHP:** follow **PSR-12**, strict types where sensible (`declare(strict_types=1);`), UTF-8 without BOM.
- **HTML:** valid HTML5, all attributes lowercase, always close voids consistently.
- **CSS:** use design-system tokens (`var(--tk-*)`) — no raw hex in components. BEM-ish class naming (`.tk-card`, `.tk-card__title`, `.tk-card--featured`).
- **JS:** ES2020+, no jQuery. Small files in `assets/js/`. Prefix data-attributes with `data-tk-*`.
- **Accessibility:** WCAG 2.1 AA. All interactive elements keyboard-reachable, visible focus ring, sufficient contrast (verify with axe/Lighthouse).
- **Security:** escape all output (`htmlspecialchars`), CSRF token on every POST, honeypot + rate-limit on forms, no secrets in code (`.env` only), prepared statements only.
- **Performance:** critical CSS inlined, defer non-critical JS, lazy-load images/iframes, HTTP/2 + gzip enabled via `.htaccess`.

## 7. Naming Conventions

| Element | Convention | Example |
|---------|-----------|---------|
| PHP files | `kebab-case.php` | `suriname-entry-fee.php` |
| PHP functions | `snake_case()` prefixed `tksr_` | `tksr_render_hero()` |
| PHP constants | `UPPER_SNAKE_CASE` prefixed `TKSR_` | `TKSR_APP_URL` |
| CSS classes | `.tk-block__element--modifier` | `.tk-hero__title--accent` |
| CSS custom props | `--tk-<category>-<role>` | `--tk-primary-600` |
| JS variables | `camelCase` | `whatsappNumber` |
| Image files | `kebab-case.ext` + descriptive | `hero-plane-suriname.webp` |
| URLs | Dutch, kebab-case | `/suriname-entry-fee` |

## 8. Git Branch Strategy — trunk-based, PR-reviewed

- **`main`** — always deployable, protected, PR + review required.
- **`feat/<slug>`** — new features (`feat/hero-block`, `feat/whatsapp-cta`).
- **`fix/<slug>`** — bug fixes (`fix/form-validation`).
- **`chore/<slug>`** — non-code (docs, CI, deps).
- **`content/<slug>`** — copy-only changes on marketing pages.
- **`hotfix/<slug>`** — urgent production fix, PR straight to `main`.

Commit format — **Conventional Commits**:

```
feat(hero): add centered hero with dual CTA
fix(form): sanitize phone input before mail send
chore(css): tighten shadow tokens
content(faq): expand entry-fee refund answer
```

PRs squash-merge into `main`. Tags: `v1.0.0`, `v1.1.0`… (SemVer).

## 9. Local Development

```bash
# 1. Clone
git clone https://github.com/AdminITDGL/TravelKit-SR-Website.git
cd TravelKit-SR-Website

# 2. Configure
cp .env.example .env
# fill in SMTP + WhatsApp values

# 3. Serve  (PHP built-in server)
php -S localhost:8000
# open http://localhost:8000
```

No Composer, no Node required for Phase 1. Composer is added in Phase 2 when we introduce PHPMailer + a router.

## 10. Deployment (cPanel)

1. Build step: none.
2. Upload via **Git → cPanel Git Version Control** (pull from `main`), or GitHub Action FTP-Deploy to `public_html/`.
3. Set `.env` on server (never commit).
4. Verify: HTTPS forced, sitemap.xml reachable (Phase 2), 404 page renders, Lighthouse ≥ 95.

---

## 11. Legal / Compliance (Phase 2 checklist)

- Cookie banner (TCF-compatible if Analytics/Meta added)
- Privacy policy (GDPR / AVG)
- Terms & conditions
- KvK number + BTW/VAT number in footer
- Consumer rights (14-day withdrawal — where applicable)

---

## Licence

Proprietary. © TravelKitSR Ltd. All rights reserved.
