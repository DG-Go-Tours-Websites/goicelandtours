<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\Package;
use App\Models\TourType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Uses images generated on the fly (plain coloured rectangles): no real photography is involved. */
class ImportImagesTest extends TestCase
{
    use RefreshDatabase;

    private string $dir;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->dir = sys_get_temp_dir().'/img-import-'.uniqid();
        File::ensureDirectoryExists($this->dir.'/2025/01');
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->dir);
        @unlink(storage_path('app/import/images-imported.json'));
        parent::tearDown();
    }

    private function make(string $name, int $w = 1200, int $h = 800): void
    {
        $im = imagecreatetruecolor($w, $h);
        imagefilledrectangle($im, 0, 0, $w, $h, imagecolorallocate($im, random_int(0, 255), random_int(0, 255), random_int(0, 255)));
        imagejpeg($im, $this->dir.'/2025/01/'.$name);
    }

    public function test_images_are_attached_by_package_slug_and_junk_is_skipped(): void
    {
        $type = TourType::create(['name' => 'Self Drive', 'slug' => 'self-drive']);
        $pkg = Package::create(['tour_type_id' => $type->id, 'title' => 'Iceland Grand Loop', 'slug' => 'iceland-grand-loop', 'currency' => 'USD']);
        @unlink(storage_path('app/import/images-imported.json'));

        $this->make('iceland-grand-loop-hero.jpg');          // attaches to the package
        $this->make('iceland-grand-loop-hero-300x200.jpg');  // WordPress thumbnail: skipped
        $this->make('main-logo.jpg');                        // logo: skipped
        $this->make('tiny.jpg', 300, 200);                   // too small: skipped
        $this->make('random-landscape.jpg');                 // no package: goes to the library

        $this->artisan('import:images', ['folder' => $this->dir])->assertSuccessful();

        $this->assertCount(1, $pkg->fresh()->images);
        $image = $pkg->fresh()->images->first();
        $this->assertSame('Iceland Grand Loop', $image->alt);
        Storage::disk('public')->assertExists($image->path);
        $this->assertStringContainsString('-480.webp', $image->srcset());   // responsive sizes exist
        $this->assertSame(1, Media::count());
    }

    public function test_dry_run_saves_nothing_and_a_rerun_skips_imported_files(): void
    {
        $type = TourType::create(['name' => 'Self Drive', 'slug' => 'self-drive']);
        $pkg = Package::create(['tour_type_id' => $type->id, 'title' => 'Sample', 'slug' => 'sample', 'currency' => 'USD']);
        @unlink(storage_path('app/import/images-imported.json'));
        $this->make('sample-photo.jpg');

        $this->artisan('import:images', ['folder' => $this->dir, '--dry-run' => true])->assertSuccessful();
        $this->assertCount(0, $pkg->fresh()->images);

        $this->artisan('import:images', ['folder' => $this->dir])->assertSuccessful();
        $this->artisan('import:images', ['folder' => $this->dir])->assertSuccessful();
        $this->assertCount(1, $pkg->fresh()->images, 'running the import twice must not duplicate images');
    }

    public function test_package_cards_use_the_imported_photo(): void
    {
        $type = TourType::create(['name' => 'Self Drive', 'slug' => 'self-drive']);
        $pkg = Package::create(['tour_type_id' => $type->id, 'title' => 'Sample', 'slug' => 'sample', 'currency' => 'USD', 'price_from' => 500]);
        @unlink(storage_path('app/import/images-imported.json'));
        $this->make('sample-photo.jpg');
        $this->artisan('import:images', ['folder' => $this->dir])->assertSuccessful();

        $html = $this->get('/package/sample')->assertOk()->getContent();

        $this->assertStringContainsString('/storage/packages/', $html);
    }

    public function test_a_missing_folder_fails_cleanly(): void
    {
        $this->artisan('import:images', ['folder' => $this->dir.'/nope'])->assertFailed();
    }
}
