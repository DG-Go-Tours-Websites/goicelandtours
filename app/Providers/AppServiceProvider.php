<?php

namespace App\Providers;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Schema;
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
