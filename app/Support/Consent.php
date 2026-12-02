<?php

namespace App\Support;

/**
 * The legally required consent wording. Keep this EXACT: it is shown on every form
 * and stored verbatim with each enquiry as chargeback/compliance evidence.
 * If the wording changes, bump config('goiceland.terms_version').
 */
class Consent
{
    public const BEFORE = 'I agree to the ';
    public const TERMS = 'Terms and Conditions';
    public const MIDDLE = ' and ';
    public const PRIVACY = 'Privacy Policy';
    public const AFTER = ' provided by %s. By providing my phone number, I consent to receive SMS messages from %s regarding my enquiry, booking updates, itinerary updates, reminders, and customer support. Message and data rates may apply. Reply STOP to unsubscribe or HELP for assistance. Consent is not a condition of purchase.';

    /** Plain-text version stored with the enquiry. */
    public static function text(string $company): string
    {
        return self::BEFORE.self::TERMS.self::MIDDLE.self::PRIVACY.self::after($company);
    }

    /** Text following the Privacy Policy link, used when rendering the label. */
    public static function after(string $company): string
    {
        return sprintf(self::AFTER, $company, $company);
    }
}
