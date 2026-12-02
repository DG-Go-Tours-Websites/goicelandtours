<?php

namespace App\Services\Ghl;

use App\Models\QuizStep;
use Illuminate\Support\Str;

/**
 * THE single definition of every GoHighLevel custom field this site writes.
 *
 * Fields are matched in GHL by EXACT NAME. To rename a field, rename it in GHL and change the
 * name here at the same time. Staff may move fields into folders in GHL but must not rename them.
 */
class GhlFields
{
    public const TEXT = 'TEXT';

    public const LARGE_TEXT = 'LARGE_TEXT';

    /** Tracking array key => label. Used for both "(First)" and "(Last)" touch fields. */
    public const TRACKING = [
        'utm_source' => 'UTM Source',
        'utm_medium' => 'UTM Medium',
        'utm_campaign' => 'UTM Campaign',
        'utm_term' => 'UTM Term',
        'utm_content' => 'UTM Content',
        'gclid' => 'GCLID',
        'gbraid' => 'GBRAID',
        'wbraid' => 'WBRAID',
        'referrer' => 'Referrer',
        'landing_page' => 'Landing Page URL',
    ];

    public const PREFERRED_DATE = 'Preferred Travel Date';

    public const SECOND_QUOTE = 'Second Quote Preference';

    public const SPECIAL_REQUEST = 'Special Request';

    public const PACKAGE = 'Package';

    public const QUIZ_FULL = 'Quiz Answers (Full)';

    public const FORM_NAME = 'Form Name';

    public const CONSENT_GIVEN = 'Consent Given';

    public const CONSENT_AT = 'Consent Timestamp';

    public const CONSENT_VERSION = 'Consent Text Version';

    /** Default quiz step keys, so fields exist even before the quiz is read from the database. */
    private const DEFAULT_QUIZ_KEYS = ['season', 'style', 'group_size', 'nights', 'flights_booked', 'budget', 'likelihood', 'time_of_year', 'days'];

    public static function trackingName(string $key, string $touch): string
    {
        return self::TRACKING[$key].' ('.ucfirst($touch).')';
    }

    /** Field name for one quiz answer, e.g. "Quiz: Group Size". */
    public static function quizName(string $stepKey): string
    {
        return 'Quiz: '.Str::headline($stepKey);
    }

    /** @return array<string,string> every field name => GHL data type */
    public static function all(): array
    {
        $fields = [
            self::PREFERRED_DATE => self::TEXT,
            self::SECOND_QUOTE => self::TEXT,
            self::SPECIAL_REQUEST => self::LARGE_TEXT,
            self::PACKAGE => self::TEXT,
            self::QUIZ_FULL => self::LARGE_TEXT,
            self::FORM_NAME => self::TEXT,
            self::CONSENT_GIVEN => self::TEXT,
            self::CONSENT_AT => self::TEXT,
            self::CONSENT_VERSION => self::TEXT,
        ];

        $quizKeys = self::DEFAULT_QUIZ_KEYS;
        try {
            $quizKeys = array_unique([...$quizKeys, ...QuizStep::pluck('key')->all()]);
        } catch (\Throwable) {
            // database not available (e.g. during early setup): defaults only
        }
        foreach ($quizKeys as $key) {
            $fields[self::quizName($key)] = self::TEXT;
        }

        foreach (['first', 'last'] as $touch) {
            foreach (array_keys(self::TRACKING) as $key) {
                $fields[self::trackingName($key, $touch)] = in_array($key, ['referrer', 'landing_page']) ? self::LARGE_TEXT : self::TEXT;
            }
        }

        return $fields;
    }
}
