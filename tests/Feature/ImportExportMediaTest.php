<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\Package;
use App\Models\TourType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** HTTP is faked: no request ever leaves the machine. The export is synthetic. */
class ImportExportMediaTest extends TestCase
{
    use RefreshDatabase;

    private string $xml;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        Http::preventStrayRequests();
        @unlink(storage_path('app/import/export-media-imported.json'));
        $this->xml = sys_get_temp_dir().'/media-'.uniqid().'.xml';
        $items = [
            ['https://example.test/package/sample-tour/a/', 'https://example.test/wp-content/uploads/sample-tour-photo.jpg', 1600, 1000],
            ['https://example.test/route-tours/b/', 'https://example.test/wp-content/uploads/route-photo.jpg', 1600, 1000],
            ['https://example.test/?attachment_id=1', 'https://example.test/wp-content/uploads/Avatar-Sam.png', 500, 500],
            ['https://example.test/x/c/', 'https://example.test/wp-content/uploads/company-logo.png', 1600, 800],
            ['https://example.test/x/d/', 'https://other-host.test/wp-content/uploads/elsewhere.jpg', 1600, 1000],
        ];
        $body = '<?xml version="1.0"?><rss xmlns:wp="http://wordpress.org/export/1.2/"><channel><wp:base_site_url>https://example.test</wp:base_site_url>';
        foreach ($items as [$link, $url, $w, $h]) {
            $meta = htmlspecialchars(serialize(['width' => $w, 'height' => $h]));
            $body .= "<item><title>t</title><link>{$link}</link><wp:post_type>attachment</wp:post_type><wp:attachment_url>{$url}</wp:attachment_url><wp:postmeta><wp:meta_key>_wp_attachment_metadata</wp:meta_key><wp:meta_value>{$meta}</wp:meta_value></wp:postmeta></item>";
        }
        File::put($this->xml, $body.'</channel></rss>');
    }

    protected function tearDown(): void
    {
        @unlink($this->xml);
        @unlink(storage_path('app/import/export-media-imported.json'));
        parent::tearDown();
    }

    private function jpeg(): string
    {
        $im = imagecreatetruecolor(1600, 1000);
        ob_start();
        imagejpeg($im);

        return ob_get_clean();
    }

    public function test_only_listed_files_from_the_exports_own_site_are_downloaded_and_attached_by_slug(): void
    {
        $type = TourType::create(['name' => 'Self Drive', 'slug' => 'self-drive']);
        $pkg = Package::create(['tour_type_id' => $type->id, 'title' => 'Sample Tour', 'slug' => 'sample-tour', 'currency' => 'USD']);
        Http::fake(['example.test/*' => Http::response($this->jpeg(), 200)]);

        $this->artisan('import:export-media', ['file' => $this->xml])->assertSuccessful();

        $this->assertCount(1, $pkg->fresh()->images);
        $this->assertSame(1, Media::count());                       // the route photo goes to the library
        Storage::disk('public')->assertExists($pkg->fresh()->images->first()->path);
        // Requested: the two good files only. Not the avatar, the logo or the other host.
        Http::assertSentCount(2);
        Http::assertNotSent(fn ($r) => str_contains($r->url(), 'other-host') || str_contains($r->url(), 'logo') || str_contains($r->url(), 'Avatar'));
    }

    public function test_dry_run_downloads_nothing_and_rerun_does_not_duplicate(): void
    {
        $type = TourType::create(['name' => 'Self Drive', 'slug' => 'self-drive']);
        $pkg = Package::create(['tour_type_id' => $type->id, 'title' => 'Sample Tour', 'slug' => 'sample-tour', 'currency' => 'USD']);
        Http::fake(['example.test/*' => Http::response($this->jpeg(), 200)]);

        $this->artisan('import:export-media', ['file' => $this->xml, '--dry-run' => true])->assertSuccessful();
        Http::assertNothingSent();

        $this->artisan('import:export-media', ['file' => $this->xml])->assertSuccessful();
        $this->artisan('import:export-media', ['file' => $this->xml])->assertSuccessful();
        $this->assertCount(1, $pkg->fresh()->images);
        Http::assertSentCount(2);
    }

    public function test_route_maps_are_kept_out_of_the_cover_and_shown_in_the_map_panel(): void
    {
        $type = TourType::create(['name' => 'Self Drive', 'slug' => 'self-drive']);
        $pkg = Package::create(['tour_type_id' => $type->id, 'title' => 'Sample Tour', 'slug' => 'sample-tour', 'currency' => 'USD', 'is_published' => true]);
        Http::fake(['example.test/*' => Http::response($this->jpeg(), 200)]);

        $this->artisan('import:export-media', ['file' => $this->xml, '--package-images' => 'map'])->assertSuccessful();

        $pkg = $pkg->fresh();
        $this->assertSame('map', $pkg->images->first()->kind);
        $this->assertNull($pkg->cover, 'a route map must never become the cover photo');
        $this->assertCount(1, $pkg->maps);

        $html = $this->get('/package/sample-tour')->assertOk()->getContent();
        $this->assertStringContainsString('Sample Tour route map', $html);      // shown in the Map panel
        $this->assertStringContainsString('images/photos/', $html);              // cover falls back to the stand-in photo
    }

    public function test_a_failed_download_is_reported_and_does_not_stop_the_run(): void
    {
        Http::fake(['example.test/*' => Http::response('nope', 404)]);

        $this->artisan('import:export-media', ['file' => $this->xml])->assertSuccessful();

        $this->assertSame(0, Media::count());
    }

    public function test_a_bad_file_fails_cleanly(): void
    {
        $this->artisan('import:export-media', ['file' => '/no/such/file.xml'])->assertFailed();
    }
}
