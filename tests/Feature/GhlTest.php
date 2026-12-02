<?php

namespace Tests\Feature;

use App\Jobs\SyncEnquiryToGhl;
use App\Models\Enquiry;
use App\Models\QuizOption;
use App\Models\QuizStep;
use App\Services\Ghl\GhlClient;
use App\Services\Ghl\GhlFields;
use App\Services\Ghl\GhlPayload;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/** None of these tests can reach the live CRM: phpunit.xml blanks the GHL env and Http is faked. */
class GhlTest extends TestCase
{
    use RefreshDatabase;

    private const FORMS = ['hero_quiz', 'header_modal', 'package_quote', 'ask_question', 'contact'];

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
        Http::preventStrayRequests();
    }

    private function enableGhl(): void
    {
        config(['goiceland.ghl.token' => 'pit-secret-token', 'goiceland.ghl.location_id' => 'LOC123']);
    }

    /** Fake field ids: every field GhlFields knows about gets id "id::<name>". */
    private function fieldList(): array
    {
        return ['customFields' => collect(GhlFields::all())->keys()->map(fn ($n) => ['id' => 'id::'.$n, 'name' => $n])->values()->all()];
    }

    private function fakeGhl(array $upsert = null): void
    {
        Http::fake([
            'www.google.com/recaptcha/*' => Http::response(['success' => true]),
            'services.leadconnectorhq.com/locations/*/customFields*' => Http::response($this->fieldList()),
            'services.leadconnectorhq.com/contacts/upsert' => Http::response($upsert ?? ['new' => true, 'contact' => ['id' => 'C1', 'customFields' => []]]),
            'services.leadconnectorhq.com/contacts/*' => Http::response(['contact' => ['id' => 'C1']]),
        ]);
    }

    private function submit(string $form, array $extra = [])
    {
        return $this->postJson(route('enquiry.store'), array_merge([
            'form_name' => $form, 'first_name' => 'Jane', 'last_name' => 'Traveller', 'email' => 'jane@example.com',
            'country_code' => '+1', 'phone' => '4155550123', 'consent' => '1', 'g-recaptcha-response' => 'ok',
        ], $extra));
    }

    private function upsertBody(): array
    {
        $req = Http::recorded()->first(fn ($pair) => str_ends_with($pair[0]->url(), '/contacts/upsert'));
        $this->assertNotNull($req, 'No upsert call was made to GHL');

        return $req[0]->data();
    }

    /** @return array<string,string> field name => value from a customFields list */
    private function named(array $customFields): array
    {
        $out = [];
        foreach ($customFields as $f) {
            $out[substr($f['id'], 4)] = $f['field_value'];
        }

        return $out;
    }

    public function test_ghl_is_off_when_token_or_location_is_empty(): void
    {
        $this->assertFalse(GhlClient::enabled());
        Http::fake(['www.google.com/recaptcha/*' => Http::response(['success' => true])]);

        $this->submit('contact')->assertOk();

        $this->assertSame('off', Enquiry::firstOrFail()->ghl_status);
        Http::assertNotSent(fn (Request $r) => str_contains($r->url(), 'leadconnectorhq'));

        config(['goiceland.ghl.token' => 'x', 'goiceland.ghl.location_id' => '']);
        $this->assertFalse(GhlClient::enabled());
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('forms')]
    public function test_payload_includes_utm_and_tracking_fields_from_every_form_type(string $form): void
    {
        $this->enableGhl();
        $this->fakeGhl();

        $this->get('/?utm_source=google&utm_medium=cpc&utm_campaign=iceland&utm_term=tours&utm_content=ad1&gclid=G1&gbraid=GB1&wbraid=WB1')->assertOk();
        $this->submit($form, ['preferred_date' => 'June 2027', 'second_quote' => 'Yes', 'special_request' => 'Window seat'])->assertOk();

        $this->assertSame('synced', Enquiry::firstOrFail()->ghl_status);
        $this->assertSame('C1', Enquiry::firstOrFail()->ghl_contact_id);

        $body = $this->upsertBody();
        $fields = $this->named($body['customFields']);

        $this->assertSame('jane@example.com', $body['email']);
        $this->assertSame('+14155550123', $body['phone']);
        $this->assertSame('LOC123', $body['locationId']);
        // Latest-touch UTM and ad ids
        $this->assertSame('google', $fields['UTM Source (Last)']);
        $this->assertSame('cpc', $fields['UTM Medium (Last)']);
        $this->assertSame('iceland', $fields['UTM Campaign (Last)']);
        $this->assertSame('tours', $fields['UTM Term (Last)']);
        $this->assertSame('ad1', $fields['UTM Content (Last)']);
        $this->assertSame('G1', $fields['GCLID (Last)']);
        $this->assertSame('GB1', $fields['GBRAID (Last)']);
        $this->assertSame('WB1', $fields['WBRAID (Last)']);
        $this->assertStringContainsString('utm_source=google', $fields['Landing Page URL (Last)']);
        // Form name, enquiry details and consent
        $this->assertSame(GhlPayload::formLabel($form), $fields['Form Name']);
        $this->assertSame('June 2027', $fields['Preferred Travel Date']);
        $this->assertSame('Yes', $fields['Second Quote Preference']);
        $this->assertSame('Window seat', $fields['Special Request']);
        $this->assertSame('Yes', $fields['Consent Given']);
        $this->assertArrayHasKey('Consent Timestamp', $fields);
        $this->assertSame(config('goiceland.terms_version'), $fields['Consent Text Version']);
        // Tags
        $this->assertContains(GhlPayload::formLabel($form), $body['tags']);
        $this->assertContains('Source: google', $body['tags']);
    }

    public static function forms(): array
    {
        return collect(self::FORMS)->mapWithKeys(fn ($f) => [$f => [$f]])->all();
    }

    public function test_first_touch_fields_are_set_for_a_new_contact_and_quiz_answers_sent(): void
    {
        $this->enableGhl();
        $this->fakeGhl(['new' => true, 'contact' => ['id' => 'C1', 'customFields' => []]]);
        $step = QuizStep::create(['key' => 'season', 'question' => 'Season?', 'type' => 'tiles']);
        QuizOption::create(['quiz_step_id' => $step->id, 'label' => 'Winter', 'value' => 'Winter']);

        // The enquiry as saved after a visit that began with a Facebook ad (first touch is read from the 30-day cookie).
        $enquiry = Enquiry::create([
            'first_name' => 'J', 'last_name' => 'T', 'email' => 'j@example.com', 'country_code' => '+1', 'phone_e164' => '+14155550123',
            'form_name' => 'hero_quiz', 'consent_given' => true, 'consent_text' => 'x', 'terms_version' => 'v', 'consent_at' => now(),
            'quiz_answers' => ['season' => ['question' => 'Season?', 'answer' => 'Winter']],
            'tracking_first' => ['utm_source' => 'facebook', 'gclid' => 'FIRST'],
            'tracking_last' => ['utm_source' => 'google'],
            'ghl_status' => 'pending',
        ]);

        SyncEnquiryToGhl::dispatch($enquiry);

        $fields = $this->named($this->upsertBody()['customFields']);
        $this->assertSame('Winter', $fields['Quiz: Season']);
        $this->assertStringContainsString('Season?: Winter', $fields['Quiz Answers (Full)']);

        $put = Http::recorded()->first(fn ($p) => $p[0]->method() === 'PUT' && str_contains($p[0]->url(), '/contacts/C1'));
        $this->assertNotNull($put, 'First-touch update was not sent for a new contact: '.json_encode(Enquiry::first()->only(['tracking_first', 'ghl_status', 'ghl_error'])));
        $first = $this->named($put[0]->data()['customFields']);
        $this->assertSame('facebook', $first['UTM Source (First)']);
        $this->assertSame('FIRST', $first['GCLID (First)']);
    }

    public function test_first_touch_is_not_overwritten_for_a_returning_contact(): void
    {
        $this->enableGhl();
        // The existing contact already holds first-touch values.
        $this->fakeGhl(['new' => false, 'contact' => ['id' => 'C1', 'customFields' => [['id' => 'id::UTM Source (First)', 'value' => 'google']]]]);

        $this->get('/?utm_source=newsletter')->assertOk();
        $this->submit('contact')->assertOk();

        $put = Http::recorded()->first(fn ($p) => $p[0]->method() === 'PUT');
        $this->assertNull($put, 'First-touch fields must not be rewritten for a returning contact');
        // But latest-touch is updated.
        $this->assertSame('newsletter', $this->named($this->upsertBody()['customFields'])['UTM Source (Last)']);
    }

    public function test_a_ghl_failure_never_blocks_the_enquiry_and_is_recorded_without_the_token(): void
    {
        $this->enableGhl();
        Http::fake([
            'www.google.com/recaptcha/*' => Http::response(['success' => true]),
            'services.leadconnectorhq.com/locations/*/customFields*' => Http::response($this->fieldList()),
            'services.leadconnectorhq.com/contacts/upsert' => Http::response(['message' => 'Bad token pit-secret-token'], 401),
        ]);

        $this->submit('contact')->assertOk()->assertJson(['ok' => true]);

        $e = Enquiry::firstOrFail();
        $this->assertSame('failed', $e->ghl_status);
        $this->assertNotEmpty($e->ghl_error);
        $this->assertStringNotContainsString('pit-secret-token', $e->ghl_error);
    }

    public function test_admin_can_retry_a_failed_sync(): void
    {
        $this->enableGhl();
        $this->fakeGhl();
        $admin = \App\Models\AdminUser::create(['name' => 'A', 'email' => 'a@example.com', 'password' => 'Str0ngPassword1']);
        $e = Enquiry::create([
            'first_name' => 'J', 'last_name' => 'T', 'email' => 'j@example.com', 'country_code' => '+1', 'phone_e164' => '+14155550123',
            'form_name' => 'contact', 'consent_given' => true, 'consent_text' => 'x', 'terms_version' => 'v', 'consent_at' => now(),
            'ghl_status' => 'failed', 'ghl_error' => 'boom',
        ]);

        $this->actingAs($admin, 'admin')->post(route('admin.enquiries.ghl-retry', $e))->assertRedirect();

        $this->assertSame('synced', $e->fresh()->ghl_status);
        $this->assertNull($e->fresh()->ghl_error);
    }

    public function test_field_ids_are_cached_for_an_hour(): void
    {
        $this->enableGhl();
        $this->fakeGhl();

        $client = app(GhlClient::class);
        $client->fieldIds();
        $client->fieldIds();

        $listCalls = Http::recorded(fn ($r) => str_contains($r->url(), "/customFields"));
        $this->assertCount(1, $listCalls);
    }

    public function test_ghl_setup_creates_only_missing_fields_and_is_safe_to_rerun(): void
    {
        $this->enableGhl();
        $all = collect(GhlFields::all())->keys();
        $existing = $all->take(5)->map(fn ($n) => ['id' => 'x', 'name' => $n])->all();
        Http::fake([
            'services.leadconnectorhq.com/locations/LOC123/customFields*' => fn (Request $r) => $r->method() === 'GET'
                ? Http::response(['customFields' => $existing])
                : Http::response(['customField' => ['id' => 'new', 'name' => $r['name']]]),
        ]);

        $this->artisan('ghl:setup')->assertSuccessful();

        $posts = Http::recorded(fn ($r) => $r->method() === "POST");
        $this->assertCount($all->count() - 5, $posts);
        $this->assertNotContains($all->first(), $posts->map(fn ($p) => $p[0]['name'])->all());
        // Created as contact fields at the right location
        $this->assertSame('contact', $posts->first()[0]['model']);
    }

    public function test_ghl_commands_refuse_to_run_without_credentials(): void
    {
        $this->artisan('ghl:setup')->assertFailed();
        $this->artisan('ghl:test')->assertFailed();
    }

    public function test_ghl_test_creates_then_removes_a_labelled_contact(): void
    {
        $this->enableGhl();
        Http::fake([
            'services.leadconnectorhq.com/locations/*/customFields*' => Http::response($this->fieldList()),
            'services.leadconnectorhq.com/contacts/upsert' => Http::response(['new' => true, 'contact' => ['id' => 'T1']]),
            'services.leadconnectorhq.com/contacts/T1' => Http::response(['succeded' => true]),
        ]);

        $this->artisan('ghl:test')->assertSuccessful();

        $this->assertSame('TEST', $this->upsertBody()['firstName']);
        Http::assertSent(fn (Request $r) => $r->method() === 'DELETE' && str_ends_with($r->url(), '/contacts/T1'));
    }

    public function test_job_marks_enquiry_off_when_integration_is_disabled(): void
    {
        $e = Enquiry::create([
            'first_name' => 'J', 'last_name' => 'T', 'email' => 'j@example.com', 'country_code' => '+1', 'phone_e164' => '+14155550123',
            'form_name' => 'contact', 'consent_given' => true, 'consent_text' => 'x', 'terms_version' => 'v', 'consent_at' => now(), 'ghl_status' => 'pending',
        ]);

        (new SyncEnquiryToGhl($e))->handle(app(GhlClient::class));

        $this->assertSame('off', $e->fresh()->ghl_status);
    }
}
