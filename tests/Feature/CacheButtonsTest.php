<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CacheButtonsTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_admins_can_use_the_cache_buttons_and_they_run_the_right_commands(): void
    {
        $this->post(route('admin.settings.caches'), ['action' => 'build'])->assertRedirect(); // guests are sent to log in

        $this->actingAs(AdminUser::create(['name' => 'A', 'email' => 'a@example.com', 'password' => Hash::make('secret-password')]), 'admin');
        Artisan::shouldReceive('call')->once()->with('optimize')->andReturn(0);
        $this->post(route('admin.settings.caches'), ['action' => 'build'])->assertSessionHas('status');

        Artisan::shouldReceive('call')->once()->with('optimize:clear')->andReturn(0);
        $this->post(route('admin.settings.caches'), ['action' => 'clear'])->assertSessionHas('status');

        $this->post(route('admin.settings.caches'), ['action' => 'rm -rf'])->assertSessionHasErrors('action');
        $this->get(route('admin.settings.edit'))->assertOk()->assertSee('Speed up the site');
    }
}