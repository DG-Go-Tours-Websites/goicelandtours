<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Page;
use App\Models\TourType;

class SeoController extends Controller
{
    /** Auto-generated from the database. Excludes unpublished and noindex items, the admin, and the Thank You page. */
    public function sitemap()
    {
        $urls = [
            ['loc' => route('home'), 'lastmod' => null, 'priority' => '1.0'],
            ['loc' => route('packages.index'), 'lastmod' => null, 'priority' => '0.8'],
            ['loc' => route('blog.index'), 'lastmod' => null, 'priority' => '0.6'],
        ];
        foreach (TourType::active()->get() as $type) {
            $urls[] = ['loc' => route('tour-types.show', $type->slug), 'lastmod' => $type->updated_at, 'priority' => '0.8'];
        }
        foreach (Package::published()->where('noindex', false)->get() as $package) {
            $urls[] = ['loc' => route('packages.show', $package->slug), 'lastmod' => $package->updated_at, 'priority' => '0.7'];
        }
        foreach (Page::where('noindex', false)->where('slug', '!=', 'home')->get() as $page) {
            $loc = match (true) {
                str_starts_with($page->slug, 'blog/') => route('blog.show', substr($page->slug, 5)),
                str_starts_with($page->slug, 'travel-guide/') => route('guides.show', substr($page->slug, 13)),
                default => route('pages.show', $page->slug),
            };
            $urls[] = ['loc' => $loc, 'lastmod' => $page->updated_at, 'priority' => '0.5'];
        }

        return response()->view('sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots()
    {
        $body = "User-agent: *\nDisallow: /admin\nDisallow: /thank-you\nDisallow: /enquiry\n\nSitemap: ".route('sitemap')."\n";

        if (config('goiceland.noindex')) {
            $body = "User-agent: *\nDisallow: /\n";
        }

        return response($body, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
