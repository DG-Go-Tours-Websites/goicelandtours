<?php

namespace App\Console\Commands;

use App\Models\Media;
use App\Models\Package;
use App\Services\MediaService;
use App\Support\Import\WordPressExport;
use Illuminate\Console\Command;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * Downloads ONLY the media files listed in a WordPress export you supply, from the site named in that export,
 * and attaches package photos to the right package (matched by the package slug in each attachment's link).
 * Logos, icons and small images (profile pictures, thumbnails) are skipped. Safe to re-run.
 */
class ImportExportMedia extends Command
{
    protected $signature = 'import:export-media {file : WordPress export (.xml) that lists your media}
                            {--dry-run : List what would be downloaded without saving}
                            {--min-width=700 : Skip images narrower than this}
                            {--package-images=photo : What the images attached to packages are: photo (cover photos) or map (itinerary route maps)}';

    protected $description = 'Download the media listed in your WordPress export and attach package photos by slug';

    private const SKIP_WORDS = ['logo', 'icon', 'favicon', 'google', 'partner', 'avatar', 'profile'];

    public function handle(MediaService $media): int
    {
        try {
            ['site' => $site, 'items' => $items] = WordPressExport::attachments((string) $this->argument('file'));
        } catch (\Throwable $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }
        $host = parse_url($site, PHP_URL_HOST);
        $dry = (bool) $this->option('dry-run');
        $minWidth = (int) $this->option('min-width');
        $kind = $this->option('package-images') === 'map' ? 'map' : 'photo';
        $this->info(count($items)." media entries in the export ({$host})".($dry ? ' (dry run)' : '').'.');

        $manifestPath = storage_path('app/import/export-media-imported.json');
        $done = is_file($manifestPath) ? (json_decode((string) file_get_contents($manifestPath), true) ?: []) : [];
        $stats = ['attached to packages' => 0, 'library' => 0, 'already imported' => 0, 'skipped' => 0, 'failed' => 0];

        foreach ($items as $it) {
            $name = pathinfo(parse_url($it['url'], PHP_URL_PATH), PATHINFO_BASENAME);
            $slugName = Str::slug(pathinfo($name, PATHINFO_FILENAME));

            if (parse_url($it['url'], PHP_URL_HOST) !== $host
                || ! preg_match('/\.(jpe?g|png|webp)$/i', $name)
                || Str::contains($slugName, self::SKIP_WORDS)
                || ($it['width'] && $it['width'] < $minWidth)) {
                $stats['skipped']++;
                $this->line("  skipped: {$name}");

                continue;
            }
            if (isset($done[$it['url']])) {
                $stats['already imported']++;

                continue;
            }

            // /package/<slug>/<file>/ is the attachment page of that package
            $package = null;
            if (preg_match('#/package/([^/]+)/#', $it['link'], $m)) {
                $package = Package::where('slug', $m[1])->first();
            }
            $this->line('  '.($package ? "package {$package->slug}" : 'library')." <- {$name}");
            if ($dry) {
                $stats[$package ? 'attached to packages' : 'library']++;

                continue;
            }

            $tmp = tempnam(sys_get_temp_dir(), 'wpmedia');
            try {
                $response = Http::timeout(60)->get($it['url']);
                if (! $response->successful()) {
                    throw new \RuntimeException('HTTP '.$response->status());
                }
                file_put_contents($tmp, $response->body());
                $info = @getimagesize($tmp);
                if (! $info) {
                    throw new \RuntimeException('not an image');
                }
                $stored = $media->storeImage(new UploadedFile($tmp, $name, $info['mime'], null, true), $package ? 'packages' : 'library');
            } catch (\Throwable $e) {
                $this->warn("    failed {$name}: ".$e->getMessage());
                $stats['failed']++;

                continue;
            } finally {
                @unlink($tmp);
            }

            $w = min($stored['width'], 1600);
            $h = (int) round($w * $stored['height'] / $stored['width']);
            if ($package) {
                $package->images()->create([
                    'path' => $stored['path'], 'width' => $w, 'height' => $h, 'alt' => $package->title.($kind === 'map' ? ' route map' : ''), 'kind' => $kind,
                    'sort_order' => ($package->images()->max('sort_order') ?? -1) + 1,
                ]);
                $stats['attached to packages']++;
            } else {
                Media::create(['path' => $stored['path'], 'width' => $w, 'height' => $h, 'variants' => $stored['variants'], 'alt' => null, 'credit' => 'Supplied by the site owner (WordPress export)']);
                $stats['library']++;
            }
            $done[$it['url']] = $name;
        }

        if (! $dry) {
            File::ensureDirectoryExists(dirname($manifestPath));
            file_put_contents($manifestPath, json_encode($done, JSON_PRETTY_PRINT));
        }
        $this->newLine();
        $this->table(['Result', 'Count'], collect($stats)->map(fn ($n, $k) => [$k, $n])->values()->all());
        $this->line('Alt text defaults to the package name: refine it in Admin → Packages.');

        return self::SUCCESS;
    }
}
