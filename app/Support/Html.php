<?php

namespace App\Support;

/** Small helpers for admin-entered content. */
class Html
{
    private const ALLOWED = '<p><br><strong><b><em><i><u><ul><ol><li><h2><h3><h4><a><blockquote><img>';

    /**
     * Sanitises rich text from the admin: keeps basic formatting only, removes inline event handlers,
     * styles, and non-http(s)/mailto/tel links. Admin users are trusted, but output is still escaped defensively.
     */
    public static function clean(?string $html): string
    {
        $html = strip_tags((string) $html, self::ALLOWED);
        // Drop every attribute except a safe href on links.
        $html = preg_replace_callback('/<(\w+)([^>]*)>/', function ($m) {
            [$all, $tag, $attrs] = $m;
            if (strtolower($tag) === 'a' && preg_match('/href\s*=\s*"((?:https?:\/\/|mailto:|tel:|\/)[^"]*)"/i', $attrs, $h)) {
                return '<a href="'.htmlspecialchars($h[1], ENT_QUOTES).'" rel="noopener">';
            }

            if (strtolower($tag) === 'img') {
                return preg_match('/src\s*=\s*"(\/(?:images|storage)\/[^"]+)"/i', $attrs, $src)
                    ? '<img src="'.htmlspecialchars($src[1], ENT_QUOTES).'" alt="" loading="lazy">' : '';
            }

            return '<'.$tag.'>';
        }, $html);

        return trim($html);
    }

    /** One non-empty trimmed entry per line. */
    public static function lines(?string $text): array
    {
        return array_values(array_filter(array_map(fn ($l) => trim(strip_tags($l)), preg_split('/\R/', (string) $text))));
    }
}
