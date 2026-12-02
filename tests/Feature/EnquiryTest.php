<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use App\Models\Page;
use App\Models\QuizOption;
use App\Models\QuizStep;
use App\Models\SiteSetting;
use App\Support\Consent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class EnquiryTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $override = []): array
    {
        return array_merge([
            'form_name' => 'contact',
            'first_name' => 'Jane',
            'last_name' => 'Traveller',
            'email' => 'Jane@Example.com',
            'country_code' => '+1',
            'phone' => '(415) 555-0123',
            'preferred_date' => 'June 2027',
            'consent' => '1',
            'g-recaptcha-response' => 'token-ok',
        ], $override);
    }

    private function googleSays(bool $success): void
    {
        Http::fake(['www.google.com/recaptcha/api/siteverify' => Http::response(['success' => $success])]);
    }

    private function submit(array $override = [])
    {
        return $this->postJson(route('enquiry.store'), $this->payload($override));
    }

    public function test_the_quote_popup_with_one_phone_box_is_stored(): void
    {
        $this->googleSays(true);

        $payload = $this->payload(['form_name' => 'header_modal', 'phone' => '+353 87 123 4567', 'tour_type' => 'Self drive', 'days' => '7', 'group_size' => '15+']);
        unset($payload['country_code']);
        $this->postJson(route('enquiry.store'), $payload)->assertOk();

        $enquiry = Enquiry::sole();
        $this->assertSame('+353871234567', $enquiry->phone_e164);
        $this->assertSame('Self drive', $enquiry->quiz_answers['style']['answer']);
        $this->assertSame('7', $enquiry->quiz_answers['days']['answer']);
        $this->assertSame('15+', $enquiry->quiz_answers['group_size']['answer']);
    }

    public function test_enquiry_fails_without_consent(): void
    {
        $this->googleSays(true);

        $payload = $this->payload();
        unset($payload['consent']);
        $this->postJson(route('enquiry.store'), $payload)->assertStatus(422)->assertJsonValidationErrors('consent');

        // A "falsey" tick must not count either.
        $this->submit(['consent' => '0'])->assertStatus(422)->assertJsonValidationErrors('consent');

        $this->assertDatabaseCount('enquiries', 0);
    }

    public function test_enquiry_fails_with_invalid_recaptcha(): void
    {
        $this->googleSays(false);
        $this->submit()->assertStatus(422)->assertJsonValidationErrors('g-recaptcha-response');

        $payload = $this->payload();
        unset($payload['g-recaptcha-response']);
        $this->postJson(route('enquiry.store'), $payload)->assertStatus(422)->assertJsonValidationErrors('g-recaptcha-response');

        $this->assertDatabaseCount('enquiries', 0);
    }

    public function test_enquiry_fails_closed_when_google_is_unreachable(): void
    {
        Http::fake(fn () => throw new ConnectionException('Google down'));

        $this->submit()->assertStatus(422)->assertJsonValidationErrors('g-recaptcha-response');
        $this->assertDatabaseCount('enquiries', 0);
    }

    public function test_honeypot_blocks_bots(): void
    {
        $this->googleSays(true);
        $this->submit(['website' => 'http://spam.example'])->assertStatus(422);
        $this->assertDatabaseCount('enquiries', 0);
    }

    public function test_valid_enquiry_is_saved_with_consent_evidence(): void
    {
        $this->googleSays(true);
        SiteSetting::put('company_name', 'Acme Travel Ltd');

        $response = $this->withHeader('User-Agent', 'PHPUnit-Browser')
            ->withHeader('Referer', 'https://example.test/contact-us')
            ->submit();

        $response->assertOk()->assertJson(['ok' => true, 'redirect' => route('thank-you')]);

        $e = Enquiry::firstOrFail();
        $this->assertSame('jane@example.com', $e->email);
        $this->assertSame('+14155550123', $e->phone_e164);          // E.164
        $this->assertTrue($e->consent_given);
        $this->assertSame(Consent::text('Acme Travel Ltd'), $e->consent_text);
        $this->assertStringContainsString('Consent is not a condition of purchase.', $e->consent_text);
        $this->assertStringContainsString('provided by Acme Travel Ltd.', $e->consent_text);
        $this->assertSame(config('goiceland.terms_version'), $e->terms_version);
        $this->assertNotNull($e->consent_at);
        $this->assertNotEmpty($e->ip_address);
        $this->assertSame('PHPUnit-Browser', $e->user_agent);
        $this->assertSame('https://example.test/contact-us', $e->page_url);
        $this->assertSame('new', $e->status);
    }

    public function test_quiz_answers_are_stored_and_unknown_keys_dropped(): void
    {
        $this->googleSays(true);
        $step = QuizStep::create(['key' => 'season', 'question' => 'What time of year?', 'type' => 'tiles']);
        QuizOption::create(['quiz_step_id' => $step->id, 'label' => 'Winter', 'value' => 'Winter']);

        $this->submit(['form_name' => 'hero_quiz', 'answers' => ['season' => 'Winter', 'evil' => 'x']])->assertOk();

        $this->assertSame(
            ['season' => ['question' => 'What time of year?', 'answer' => 'Winter']],
            Enquiry::firstOrFail()->quiz_answers,
        );
    }

    public function test_first_touch_and_last_touch_tracking_are_saved(): void
    {
        $this->googleSays(true);

        $this->get('/?utm_source=google&utm_medium=cpc&utm_campaign=iceland&gclid=abc123')->assertOk();
        $this->submit()->assertOk();

        $e = Enquiry::firstOrFail();
        $this->assertSame('google', $e->tracking_last['utm_source']);
        $this->assertSame('abc123', $e->tracking_last['gclid']);
    }

    public function test_every_form_shows_the_exact_consent_text(): void
    {
        SiteSetting::put('company_name', 'Acme Travel Ltd');
        Page::create(['slug' => 'contact-us', 'title' => 'Contact Us', 'body' => '<p>Contact</p>']);

        $html = $this->get('/contact-us')->assertOk()->getContent();
        $text = html_entity_decode(strip_tags($html));
        $text = preg_replace('/\s+/', ' ', $text);

        $this->assertStringContainsString(
            'I agree to the Terms and Conditions and Privacy Policy provided by Acme Travel Ltd. By providing my phone number, I consent to receive SMS messages from Acme Travel Ltd regarding my enquiry, booking updates, itinerary updates, reminders, and customer support. Message and data rates may apply. Reply STOP to unsubscribe or HELP for assistance. Consent is not a condition of purchase.',
            $text,
        );
        // The checkbox is unticked by default.
        $this->assertDoesNotMatchRegularExpression('/name="consent"[^>]*checked/', $html);
    }

    public function test_thank_you_page_is_noindex(): void
    {
        $this->get(route('thank-you'))->assertOk()->assertSee('noindex', false);
    }
}
