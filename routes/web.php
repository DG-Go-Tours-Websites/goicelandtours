<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\TourTypeController;
use Illuminate\Support\Facades\Route;

// URLs deliberately match the reference site so existing links and ads keep working.
Route::get('/', HomeController::class)->name('home');

Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');
Route::get('/package/{package:slug}', [PackageController::class, 'show'])->name('packages.show');

Route::get('/{tourType:slug}', [TourTypeController::class, 'show'])
    ->whereIn('tourType', ['self-drive', 'private-escorted', 'coach-tours'])
    ->name('tour-types.show');

// Editable content pages (stored in the `pages` table).
Route::get('/{page}', [PageController::class, 'show'])
    ->whereIn('page', ['about-us', 'contact-us', 'terms-and-conditions', 'privacy-policy', 'testimonial', 'travel-agents', 'faqs'])
    ->name('pages.show');
