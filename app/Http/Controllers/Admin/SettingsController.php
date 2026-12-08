<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Services\Ghl\GhlClient;
use App\Services\MediaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class SettingsController extends Controller
{
    /** General tab: key => [label, hint, rules]. Keys and tokens are on the Integrations tab. */
    public const FIELDS = [
        'brand_name' => ['Brand name', '', 'required|string|max:100'],
        'company_name' => ['Legal company name', 'Used in the consent text on every form and in the footer.', 'required|string|max:150'],
        'phone' => ['Phone (display)', 'e.g. 1800 686 5645', 'required|string|max:40'],
        'phone_href' => ['Phone (digits for tap-to-call)', 'Digits only, e.g. 18006865645', 'required|regex:/^\+?[0-9]{6,16}$/'],
        'email' => ['Public email', '', 'required|email|max:150'],
        'address' => ['Address', '', 'nullable|string|max:300'],
        'notification_emails' => ['Staff notification emails', 'Comma separated. New enquiries are emailed here.', 'nullable|string|max:500'],
        'google_review_count' => ['Google review count', 'Your real Google total, e.g. 250. Shown as "250+ reviews" across the site. Leave empty to show no number.', 'nullable|integer|min:1|max:1000000'],
        'social_facebook' => ['Facebook URL', '', 'nullable|url|max:300'],
        'social_instagram' => ['Instagram URL', '', 'nullable|url|max:300'],
        'footer_text' => ['Extra footer text', '', 'nullable|string|max:500'],
        'gtm_id' => ['Google Tag Manager ID', 'Looks like GTM-XXXXXXX. Leave empty to switch GTM off.', ['nullable', 'regex:/^GTM-[A-Z0-9]{4,10}$/']],
        'default_seo_title' => ['Default SEO title', '', 'nullable|string|max:70'],
        'default_meta_description' => ['Default meta description', '', 'nullable|string|max:170'],
    ];

    public function edit()
    {
        return view('admin.settings', [
            'fields' => self::FIELDS,
            'values' => collect(array_keys(self::FIELDS))->mapWithKeys(fn ($k) => [$k => SiteSetting::get($k)])->all(),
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

    /**
     * "Speed up the site" / "Clear caches": the same as `php artisan optimize` and `optimize:clear`, for hosting
     * where the command line is not available.
     */
    public function caches(Request $request)
    {
        $action = $request->validate(['action' => ['required', 'in:build,clear']])['action'];
        try {
            Artisan::call($action === 'build' ? 'optimize' : 'optimize:clear');
        } catch (\Throwable $e) {
            report($e);

            return back()->with('status', 'That did not work on this server ('.class_basename($e).'). The site keeps working as before.');
        }

        return back()->with('status', $action === 'build' ? 'Done: settings, routes and page templates are now cached.' : 'Done: all caches cleared.');
    }

    /** reCAPTCHA and GoHighLevel. Secrets are write-only: stored encrypted and never sent back to the browser. */
    public function integrations()
    {
        return view('admin.integrations', [
            'values' => ['recaptcha_site_key' => SiteSetting::get('recaptcha_site_key'), 'ghl_location_id' => SiteSetting::get('ghl_location_id'), 'chat_widget_id' => SiteSetting::get('chat_widget_id')],
            'secrets' => [
                'recaptcha_secret_key' => $this->source(SiteSetting::secret('recaptcha_secret_key'), config('goiceland.recaptcha.secret_key')),
                'ghl_api_token' => $this->source(SiteSetting::secret('ghl_api_token'), config('goiceland.ghl.token')),
            ],
            'ghlOn' => GhlClient::enabled(),
        ]);
    }

    public function updateIntegrations(Request $request, GhlClient $ghl)
    {
        $data = $request->validate([
            'recaptcha_site_key' => ['nullable', 'string', 'max:100'],
            'recaptcha_secret_key' => ['nullable', 'string', 'max:100'],
            'ghl_api_token' => ['nullable', 'string', 'max:500'],
            'ghl_location_id' => ['nullable', 'alpha_num', 'max:100'],
            'chat_widget_id' => ['nullable', 'alpha_num', 'max:60'],
            'remove' => ['nullable', 'array'],
            'remove.*' => ['in:recaptcha_secret_key,ghl_api_token'],
        ]);

        SiteSetting::put('recaptcha_site_key', trim((string) ($data['recaptcha_site_key'] ?? '')) ?: null);
        SiteSetting::put('ghl_location_id', trim((string) ($data['ghl_location_id'] ?? '')) ?: null);
        SiteSetting::put('chat_widget_id', (string) ($data['chat_widget_id'] ?? '')); // empty switches the chat off
        foreach (['recaptcha_secret_key', 'ghl_api_token'] as $key) {
            if (in_array($key, $data['remove'] ?? [], true)) {
                SiteSetting::putSecret($key, null);
            } elseif (filled($data[$key] ?? null)) {
                SiteSetting::putSecret($key, trim($data[$key]));
            }
        }
        $ghl->forgetFieldCache(); // another account has other custom field ids

        return back()->with('status', 'Integration settings saved.');
    }

    private function source(?string $saved, ?string $env): string
    {
        return filled($saved) ? 'saved here' : (filled($env) ? 'set in .env' : 'not set');
    }
}
