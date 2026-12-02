<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

/**
 * Captures ad/UTM parameters.
 *  - First touch: stored in a 30-day cookie the first time a visitor arrives (never overwritten).
 *  - Last touch: stored in the session, updated whenever new tracking values arrive.
 */
class CaptureTracking
{
    public const KEYS = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'gbraid', 'wbraid'];

    public const COOKIE = 'git_first_touch';

    public function handle(Request $request, Closure $next)
    {
        if ($request->isMethod('GET') && ! $request->expectsJson()) {
            $found = [];
            foreach (self::KEYS as $key) {
                if ($value = $request->query($key)) {
                    $found[$key] = mb_substr(strip_tags((string) $value), 0, 255);
                }
            }
            $referrer = $request->headers->get('referer');
            $external = $referrer && parse_url($referrer, PHP_URL_HOST) !== $request->getHost();
            $touch = $found + [
                'referrer' => $external ? mb_substr($referrer, 0, 500) : null,
                'landing_page' => mb_substr($request->fullUrl(), 0, 500),
                'captured_at' => now()->toIso8601String(),
            ];

            if ($found || ($external && ! $request->session()->has('tracking_last'))) {
                $request->session()->put('tracking_last', $touch);
            }
            if (! $request->cookie(self::COOKIE)) {
                Cookie::queue(self::COOKIE, json_encode($touch), 60 * 24 * 30);
            }
        }

        return $next($request);
    }
}
