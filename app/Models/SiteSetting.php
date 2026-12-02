<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $guarded = [];

    /** Cached key/value lookup used by the settings() helper. */
    public static function get(string $key, mixed $default = null): mixed
    {
        $all = cache()->rememberForever('site_settings', fn () => static::pluck('value', 'key')->all());
        return $all[$key] ?? $default;
    }

    /** Legal company name used in the consent text. Falls back to the brand name, then a constant, so it is never empty. */
    public static function companyName(): string
    {
        return static::get('company_name') ?: (static::get('brand_name') ?: 'Go Iceland Tours');
    }

    public static function put(string $key, mixed $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        cache()->forget('site_settings');
    }
}
