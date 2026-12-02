<?php

namespace App\Services;

use App\Http\Middleware\CaptureTracking;
use App\Http\Requests\EnquiryRequest;
use App\Jobs\SyncEnquiryToGhl;
use App\Mail\NewEnquiry;
use App\Models\Enquiry;
use App\Models\Package;
use App\Models\SiteSetting;
use App\Services\Ghl\GhlClient;
use App\Support\Consent;
use App\Support\Phone;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * One place that turns a validated form submission into a stored enquiry.
 * Every form (quiz, modal, package, contact) goes through here so behaviour is identical.
 */
class EnquiryService
{
    public function create(EnquiryRequest $request): Enquiry
    {
        $company = SiteSetting::companyName();
        $package = $request->filled('package_id') ? Package::find($request->input('package_id')) : null;

        // Quiz-style answers; extra select fields from the modal/package forms are stored the same way.
        $answers = $request->cleanAnswers();
        // The tour type is stored under the quiz's "style" key, so it lands in the same CRM field.
        foreach ([
            'tour_type' => ['style', 'Tour type'], 'days' => ['days', 'Days'], 'time_of_year' => ['time_of_year', 'Time of year'],
            'group_size' => ['group_size', 'Group size'], 'nights' => ['nights', 'Nights'],
        ] as $field => [$key, $label]) {
            if ($request->filled($field)) {
                $answers[$key] = ['question' => $label, 'answer' => strip_tags($request->input($field))];
            }
        }

        $enquiry = Enquiry::create([
            'first_name' => strip_tags($request->input('first_name')),
            'last_name' => strip_tags($request->input('last_name')),
            'email' => strtolower($request->input('email')),
            'country_code' => $request->input('country_code'),
            'phone_e164' => Phone::toE164($request->input('country_code'), $request->input('phone')),
            'preferred_date' => strip_tags((string) $request->input('preferred_date')) ?: null,
            'second_quote' => strip_tags((string) $request->input('second_quote')) ?: null,
            'special_request' => strip_tags((string) $request->input('special_request')) ?: null,
            'form_name' => $request->input('form_name'),
            'package_id' => $package?->id,
            'package_name' => $package?->title,
            'quiz_answers' => $answers ?: null,

            // Consent evidence: the exact text shown at this moment, plus who/when/where.
            'consent_given' => true,
            'consent_text' => Consent::text($company),
            'terms_version' => config('goiceland.terms_version'),
            'consent_at' => now(),
            'ip_address' => $request->ip(),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 1000),
            'page_url' => mb_substr((string) ($request->headers->get('referer') ?: $request->fullUrl()), 0, 1000),

            'tracking_first' => json_decode((string) $request->cookie(CaptureTracking::COOKIE), true) ?: null,
            'tracking_last' => $request->session()->get('tracking_last'),
            'ghl_status' => GhlClient::enabled() ? 'pending' : 'off',
        ]);

        $this->notifyStaff($enquiry);
        $this->syncToGhl($enquiry);

        return $enquiry;
    }

    /** Queue the CRM sync. Off when the token/location are empty; never allowed to fail the enquiry. */
    private function syncToGhl(Enquiry $enquiry): void
    {
        if (! GhlClient::enabled()) {
            return;
        }
        try {
            SyncEnquiryToGhl::dispatch($enquiry);
        } catch (\Throwable $e) {
            Log::error('Could not queue GHL sync: '.$e->getMessage(), ['enquiry_id' => $enquiry->id]);
        }
    }

    /** Email staff. A mail failure must never lose or fail the enquiry (it is already saved). */
    private function notifyStaff(Enquiry $enquiry): void
    {
        $recipients = array_filter(array_map('trim', explode(',', (string) SiteSetting::get('notification_emails'))));
        if (! $recipients) {
            return;
        }
        try {
            Mail::to($recipients)->queue(new NewEnquiry($enquiry));
        } catch (\Throwable $e) {
            Log::error('Enquiry notification failed: '.$e->getMessage(), ['enquiry_id' => $enquiry->id]);
        }
    }
}
