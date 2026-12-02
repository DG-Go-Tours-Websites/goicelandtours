# Design system

Everything visual is controlled from **`resources/css/app.css`** (the `@theme` block) and reusable Blade components. Re-skinning for another brand means changing the tokens, the logo, the fonts and the photos.

## Tokens (extracted from the reference site's theme)
| Token | Value | Use |
|---|---|---|
| `brand-primary` | `#01529C` | Links, headings accents, package "Get a Quote" pills, progress bar |
| `brand-secondary` | `#DC1F34` | Red: highlights (same as the CTA red) |
| `brand-cta` | `#DC1F34` | Main call-to-action buttons and the price ribbon (white text 4.9:1, passes AA) |
| `brand-accent` | `#E65C00` | Reference orange, decoration only (3.6:1 with white fails AA for text) |
| `brand-navy` | `#072947` | Headings, footer, dark overlays |
| `brand-ice` | `#85B9F2` | Quiz card top/bottom border |
| `brand-grey` | `#F4F4F4` | Light grey section background |
| `brand-tint`, `brand-tint-2` | `#F1F8FF`, `#E0F0FF` | Soft blue backgrounds |
| `brand-tint-3`, `brand-blush` | `#C8E4FF`, `#FFEFF1` | Mega menu cards and their hover |
| `brand-gold` | `#FFB000` | "Hours left" badge, stars |
| `brand-sky` | `#046CAC` | Spare blue |
| `brand-ink` | `#1F2937` | Body text (the reference's `#7A7A7A` is too light for AA) |

Use them as Tailwind classes: `bg-brand-primary`, `text-brand-navy`, `border-brand-ice`, with opacity (`bg-brand-navy/70`).

## Typography
Measured from the reference site (1440px and 390px). **Inter** (`font-sans` / `font-display`): headings, body, navigation, buttons. **Inter Tight** (`font-lead`): light introduction paragraphs, trust rows, footer links. **Montserrat** (`font-panel`): comparison panels. **Roboto** (`font-alt`): intro bullet lists and quotes. System stack (`font-system`): quiz, package inclusions, itinerary days. Self-hosted through Fontsource, Latin subsets only (`resources/js/app.js`).
Shared roles live in `app.css`: `t-h2`, `t-h2-sm`, `t-h2-md`, `t-h2-lg`, `t-h2-48`, `t-h2-42`, `t-lead`, `t-sub`, `t-intro`, `btn-ref`. Don't add size or weight utilities next to a role (utilities win).

## Layout
Content width is 1390px (`max-w-site`, token `--container-site`) with `px-4` (mobile) / `lg:px-14` or `lg:px-[60px]`. Section padding is `py-[50px] lg:py-[90px]`. Alternate white and `brand-grey` sections. Mobile first; breakpoints: `sm` 640, `md` 768, `lg` 1024.

## Components (`resources/views/components/`)
| Component | Purpose |
|---|---|
| `<x-button href variant>` | Button/link: `accent`, `primary`, `outline`, `light` |
| `<x-photo key sizes eager>` | Responsive WebP image from `config/photos.php` (srcset, width/height, lazy unless `eager`) |
| `<x-package-card :package>` | The package card (badges, ribbon, checklist, quote/ask buttons) |
| `<x-quiz-card :steps>` | The hero quiz (steps come from the database) |
| `<x-enquiry-form form-name package extras dynamic>` | The shared form (contact page, modal) |
| `<x-enquiry-modal>` | Site-wide modal; open with the `open-enquiry` event |
| `<x-form-field name label uid>` | Label + input + inline server/JS errors |
| `<x-faq-item question>` | Accordion item (content stays in the HTML) |
| `<x-section-heading>` | Kicker + title + subtitle |
| `<x-icon name>` | Outline icon set; add paths in `icon.blade.php` |

Admin UI classes (`a-input`, `a-btn`, `a-card`, `a-table`...) are defined in `app.css` under `@layer components`.

## Home package carousels
Six cards per tour type, two in view, looping; Alpine `carousel` in `app.js` (5s autoplay while on screen, paused on hover/focus, stopped after a click or touch, off for reduced motion). The bars under each carousel are buttons.

## Header behaviour
Home: transparent over the hero with white text, solid white after scrolling (`@section('overlay', '1')`). Other pages: sticky white bar. On desktop (`lg`+) each nav item opens a full-width mega menu on hover or keyboard focus: picture and intro on the left, the type's published packages (max 10) in two columns on the right; About shows four page cards. Wording, labels and link-text rules are in `config/megamenu.php`; pictures are `public/images/menu/{slug}.webp`. Mobile keeps the simple list.

## How to re-skin for a new brand
1. Change the colour tokens and fonts above.
2. Replace `public/images/brand/` (`logo.webp` dark-on-light, `logo-white.webp` for dark backgrounds, favicon, touch icon) or upload a logo in Admin → Site settings.
3. Replace photos in `public/images/photos/` (`{key}-480|800|1600.webp`), update `config/photos.php` (dimensions, alt, credit, keyword rules), and `IMAGE_CREDITS.md`.
4. Edit copy in Admin and the seeders (`database/seeders/`), the consent company name, and the tour types/destinations.
5. Review `config/goiceland.php`, the quiz steps, and CONTENT_TO_CONFIRM.md.

## Home page (matches the reference section for section)
Hero and quiz, trust row, intro, category cards, second intro, package carousels, review carousel, counters, staggered photo grid, payment-benefit carousel, partner logo strip (CSS marquee), articles; then the footer's promise strip and columns. The earlier "How It Works" and FAQ blocks and the FAQ structured data were removed because the reference home does not have them (FAQs remain on `/faqs`). Section pictures and icons are in `public/images/ref/home/`.
