<?php

use App\Models\Faq;
use App\Models\Destination;
use App\Models\Testimonial;
use App\Models\TourType;

/*
 * Definitions for the simple admin lists. The CrudController and views are generic:
 * add a new entry here (plus a nav link) to manage another simple table.
 *
 * field types: text, textarea, number, checkbox, select (options => [value => label])
 */
return [
    'tour-types' => [
        'title' => 'Tour types', 'singular' => 'tour type', 'model' => TourType::class,
        'columns' => ['name' => 'Name', 'slug' => 'URL slug', 'is_active' => 'Active'],
        'fields' => [
            'name' => ['Name', 'text', 'required|string|max:100'],
            'slug' => ['URL slug (matches the website URL; change with care)', 'text', 'required|alpha_dash|max:100'],
            'tagline' => ['Tagline', 'text', 'nullable|string|max:150'],
            'summary' => ['Summary', 'textarea', 'nullable|string|max:800'],
            'review_count' => ['Review count shown on the card [CONFIRM it is real]', 'number', 'nullable|integer|min:0'],
            'seo_title' => ['SEO title', 'text', 'nullable|string|max:70'],
            'meta_description' => ['Meta description', 'text', 'nullable|string|max:170'],
            'sort_order' => ['Order (lowest first)', 'number', 'nullable|integer|min:0'],
            'is_active' => ['Active', 'checkbox', 'boolean'],
        ],
    ],
    'destinations' => [
        'title' => 'Destinations', 'singular' => 'destination', 'model' => Destination::class,
        'columns' => ['name' => 'Name', 'slug' => 'URL slug', 'is_active' => 'Active'],
        'fields' => [
            'name' => ['Name', 'text', 'required|string|max:100'],
            'slug' => ['URL slug', 'text', 'required|alpha_dash|max:100'],
            'sort_order' => ['Order (lowest first)', 'number', 'nullable|integer|min:0'],
            'is_active' => ['Active', 'checkbox', 'boolean'],
        ],
    ],
    'testimonials' => [
        'title' => 'Testimonials', 'singular' => 'testimonial', 'model' => Testimonial::class,
        'columns' => ['name' => 'Name', 'location' => 'When / where', 'is_placeholder' => 'Placeholder?', 'is_active' => 'Active'],
        'fields' => [
            'name' => ['Name', 'text', 'required|string|max:100'],
            'location' => ['When / where', 'text', 'nullable|string|max:100'],
            'quote' => ['Review text', 'textarea', 'required|string|max:1500'],
            'rating' => ['Rating (1 to 5)', 'number', 'nullable|integer|min:1|max:5'],
            'is_placeholder' => ['This is placeholder text, not a verified review', 'checkbox', 'boolean'],
            'sort_order' => ['Order (lowest first)', 'number', 'nullable|integer|min:0'],
            'is_active' => ['Show on the website', 'checkbox', 'boolean'],
        ],
    ],
    'faqs' => [
        'title' => 'FAQs', 'singular' => 'FAQ', 'model' => Faq::class,
        'columns' => ['question' => 'Question', 'group' => 'Group', 'is_active' => 'Active'],
        'fields' => [
            'question' => ['Question', 'text', 'required|string|max:300'],
            'answer' => ['Answer', 'textarea', 'required|string|max:3000'],
            'group' => ['Group (home = shown on the home page)', 'text', 'required|string|max:40'],
            'sort_order' => ['Order (lowest first)', 'number', 'nullable|integer|min:0'],
            'is_active' => ['Show on the website', 'checkbox', 'boolean'],
        ],
    ],
];
