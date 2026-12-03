<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Package;
use App\Models\PackageImage;
use App\Models\TourType;
use App\Services\MediaService;
use App\Support\Html;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PackageController extends Controller
{
    public function index()
    {
        return view('admin.packages.index', ['packages' => Package::with('tourType')->orderBy('sort_order')->orderBy('id')->get()]);
    }

    public function create()
    {
        return view('admin.packages.form', $this->formData(new Package(['currency' => 'USD', 'is_published' => true])));
    }

    public function store(Request $request)
    {
        $package = Package::create($this->validated($request));

        return redirect()->route('admin.packages.edit', $package)->with('status', 'Package created. You can now add images.');
    }

    public function edit(Package $package)
    {
        return view('admin.packages.form', $this->formData($package->load('images')));
    }

    public function update(Request $request, Package $package)
    {
        $package->update($this->validated($request, $package));

        return back()->with('status', 'Package saved.');
    }

    public function destroy(Package $package)
    {
        $package->images->each(fn ($i) => app(MediaService::class)->delete($i->path));
        $package->delete();

        return redirect()->route('admin.packages.index')->with('status', 'Package deleted.');
    }

    public function duplicate(Package $package)
    {
        $copy = $package->replicate();
        $copy->title = $package->title.' (copy)';
        $copy->slug = $this->uniqueSlug($package->slug.'-copy');
        $copy->is_published = false;
        $copy->save();

        return redirect()->route('admin.packages.edit', $copy)->with('status', 'Duplicated as an unpublished draft.');
    }

    public function toggle(Package $package, string $field)
    {
        $package->update([$field => ! $package->{$field}]);

        return back();
    }

    /** Receives positions[package id] = number and stores them. */
    public function reorder(Request $request)
    {
        foreach ((array) $request->input('positions', []) as $id => $position) {
            Package::whereKey((int) $id)->update(['sort_order' => max(0, (int) $position)]);
        }

        return back()->with('status', 'Order saved.');
    }

    public function addImage(Request $request, Package $package, MediaService $media)
    {
        $request->validate([
            'image' => ['required', ...MediaService::RULES],
            'alt' => ['required', 'string', 'max:200'], // alt text is mandatory
            'kind' => ['nullable', 'in:photo,map'],
        ]);
        $stored = $media->storeImage($request->file('image'), 'packages');
        $package->images()->create([
            'path' => $stored['path'], 'alt' => $request->input('alt'), 'kind' => $request->input('kind', 'photo'),
            'width' => $stored['width'] > 1600 ? 1600 : $stored['width'],
            'height' => (int) round(($stored['width'] > 1600 ? 1600 : $stored['width']) * $stored['height'] / $stored['width']),
            'sort_order' => ($package->images()->max('sort_order') ?? -1) + 1,
        ]);

        return back()->with('status', 'Image added.');
    }

    public function updateImage(Request $request, Package $package, PackageImage $image)
    {
        abort_unless($image->package_id === $package->id, 404);
        $data = $request->validate(['alt' => ['required', 'string', 'max:200'], 'sort_order' => ['nullable', 'integer', 'min:0']]);
        $image->update(array_filter($data, fn ($v) => $v !== null));

        return back()->with('status', 'Image updated.');
    }

    public function destroyImage(Package $package, PackageImage $image, MediaService $media)
    {
        abort_unless($image->package_id === $package->id, 404);
        $media->delete($image->path);
        $image->delete();

        return back()->with('status', 'Image removed.');
    }

    private function formData(Package $package): array
    {
        return ['package' => $package, 'tourTypes' => TourType::orderBy('sort_order')->get(), 'destinations' => Destination::orderBy('sort_order')->get()];
    }

    private function uniqueSlug(string $slug): string
    {
        $base = $slug;
        $i = 2;
        while (Package::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    private function validated(Request $request, ?Package $package = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'alpha_dash', 'max:200', 'unique:packages,slug'.($package ? ','.$package->id : '')],
            'tour_type_id' => ['required', 'exists:tour_types,id'],
            'destination_id' => ['nullable', 'exists:destinations,id'],
            'nights' => ['nullable', 'integer', 'min:0', 'max:60'],
            'price_from' => ['nullable', 'numeric', 'min:0'],
            'price_was' => ['nullable', 'numeric', 'min:0', function ($attribute, $value, $fail) use ($request) {
                if ($request->filled('price_from') && (float) $value <= (float) $request->input('price_from')) {
                    $fail('The crossed-out price must be higher than the current price, or left empty.');
                }
            }],
            'currency' => ['required', 'size:3'],
            'summary' => ['nullable', 'string', 'max:1000'],
            'description' => ['nullable', 'string', 'max:50000'],
            'highlights' => ['nullable', 'string', 'max:5000'],
            'itinerary' => ['nullable', 'string', 'max:60000'],
            'inclusions' => ['nullable', 'string', 'max:5000'],
            'exclusions' => ['nullable', 'string', 'max:5000'],
            'faqs' => ['nullable', 'string', 'max:10000'],
            'seo_title' => ['nullable', 'string', 'max:70'],
            'meta_description' => ['nullable', 'string', 'max:170'],
            'social_image' => ['nullable', 'string', 'max:300'],
        ]);

        $data['slug'] = ($data['slug'] ?? null) ?: $this->uniqueSlug(Str::slug($data['title']));
        $data['description'] = Html::clean($data['description'] ?? '');
        $data['highlights'] = Html::lines($data['highlights'] ?? '');
        $data['inclusions'] = Html::lines($data['inclusions'] ?? '');
        $data['exclusions'] = Html::lines($data['exclusions'] ?? '');
        // "Title | Description" per line
        $old = collect($package?->itinerary ?? [])->keyBy('title'); // pictures and day labels are not in the textarea
        $data['itinerary'] = collect(Html::lines($data['itinerary'] ?? ''))->map(function ($line, $i) use ($old) {
            [$title, $body] = array_pad(explode('|', $line, 2), 2, '');

            $was = $old->get(trim($title), []);

            return ['day' => $was['day'] ?? $i + 1, 'title' => trim($title), 'body' => preg_replace('#\s+//\s+#', "\n\n", trim($body)), 'images' => $was['images'] ?? []];
        })->all();
        // "Question | Answer" per line
        $data['faqs'] = collect(Html::lines($data['faqs'] ?? ''))->map(function ($line) {
            [$q, $a] = array_pad(explode('|', $line, 2), 2, '');

            return ['question' => trim($q), 'answer' => trim($a)];
        })->filter(fn ($f) => $f['question'] !== '')->values()->all();
        $data['is_published'] = $request->boolean('is_published');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['noindex'] = $request->boolean('noindex');

        return $data;
    }
}
