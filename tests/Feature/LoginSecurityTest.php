<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\SiteSetting;
use App\Services\LoginGuard;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class LoginSecurityTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): AdminUser
    {
        return AdminUser::create(['name' => 'Tester', 'email' => 'tester@example.com', 'password' => 'Str0ngPassword1']);
    }

    private function wrong(): \Illuminate\Testing\TestResponse
    {
        return $this->post('/admin/login', ['email' => 'tester@example.com', 'password' => 'nope']);
    }

    public function test_login_page_has_the_new_design(): void
    {
        $this->get('/admin/login')->assertOk()->assertSee('Admin sign in')->assertSee('Show password')->assertSee('View website');
    }

    public function test_wrong_passwords_lock_the_address_even_for_the_right_password(): void
    {
        $this->admin();
        SiteSetting::put('lockout_attempts', '2');
        $this->wrong();
        $this->wrong()->assertSessionHasErrors('email');
        $this->assertNotNull(LoginGuard::lockedUntil('127.0.0.1'));

        $this->post('/admin/login', ['email' => 'tester@example.com', 'password' => 'Str0ngPassword1'])->assertSessionHasErrors('email');
        $this->assertGuest('admin');
    }

    public function test_lockout_alert_email_goes_to_the_chosen_people(): void
    {
        Mail::fake();
        $this->admin();
        SiteSetting::put('lockout_attempts', '2');
        SiteSetting::put('lockout_alert_emails', 'boss@example.com');
        $this->wrong();
        $this->wrong();
        $this->assertCount(1, LoginGuard::locked());
        $this->assertSame(['boss@example.com'], LoginGuard::recipients());
    }

    public function test_correct_password_clears_earlier_failures(): void
    {
        $this->admin();
        $this->wrong();
        $this->post('/admin/login', ['email' => 'tester@example.com', 'password' => 'Str0ngPassword1'])->assertRedirect(route('admin.dashboard'));
        $this->assertDatabaseCount('login_attempts', 0);
    }

    public function test_security_screen_saves_rules_and_unblocks(): void
    {
        $admin = $this->admin();
        LoginGuard::recordFailure('9.9.9.9', 'x@example.com');
        SiteSetting::put('lockout_attempts', '2');
        LoginGuard::recordFailure('9.9.9.9', 'x@example.com');

        $this->actingAs($admin, 'admin')->get('/admin/settings/security')->assertOk()->assertSee('9.9.9.9')->assertSee('Brute-force protection');
        $this->put('/admin/settings/security', ['lockout_attempts' => 4, 'lockout_minutes' => 45, 'lockout_alert_emails' => 'a@example.com, b@example.com'])->assertSessionHas('status');
        $this->assertSame(4, LoginGuard::settings()['attempts']);
        $this->put('/admin/settings/security', ['lockout_attempts' => 4, 'lockout_minutes' => 45, 'lockout_alert_emails' => 'not-an-email'])->assertSessionHasErrors('lockout_alert_emails');

        $this->post('/admin/settings/security/unblock', ['ip' => '9.9.9.9'])->assertSessionHas('status');
        $this->assertNull(LoginGuard::lockedUntil('9.9.9.9'));
    }

    public function test_unblock_command(): void
    {
        LoginGuard::recordFailure('8.8.8.8', null);
        SiteSetting::put('lockout_attempts', '2');
        LoginGuard::recordFailure('8.8.8.8', null);
        $this->assertNotNull(LoginGuard::lockedUntil('8.8.8.8'));
        $this->artisan('admin:unblock', ['--all' => true])->assertSuccessful();
        $this->assertNull(LoginGuard::lockedUntil('8.8.8.8'));
    }

    public function test_security_screen_needs_login(): void
    {
        $this->get('/admin/settings/security')->assertRedirect(route('admin.login'));
    }
}
