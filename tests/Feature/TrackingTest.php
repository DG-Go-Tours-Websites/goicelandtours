<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrackingTest extends TestCase
{
    use RefreshDatabase;

    public function test_gtm_snippet_is_only_output_when_an_id_is_set(): void
    {
        $this->get(route('thank-you'))->assertOk()->assertDontSee('googletagmanager.com', false);

        SiteSetting::put('gtm_id', 'GTM-ABC1234');
        // The test client reuses one app instance; in production every request starts fresh.
        app()->forgetScopedInstances();

        $html = $this->get(route('thank-you'))->assertOk()->getContent();
        $this->assertStringContainsString('GTM-ABC1234', $html);
        $this->assertStringContainsString('googletagmanager.com/gtm.js', $html);
        $this->assertStringContainsString('googletagmanager.com/ns.html?id=GTM-ABC1234', $html); // noscript fallback
    }

    public function test_thank_you_page_pushes_the_conversion_event(): void
    {
        $this->withSession(['enquiry_form' => 'hero_quiz'])
            ->get(route('thank-you'))
            ->assertOk()
            ->assertSee("event: 'enquiry_thank_you'", false)
            ->assertSee('hero_quiz', false);
    }
}
