<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Services\MediaService;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    /** key => [label, hint, rules]. GHL is deliberately NOT here: it lives in .env only. */
    public const FIELDS = [
        'brand_name' => ['Brand name', '', 'required|string|max:100'],
        'company_name' => ['Legal company name', 'Used in the consent text on every form and in the footer.', 'required|string|max:150'],
        'phone' => ['Phone (display)', 'e.g. 1800 686 5645', 'required|string|max:40'],
        'phone_href' => ['Phone (digits for tap-to-call)', 'Digits only, e.g. 18006865645', 'required|regex:/^\+?[0-9]{6,16}$/'],
        'email' => ['Public email', '', 'required|email|max:150'],
        'address' => ['Address', '', 'nullable|string|max:300'],
        'notification_emails' => ['Staff notification emails', 'Comma separated. New enquiries are emailed here.', 'nullable|string|max:500'],
        'social_facebook' => ['Facebook URL', '', 'nullable|url|max:300'],
        'social_instagram' => ['Instagram URL', '', 'nullable|url|max:300'],
        'footer_text' => ['Extra footer text', '', 'nullable|string|max:500'],
        'gtm_id' => ['Google Tag Manager ID', 'Looks like GTM-XXXXXXX. Leave empty to switch GTM off.', ['nullable', 'regex:/^GTM-[A-Z0-9]{4,10}$/']],
        'recaptcha_site_key' => ['reCAPTCHA site key', 'Overrides the .env value when set.', 'nullable|string|max:100'],
        'recaptcha_secret_key' => ['reCAPTCHA secret key', 'Overrides the .env value when set. Stored in the database.', 'nullable|string|max:100'],
        'default_seo_title' => ['Default SEO title', '', 'nullable|string|max:70'],
        'default_meta_description' => ['Default meta description', '', 'nullable|string|max:170'],
    ];

    public function edit()
    {
        return view('admin.settings', [
            'fields' => self::FIELDS,
            'values' => collect(array_keys(self::FIELDS))->mapWithKeys(fn ($k) => [$k => SiteSetting::get($k)])->all(),
            'ghl' => ['token' => (bool) config('goiceland.ghl.token'), 'location' => (bool) config('goiceland.ghl.location_id')],
            'logo' => SiteSetting::get('logo_path'),
        ]);
    }

    public function update(Request $request, MediaService $media)
    {
        $rules = collect(self::FIELDS)->map(fn ($f) => is_array($f[2]) ? $f[2] : explode('|', $f[2]))->all();
        $rules['logo'] = ['nullable', ...MediaService::RULES];
        $rules['default_social_image'] = ['nullable', ...MediaService::RULES];
        $data = $request->validate($rules);

        foreach (array_keys(self::FIELDS) as $key) {
            SiteSetting::put($key, isset($data[$key]) ? strip_tags($data[$key]) : null);
        }
        // phone_href feeds tel: links, keep it digits only
        foreach (['logo' => 'logo_path', 'default_social_image' => 'default_social_image'] as $input => $settingKey) {
            if ($request->hasFile($input)) {
                SiteSetting::put($settingKey, $media->storeImage($request->file($input), 'brand')['path']);
            }
        }

        return back()->with('status', 'Settings saved.');
    }
}
