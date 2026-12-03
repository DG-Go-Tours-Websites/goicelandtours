<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewCountTest extends TestCase
{
    use RefreshDatabase;

    public function test_no_review_count_is_shown_until_one_is_entered_and_then_it_is_the_same_everywhere(): void
    {
        $this->seed();
        $urls = ['/', '/self-drive', '/luxury-tours', '/package/'.Package::published()->first()->slug];
        $counted = '/\d[\d,]*\+?\s*(Google\s+)?reviews/i';

        foreach ($urls as $url) {
            $text = preg_replace('/\s+/', ' ', strip_tags($this->get($url)->assertOk()->getContent()));
            $this->assertDoesNotMatchRegularExpression($counted, $text, $url);
        }

        SiteSetting::put('google_review_count', '250');
        foreach ($urls as $url) {
            $text = preg_replace('/\s+/', ' ', strip_tags($this->get($url)->getContent()));
            preg_match_all('/(\d[\d,]*)\+?\s*(?:Google\s+)?reviews/i', $text, $found);
            $this->assertSame(['250'], array_values(array_unique($found[1])), $url);
        }
    }
}
