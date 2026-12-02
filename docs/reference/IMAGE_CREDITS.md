# Image credits

All photos are from Wikimedia Commons. The licence for each file was read from the Commons API at download time. Photos are stored as resized WebP in `public/images/photos/` (never hotlinked). Licences that require attribution (CC BY) are credited in the site footer.

## Photos

| Key | Photographer | Licence | Source | Used for |
|---|---|---|---|---|
| hero | Jakub Hałun | [CC BY 4.0](https://creativecommons.org/licenses/by/4.0/) | [Jökulsárlón glacier lagoon, Iceland, 20240718 1558 2277.jpg](https://commons.wikimedia.org/wiki/File:J%C3%B6kuls%C3%A1rl%C3%B3n_glacier_lagoon,_Iceland,_20240718_1558_2277.jpg) | Home page hero background; used for glacier-themed packages |
| skogafoss | Jakub Hałun | [CC BY 4.0](https://creativecommons.org/licenses/by/4.0/) | [Skógafoss Waterfall, Iceland, 20240720 1318 2975.jpg](https://commons.wikimedia.org/wiki/File:Sk%C3%B3gafoss_Waterfall,_Iceland,_20240720_1318_2975.jpg) | Waterfall-themed packages; Coach Tours card/header |
| gullfoss | SinaSabet28 | [CC0](https://creativecommons.org/publicdomain/zero/1.0/) | [Gullfoss, Island.jpg](https://commons.wikimedia.org/wiki/File:Gullfoss,_Island.jpg) | Golden Circle packages; Chauffeur Driven card/header |
| reynisfjara | Rucksack Magazine (rucksackmag) | [CC0](https://creativecommons.org/publicdomain/zero/1.0/) | [Reynisfjara Black Sand Beach, Iceland (Unsplash).jpg](https://commons.wikimedia.org/wiki/File:Reynisfjara_Black_Sand_Beach,_Iceland_(Unsplash).jpg) | South coast and black-sand packages |
| aurora | Francisco Diez | [CC BY 2.0](https://creativecommons.org/licenses/by/2.0/) | [Aurora Borealis - Iceland - 2 Nov. 2013.jpg](https://commons.wikimedia.org/wiki/File:Aurora_Borealis_-_Iceland_-_2_Nov._2013.jpg) | Northern Lights and Arctic packages |
| ringroad | Ben & Gab | [CC BY 2.0](https://creativecommons.org/licenses/by/2.0/) | [Iceland Ring Road trip, 22.jpg](https://commons.wikimedia.org/wiki/File:Iceland_Ring_Road_trip,_22.jpg) | Self Drive card/header; default package image |

## Brand assets

| File | Source | Notes |
|---|---|---|
| `public/images/brand/logo.webp` | Existing Go Iceland Tours logo, copied from the reference site (owner's own brand) | Only a 160x66 version exists on the reference site. **(to check: supply a high-resolution original)** |
| `public/images/brand/logo-white.webp` | Same brand, white-text variant, resized to 480px | Used on the dark footer |
| `favicon-32.png`, `apple-touch-icon.png` | Round mark from the same logo | |

The reference site also contains a "Go Irish Tours" logo. It belongs to a different brand and was deliberately **not** used.

## Still to do

- No photos of people, accommodation or specific tours are included. Supply your own or add more free-licence images.
- Per-package gallery images can be uploaded in the admin once it exists (alt text required).

## Where each photo appears (home page, current design)

| Key | Home page use |
|---|---|
| aurora | Hero background; Northern Lights tile; Northern Lights packages |
| gullfoss | First intro image; Chauffeur Driven card and banner; Golden Circle packages; mosaic |
| hero (Jökulsárlón) | Second intro image; glacier packages; mosaic |
| skogafoss | Coach Tours card and banner; waterfall packages; blog cards; mosaic |
| ringroad | Self Drive card and banner; counters background; default package image; blog cards |
| reynisfjara | Black-sand and south-coast packages; mosaic |

Blog cards reuse the Skógafoss and Ring Road photos (no article-specific images were available under a free licence).

## Not used on purpose
The reference site's own photos, profile pictures, partner logos and the Google logo were **not** copied (not free to reuse). Partner slots show (to check: partner logo) placeholders; testimonial avatars are initials.

## Owner-supplied images (imported from the WordPress export)
23 itinerary route maps (simple red-pin maps and illustrated maps, several named `Gemini_Generated_Image_*`, i.e. generated with an AI tool) and 7 library images (hero/route/northern-lights artwork) were downloaded from the media listed in the owner's export. They are the owner's own site assets; the owner confirmed (2 Dec 2026) that the Gemini-generated artwork may be used. The illustrated maps are listed first in each package's Map panel, ahead of the simple pin maps. They are stored under `storage/app/public/packages` and `library`; the route maps appear in each package's Map panel. Source list: `storage/app/import/export-media.xml`.

## Mega menu pictures (copied from the reference site)
`public/images/menu/{self-drive,private-escorted,coach-tours,about-us,testimonial,travel-agents,terms-and-conditions}.webp` were downloaded from `goicelandtours.com/wp-content/uploads/` on 2 Dec 2026 (cropped to 600x338) so the menu matches the live site. Their original source and licence are not verified.

## Pictures copied from the reference site
On 2 Dec 2026 the owner asked for the whole reference site to be copied. `public/images/ref/` holds its package, itinerary, page, team, reviewer, article and partner-logo pictures (resized WebP, listed in `database/seeders/data/reference.json`). This replaces the "Not used on purpose" note above. Source and licence of each picture are not verified; the owner is responsible for the rights.
