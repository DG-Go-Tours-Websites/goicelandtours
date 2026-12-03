<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Support\Reference;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReferenceContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_fresh_install_serves_the_copied_pages_without_placeholders(): void
    {
        $this->seed(DatabaseSeeder::class);

        $urls = ['/', '/self-drive', '/private-escorted', '/coach-tours', '/about-us', '/travel-agents', '/testimonial', '/faqs',
            '/contact-us', '/terms-and-conditions', '/privacy-policy', '/blogs', '/travel-guide', '/travel-guide/driving-in-iceland'];
        foreach (array_keys(Reference::LANDING) as $slug) {
            $urls[] = '/'.$slug;
        }
        foreach (Package::pluck('slug') as $slug) {
            $urls[] = '/package/'.$slug;
        }

        foreach ($urls as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            $this->assertStringNotContainsString('[CONFIRM', $html, $url);
            $this->assertDoesNotMatchRegularExpression('#(src|srcset)="https?://[^"]*goicelandtours\.com#', $html, "hotlinked image on {$url}");
        }
    }

    public function test_the_consult_bar_follows_the_reference(): void
    {
        $this->seed(DatabaseSeeder::class);

        foreach (['/', '/northern-lights-tour', '/luxury-tours'] as $url) {
            $this->get($url)->assertOk()->assertDontSee('Consult with our Travel Specialists');
        }
        foreach (['/self-drive', '/package/iceland-grand-loop', '/about-us'] as $url) {
            $this->get($url)->assertOk()->assertSee('Consult with our Travel Specialists');
        }
    }

    public function test_the_home_page_lists_every_package(): void
    {
        $this->seed(DatabaseSeeder::class);

        $page = $this->get('/')->assertOk();
        foreach (\App\Models\Package::published()->pluck('slug') as $slug) {
            $page->assertSee(route('packages.show', $slug), false);
        }
    }

    public function test_every_referenced_picture_exists(): void
    {
        preg_match_all('#images/ref/[a-z0-9\-]+\.webp#', json_encode(Reference::all(), JSON_UNESCAPED_SLASHES), $m);

        $this->assertNotEmpty($m[0]);
        foreach (array_unique($m[0]) as $path) {
            $this->assertFileExists(public_path($path));
        }
    }
}
