# Design system

Everything visual is controlled from **`resources/css/app.css`** (the `@theme` block) and reusable Blade components. Re-skinning for another brand means changing the tokens, the logo, the fonts and the photos.

## Tokens (extracted from the reference site's theme)
| Token | Value | Use |
|---|---|---|
| `brand-primary` | `#01529C` | Links, headings accents, package "Get a Quote" pills, progress bar |
| `brand-secondary` | `#DC1F34` | Red: highlights (same as the CTA red) |
| `brand-cta` | `#DC1F34` | Main call-to-action buttons and the price ribbon (white text 4.9:1, passes AA) |
| `brand-accent` | `#E65C00` | Reference orange, decoration only (3.6:1 with white fails AA for text) |
| `brand-navy` | `#072947` | Headings, top bar, footer, dark overlays |
| `brand-ice` | `#85B9F2` | Quiz card top/bottom border |
| `brand-grey` | `#F4F4F4` | Light grey section background |
| `brand-tint`, `brand-tint-2` | `#F1F8FF`, `#E0F0FF` | Soft blue backgrounds |
| `brand-gold` | `#FFB000` | "Hours left" badge, stars |
| `brand-sky` | `#046CAC` | Spare blue |
| `brand-ink` | `#1F2937` | Body text (the reference's `#7A7A7A` is too light for AA) |

Use them as Tailwind classes: `bg-brand-primary`, `text-brand-navy`, `border-brand-ice`, with opacity (`bg-brand-navy/70`).

## Typography
- **Inter Tight** (`font-display`): headings (weight 700), intro paragraphs (300), hero text. **Roboto** (`font-sans`): body, buttons, cards. **Roboto Slab** (`font-serif`): only the "Google" wordmark text.
- Self-hosted through Fontsource, Latin subsets only (see `resources/js/app.js` imports). To change fonts: `npm install @fontsource/<font>`, import the weights in `app.js`, set `--font-*` in `app.css`.
- Headings `h1`–`h4` default to `font-display font-bold text-brand-navy` (base layer in `app.css`).

## Layout
Content width is `max-w-[1280px]` with `px-4` (mobile) / `lg:px-14` or `lg:px-[60px]`. Section padding is `py-14 lg:py-20`. Alternate white and `brand-grey` sections. Mobile first; breakpoints: `sm` 640, `md` 768, `lg` 1024.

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

## Header behaviour
Home: transparent over the hero with white text, solid white after scrolling (`@section('overlay', '1')`). Other pages: sticky white bar. Dropdowns list each tour type's packages.

## How to re-skin for a new brand
1. Change the colour tokens and fonts above.
2. Replace `public/images/brand/` (`logo.webp` dark-on-light, `logo-white.webp` for dark backgrounds, favicon, touch icon) or upload a logo in Admin → Site settings.
3. Replace photos in `public/images/photos/` (`{key}-480|800|1600.webp`), update `config/photos.php` (dimensions, alt, credit, keyword rules), and `IMAGE_CREDITS.md`.
4. Edit copy in Admin and the seeders (`database/seeders/`), the consent company name, and the tour types/destinations.
5. Review `config/goiceland.php`, the quiz steps, and CONTENT_TO_CONFIRM.md.
