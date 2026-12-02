<?php

namespace App\Console\Commands;

use App\Models\Faq;
use App\Models\Package;
use App\Models\Page;
use App\Models\TourType;
use App\Support\Html;
use App\Support\Import\ElementorText;
use App\Support\Import\WordPressExport;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

/**
 * Loads the owner's WordPress export (Tools → Export → All content) into this site.
 * Only TEXT is imported (never images or styling). Run with --dry-run first to see what would change.
 */
class ImportWordpress extends Command
{
    protected $signature = 'import:wordpress {file : Path to the .xml export}
                            {--dry-run : Show what would be imported without saving}
                            {--keep-faqs : Do not replace the existing FAQs}';

    protected $description = 'Import pages, blog posts, packages and FAQs from a WordPress (WXR) export you own';

    private const PAGES = ['about-us', 'contact-us', 'terms-and-conditions', 'privacy-policy', 'testimonial', 'travel-agents'];

    private const TOUR_TYPES = ['self-drive', 'private-escorted', 'coach-tours'];

    private bool $dry = false;

    private array $report = ['pages' => 0, 'tour types' => 0, 'posts' => 0, 'packages' => 0, 'faqs' => 0, 'skipped' => 0];

    public function handle(): int
    {
        $this->dry = (bool) $this->option('dry-run');
        try {
            $items = WordPressExport::items((string) $this->argument('file'));
        } catch (\Throwable $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }
        $this->info(count($items).' items found'.($this->dry ? ' (dry run: nothing will be saved)' : '').'.');

        foreach ($items as $item) {
            if ($item['status'] !== 'publish' || $item['slug'] === '') {
                continue;
            }
            $blocks = ElementorText::blocks($item['elementor']);
            match (true) {
                $item['type'] === 'page' && $item['slug'] === 'faqs' => $this->faqs($blocks, $item),
                $item['type'] === 'page' && in_array($item['slug'], self::PAGES, true) => $this->page($item, $blocks),
                $item['type'] === 'page' && in_array($item['slug'], self::TOUR_TYPES, true) => $this->tourType($item, $blocks),
                $item['type'] === 'post' => $this->post($item, $blocks),
                $item['type'] === 'package' => $this->package($item, $blocks),
                default => $this->skip($item),
            };
        }

        if (! $this->dry) {
            cache()->forget('site_settings');
        }
        $this->newLine();
        $this->table(['Imported', 'Count'], collect($this->report)->map(fn ($n, $k) => [$k, $n])->values()->all());
        $this->line('Review the result in the admin and on the site. Anything not imported keeps its [CONFIRM] placeholder.');

        return self::SUCCESS;
    }

    private function skip(array $item): void
    {
        $this->report['skipped']++;
        $this->line("  skipped {$item['type']}: {$item['slug']}");
    }

    /** Body as sanitised HTML: Elementor text if present, otherwise the classic editor content. */
    private function body(array $item, array $blocks): string
    {
        if ($blocks) {
            return ElementorText::html($blocks);
        }

        // Classic editor content: blank lines separate paragraphs (WordPress's wpautop is not available here).
        $paragraphs = preg_split('/\R{2,}/', trim($item['content']));
        $html = implode("\n", array_map(fn ($p) => str_starts_with(trim($p), '<') ? $p : '<p>'.nl2br(e(trim($p))).'</p>', array_filter($paragraphs, fn ($p) => trim($p) !== '')));

        return Html::clean($html);
    }

    private function page(array $item, array $blocks): void
    {
        $this->report['pages']++;
        $this->line("  page: {$item['slug']} (".count($blocks).' blocks)');
        if ($this->dry) {
            return;
        }
        $body = $this->body($item, $blocks);
        $page = Page::firstOrNew(['slug' => $item['slug']]);
        $data = ['title' => $item['title'] ?: ($page->title ?? Str::headline($item['slug'])), 'body' => $body];
        if (in_array($item['slug'], ['terms-and-conditions', 'privacy-policy'], true) && $page->exists && $page->body !== $body) {
            $data['terms_version'] = now()->format('Y-m-d'); // new legal text = new version recorded with later enquiries
        }
        $page->fill($data)->save();

        // The team page keeps its members as structured data: every "heading + following text" becomes a member.
        if ($item['slug'] === 'travel-agents') {
            $members = $this->members($blocks);
            if ($members) {
                $page->update(['sections' => ['members' => $members]]);
            }
        }
    }

    /** @return array<int,array{name:string,role:string,bio:string}> */
    private function members(array $blocks): array
    {
        $members = [];
        $current = null;
        foreach ($blocks as $b) {
            if ($b['type'] === 'heading' && Str::wordCount($b['text']) <= 4) {
                $current = count($members);
                $members[$current] = ['name' => $b['text'], 'role' => '', 'bio' => ''];
            } elseif ($b['type'] === 'text' && $current !== null) {
                $members[$current]['bio'] = trim($members[$current]['bio'].' '.$b['text']);
            }
        }

        return array_values(array_filter($members, fn ($m) => $m['bio'] !== ''));
    }

    /** Category landing pages: keep the ordered text blocks for review and use the first heading/paragraph for the hero. */
    private function tourType(array $item, array $blocks): void
    {
        $this->report['tour types']++;
        $this->line("  tour type page: {$item['slug']} (".count($blocks).' blocks)');
        if ($this->dry) {
            return;
        }
        $type = TourType::where('slug', $item['slug'])->first();
        if (! $type) {
            return;
        }
        $headings = array_values(array_filter($blocks, fn ($b) => $b['type'] === 'heading'));
        $texts = array_values(array_filter($blocks, fn ($b) => $b['type'] === 'text'));
        $content = ($type->content ?? []) + [
            'h1' => $headings[0]['text'] ?? null,
            'intro_text' => $texts[0]['text'] ?? null,
            'blocks' => array_map(fn ($b) => ['type' => $b['type'], 'text' => $b['text']], $blocks),
        ];
        $type->update(['content' => array_filter($content, fn ($v) => $v !== null)]);
    }

    private function post(array $item, array $blocks): void
    {
        $this->report['posts']++;
        $this->line("  blog post: {$item['slug']}");
        if ($this->dry) {
            return;
        }
        $page = Page::updateOrCreate(['slug' => 'blog/'.$item['slug']], [
            'title' => $item['title'], 'h1' => $item['title'], 'body' => $this->body($item, $blocks),
        ]);
        if ($item['date']) {
            $page->forceFill(['created_at' => $item['date']])->save();
        }
    }

    /** Package: summary from the first paragraph; itinerary from "Day N" headings; lists under include/exclude/highlight headings. */
    private function package(array $item, array $blocks): void
    {
        $package = Package::where('slug', $item['slug'])->first();
        if (! $package) {
            $this->line("  package not in this site (skipped): {$item['slug']}");
            $this->report['skipped']++;

            return;
        }
        $this->report['packages']++;
        $this->line("  package: {$item['slug']} (".count($blocks).' blocks)');
        if ($this->dry) {
            return;
        }

        $data = ['inclusions' => [], 'exclusions' => [], 'highlights' => []];
        $itinerary = [];
        $summary = null;
        $context = null;
        foreach ($blocks as $b) {
            if ($b['type'] === 'heading') {
                if (preg_match('/^day\s*(\d+)\s*[:\-–]?\s*(.*)$/i', $b['text'], $m)) {
                    $itinerary[] = ['day' => (int) $m[1], 'title' => $m[2] ?: $b['text'], 'body' => ''];
                    $context = 'day';
                } else {
                    $context = match (true) {
                        (bool) preg_match('/not included|exclu/i', $b['text']) => 'exclusions',
                        (bool) preg_match('/includ/i', $b['text']) => 'inclusions',
                        (bool) preg_match('/highlight/i', $b['text']) => 'highlights',
                        default => null,
                    };
                }

                continue;
            }
            if ($b['type'] === 'list' && in_array($context, ['inclusions', 'exclusions', 'highlights'], true)) {
                preg_match_all('/<li>(.*?)<\/li>/s', $b['html'], $li);
                $data[$context] = array_merge($data[$context], array_map(fn ($x) => html_entity_decode(strip_tags($x)), $li[1]));
            } elseif ($b['type'] === 'text') {
                if ($context === 'day' && $itinerary) {
                    $itinerary[array_key_last($itinerary)]['body'] = trim(($itinerary[array_key_last($itinerary)]['body'] ?? '').' '.$b['text']);
                } elseif ($summary === null) {
                    $summary = Str::limit($b['text'], 590, '');
                }
            }
        }

        $update = array_filter([
            'summary' => $summary,
            'inclusions' => $data['inclusions'] ?: null,
            'exclusions' => $data['exclusions'] ?: null,
            'highlights' => $data['highlights'] ?: null,
            'itinerary' => $itinerary ?: null,
        ], fn ($v) => $v !== null);
        $package->update($update);
    }

    private function faqs(array $blocks, array $item): void
    {
        $faqs = array_values(array_filter($blocks, fn ($b) => $b['type'] === 'faq'));
        $this->line('  faqs: '.count($faqs).' questions');
        $this->report['faqs'] += count($faqs);
        if ($this->dry || ! $faqs) {
            return;
        }
        if (! $this->option('keep-faqs')) {
            Faq::query()->delete();
        }
        foreach ($faqs as $i => $f) {
            Faq::create(['question' => $f['question'], 'answer' => $f['answer'], 'group' => 'home', 'sort_order' => $i]);
        }
        // The intro text on the FAQs page body, if any
        $intro = array_values(array_filter($blocks, fn ($b) => $b['type'] === 'text'));
        if ($intro) {
            Page::updateOrCreate(['slug' => 'faqs'], ['title' => $item['title'] ?: 'FAQs', 'body' => '<p>'.e($intro[0]['text']).'</p>']);
        }
    }
}
