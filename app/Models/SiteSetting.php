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

    public static function put(string $key, mixed $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        cache()->forget('site_settings');
    }
}
