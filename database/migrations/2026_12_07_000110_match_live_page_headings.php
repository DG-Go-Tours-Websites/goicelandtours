<?php

use App\Models\Page;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /** The Team and Testimonials pages carry the reference site's headings. Edited headings are left alone. */
    public function up(): void
    {
        foreach ([['travel-agents', 'Meet The Team', 'Travel Agents'], ['testimonial', 'Testimonial', 'Testimonials']] as [$slug, $old, $new]) {
            Page::where('slug', $slug)->where('h1', $old)->update(['h1' => $new]);
        }
    }

    public function down(): void
    {
        foreach ([['travel-agents', 'Meet The Team', 'Travel Agents'], ['testimonial', 'Testimonial', 'Testimonials']] as [$slug, $old, $new]) {
            Page::where('slug', $slug)->where('h1', $new)->update(['h1' => $old]);
        }
    }
};