# Content to confirm before launch

Nothing below was invented, but **most of it was copied from the reference site** (goicelandtours.com) at the owner's request. It has not been verified. Google Ads and consumer-protection rules require claims to be true. Anything shown on the site as `[CONFIRM: ...]` is a placeholder.

## Inner pages (new)
The category pages, package pages, About, Team, Testimonials, FAQs, Contact and Blogs follow the reference layout. Their wording is **placeholder `[CONFIRM: ...]` text until you import your WordPress export** (see IMPORT_WORDPRESS.md). Reference-page claims such as ratings, review counts, "up to X% off" and "happy drivers" counts were **not** carried over; supply and verify them yourself. Prices on the reference's category pages are shown in euros while the rest of the site uses dollars: confirm the currency.

## Business details
| Item | Where | Status |
|---|---|---|
| Legal company name | Footer, **consent text on every form**, Terms/Privacy | `[CONFIRM: legal company name]`: set in Admin → Site settings |
| Address | Footer, Contact page | Copied from the reference footer (Mullingar, Ireland) in some places; the database default is `[CONFIRM: address]`. Confirm before use |
| Phone `1800 686 5645` (USA/Canada toll-free) and email `info@goicelandtours.com` | Top bar, footer, contact | Copied from the reference: confirm they are correct and monitored |
| Notification email(s) for new enquiries | Site settings | Seeded as `info@goicelandtours.com` |
| Currency / market | Prices | USD, as on the reference |

## Social proof and statistics (copied exactly, as requested; each must be true)
| Claim | Where |
|---|---|
| "214 Tour Locations", "149 PRIVATE Tours", "12 Professional Guides" | Hero strip |
| "214 / 149 / 12 / 7" counters (Iceland locations, private tours, personal advisors, days support) | Counter section |
| "Excellent • 192+ reviews" and the Google wordmark text | Hero |
| "Google Rating 4.8" | Testimonials section |
| Tour type review counts 24 / 28 / 25 | Category cards (Admin → Tour types) |
| Per-package **review count**, **"people booked this month"**, **"hours left"** | Package cards (Admin → Packages). The reference page generates these from random-number widgets, so they look auto-generated. **Delete or leave empty unless real.** |
| "7 Days Customer Support", "Free GPS" (self-drive), "Customised Itinerary" | Package cards |
| "Prioritizing Your Safety", "Expertly Certified Guides" (first aid and safety trained and certified) | Trust row, About |
| "Cheap tours", "Best All-Inclusive", "Best Value" style wording | Headings |

## Packages and pricing
- All 28 package titles, tour types and slugs come from the reference. **Prices** (from and struck-through "was"), **nights** and descriptions were extracted from the reference's cards where they appeared (18 packages). The other **10 packages have no price/nights/description** and show `[CONFIRM: price]`.
- On the reference, a few packages show the lower and higher prices in reverse order (e.g. Iceland Grand Loop). The site shows the higher figure struck through and the lower as "From". **Confirm every price.**
- Package pages have **no itinerary, inclusions or exclusions yet** (the reference keeps them in page-builder markup). Add them in Admin → Packages.
- Package photos are repeated stand-ins chosen by keyword (see IMAGE_CREDITS.md).

## Testimonials and reviews
- The three testimonials (Liam Anderson, Ava Johnson, Noah Smith) were copied from the reference and are flagged *placeholder*. Replace with verified reviews (Admin → Testimonials). Initials replace the reference's profile photos.
- The "See it on Google" links and the Google rating box are not connected to Google.

## Pages and copy
- **About / Why choose us**: copied; confirm the claims (local expertise, sustainable tourism, safety).
- **Meet The Team**: placeholder text only. Supply real names, roles and bios (the reference lists named staff; none were copied).
- **FAQs** (19) and **blog articles** (3): copied from the reference. Check each answer is accurate (cancellation, visas, tipping, driving in Iceland...) and that you own the articles.
- **Terms and Privacy**: **starter templates only, not legal advice.** They contain `[CONFIRM: ...]` markers. Have a lawyer review them. The reference's own Terms/Privacy text was deliberately not copied.
- **Payments section** ("Enjoy Hassle-Free Payments... pay individually online"): confirm an online booking/payment system really exists and works as described.
- **How it works** (3 steps): wording is a placeholder `[CONFIRM: step wording]`.
- **Contact page**: includes "Google Maps" in the reference; no map is embedded here.

## Forms
- "Would you like a second quote from a partner?": options Yes / No / Maybe are placeholders. Confirm the wording and whether partner quotes are offered at all.
- Header modal title uses the reference's "Fill out the form below and get exclusive access to our best tour packages." The reference's "save up to X%" wording was not found: if you advertise a saving, supply the figure.
- Quiz: only the first question ("Which season will you visit Iceland?") was confirmed from the reference. The other 7 steps are the GoIrishTours-style defaults adapted for Iceland. Edit in Admin → Quiz.
- Consent text wording is as specified in the brief.

## Brand and media
- **Logo**: the only version on the reference is 160 x 66 px. Supply a high-resolution original (SVG or large PNG).
- **Photos**: six free-licence Wikimedia photos only (no people, hotels or vehicles), so the look differs from the reference. Supply your own or add more free-licence images.
- **Partner logos**: placeholders only. The reference shows other companies' logos; supply logos you have permission to use.
- The reference's profile photos, partner logos and Google logo were **not** copied.

## Integrations and keys
| Item | Status |
|---|---|
| Google Tag Manager ID | Not set |
| GoHighLevel token and location ID | Not set; GHL sync is OFF (see GHL_INTEGRATION.md) |
| Real reCAPTCHA v2 keys | Test keys in use locally |
| SMTP mail settings | Local `log` mailer; set real SMTP on the server |
| Admin password | Generated for local use; set a new one for production |
