<?php

namespace Tests\Feature;

use App\Models\Faq;
use App\Models\Package;
use App\Models\Page;
use App\Models\TourType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    private function seedContent(): Package
    {
        $type = TourType::create(['name' => 'Self Drive', 'slug' => 'self-drive']);
        Page::create(['slug' => 'about-us', 'title' => 'About Us', 'body' => '<p>About</p>']);
        Page::create(['slug' => 'hidden-page', 'title' => 'Hidden', 'noindex' => true]);
        Package::create(['tour_type_id' => $type->id, 'title' => 'Live Tour', 'slug' => 'live-tour', 'currency' => 'USD', 'is_published' => true]);
        Package::create(['tour_type_id' => $type->id, 'title' => 'Draft Tour', 'slug' => 'draft-tour', 'currency' => 'USD', 'is_published' => false]);
        Package::create(['tour_type_id' => $type->id, 'title' => 'Noindex Tour', 'slug' => 'noindex-tour', 'currency' => 'USD', 'is_published' => true, 'noindex' => true]);

        return Package::where('slug', 'live-tour')->first();
    }

    public function test_sitemap_is_valid_xml_and_lists_only_indexable_published_urls(): void
    {
        $this->seedContent();

        $response = $this->get('/sitemap.xml')->assertOk();
        $this->assertStringContainsString('application/xml', $response->headers->get('Content-Type'));

        $xml = simplexml_load_string($response->getContent());
        $this->assertNotFalse($xml, 'sitemap.xml is not valid XML');
        // Compare paths: the host comes from the request (localhost in tests) rather than APP_URL.
        $locs = [];
        foreach ($xml->url as $u) {
            $locs[] = parse_url((string) $u->loc, PHP_URL_PATH) ?: '/';
        }

        $this->assertContains('/', $locs);
        $this->assertContains('/packages', $locs);
        $this->assertContains('/self-drive', $locs);
        $this->assertContains('/package/live-tour', $locs);
        $this->assertContains('/about-us', $locs);
        // Excluded: draft, noindex package, noindex page, admin, thank you
        $this->assertNotContains('/package/draft-tour', $locs);
        $this->assertNotContains('/package/noindex-tour', $locs);
        $this->assertNotContains('/hidden-page', $locs);
        $this->assertEmpty(array_filter($locs, fn ($l) => str_contains($l, '/admin') || str_contains($l, 'thank-you')));
    }

    public function test_a_staging_copy_keeps_search_engines_out(): void
    {
        config(['goiceland.noindex' => true]);

        $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /', false)->assertDontSee('Sitemap', false)
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }

    public function test_robots_txt_blocks_admin_and_thank_you_and_points_to_the_sitemap(): void
    {
        $body = $this->get('/robots.txt')->assertOk()->getContent();

        $this->assertStringContainsString('Disallow: /admin', $body);
        $this->assertStringContainsString('Disallow: /thank-you', $body);
        $this->assertStringContainsString('Sitemap: '.url('/sitemap.xml'), $body);
    }

    public function test_custom_404_page_is_noindex_with_one_h1(): void
    {
        $response = $this->get('/definitely-not-a-page')->assertNotFound();
        $response->assertSee('We couldn’t find that page', false)->assertSee('noindex', false);
        $this->assertSame(1, substr_count($response->getContent(), '<h1'));
    }

    public function test_package_page_has_canonical_one_h1_and_structured_data(): void
    {
        $package = $this->seedContent();

        $html = $this->get('/package/'.$package->slug)->assertOk()->getContent();

        $this->assertSame(1, substr_count($html, '<h1'));
        $this->assertStringContainsString('<link rel="canonical" href="'.url('/package/live-tour').'">', $html);
        $this->assertStringContainsString('"@type":"TouristTrip"', $html);
        $this->assertStringContainsString('"@type":"BreadcrumbList"', $html);
        $this->assertMatchesRegularExpression('/<meta name="description"/', $html);
    }

    public function test_home_page_has_agency_structured_data_and_one_h1(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertSame(1, substr_count($html, '<h1'));
        $this->assertStringContainsString('"@type":"TravelAgency"', $html);
    }

    public function test_noindex_pages_emit_a_robots_meta_tag_and_normal_pages_do_not(): void
    {
        Page::create(['slug' => 'faqs', 'title' => 'FAQs', 'noindex' => true]);
        Page::create(['slug' => 'about-us', 'title' => 'About Us']);

        $this->get('/faqs')->assertOk()->assertSee('<meta name="robots" content="noindex, follow">', false);
        $this->get('/about-us')->assertOk()->assertDontSee('name="robots"', false);
    }

    public function test_pages_without_a_meta_description_get_one_from_their_text(): void
    {
        Page::create(['slug' => 'about-us', 'title' => 'About Us', 'body' => '<p>We are a small team of <strong>Iceland</strong> travel experts.</p>']);

        $html = $this->get('/about-us')->assertOk()->getContent();

        $this->assertStringContainsString('<meta name="description" content="We are a small team of Iceland travel experts.">', $html);
    }

    public function test_unpublished_package_returns_404(): void
    {
        $this->seedContent();
        $this->get('/package/draft-tour')->assertNotFound();
    }
}
