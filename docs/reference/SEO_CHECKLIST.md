# SEO and performance: pre-launch checklist

## What is already built
- Fully server-rendered HTML, one H1 per page, semantic landmarks, descriptive link text, skip link.
- Unique `<title>` and meta description per page (editable in admin; pages without one get a description from their text), canonical URL, Open Graph and Twitter tags.
- JSON-LD: `TravelAgency` (home; FAQ blocks were removed to match the reference), `BreadcrumbList` (all inner pages), `TouristTrip` (packages), `BlogPosting` (articles).
- `/sitemap.xml` (auto: home, packages, tour types, blog, published and indexable packages and pages) and `/robots.txt` (blocks `/admin`, `/thank-you`, `/enquiry`; points to the sitemap).
- Per-page/package `noindex` toggle in the admin. Filtered package lists and paginated pages are `noindex, follow`. The Thank You and 404 pages are `noindex`.
- Images: WebP with `srcset`, explicit width/height, the hero preloaded, everything below the fold lazy, meaningful alt text. Fonts are self-hosted (Latin subset) with `font-display: swap`.
- Minimal JavaScript; reCAPTCHA is loaded only when someone interacts with a form. Respects `prefers-reduced-motion`.
- Static files are compressed and cached for a year (`public/.htaccess`).

## Measured so far (Lighthouse, mobile emulation)
Run on this PC with debug off, caches built and gzip (as Apache will do), after a warm-up request. Re-run on the live site: lab numbers vary.

| Page | Performance | Accessibility | Best practices | SEO |
|---|---|---|---|---|
| Home | 92 | 100 | 100 | 100 |
| Package detail | 98 | 100 | 100 | 100 |
| Self Drive | 97 | 100 | 100 | 100 |
| Contact | 100 | 100 | 100 | 100 |
| Blog list | 94 | 100 | 100 | 100 |

Largest paint is 2.5 to 2.9 s on throttled mobile for image-heavy pages (Google's "good" is 2.5 s). Layout shift is 0. Without compression (PHP's built-in server) the home page scored 77, so make sure the live host compresses.
No horizontal scrolling at 360, 768 and 1280 px (checked on home, packages, a package, Self Drive, contact, about and blogs).

## Before launch: you must do
- [ ] Set the real **domain** in `APP_URL`; HTTPS on and forced.
- [ ] `APP_ENV=production`, `APP_DEBUG=false`, caches built (`config:cache`, `route:cache`, `view:cache`).
- [ ] Replace placeholder content listed in `CONTENT_TO_CONFIRM.md` (company name, address, prices, statistics, reviews, team, partner logos...).
- [ ] Real **reCAPTCHA v2** keys for the live domain (not the test keys).
- [ ] GTM container ID entered; Google Ads conversion tag attached to the `enquiry_thank_you` event and tested in Tag Assistant.
- [ ] GHL token and location set; `ghl:test` and `ghl:setup` pass; a test enquiry appears in GHL with UTM fields.
- [ ] Legal pages reviewed by a lawyer (Terms, Privacy). Consent wording approved.
- [ ] Replace the 160 px logo with a high-resolution original; consider real photography.
- [ ] Per-page SEO titles (max 70) and meta descriptions (max 170) reviewed for the key pages and ad groups; message-match with your ad copy.
- [ ] Submit `/sitemap.xml` in Google Search Console; confirm `robots.txt` is reachable and the home page is indexable.
- [ ] Check redirects from the old site if the domain is replacing it (article URLs are already redirected from the root to `/blog/...`; other old URLs need mapping).
- [ ] A **Content-Security-Policy** header tuned for GTM, Google reCAPTCHA and Alpine (not set yet; baseline headers are).
- [ ] Test on real phones: tap-to-call, the quiz, the modal, form submission, the Thank You page and conversion firing.
- [ ] Re-run Lighthouse on the live URL for home, a package and contact (aim 90+ on all four).
- [ ] Verify sitemap/robots/404 work on the host (`/sitemap.xml`, `/robots.txt`, `/does-not-exist`).
- [ ] Send a test enquiry end to end: saved, staff email received, GHL contact created, Thank You page, conversion counted.

## Google Ads landing-page notes
Message match (H1 and quiz question), one clear call to action, click-to-call in the mobile menu and, outside the home and landing pages (as on the reference), the bottom consult bar, trust signals above the fold, minimal navigation clutter.
Be aware: Google Ads policy requires claims (prices, "hours left", "people booked this month", review counts) to be true and verifiable.
