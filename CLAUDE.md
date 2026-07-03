# TravelKit SR — project context for Claude

**Project:** SEO/service website for TravelKitSR Ltd
**Business:** Dutch service that files Suriname Entry Fee applications on behalf of NL travellers
**Language:** All visible copy in Dutch (nl-NL). Code stays English.
**Repo:** [TravelKit-SR-Website](https://github.com/AdminITDGL/TravelKit-SR-Website)
**Host:** cPanel + Apache (never assume Vercel / Node / DB)
**Stack:** PHP 8.3, Bootstrap 5.3, vanilla JS, Font Awesome 6 Free

## Architecture rules

- Flat-file PHP, no framework, no build step
- Each URL = one `.php` file at project root (`/index.php`, `/faq.php`, `/blog/index.php`, …)
- Pages follow this pattern:
  ```php
  require_once __DIR__ . '/includes/config.php';
  require_once __DIR__ . '/includes/seo.php';
  require_once __DIR__ . '/includes/schema.php';
  tksr_seo_set([...]);
  tksr_schema_add(tksr_schema_organization());
  // ...more schema
  require_once __DIR__ . '/includes/header.php';
  tksr_component('name', ['prop' => value]);
  require_once __DIR__ . '/includes/footer.php';
  ```

## Folder map

| Path | Contents |
|------|----------|
| `/` | All page files (index, about, contact, faq, suriname-entry-fee, legal, 404, sitemap) |
| `assets/css/` | variables → global → components → animations → utilities → responsive |
| `assets/js/` | main, navigation, cookie, animations, whatsapp, forms, performance |
| `assets/images/logo/` | Logo (was 2 MB, cropped to 0.29 MB on 2026-07-03) |
| `includes/` | config, functions, seo, meta, schema, analytics, header, navigation, footer, whatsapp, cookie-banner, breadcrumbs |
| `components/` | All section-level UI blocks — 30+ props-accepting components |
| `blog/` | index, post, category, search + `data/{categories,loader,posts/}` |
| `api/` | Backend endpoints (contact form handler) |
| `logs/` | PHP + application logs (gitignored) |
| `data/` | CSV lead fallback (gitignored) |

## Conventions

| Element | Convention | Example |
|---------|-----------|---------|
| PHP functions | `snake_case`, prefixed `tksr_` | `tksr_url()`, `tksr_price()` |
| PHP constants | `UPPER_SNAKE`, prefixed `TKSR_` | `TKSR_PRICE`, `TKSR_SITE_URL` |
| CSS classes | BEM: `.tk-block__element--modifier` | `.tk-nav__link--active` |
| CSS custom props | `--tk-<category>-<role>` | `--tk-primary-600` |
| JS data attrs | `data-tk-*` | `data-tk-nav-toggle` |
| Dutch URLs | `kebab-case` | `/suriname-entry-fee` |

## Currency

**Always `€ 59,00`, never `€ 59.00`.** Dutch uses comma decimal. `tksr_price()` handles this — never hardcode the number, always use the helper or `TKSR_PRICE` constant.

## SEO / GEO

- Title ≤ 60 chars, description 140–160 chars
- Every page has: `Organization`, `WebSite`, `BreadcrumbList` in JSON-LD graph — plus a page-specific type (`Service`, `FAQPage`, `AboutPage`, `ContactPage`, `WebPage`, `BlogPosting`)
- Every page has `<link rel="canonical">` — use `tksr_url()` helper
- `hreflang="nl-nl"` + `x-default` on every page (English at `/en/` in a future phase)
- Analytics only fire after cookie consent — see `includes/analytics.php`

## Blog

- Posts stored as `blog/data/posts/<slug>.php` returning array with `slug, title, excerpt, category, date, modified, author, content, keywords`
- Loader at `blog/data/loader.php` auto-discovers, sorts by date desc, memoizes
- URL builders return query-string URLs in dev, pretty URLs work via `blog/.htaccess` in prod
- Reading time: `tksr_blog_reading_time()` — 220 WPM Dutch baseline
- TOC auto-generated from H2/H3 in post content
- WhatsApp CTA auto-injected after first H2

## Common pitfalls (learned)

- **Don't call blog helpers (`tksr_blog_*`) from `includes/navigation.php`** — those live in `blog/data/loader.php` which non-blog pages don't require, causing fatal errors mid-render. Use `tksr_url('blog/')` directly.
- **`?? ` operator** is PowerShell 7 only — Windows PowerShell 5.1 doesn't have it. Use `if/else`.
- **Bumping logo CSS `height` alone doesn't help** if the source PNG has transparent padding. Auto-crop the PNG at source instead.
- **Nav wrapping** kills header height. Add `white-space: nowrap` on `.tk-nav__link`.

## Deployment (cPanel)

1. Push to `main` on GitHub
2. cPanel Git Version Control → deploy pulls latest
3. Set `.env` on server (not committed) with: `APP_URL`, `WHATSAPP_NUMBER`, `SMTP_*`, `GA4_MEASUREMENT_ID`, `COMPANY_KVK`, `COMPANY_VAT`, `COMPANY_ADDRESS`
4. Verify: HTTPS, `/sitemap.xml`, `/robots.txt`, 404 works, Lighthouse ≥ 95

## Never do

- ❌ Translate content from English — write native Dutch or don't write
- ❌ Use `€ 59.00` (period) anywhere
- ❌ Hardcode the price — use `TKSR_PRICE`
- ❌ Assume Vercel / Node hosting
- ❌ Add build tooling (webpack, vite, etc.) — this is a flat-file PHP site
- ❌ Introduce a JS framework — vanilla only
- ❌ Skip `htmlspecialchars` on any user-visible interpolation
