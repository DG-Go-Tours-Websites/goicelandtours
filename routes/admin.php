<?php

use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CrudController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\LoginSecurityController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\QuizController;
use App\Http\Controllers\Admin\SettingsController;
use Illuminate\Support\Facades\Route;

/*
 * /admin: everything except login requires the `admin` guard.
 * Security headers and login throttling are applied here (see AuthController and the `admin-login` limiter).
 */
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:admin-login')->name('login.store');

    Route::middleware('auth:admin')->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', DashboardController::class)->name('dashboard');

        // Enquiries inbox
        Route::get('enquiries/export', [EnquiryController::class, 'export'])->name('enquiries.export');
        Route::get('enquiries', [EnquiryController::class, 'index'])->name('enquiries.index');
        Route::get('enquiries/{enquiry}', [EnquiryController::class, 'show'])->name('enquiries.show');
        Route::put('enquiries/{enquiry}', [EnquiryController::class, 'update'])->name('enquiries.update');
        Route::post('enquiries/{enquiry}/ghl-retry', [EnquiryController::class, 'retryGhl'])->name('enquiries.ghl-retry');
        Route::delete('enquiries/{enquiry}', [EnquiryController::class, 'destroy'])->name('enquiries.destroy');

        // Packages
        Route::get('packages', [PackageController::class, 'index'])->name('packages.index');
        Route::get('packages/create', [PackageController::class, 'create'])->name('packages.create');
        Route::post('packages', [PackageController::class, 'store'])->name('packages.store');
        Route::get('packages/{package}/edit', [PackageController::class, 'edit'])->name('packages.edit');
        Route::put('packages/{package}', [PackageController::class, 'update'])->name('packages.update');
        Route::delete('packages/{package}', [PackageController::class, 'destroy'])->name('packages.destroy');
        Route::post('packages/{package}/duplicate', [PackageController::class, 'duplicate'])->name('packages.duplicate');
        Route::post('packages/{package}/toggle/{field}', [PackageController::class, 'toggle'])->whereIn('field', ['is_published', 'is_featured'])->name('packages.toggle');
        Route::post('packages/reorder', [PackageController::class, 'reorder'])->name('packages.reorder');
        Route::post('packages/{package}/images', [PackageController::class, 'addImage'])->name('packages.images.store');
        Route::put('packages/{package}/images/{image}', [PackageController::class, 'updateImage'])->name('packages.images.update');
        Route::delete('packages/{package}/images/{image}', [PackageController::class, 'destroyImage'])->name('packages.images.destroy');

        // Simple lists (config/admin_crud.php): tour types, destinations, testimonials, FAQs
        Route::get('lists/{kind}', [CrudController::class, 'index'])->name('crud.index');
        Route::get('lists/{kind}/create', [CrudController::class, 'create'])->name('crud.create');
        Route::post('lists/{kind}', [CrudController::class, 'store'])->name('crud.store');
        Route::get('lists/{kind}/{id}/edit', [CrudController::class, 'edit'])->name('crud.edit');
        Route::put('lists/{kind}/{id}', [CrudController::class, 'update'])->name('crud.update');
        Route::delete('lists/{kind}/{id}', [CrudController::class, 'destroy'])->name('crud.destroy');

        // Quiz editor
        Route::get('quiz', [QuizController::class, 'index'])->name('quiz.index');
        Route::post('quiz', [QuizController::class, 'storeStep'])->name('quiz.steps.store');
        Route::get('quiz/{step}/edit', [QuizController::class, 'edit'])->name('quiz.edit');
        Route::put('quiz/{step}', [QuizController::class, 'updateStep'])->name('quiz.steps.update');
        Route::delete('quiz/{step}', [QuizController::class, 'destroyStep'])->name('quiz.steps.destroy');
        Route::post('quiz/{step}/options', [QuizController::class, 'storeOption'])->name('quiz.options.store');
        Route::put('quiz/options/{option}', [QuizController::class, 'updateOption'])->name('quiz.options.update');
        Route::delete('quiz/options/{option}', [QuizController::class, 'destroyOption'])->name('quiz.options.destroy');

        // Pages and settings
        Route::get('pages', [PageController::class, 'index'])->name('pages.index');
        Route::get('pages/{page}/edit', [PageController::class, 'edit'])->name('pages.edit');
        Route::put('pages/{page}', [PageController::class, 'update'])->name('pages.update');
        Route::get('settings', [SettingsController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [SettingsController::class, 'update'])->name('settings.update');
        Route::post('settings/caches', [SettingsController::class, 'caches'])->name('settings.caches');
        Route::get('settings/integrations', [SettingsController::class, 'integrations'])->name('settings.integrations');
        Route::put('settings/integrations', [SettingsController::class, 'updateIntegrations'])->name('settings.integrations.update');

        Route::get('settings/security', [LoginSecurityController::class, 'edit'])->name('settings.security');
        Route::put('settings/security', [LoginSecurityController::class, 'update'])->name('settings.security.update');
        Route::post('settings/security/unblock', [LoginSecurityController::class, 'unblock'])->name('settings.security.unblock');

        // Admin users
        Route::resource('users', AdminUserController::class)->except('show')->parameters(['users' => 'user']);
    });
});
