<?php

/*
 * Project-specific configuration. Secrets come from .env; editable business
 * settings live in the site_settings table (see App\Models\SiteSetting).
 */
return [
    'admin_seed_email' => env('ADMIN_SEED_EMAIL'),
    'admin_seed_password' => env('ADMIN_SEED_PASSWORD'),

    // Bump this whenever the Terms or Privacy text changes. Stored with each enquiry as evidence.
    'terms_version' => '2025-11-10',

    // Staging copies set SITE_NOINDEX=true so search engines never list them.
    'noindex' => (bool) env('SITE_NOINDEX', false),

    'recaptcha' => [
        'site_key' => env('RECAPTCHA_SITE_KEY'),
        'secret_key' => env('RECAPTCHA_SECRET_KEY'),
    ],

    'ghl' => [
        'token' => env('GHL_API_TOKEN'),
        'location_id' => env('GHL_LOCATION_ID'),
    ],
];
