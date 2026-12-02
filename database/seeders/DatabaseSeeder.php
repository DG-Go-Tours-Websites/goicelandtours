<?php

namespace Database\Seeders;

use App\Models\AdminUser;
use App\Models\Destination;
use App\Models\Package;
use App\Models\QuizOption;
use App\Models\QuizStep;
use App\Models\SiteSetting;
use App\Models\TourType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->admin();
        $this->settings();
        $this->tourTypesAndPackages();
        $this->quiz();
        $this->call([ContentSeeder::class, ReferenceSeeder::class]);
    }

    /** Admin account comes from .env, never hard-coded. */
    private function admin(): void
    {
        $email = config('goiceland.admin_seed_email');
        $password = config('goiceland.admin_seed_password');
        if (! $email || ! $password) {
            $this->command?->warn('ADMIN_SEED_EMAIL / ADMIN_SEED_PASSWORD not set: no admin created.');
            return;
        }
        AdminUser::updateOrCreate(['email' => $email], ['name' => 'Administrator', 'password' => Hash::make($password)]);
    }

    /** Defaults extracted from the reference site. */
    private function settings(): void
    {
        $defaults = [
            'brand_name' => 'Go Iceland Tours',
            'company_name' => 'Go Iceland Tours',
            'phone' => '1800 686 5645',
            'phone_href' => '18006865645',
            'email' => 'info@goicelandtours.com',
            'address' => 'Kilroys House, Patrick Street, Mullingar, Co. Westmeath, N91 N6CW',
            'notification_emails' => 'info@goicelandtours.com',
            'gtm_id' => '',
            'footer_text' => '',
            'currency' => 'USD',
        ];
        foreach ($defaults as $k => $v) {
            SiteSetting::firstOrCreate(['key' => $k], ['value' => $v]);
        }
    }

    private function tourTypesAndPackages(): void
    {
        Destination::firstOrCreate(['slug' => 'iceland'], ['name' => 'Iceland']);
        $destination = Destination::first();

        $types = [
            'self-drive' => ['Self Drive', 'Custom Built Itinerary'],
            'private-escorted' => ['Chauffeur Driven', 'Private Escorted Tours'],
            'coach-tours' => ['Coach Tours', 'Small Group Coach Tours'],
        ];
        $order = 0;
        foreach ($types as $slug => [$name, $tagline]) {
            TourType::firstOrCreate(['slug' => $slug], ['name' => $name, 'tagline' => $tagline, 'sort_order' => ++$order]);
        }

        $rows = json_decode(file_get_contents(database_path('seeders/data/packages.json')), true);
        foreach ($rows as $i => $row) {
            Package::updateOrCreate(['slug' => $row['slug']], [
                'tour_type_id' => TourType::where('slug', $row['tour_type'])->value('id'),
                'destination_id' => $destination->id,
                'title' => $row['title'],
                'nights' => $row['nights'],
                'price_from' => $row['price_from'],
                'price_was' => $row['price_was'],
                'summary' => $row['summary'] ?? null,
                'review_count' => $row['review_count'] ?? null,
                'booked_this_month' => $row['booked_this_month'] ?? null,
                'hours_left' => $row['hours_left'] ?? null,
                'currency' => 'USD',
                'seo_title' => $row['seo_title'] ?: null,
                'meta_description' => $row['meta_description'] ?: null,
                'is_featured' => $i % 5 === 0,
                'sort_order' => $i,
            ]);
        }
    }

    /** Default quiz (GoIrishTours pattern, adapted for Iceland). Fully editable in admin. */
    private function quiz(): void
    {
        if (QuizStep::exists()) {
            return;
        }
        // Icon names come from resources/views/components/icon.blade.php
        $icons = ['Spring' => 'flower', 'Summer' => 'sun', 'Autumn' => 'leaf', 'Winter' => 'snowflake', 'By coach with other travellers' => 'bus', 'Driving yourself' => 'car', 'With a tour guide driving' => 'guide', "Don't know" => 'help'];
        $steps = [
            ['season', 'Which season will you visit Iceland?', 'tiles', ['Spring', 'Summer', 'Autumn', 'Winter']],
            ['style', 'What is your favourite way to see a new country?', 'tiles', ['By coach with other travellers', 'Driving yourself', 'With a tour guide driving', "Don't know"]],
            ['group_size', 'How many people are in your group?', 'select', ['1', '2', '3', '4', '5', '6', '7', '8', '9', '10+']],
            ['nights', 'How many nights?', 'select', ['3', '4', '5', '6', '7', '8', '9', '10', '11', '12', '13', '14+']],
            ['flights_booked', 'Have you booked flights?', 'tiles', ['Yes', 'No']],
            ['budget', 'Have you a budget in mind for your trip?', 'tiles', ['$1K per person', '$2K per person', '$3K per person', '$4K+ per person']],
            ['likelihood', 'How likely are you to come?', 'tiles', ["I'm 100% sure I'm going", '80% sure', '50/50', 'Unsure, just researching']],
        ];
        foreach ($steps as $i => [$key, $question, $type, $options]) {
            $step = QuizStep::create(['key' => $key, 'question' => $question, 'type' => $type, 'sort_order' => $i]);
            foreach ($options as $j => $label) {
                QuizOption::create(['quiz_step_id' => $step->id, 'label' => $label, 'value' => $label, 'icon' => $icons[$label] ?? null, 'sort_order' => $j]);
            }
        }
    }
}
