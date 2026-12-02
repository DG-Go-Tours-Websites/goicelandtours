# CLAUDE.md: Go Iceland Tours

A Google Ads landing-page site (Laravel 12, server-rendered Blade) that replicates https://goicelandtours.com/.
It must load fast, rank, convert on mobile and capture every enquiry reliably.
**Update this file whenever you change anything it describes.**

## Stack
Laravel 12 / PHP 8.2+ (runs on XAMPP PHP 8.4), MySQL (`utf8mb4`; SQLite only in tests), Blade, Tailwind CSS v4 + Vite, Alpine.js
(plus `@alpinejs/focus`). No SPA, Filament, WordPress or page builders. Fonts are self-hosted via Fontsource.

## Run it (XAMPP)
`composer install && npm install`, copy `.env.example` to `.env`, `php artisan key:generate`, `php artisan migrate --seed`,
`php artisan storage:link`, `npm run build`, `php artisan serve` then open http://127.0.0.1:8000. MySQL must be running (XAMPP).
Full steps and troubleshooting: `docs/reference/LOCAL_XAMPP.md`. Tests: `php artisan test` (SQLite in memory, GHL blanked).

## Folder map
| Path | What |
|---|---|
| `routes/web.php`, `routes/admin.php` | Public routes (URLs mirror the reference site) and `/admin` |
| `app/Http/Controllers/` | Public controllers; `Admin/` for the admin area |
| `app/Services/EnquiryService.php` | The ONE place an enquiry is created (all forms use it) |
| `app/Services/Recaptcha.php` | Server-side reCAPTCHA v2 check (fails closed) |
| `app/Services/Ghl/` | GoHighLevel: `GhlFields` (all field names), `GhlClient`, `GhlPayload` |
| `app/Jobs/SyncEnquiryToGhl.php` | Queued CRM upsert; never blocks the enquiry |
| `app/Support/Consent.php` | The exact consent wording |
| `app/Http/Middleware/CaptureTracking.php` | First/last-touch UTM + ad-id capture; `SecurityHeaders.php` |
| `resources/views/` | `layouts/`, `partials/` (header, footer, enquiry fields), `components/`, `admin/` |
| `resources/js/enquiry.js` | Alpine handler shared by quiz and forms; `app.js` registers Alpine + fonts |
| `resources/css/app.css` | Tailwind v4 theme: **design tokens live here** |
| `config/goiceland.php` | Terms version, reCAPTCHA keys, GHL env mapping |
| `config/megamenu.php` | Header mega menu wording, nav labels and link-text rules (pictures in `public/images/menu/`) |
| `config/photos.php` | Photo keys, sizes, alt text, credits, keyword-to-photo rules |
| `config/admin_crud.php` | Definitions for the simple admin lists |
| `app/Console/Commands/ImportExportMedia.php` | `import:export-media`: downloads the media listed in your export (maps vs photos per package) |
| `app/Console/Commands/ImportImages.php` | `import:images`: imports owner-supplied photos (WebP, attached to packages by file name) |
| `app/Console/Commands/ImportWordpress.php`, `app/Support/Import/` | `import:wordpress`: loads the owner's WordPress export (text only); see `docs/reference/IMPORT_WORDPRESS.md` |
| `database/seeders/` | `DatabaseSeeder`, `ContentSeeder`, JSON data in `data/` (packages, FAQs, articles) |
| `docs/reference/` | The documentation set (see below) |

## Business rules that are not obvious from the code
- **Consent**: every form has a REQUIRED, unticked consent checkbox, enforced in the browser and by `EnquiryRequest` (`accepted`).
  Wording is in `App\Support\Consent` and must not change word-for-word (only link text may use "&"). The company name comes from
  Site settings (`SiteSetting::companyName()`). Each enquiry stores: consent flag, the exact text shown, `terms_version`
  (`config/goiceland.php`, bumped automatically when the Terms/Privacy pages are edited in admin), timestamp, IP, user agent, page URL.
  Bump the version by hand if the consent wording changes.
- **reCAPTCHA v2** on every form, explicit rendering (several per page, also in the modal), verified server-side, fail closed.
  Google's script is loaded lazily (on first interaction or when the modal opens). Local `.env` uses Google's test keys.
- **One form pipeline**: quiz, header modal, package quote, ask-a-question and contact all POST to `/enquiry`
  (`EnquiryController` -> `EnquiryService`). Honeypot field `website`, throttle 6/min and 30/hour per IP.
- **No JavaScript** must not lose leads: quiz step panels use `x-cloak` (hidden) while the final-step fields stay visible
  (`.js .quiz-fields` in app.css) and a `<noscript>` reCAPTCHA fallback is rendered.
- **Tracking**: first touch = 30-day cookie `git_first_touch`; last touch = session. Both stored on the enquiry.
  GTM only renders when the GTM ID setting is set. dataLayer events: `enquiry_submit` (form) and `enquiry_thank_you` (Thank You page).
- **GHL is OFF** whenever `GHL_API_TOKEN` or `GHL_LOCATION_ID` is empty (`GhlClient::enabled()`); token and location come from Admin → Site settings → Integrations (token stored encrypted, write-only) with `.env` as the fallback.
  Fields are matched by exact name: change a name in GHL and in `GhlFields` together. First-touch fields are written only when the
  contact has none. Tests must never reach the CRM (phpunit.xml blanks the env and tests use `Http::fake`).
- **Admin**: separate `admin_users` table and `admin` guard; seeded from `ADMIN_SEED_EMAIL`/`ADMIN_SEED_PASSWORD`. Cannot delete yourself or the last admin.
- **Content**: text and pictures are copied from the reference site (owner's request, 2 Dec 2026): `database/seeders/data/reference.json` + `public/images/ref/`, loaded by `ReferenceSeeder` (re-running it overwrites pages, FAQs, testimonials and package text). Do not invent new facts or show placeholders on the site; note doubtful claims in `docs/reference/CONTENT_TO_CONFIRM.md`.
 
- **Images**: free-licence only, stored locally, never hotlinked; every image is in `docs/reference/IMAGE_CREDITS.md`. Exception: pictures copied from the live site at the owner's request (`public/images/menu/`, `public/images/ref/`).

## Conventions
- Blade components for repeated UI (`x-button`, `x-photo`, `x-package-card`, `x-faq-item`, `x-form-field`, `x-icon`, `x-quiz-card`, `x-enquiry-form`, `x-enquiry-modal`).
- Colours, fonts, text roles and layout width come from the `@theme` block in `resources/css/app.css`; do not hard-code hex values in views.
- Open the enquiry modal from anywhere with `x-data @click.prevent="$dispatch('open-enquiry', { form, packageId, title })"` (keep the `href` as the no-JS fallback).
- Keep JavaScript small. Add icons to `components/icon.blade.php`.
- Write files without a UTF-8 BOM (Windows PowerShell 5.1 `Set-Content -Encoding utf8` adds one and breaks PHP).

- **Landing pages** (`App\Support\Reference::LANDING`) are `pages` rows with `sections.layout = landing`, rendered by the category template. Travel guides are `travel-guide/...` page rows.

## Gotchas
- XAMPP MySQL must be started from the Control Panel (it does not auto-start).
- `route:cache`/`config:cache` are used for performance checks; run `php artisan config:clear` before tests or they read cached values.
- `Package` and `Page` use slugs for route binding; admin package URLs use the slug, not the id.
- Blog articles are `pages` rows with slugs like `blog/my-article` (URL `/blog/my-article`); old root-level URLs 301 to them.
- The home header is transparent over the hero via `@section('overlay', '1')`.

## Docs
`docs/reference/`: IMPORT_WORDPRESS, LOCAL_XAMPP, DEPLOYMENT (Hostinger), ADMIN_GUIDE, FORMS_AND_TRACKING, GHL_INTEGRATION, SEO_CHECKLIST,
IMAGE_CREDITS, CONTENT_TO_CONFIRM, DESIGN_SYSTEM.
