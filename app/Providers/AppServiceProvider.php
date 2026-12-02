<?php

namespace App\Providers;

use App\Models\SiteSetting;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Enquiry form: 6 submissions per minute and 30 per hour per IP.
        RateLimiter::for('enquiries', fn (Request $request) => [
            Limit::perMinute(6)->by($request->ip()),
            Limit::perHour(30)->by($request->ip()),
        ]);

        // Every view gets $site: brand and contact settings editable in the admin.
        View::composer('*', function ($view) {
            static $site = null;
            $site ??= [
                'brand' => SiteSetting::get('brand_name', 'Go Iceland Tours'),
                'company' => SiteSetting::get('company_name', ''),
                'phone' => SiteSetting::get('phone', ''),
                'phone_href' => SiteSetting::get('phone_href', ''),
                'email' => SiteSetting::get('email', ''),
                'address' => SiteSetting::get('address', ''),
                'gtm_id' => SiteSetting::get('gtm_id', ''),
                'footer_text' => SiteSetting::get('footer_text', ''),
            ];
            $view->with('site', $site);
        });
    }
}
