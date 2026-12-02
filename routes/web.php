<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\TourTypeController;
use Illuminate\Support\Facades\Route;

require __DIR__.'/admin.php';

Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');

// URLs deliberately match the reference site so existing links and ads keep working.
Route::get('/', HomeController::class)->name('home');

// Every form posts here (one controller/service, identical behaviour). Rate limited per IP.
Route::post('/enquiry', [EnquiryController::class, 'store'])->middleware('throttle:enquiries')->name('enquiry.store');
Route::get('/thank-you', [EnquiryController::class, 'thanks'])->name('thank-you');

Route::get('/blogs', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
// The reference site served its articles at the root: keep those links working.
foreach ([
    'chauffeur-vs-self-drive-which-iceland-tour-style-suits-you-best',
    'what-to-expect-from-a-private-chauffeur-tour-in-iceland',
    'winter-wonders-why-iceland-is-the-ultimate-cold-weather-destination',
    'winter-wonders-why-iceland-is-the-ultimate-cold-weather-destination-2',
    'discovering-icelands-hidden-gems-beyond-the-tourist-trails',
    'top-10-must-see-destinations-in-iceland-for-first-time-travelers',
] as $old) {
    Route::redirect('/'.$old, '/blog/'.$old, 301);
}

Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');
Route::get('/package/{package:slug}', [PackageController::class, 'show'])->name('packages.show');

Route::get('/{tourType:slug}', [TourTypeController::class, 'show'])
    ->whereIn('tourType', ['self-drive', 'private-escorted', 'coach-tours'])
    ->name('tour-types.show');

Route::get('/travel-guide/{slug}', [PageController::class, 'guide'])->name('guides.show');

// Editable content pages (stored in the `pages` table).
Route::get('/{page}', [PageController::class, 'show'])
    ->whereIn('page', ['about-us', 'contact-us', 'terms-and-conditions', 'privacy-policy', 'testimonial', 'travel-agents', 'faqs', 'travel-guide', ...array_keys(\App\Support\Reference::LANDING)])
    ->name('pages.show');

// Unknown URLs: handled inside the web middleware stack so the custom 404 page has a session (CSRF token, errors).
Route::fallback(fn () => abort(404));
