<?php

namespace App\Support;

/** Content copied from the reference site: database/seeders/data/reference.json and public/images/ref. */
class Reference
{
    /** Marketing landing pages built with the category-page layout: slug => title. */
    public const LANDING = [
        'northern-lights-tour' => 'Northern Lights Tours',
        'route-tours' => 'Route Tours',
        'small-group-tours' => 'Small Group Tours',
        'escorted-tours' => 'Escorted Tours',
        'private-tours' => 'Private Tours',
        'honeymoon-tours' => 'Honeymoon Tours',
        'group-tours' => 'Group Tours',
        'luxury-tours' => 'Luxury Tours',
    ];

    private const IMAGES = [
        'about-hero' => 'your-paragraph-text-2025-07-23t155228736-68830d8c1cad4',
        'team-hero' => 'your-paragraph-text-49-6878b3208a7c3',
        'find-hero' => 'your-paragraph-text-2025-07-23t142012682-68819c1e98b20',
        'legal-hero' => 'blue-lagoon',
        'guide-hero' => 'blue-and-white-modern-simple-hiking-presentation-1920-x-1080-px-1',
        'about-side' => 'rectangle-3089-2',
        'iceberg' => 'iceland-glacier-bg',
    ];

    public static function all(): array
    {
        static $data;

        return $data ??= json_decode((string) @file_get_contents(database_path('seeders/data/reference.json')), true) ?: [];
    }

    /** Public path of a named reference picture. */
    public static function image(string $key): ?string
    {
        return isset(self::IMAGES[$key]) ? 'images/ref/'.self::IMAGES[$key].'-1600.webp' : (self::all()['home'][$key] ?? null);
    }

    /** Shared background picture of the comparison and testimonial areas. */
    public static function background(string $key): ?string
    {
        return self::all()['backgrounds'][$key] ?? null;
    }

    public static function aboutBody(): string
    {
        return '<p>At Go Iceland Tours, we craft unforgettable experiences showcasing Iceland’s beauty, history, and culture. From dramatic coastlines to Reykjavik’s vibrant streets, we welcome all eager to discover the true spirit of Iceland.</p>'
            .'<p>Inspired by my own travel challenges in the early 2000s, I started guiding small groups to offer more authentic adventures. While we’ve grown, our passion for sharing Iceland’s wonders remains at our core!</p>'
            .'<p>At Go Iceland Tours, we create unforgettable experiences that highlight Iceland’s beauty, history, and culture. From dramatic coastlines and glacial landscapes to Reykjavik’s vibrant streets, our tours immerse you in the heart of this extraordinary island.</p>'
            .'<p>We welcome adventurers, families, and history enthusiasts to discover iconic landmarks and hidden gems, experiencing the true spirit of Iceland in an authentic and memorable way.</p>'
            .'<h3>Why Choose Go Iceland Tours?</h3><ul>'
            .'<li><strong>Local Expertise:</strong> Our passionate guides share Iceland’s history, folklore, and hidden treasures.</li>'
            .'<li><strong>Customizable Itineraries:</strong> Design your journey around your interests, from volcanic landscapes to Icelandic mythology.</li>'
            .'<li><strong>Sustainable Tourism:</strong> We prioritize preserving nature and supporting local communities.</li>'
            .'<li><strong>7 Days Support:</strong> Enjoy around-the-clock assistance for a smooth, worry-free trip.</li>'
            .'<li><strong>Safety First:</strong> Your safety is our priority, with strict standards and COVID-19 precautions.</li></ul>';
    }
}
