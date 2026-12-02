<?php

namespace App\Console\Commands;

use App\Models\Media;
use App\Models\Package;
use App\Services\MediaService;
use Illuminate\Console\Command;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Imports photos YOU supply (e.g. a copy of the WordPress wp-content/uploads folder) into the site.
 * Each image is re-encoded to responsive WebP. Images whose file name contains a package slug are attached to that package's
 * gallery; everything else goes to the media library. Re-running skips files already imported.
 */
class ImportImages extends Command
{
    protected $signature = 'import:images {folder : Folder containing the photos you supply}
                            {--dry-run : List what would be imported without saving}
                            {--min-width=700 : Ignore images narrower than this (thumbnails, icons)}';

    protected $description = 'Import owner-supplied photos: resize to WebP and attach them to packages by file name';

    /** File names containing these words are logos/icons/avatars, not photography. */
    private const SKIP_WORDS = ['logo', 'icon', 'favicon', 'google', 'partner', 'avatar', 'profile', 'sprite', 'banner-ad'];

    public function handle(MediaService $media): int
    {
        $folder = (string) $this->argument('folder');
        if (! is_dir($folder)) {
            $this->error("Folder not found: {$folder}");

            return self::FAILURE;
        }
        $dry = (bool) $this->option('dry-run');
        $minWidth = (int) $this->option('min-width');

        $manifestPath = storage_path('app/import/images-imported.json');
        $done = is_file($manifestPath) ? (json_decode((string) file_get_contents($manifestPath), true) ?: []) : [];
        $packages = Package::orderByRaw('LENGTH(slug) DESC')->get(); // longest slug first so specific names win

        $stats = ['attached' => 0, 'library' => 0, 'already imported' => 0, 'skipped (small/logo/thumbnail)' => 0, 'unreadable' => 0];

        foreach (File::allFiles($folder) as $file) {
            $name = $file->getFilename();
            if (! preg_match('/\.(jpe?g|png|webp)$/i', $name)) {
                continue;
            }
            $stem = preg_replace('/-scaled$/', '', pathinfo($name, PATHINFO_FILENAME));
            $slugStem = Str::slug($stem);

            // WordPress generated sizes ("photo-300x200.jpg"), logos and icons
            if (preg_match('/-\d+x\d+$/', $stem) || Str::contains($slugStem, self::SKIP_WORDS)) {
                $stats['skipped (small/logo/thumbnail)']++;

                continue;
            }
            $info = @getimagesize($file->getRealPath());
            if (! $info) {
                $stats['unreadable']++;

                continue;
            }
            if ($info[0] < $minWidth) {
                $stats['skipped (small/logo/thumbnail)']++;

                continue;
            }
            $hash = sha1_file($file->getRealPath());
            if (isset($done[$hash])) {
                $stats['already imported']++;

                continue;
            }

            $package = $packages->first(fn ($p) => Str::contains($slugStem, $p->slug));
            $this->line(($package ? '  package '.$package->slug.' <- ' : '  library <- ').$file->getRelativePathname());
            if ($dry) {
                $stats[$package ? 'attached' : 'library']++;

                continue;
            }

            try {
                $upload = new UploadedFile($file->getRealPath(), $name, $info['mime'], null, true);
                $stored = $media->storeImage($upload, $package ? 'packages' : 'library');
            } catch (\Throwable $e) {
                $this->warn("    could not read {$name}: ".$e->getMessage());
                $stats['unreadable']++;

                continue;
            }
            $w = min($stored['width'], 1600);
            $h = (int) round($w * $stored['height'] / $stored['width']);

            if ($package) {
                $package->images()->create([
                    'path' => $stored['path'], 'width' => $w, 'height' => $h,
                    'alt' => $package->title, // required field: the package name; refine in Admin → Packages
                    'sort_order' => ($package->images()->max('sort_order') ?? -1) + 1,
                ]);
                $stats['attached']++;
            } else {
                Media::create([
                    'path' => $stored['path'], 'width' => $w, 'height' => $h, 'variants' => $stored['variants'],
                    'alt' => null, 'credit' => 'Supplied by the site owner',
                ]);
                $stats['library']++;
            }
            $done[$hash] = $file->getRelativePathname();
        }

        if (! $dry) {
            File::ensureDirectoryExists(dirname($manifestPath));
            file_put_contents($manifestPath, json_encode($done, JSON_PRETTY_PRINT));
        }

        $this->newLine();
        $this->table(['Result', 'Count'], collect($stats)->map(fn ($n, $k) => [$k, $n])->values()->all());
        if (! $dry) {
            $this->line('Review alt text in Admin → Packages (it defaults to the package name). Record the source of each image in docs/reference/IMAGE_CREDITS.md.');
        }

        return self::SUCCESS;
    }
}
