<?php

namespace App\Support;

use App\Models\SiteSetting;

/**
 * The one company-wide Google review figure (Admin > Settings). Until a real number is entered no count is
 * shown anywhere, so pages can never disagree with each other or claim a figure nobody can check.
 */
class GoogleReviews
{
    public static function count(): ?int
    {
        $count = (int) SiteSetting::get('google_review_count');

        return $count > 0 ? $count : null;
    }

    /** "Excellent • 250+ Reviews on Google", or "Excellent on Google" while there is no figure. */
    public static function label(): string
    {
        return ($count = self::count()) ? 'Excellent • '.number_format($count).'+ Reviews on Google' : 'Excellent on Google';
    }
}
