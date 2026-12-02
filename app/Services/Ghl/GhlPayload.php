<?php

namespace App\Services\Ghl;

use App\Models\Enquiry;
use App\Models\SiteSetting;

/**
 * Builds what we send to GoHighLevel for one enquiry.
 *
 * Tracking rule: every sync sends the LAST-touch values and the form/quiz name. FIRST-touch values are
 * written only when the contact has none yet, so a returning contact never loses its original source.
 */
class GhlPayload
{
    private const FORM_LABELS = [
        'hero_quiz' => 'Hero Quiz', 'header_modal' => 'Header Modal', 'package_quote' => 'Package Quote',
        'ask_question' => 'Ask Us a Question', 'contact' => 'Contact Page',
    ];

    /** @param array<string,string> $ids field name => GHL field id */
    public function __construct(private Enquiry $enquiry, private array $ids) {}

    public static function formLabel(string $formName): string
    {
        return self::FORM_LABELS[$formName] ?? $formName;
    }

    /** Contact body for the upsert call (standard fields, tags and every non-first-touch custom field). */
    public function contact(): array
    {
        $e = $this->enquiry;
        $brand = SiteSetting::get('brand_name', 'Go Iceland Tours');
        $last = $e->tracking_last ?? [];

        $tags = array_values(array_filter([
            $brand,
            'Source: '.($last['utm_source'] ?? $e->tracking_first['utm_source'] ?? 'direct'),
            $e->package_name ? 'Package: '.$e->package_name : null,
            self::formLabel($e->form_name),
        ]));

        return [
            'firstName' => $e->first_name,
            'lastName' => $e->last_name,
            'email' => $e->email,
            'phone' => $e->phone_e164,
            'source' => $brand.' website',
            'tags' => $tags,
            'customFields' => $this->fields($this->values()),
        ];
    }

    /** Custom fields holding FIRST-touch values (sent only when the contact has none). */
    public function firstTouch(): array
    {
        return $this->fields($this->trackingValues($this->enquiry->tracking_first ?? [], 'first'));
    }

    /** Names of the first-touch fields, to check whether a contact already has them. */
    public function firstTouchFieldIds(): array
    {
        return collect(array_keys(GhlFields::TRACKING))->map(fn ($k) => $this->ids[GhlFields::trackingName($k, 'first')] ?? null)->filter()->values()->all();
    }

    /** @return array<string,string> field name => value, for last-touch and enquiry data */
    private function values(): array
    {
        $e = $this->enquiry;
        $v = [
            GhlFields::PREFERRED_DATE => $e->preferred_date,
            GhlFields::SECOND_QUOTE => $e->second_quote,
            GhlFields::SPECIAL_REQUEST => $e->special_request,
            GhlFields::PACKAGE => $e->package_name,
            GhlFields::FORM_NAME => self::formLabel($e->form_name),
            GhlFields::CONSENT_GIVEN => $e->consent_given ? 'Yes' : 'No',
            GhlFields::CONSENT_AT => $e->consent_at?->toIso8601String(),
            GhlFields::CONSENT_VERSION => $e->terms_version,
        ];

        $answers = $e->quiz_answers ?? [];
        foreach ($answers as $key => $a) {
            $v[GhlFields::quizName($key)] = $a['answer'];
        }
        if ($answers) {
            $v[GhlFields::QUIZ_FULL] = collect($answers)->map(fn ($a) => $a['question'].': '.$a['answer'])->implode("\n");
        }

        return $v + $this->trackingValues($e->tracking_last ?? [], 'last');
    }

    private function trackingValues(array $touch, string $suffix): array
    {
        $out = [];
        foreach (array_keys(GhlFields::TRACKING) as $key) {
            if (filled($touch[$key] ?? null)) {
                $out[GhlFields::trackingName($key, $suffix)] = (string) $touch[$key];
            }
        }

        return $out;
    }

    /** Converts name => value into GHL's [{id, field_value}] list, skipping empty values and unknown fields. */
    private function fields(array $values): array
    {
        $list = [];
        foreach ($values as $name => $value) {
            if (filled($value) && isset($this->ids[$name])) {
                $list[] = ['id' => $this->ids[$name], 'field_value' => (string) $value];
            }
        }

        return $list;
    }

    /** Field names we wanted to send but GHL does not have (run php artisan ghl:setup). */
    public function missingFields(): array
    {
        $wanted = array_keys($this->values() + $this->trackingValues($this->enquiry->tracking_first ?? [], 'first'));

        return array_values(array_filter($wanted, fn ($n) => ! isset($this->ids[$n])));
    }
}
