<?php

namespace App\Support;

class Phone
{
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
