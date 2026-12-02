# Importing your site's text from WordPress

The inner pages are built to the reference site's layout, but their **wording is neutral placeholder text (`[CONFIRM: ...]`)** until you load your own. The owner supplies a WordPress export and `import:wordpress` loads exactly that text. Nothing is scraped from the live site, and only text is imported (never images or styling).

## 1. Export from WordPress
On the live WordPress site: **Tools → Export → All content → Download Export File**. (Elementor page text is included in the export.) Save the `.xml` into the project, for example `storage/app/import/export.xml` (this folder is not committed).
If the file is very large, export **Pages**, **Posts** and **Packages** separately and import each file.

## 2. Preview, then import
```bash
php artisan import:wordpress storage/app/import/export.xml --dry-run    # shows what would be imported, saves nothing
php artisan import:wordpress storage/app/import/export.xml              # imports
```
Back up the database first (`mysqldump`), because pages, FAQs and packages are overwritten.

## What it imports
| WordPress content | Where it goes |
|---|---|
| Pages `about-us`, `contact-us`, `terms-and-conditions`, `privacy-policy`, `testimonial` | The matching page body (Admin → Pages). Changed Terms/Privacy text records a new terms version. |
| Page `travel-agents` | Page body, and each "heading + paragraphs" becomes a team member card |
| Page `faqs` (accordion) | Replaces the FAQs (use `--keep-faqs` to keep the existing ones); intro text goes to the FAQs page |
| Pages `self-drive`, `private-escorted`, `coach-tours` | `tour_types.content`: the first heading becomes the hero H1, the first paragraph the intro, and every text block is kept in `content.blocks` for placing |
| Posts | Blog articles (`/blog/<slug>`) with their original dates |
| `package` custom posts that already exist here (matched by slug) | Summary (first paragraph), inclusions, exclusions, highlights (lists under headings containing "include", "not included"/"exclude", "highlight") and the itinerary (headings starting "Day N") |
| Drafts, media, menus, templates | Ignored |

## What still needs a person
- The category pages have many bespoke sections (stat band, benefit row, three steps...). The importer keeps all their text in `tour_types.content.blocks`; after the first import the remaining strings are placed into the sections (tell Claude to map them, or edit the `content` keys listed in `resources/views/tour-types/show.blade.php`).
- Home page sections, prices, review counts and testimonials are not in the export in a reliable form: set them in Admin.
- Photos are not part of the text import: use `import:images` with files you supply (see the Photos section below and IMAGE_CREDITS.md).
- Copy that no longer has `[CONFIRM: ...]` is considered approved by you; the claims inside it must still be true (see CONTENT_TO_CONFIRM.md).

## Replacing text copied earlier
The home page sections, 19 FAQ answers and 3 blog articles were copied before the import existed. After importing, the FAQs and articles are replaced by what your export contains; the home-page wording is edited in Admin → Pages → Home.

## Tests
`php artisan test --filter=ImportWordpress` runs the importer against a small synthetic export (`tests/fixtures/wp-export-sample.xml`, invented test text).

## Photos: `import:images`
Photos are imported from files **you supply**, not scraped from the live site: the site may contain stock images licensed only to that site, staff portraits, and third-party logos, so you decide what is yours to reuse.

1. Copy the photos you own to a folder on this PC. For a WordPress site, download `wp-content/uploads` via hosting File Manager/FTP (or use a media-export plugin) and **delete anything you do not have rights to** (stock photos, Google/partner logos, people who have not consented).
2. Preview, then import:
```bash
php artisan import:images "C:\path\to\uploads" --dry-run
php artisan import:images "C:\path\to\uploads"
```
What it does: every JPG/PNG/WebP is re-encoded to responsive WebP (480/800/1600 px). Files whose name contains a package slug (e.g. `iceland-grand-loop-2.jpg`) are added to that package's gallery (the first image becomes its cover on cards and pages; the alt text defaults to the package name, so refine it in Admin → Packages). Other photos go to the media library. It ignores WordPress thumbnails (`-300x200`), files narrower than `--min-width` (default 700), and names containing logo, icon, favicon, google, partner, avatar or profile. Re-running skips files already imported (`storage/app/import/images-imported.json`).
3. Record where each image came from in `IMAGE_CREDITS.md`.
Packages without a gallery photo keep the free-licence stand-in photos.

## Media listed in an export: `import:export-media`
A WordPress export lists every media-library file with its URL and the page it belongs to. This command downloads **only the files listed in the export you supply, from the site named in it**, and attaches package images by the package slug in each entry's link:
```bash
php artisan import:export-media storage/app/import/export-media.xml --dry-run
php artisan import:export-media storage/app/import/export-media.xml --package-images=map
```
- `--package-images=photo` (default) makes them cover photos; `--package-images=map` marks them as **itinerary route maps**, shown in the package page's **Map** panel and never used as a cover. The images in the first export supplied were all route maps, so they were imported with `--package-images=map`.
- Skipped: other hosts, logos/icons/avatars, and images narrower than `--min-width` (default 700, which drops small profile pictures).
- Re-running skips what is already imported. Alt text defaults to "<package> route map"; refine it in Admin → Packages.
- The first two export files supplied contained **no page, post or package text** (one was media only, the other empty). Re-export with **Tools → Export → All content** (or Pages, Posts and Packages) so the text commands in this guide have something to import.
