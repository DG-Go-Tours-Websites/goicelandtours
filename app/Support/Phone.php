<?php

namespace App\Support;

class Phone
{
    /**
     * Splits a single "(+ country code) number" entry into [dial code, national number].
     * Without a "+" only a North American number (the site's market) is assumed; anything else returns null.
     */
    public static function split(string $input): ?array
    {
        $input = trim($input);
        $digits = preg_replace('/\D/', '', $input);

        if (str_starts_with($input, '00')) {
            [$input, $digits] = ['+', substr($digits, 2)];
        }
        if (str_starts_with($input, '+')) {
            $dial = collect(config('countries'))->pluck(1)->unique()
                ->sortByDesc(fn ($code) => strlen($code))
                ->first(fn ($code) => str_starts_with($digits, ltrim($code, '+')));

            // Codes not in the list: keep the number whole; the first digit serves as the dial code.
            $dial ??= '+'.substr($digits, 0, 1);

            return [$dial, substr($digits, strlen($dial) - 1)];
        }
        if (preg_match('/^1?([2-9]\d{9})$/', $digits, $m)) {
            return ['+1', $m[1]];
        }

        return null;
    }
    /** Build an E.164 number from a dial code (e.g. "+1") and a national number. Returns null if implausible. */
    public static function toE164(string $dialCode, string $national): ?string
    {
        $dial = preg_replace('/\D/', '', $dialCode);
        $digits = ltrim(preg_replace('/\D/', '', $national), '0');
        if ($dial === '' || $digits === '' || strlen($dial.$digits) < 8 || strlen($dial.$digits) > 15) {
            return null;
        }

        return '+'.$dial.$digits;
    }
}
