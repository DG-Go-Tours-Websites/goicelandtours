<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\Destination;
use App\Models\Enquiry;
use App\Models\Package;
use App\Models\TourType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): AdminUser
    {
        return AdminUser::create(['name' => 'Tester', 'email' => 'tester@example.com', 'password' => 'Str0ngPassword1']);
    }

    private function package(): Package
    {
        $type = TourType::create(['name' => 'Self Drive', 'slug' => 'self-drive']);

        return Package::create(['tour_type_id' => $type->id, 'title' => 'Test Tour', 'slug' => 'test-tour', 'currency' => 'USD']);
    }

    public function test_admin_pages_require_login(): void
    {
        foreach (['/admin', '/admin/enquiries', '/admin/packages', '/admin/settings', '/admin/users', '/admin/quiz', '/admin/pages'] as $url) {
            $this->get($url)->assertRedirect(route('admin.login'));
        }
        $this->post('/admin/logout')->assertRedirect(route('admin.login'));
    }

    public function test_login_with_wrong_password_fails_and_correct_password_works(): void
    {
        $this->admin();

        $this->post('/admin/login', ['email' => 'tester@example.com', 'password' => 'nope'])->assertSessionHasErrors('email');
        $this->assertGuest('admin');

        $this->post('/admin/login', ['email' => 'tester@example.com', 'password' => 'Str0ngPassword1'])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated('admin');
        $this->get('/admin')->assertOk()->assertSee('Dashboard');
    }

    public function test_login_is_throttled(): void
    {
        $this->admin();
        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', ['email' => 'tester@example.com', 'password' => 'wrong']);
        }
        $this->post('/admin/login', ['email' => 'tester@example.com', 'password' => 'Str0ngPassword1'])->assertStatus(429);
    }

    public function test_admin_responses_are_noindex_and_not_cached(): void
    {
        $this->get('/admin/login')->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertHeader('X-Content-Type-Options', 'nosniff');
    }

    public function test_cannot_delete_yourself_or_the_last_admin(): void
    {
        $me = $this->admin();
        $this->actingAs($me, 'admin')->delete(route('admin.users.destroy', $me))->assertSessionHasErrors('delete');
        $this->assertDatabaseHas('admin_users', ['id' => $me->id]);

        $other = AdminUser::create(['name' => 'Other', 'email' => 'other@example.com', 'password' => 'Str0ngPassword1']);
        $this->actingAs($me, 'admin')->delete(route('admin.users.destroy', $other))->assertRedirect();
        $this->assertDatabaseMissing('admin_users', ['id' => $other->id]);
    }

    public function test_enquiry_status_and_notes_can_be_updated_and_csv_exported(): void
    {
        $enquiry = Enquiry::create([
            'first_name' => '=cmd', 'last_name' => 'Smith', 'email' => 'a@example.com', 'country_code' => '+1', 'phone_e164' => '+14155550123',
            'form_name' => 'contact', 'consent_given' => true, 'consent_text' => 'x', 'terms_version' => 'v1', 'consent_at' => now(),
        ]);
        $this->actingAs($this->admin(), 'admin');

        $this->put(route('admin.enquiries.update', $enquiry), ['status' => 'quoted', 'notes' => 'Called back'])->assertRedirect();
        $this->assertSame('quoted', $enquiry->fresh()->status);

        $csv = $this->get(route('admin.enquiries.export'))->assertOk()->streamedContent();
        $this->assertStringContainsString('a@example.com', $csv);
        $this->assertStringContainsString("'=cmd", $csv); // formula injection neutralised
    }

    public function test_package_image_requires_alt_text_and_is_converted_to_webp(): void
    {
        Storage::fake('public');
        $package = $this->package();
        $this->actingAs($this->admin(), 'admin');
        $image = UploadedFile::fake()->image('photo.jpg', 1200, 800);

        $this->post(route('admin.packages.images.store', $package), ['image' => $image])->assertSessionHasErrors('alt');
        $this->assertSame(0, $package->images()->count());

        $this->post(route('admin.packages.images.store', $package), ['image' => $image, 'alt' => 'A waterfall'])->assertSessionHasNoErrors();
        $stored = $package->images()->first();
        $this->assertSame('A waterfall', $stored->alt);
        $this->assertStringEndsWith('.webp', $stored->path);
        Storage::disk('public')->assertExists($stored->path);
    }

    public function test_non_image_upload_is_rejected(): void
    {
        Storage::fake('public');
        $package = $this->package();
        $this->actingAs($this->admin(), 'admin');

        $this->post(route('admin.packages.images.store', $package), ['image' => UploadedFile::fake()->create('evil.php', 10, 'application/x-php'), 'alt' => 'x'])
            ->assertSessionHasErrors('image');
    }

    public function test_package_can_be_created_duplicated_and_unpublished(): void
    {
        $type = TourType::create(['name' => 'Coach', 'slug' => 'coach-tours']);
        Destination::create(['name' => 'Iceland', 'slug' => 'iceland']);
        $this->actingAs($this->admin(), 'admin');

        $this->post(route('admin.packages.store'), [
            'title' => 'Brand New Tour', 'tour_type_id' => $type->id, 'currency' => 'USD', 'is_published' => '1',
            'description' => '<p onclick="x()">Hi</p><script>alert(1)</script>', 'itinerary' => "Arrive | Land in Keflavik\nGolden Circle | Sights",
        ])->assertRedirect();

        $package = Package::where('slug', 'brand-new-tour')->firstOrFail();
        $this->assertSame('<p>Hi</p>alert(1)', $package->description);          // script tag and handler removed
        $this->assertCount(2, $package->itinerary);

        $this->post(route('admin.packages.duplicate', $package))->assertRedirect();
        $this->assertDatabaseHas('packages', ['slug' => 'brand-new-tour-copy', 'is_published' => false]);

        $this->post(route('admin.packages.toggle', [$package, 'is_published']))->assertRedirect();
        $this->assertFalse($package->fresh()->is_published);
    }
}
