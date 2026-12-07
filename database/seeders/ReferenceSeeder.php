<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\Package;
use App\Models\Page;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\TourType;
use App\Support\Reference;
use Illuminate\Database\Seeder;

/**
 * Loads the content copied from the reference site (database/seeders/data/reference.json, pictures in public/images/ref).
 * Safe to re-run, but it OVERWRITES the pages, FAQs, testimonials and package text, including admin edits to them:
 *   php artisan db:seed --class=ReferenceSeeder
 */
class ReferenceSeeder extends Seeder
{
    private const COMPANY = 'Go Iceland Tours';

    private const ADDRESS = 'Kilroys House, Patrick Street, Mullingar, Co. Westmeath, N91 N6CW';

    private array $data;

    public function run(): void
    {
        $this->data = Reference::all();
        if (! $this->data) {
            return;
        }
        $this->settings();
        $this->packages();
        $this->categories();
        $this->pages();
        $this->articles();
        $this->faqs();
        $this->testimonials();
        cache()->forget('site_settings');
    }

    /** Only fills settings that are empty or still hold a placeholder. */
    private function settings(): void
    {
        if (SiteSetting::where('key', 'chat_widget_id')->doesntExist()) {
            SiteSetting::put('chat_widget_id', '68cbef171176423726556fde'); // the live site's chat widget
        }
        foreach (['company_name' => self::COMPANY, 'address' => self::ADDRESS] as $key => $value) {
            $current = (string) SiteSetting::where('key', $key)->value('value');
            if ($current === '' || str_contains($current, '[CONFIRM')) {
                SiteSetting::put($key, $value);
            }
        }
    }

    private function packages(): void
    {
        foreach ($this->data['packages'] as $slug => $r) {
            $package = Package::where('slug', $slug)->first();
            if (! $package) {
                continue;
            }

            // The package page's "From" price is the selling price. The crossed-out figure is copied as listed, even where it is lower.
            $prices = $r['price_from']
                ? ['price_from' => $r['price_from'], 'price_was' => $r['slash'] ?: null] // shown as the reference lists it
                : [];

            $package->update($prices + [
                'nights' => $r['nights'] ?: $package->nights,
                'review_count' => $r['reviews'] ?: $package->review_count,
                'summary' => $r['summary'] ?: $package->summary,
                'banner_image' => ! empty($r['banner']) && $r['banner'] !== ($r['hero'] ?? null) ? $r['banner'] : null,
                'inclusions' => $r['includes'],
                'exclusions' => $r['exclusions'],
                'highlights' => $r['highlights'],
                'itinerary' => array_map(fn ($d) => ['day' => $d['day'], 'title' => $d['title'], 'body' => $d['body'], 'images' => array_values(array_filter($d['images']))], $r['itinerary']),
                'extra_sections' => array_values(array_filter([
                    $r['overnights'] ? ['title' => 'Overnights', 'items' => $r['overnights']] : null,
                    ...$r['extra'],
                ])),
            ]);

            if (! empty($r['hero']) && ! $package->images()->where('kind', 'photo')->exists()) {
                $this->image($package, $r['hero'], $package->title, 'photo');
            }
            // The live route map replaces earlier map rows (their files are kept).
            if (array_filter($r['maps'])) {
                $package->images()->where('kind', 'map')->delete();
                foreach (array_filter($r['maps']) as $path) {
                    $this->image($package, $path, $package->title.' route map', 'map');
                }
            }
        }
    }

    private function image(Package $package, string $path, string $alt, string $kind): void
    {
        [$w, $h] = $this->data['sizes'][$path] ?? [null, null];
        $package->images()->create(['path' => $path, 'alt' => $alt, 'kind' => $kind, 'width' => $w, 'height' => $h, 'sort_order' => 0]);
    }

    /** Category pages keep their sections on the tour type; the other landing pages keep them on a page. */
    private function categories(): void
    {
        foreach ($this->data['home_summaries'] as $slug => $summary) {
            TourType::where('slug', $slug)->update(['summary' => $summary]);
        }
        foreach ($this->data['categories'] as $slug => $content) {
            $content = $this->tidy($content);
            if ($type = TourType::where('slug', $slug)->first()) {
                $type->update(['content' => $content]);

                continue;
            }
            $title = Reference::LANDING[$slug] ?? null;
            if ($title) {
                Page::updateOrCreate(['slug' => $slug], [
                    'title' => $title, 'h1' => $title, 'body' => '',
                    'meta_description' => mb_substr(trim(preg_replace('/\s+/', ' ', $content['intro_text'] ?: $content['hero_sub'])), 0, 160),
                    'sections' => ['layout' => 'landing'] + $content,
                ]);
            }
        }
    }

    /** Drops lines the reference repeats (desktop and mobile copies) and repairs the one differently built page. */
    private function tidy(array $c): array
    {
        if (trim($c['intro_text']) === '' && count($c['bullets']) > 4) {
            [$c['intro_title'], $c['intro_text']] = array_shift($c['bullets']);
        }
        // Some landing pages have only a headline and a paragraph in the dark band.
        if ($c['band']['text'] === '' && mb_strlen($c['band']['title']) > 90) {
            $c['band'] = ['text' => $c['band']['title'], 'title' => $c['band']['eyebrow'], 'eyebrow' => ''] + $c['band'];
        }
        $c['band']['image'] = $c['band']['image'] ?: ($this->data['categories']['self-drive']['band']['image'] ?? null);
        $c['steps_title'] = str_replace('Icelandadventure', 'Iceland adventure', $c['steps_title']); // the reference breaks the line here
        $seen = [];
        $c['intro_text'] = implode("\n\n", array_filter(explode("\n\n", $c['intro_text']), function ($line) use (&$seen) {
            $key = mb_strtolower(trim($line));

            return $key !== '' && ! isset($seen[$key]) && ($seen[$key] = true);
        }));

        return $c;
    }

    private function pages(): void
    {
        $legal = $this->data['legal'];
        $img = fn (string $key) => Reference::image($key);
        $pages = [
            'about-us' => ['About Us', Reference::aboutBody(), ['hero' => $img('about-hero'), 'image' => $img('about-side'), 'team' => $this->data['about']['team'], 'team_banner' => $this->data['about']['team_banner']]],
            'testimonial' => ['Testimonial', '<p>Hear from travellers who explored Iceland with us.</p>', ['hero' => $img('team-hero')]],
            'travel-agents' => ['Meet The Team', '', ['hero' => $img('team-hero'), 'contact' => $this->data['team_contact'], 'members' => array_map(fn ($m) => ['name' => $m['name'], 'bio' => $m['bio'], 'photo' => $m['photo']], $this->data['members'])]],
            'faqs' => ['FAQs', '<p>'.e($this->data['faqs_intro']).'</p>', ['hero' => $img('find-hero')]],
            'contact-us' => ['Contact Us', '', ['hero' => $img('find-hero')]],
            'terms-and-conditions' => ['Terms and Conditions', $legal['terms-and-conditions'], ['hero' => $img('legal-hero')]],
            'privacy-policy' => ['Privacy Policy', $legal['privacy-policy'], ['hero' => $img('find-hero')]],
        ];
        foreach ($pages as $slug => [$title, $body, $sections]) {
            Page::updateOrCreate(['slug' => $slug], [
                'title' => $title,
                'h1' => ['faqs' => 'Frequently Asked Questions', 'travel-agents' => 'Travel Agents', 'testimonial' => 'Testimonials'][$slug] ?? $title,
                'body' => $body,
                'sections' => $sections,
                'terms_version' => in_array($slug, ['terms-and-conditions', 'privacy-policy']) ? config('goiceland.terms_version') : null,
            ]);
        }

        // Index page order and grouping, as on the reference.
        $order = [
            'Self-Driven Tour Guides' => ['the-ultimate-self-drive-itinerary-for-iceland', 'driving-in-iceland', 'best-time-of-the-year-for-a-self-drive-tour-in-iceland'],
            'Chauffeur-Driven Tour Guides' => ['why-chauffeur-driven-tours-are-the-best-way-to-explore-iceland-in-comfort', 'top-10-places-to-visit-on-a-private-chauffeur-tour-in-iceland', 'iceland-for-seniors-and-luxury-travellers'],
        ];
        $images = array_column($this->data['guide_cards'], 'image');
        $groups = [];
        $i = 0;
        foreach ($order as $heading => $slugs) {
            foreach ($slugs as $slug) {
                $g = $this->data['guides'][$slug] ?? null;
                $cardTitle = $this->data['guide_cards'][$i]['title'] ?? null;
                $image = $images[$i++] ?? null;
                if (! $g) {
                    continue;
                }
                $groups[$heading][] = ['slug' => $slug, 'title' => $cardTitle ?: $g['title'], 'image' => $image];
                Page::updateOrCreate(['slug' => 'travel-guide/'.$slug], [
                    'title' => $g['short'], 'h1' => $g['title'], 'body' => $g['html'], 'sections' => ['image' => $image, 'subtitle' => $g['subtitle']],
                ]);
            }
        }
        Page::updateOrCreate(['slug' => 'travel-guide'], [
            'title' => 'Travel Guides', 'h1' => 'Travel Guides',
            'body' => '<p>If you’re planning a trip to Iceland, our blog is the perfect place to start.</p>',
            'sections' => ['groups' => $groups],
        ]);
    }

    private function articles(): void
    {
        $n = 0;
        foreach ($this->data['posts'] as $slug => $p) {
            $page = Page::updateOrCreate(['slug' => 'blog/'.$slug], [
                'title' => $p['title'], 'h1' => $p['title'], 'body' => $p['html'],
                'meta_description' => mb_substr($p['description'], 0, 160) ?: null,
                'sections' => ['image' => $p['image']],
            ]);
            // Same-day articles keep the reference order (first listed is newest).
            $page->forceFill(['created_at' => $p['date'].' 09:'.str_pad((string) (59 - $n++), 2, '0', STR_PAD_LEFT).':00'])->save();
        }
    }

    private function faqs(): void
    {
        Faq::query()->delete();
        foreach ($this->data['faqs'] as $i => $f) {
            Faq::create(['question' => $f['question'], 'answer' => $f['answer'], 'group' => 'home', 'sort_order' => $i]);
        }
    }

    private function testimonials(): void
    {
        Testimonial::query()->delete();
        foreach ($this->data['reviews'] as $i => $r) {
            Testimonial::create(['name' => $r['name'], 'location' => $r['when'], 'quote' => $r['quote'], 'photo' => $r['photo'], 'rating' => 5, 'is_placeholder' => false, 'sort_order' => $i]);
        }
    }
}
