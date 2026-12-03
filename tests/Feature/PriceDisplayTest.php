<?php

namespace Tests\Feature;

use App\Models\Package;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PriceDisplayTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_old_price_that_is_not_higher_is_never_shown_and_all_prices_use_dollars(): void
    {
        $this->seed();
        $package = Package::published()->whereHas('tourType', fn ($q) => $q->where('slug', 'self-drive'))->first();
        $package->update(['price_from' => 1499, 'price_was' => 1000]);

        $this->assertNull($package->old_price);
        foreach (['/', '/self-drive', '/package/'.$package->slug] as $url) {
            $this->get($url)->assertOk()->assertDontSee('$1000')->assertDontSee('€');
        }

        $package->update(['price_was' => 1999]);
        $this->get('/package/'.$package->slug)->assertSee('$1999');
    }
}
