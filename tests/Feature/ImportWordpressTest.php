<?php

namespace Tests\Feature;

use App\Models\Faq;
use App\Models\Package;
use App\Models\Page;
use App\Models\TourType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** The importer reads a synthetic export (tests/fixtures/wp-export-sample.xml): no real site content is involved. */
class ImportWordpressTest extends TestCase
{
    use RefreshDatabase;

    private function file(): string
    {
        return base_path('tests/fixtures/wp-export-sample.xml');
    }

    public function test_dry_run_changes_nothing(): void
    {
        $this->artisan('import:wordpress', ['file' => $this->file(), '--dry-run' => true])->assertSuccessful();

        $this->assertSame(0, Page::count());
        $this->assertSame(0, Faq::count());
    }

    public function test_pages_posts_faqs_and_packages_are_imported_and_sanitised(): void
    {
        $type = TourType::create(['name' => 'Self Drive', 'slug' => 'self-drive']);
        Package::create(['tour_type_id' => $type->id, 'title' => 'Sample Tour', 'slug' => 'sample-tour', 'currency' => 'USD']);
        Faq::create(['question' => 'Old question?', 'answer' => 'Old.', 'group' => 'home']);

        $this->artisan('import:wordpress', ['file' => $this->file()])->assertSuccessful();

        // Page: Elementor headings, text and lists become clean HTML; scripts are removed.
        $about = Page::where('slug', 'about-us')->firstOrFail();
        $this->assertStringContainsString('<h2>Test heading</h2>', $about->body);
        $this->assertStringContainsString('<li>First point</li>', $about->body);
        $this->assertStringNotContainsString('<script', $about->body);

        // FAQs replace the old ones
        $this->assertSame(['Is this a test?', 'Second question?'], Faq::orderBy('sort_order')->pluck('question')->all());
        $this->assertStringContainsString('Intro to the questions.', Page::where('slug', 'faqs')->value('body'));

        // Blog post from classic editor content, with its original date
        $post = Page::where('slug', 'blog/sample-article')->firstOrFail();
        $this->assertStringContainsString('<p>First classic paragraph.</p>', $post->body);
        $this->assertSame('2025-03-05', $post->created_at->format('Y-m-d'));

        // Package: summary, inclusions and itinerary
        $pkg = Package::where('slug', 'sample-tour')->firstOrFail();
        $this->assertSame('A short sample summary.', $pkg->summary);
        $this->assertSame(['Hotel', 'Breakfast'], $pkg->inclusions);
        $this->assertSame('Arrival', $pkg->itinerary[0]['title']);
        $this->assertSame('See the sights.', $pkg->itinerary[1]['body']);

        // Drafts are never imported
        $this->assertNull(Page::where('slug', 'draft-page')->first());
    }

    public function test_a_missing_or_invalid_file_fails_cleanly(): void
    {
        $this->artisan('import:wordpress', ['file' => base_path('tests/fixtures/nope.xml')])->assertFailed();

        file_put_contents($bad = sys_get_temp_dir().'/not-wxr.xml', '<html></html>');
        $this->artisan('import:wordpress', ['file' => $bad])->assertFailed();
    }
}
