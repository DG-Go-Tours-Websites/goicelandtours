<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Package;
use App\Models\TourType;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    /** Listing with optional ?type=<tour type slug>&destination=<destination slug> filters. */
    public function index(Request $request)
    {
        $query = Package::published()->with('tourType');

        if ($type = $request->query('type')) {
            $query->whereHas('tourType', fn ($q) => $q->where('slug', $type));
        }
        if ($dest = $request->query('destination')) {
            $query->whereHas('destination', fn ($q) => $q->where('slug', $dest));
        }

        return view('packages.index', [
            'packages' => $query->paginate(12)->withQueryString(),
            'tourTypes' => TourType::active()->get(),
            'destinations' => Destination::active()->get(),
            'seo' => [
                'title' => 'Iceland Tour Packages | Go Iceland Tours',
                'description' => 'Browse self-drive, chauffeur-driven and coach tour packages across Iceland.',
                // Filtered listings would create near-duplicate pages, so they are not indexed.
                'noindex' => $request->hasAny(['type', 'destination', 'page']),
            ],
        ]);
    }

    public function show(Package $package)
    {
        abort_unless($package->is_published, 404);
        $package->load(['tourType', 'destination', 'images']);

        return view('packages.show', [
            'package' => $package,
            'seo' => [
                'title' => $package->seo_title ?: $package->title.' | Go Iceland Tours',
                'description' => $package->meta_description ?: ($package->summary ?: 'Get a quote for the '.$package->title.' Iceland tour.'),
                'noindex' => $package->noindex,
                'image' => $package->social_image,
            ],
        ]);
    }
}
