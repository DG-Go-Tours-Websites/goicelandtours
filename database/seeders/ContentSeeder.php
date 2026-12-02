<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\Page;
use App\Models\Testimonial;
use App\Models\TourType;
use Illuminate\Database\Seeder;

/**
 * Page copy, FAQs and testimonials, taken from the reference site.
 * Legal pages are STARTER TEMPLATES only and need legal review before launch.
 */
class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->tourTypes();
        $this->pages();
        $this->faqs();
        $this->testimonials();
        $this->articles();
    }

    /** Blog posts copied from the reference site (stored as pages with slugs "blog/..."). */
    private function articles(): void
    {
        foreach (json_decode(file_get_contents(database_path('seeders/data/articles.json')), true) as $a) {
            $page = Page::updateOrCreate(['slug' => 'blog/'.$a['slug']], [
                'title' => $a['title'], 'h1' => $a['title'], 'body' => \App\Support\Html::clean($a['html']),
                'meta_description' => $a['description'] ?: null,
            ]);
            $page->forceFill(['created_at' => $a['date'].' 09:00:00'])->save();
        }
    }

    private function tourTypes(): void
    {
        $copy = [
            'self-drive' => ['Explore Iceland at your own pace with a self-drive vacation from Go Iceland Tours. Enjoy the freedom to discover stunning landscapes your way, with 7 days a week support for a worry-free experience.', 24],
            'private-escorted' => ['Our escorted tours include an expert guide who will take you to Iceland’s most incredible attractions. Sit back, relax, and enjoy the journey!', 28],
            'coach-tours' => ['Our coach tours feature Iceland’s newest fleet and the finest guides around. Enjoy luxury comfort as you journey through Iceland’s awe-inspiring landscapes.', 25],
        ];
        foreach ($copy as $slug => [$summary, $reviews]) {
            TourType::where('slug', $slug)->update(['summary' => $summary, 'review_count' => $reviews]);
        }
    }

    private function pages(): void
    {
        $company = '[CONFIRM: legal company name]';
        $pages = [
            ['home', 'Home', 'Home', ''],
            ['about-us', 'About Us', 'About Us',
                '<p>At Go Iceland Tours, we create unforgettable experiences that highlight Iceland’s beauty, history, and culture. From dramatic coastlines and glacial landscapes to Reykjavik’s vibrant streets, our tours immerse you in the heart of this extraordinary island.</p>'
                .'<p>We welcome adventurers, families, and history enthusiasts to discover iconic landmarks and hidden gems.</p>'
                .'<h2>Why Choose Go Iceland Tours?</h2><ul><li><strong>Local Expertise:</strong> our guides share Iceland’s history, folklore, and hidden treasures.</li><li><strong>Customizable Itineraries:</strong> design your journey around your interests.</li><li><strong>Sustainable Tourism:</strong> we prioritize preserving nature and supporting local communities.</li><li><strong>7 Days Support:</strong> assistance for a smooth, worry-free trip.</li><li><strong>Safety First:</strong> strict safety standards on every tour.</li></ul>'],
            ['contact-us', 'Contact Us', 'Contact Us',
                '<p>Tell us about your trip and our team will be in touch with a tailored quote.</p>'],
            ['testimonial', 'Testimonial', 'Testimonial', '<p>Hear from travellers who explored Iceland with us.</p>'],
            ['travel-agents', 'Meet The Team', 'Meet The Team',
                '<p>Meet the passionate travel experts behind Go Iceland Tours.</p><p>[CONFIRM: team member names, roles and bios]</p>'],
            ['faqs', 'FAQs', 'Frequently Asked Questions', '<p>Answers to the questions travellers ask most.</p>'],
            ['terms-and-conditions', 'Terms and Conditions', 'Terms and Conditions',
                "<p><strong>STARTER TEMPLATE: not legal advice. Have this reviewed by a lawyer before launch.</strong></p><h2>Who we are</h2><p>These terms apply to enquiries and bookings made with {$company} trading as Go Iceland Tours.</p><h2>Enquiries and quotes</h2><p>Submitting an enquiry does not create a booking. Quotes are subject to availability.</p><h2>Payments and cancellations</h2><p>[CONFIRM: payment schedule, deposits and cancellation terms]</p><h2>SMS communications</h2><p>By giving your phone number you consent to receive SMS messages about your enquiry or booking. Message and data rates may apply. Reply STOP to unsubscribe or HELP for assistance. Consent is not a condition of purchase.</p>"],
            ['privacy-policy', 'Privacy Policy', 'Privacy Policy',
                "<p><strong>STARTER TEMPLATE: not legal advice. Have this reviewed by a lawyer before launch.</strong></p><h2>What we collect</h2><p>{$company} collects the details you submit in our forms (name, email, phone, travel preferences) and technical data such as IP address and advertising campaign identifiers.</p><h2>How we use it</h2><p>To respond to your enquiry, prepare quotes, and measure our advertising.</p><h2>Your rights</h2><p>[CONFIRM: data retention, processors, contact for requests]</p>"],
        ];
        foreach ($pages as [$slug, $title, $h1, $body]) {
            Page::updateOrCreate(['slug' => $slug], [
                'title' => $title, 'h1' => $h1, 'body' => $body,
                'terms_version' => in_array($slug, ['terms-and-conditions', 'privacy-policy']) ? config('goiceland.terms_version') : null,
            ]);
        }
    }

    private function faqs(): void
    {
        Faq::query()->delete();
        foreach (json_decode(file_get_contents(database_path('seeders/data/faqs.json')), true) as $i => $f) {
            Faq::create(['question' => $f['question'], 'answer' => $f['answer'], 'group' => 'home', 'sort_order' => $i]);
        }
    }

    /** Copied from the reference site. Flagged placeholder until the owner confirms they are genuine. */
    private function testimonials(): void
    {
        Testimonial::query()->delete();
        $rows = [
            ['Liam Anderson', 'August 2024', 'This was the best trip of our lives! Go Iceland Tours showed us iconic and hidden spots. Expert guides and stunning scenery.'],
            ['Ava Johnson', 'February 2024', 'Unforgettable Icelandic adventure with Go Iceland Tours! Unique experiences, beautiful landscapes, and fantastic service.'],
            ['Noah Smith', 'December 2023', 'Perfectly tailored tour! Incredible scenery, friendly guides, and seamless planning.'],
        ];
        foreach ($rows as $i => [$name, $when, $quote]) {
            Testimonial::create(['name' => $name, 'location' => $when, 'quote' => $quote, 'rating' => 5, 'is_placeholder' => true, 'sort_order' => $i]);
        }
    }
}
