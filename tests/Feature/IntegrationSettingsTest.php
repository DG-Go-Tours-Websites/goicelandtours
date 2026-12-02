<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\SiteSetting;
use App\Services\Ghl\GhlClient;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class IntegrationSettingsTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): AdminUser
    {
        return AdminUser::create(['name' => 'A', 'email' => 'a@example.com', 'password' => Hash::make('secret-password')]);
    }

    public function test_guests_cannot_open_the_integrations_tab(): void
    {
        $this->get(route('admin.settings.integrations'))->assertRedirect();
        $this->put(route('admin.settings.integrations.update'), ['ghl_location_id' => 'X'])->assertRedirect();
        $this->assertNull(SiteSetting::get('ghl_location_id'));
    }

    public function test_secrets_are_stored_encrypted_never_shown_and_switch_the_sync_on(): void
    {
        $this->actingAs($this->admin(), 'admin');
        $this->put(route('admin.settings.integrations.update'), ['ghl_api_token' => 'pit-very-secret', 'ghl_location_id' => 'LOC123', 'recaptcha_secret_key' => 'captcha-secret'])
            ->assertSessionHasNoErrors();

        $this->assertNotSame('pit-very-secret', SiteSetting::get('ghl_api_token'));
        $this->assertSame('pit-very-secret', GhlClient::token());
        $this->assertTrue(GhlClient::enabled());
        $this->get(route('admin.settings.integrations'))->assertOk()->assertSee('saved here')->assertDontSee('pit-very-secret')->assertDontSee('captcha-secret');

        // An empty box keeps the value; "remove" clears it.
        $this->put(route('admin.settings.integrations.update'), ['ghl_location_id' => 'LOC123']);
        $this->assertSame('pit-very-secret', GhlClient::token());
        $this->put(route('admin.settings.integrations.update'), ['ghl_location_id' => 'LOC123', 'remove' => ['ghl_api_token']]);
        $this->assertFalse(GhlClient::enabled());
    }

    public function test_saving_general_settings_leaves_the_keys_alone(): void
    {
        SiteSetting::put('recaptcha_site_key', 'site-key');
        $this->actingAs($this->admin(), 'admin');
        $this->put(route('admin.settings.update'), ['brand_name' => 'B', 'company_name' => 'C', 'phone' => '1', 'phone_href' => '18006865645', 'email' => 'a@example.com'])
            ->assertSessionHasNoErrors();

        $this->assertSame('site-key', SiteSetting::get('recaptcha_site_key'));
    }
}
