<?php

/*
 * Header mega menu: the text around the package links (the links themselves come from the database).
 * Pictures are public/images/menu/{slug}.webp (600x338); see docs/reference/IMAGE_CREDITS.md.
 * Tour types are keyed by slug. A type without an entry still gets a panel, using its name and a stock photo.
 */
return [
    'links_heading' => 'Explore More of Iceland with Our Exclusive Tours',

    'tour_types' => [
        'self-drive' => [
            'label' => 'Self-Drive',
            'title' => 'Explore Iceland’s Best Destinations',
            'text' => 'Whether it’s a cozy getaway or an epic adventure, your perfect Icelandic experience begins here.',
        ],
        'private-escorted' => [
            'label' => 'Chauffeur-Driven',
            'title' => 'Private Chauffeur Tours in Iceland',
            'text' => 'Enjoy stress-free travel with a professional driver, customized itineraries, and premium comfort throughout your journey.',
            'prefix' => 'Chauffeured', // added to link text when the package title does not already start with it
            'alphabetical' => true,
        ],
        'coach-tours' => [
            'label' => 'Coach-Tours',
            'title' => 'Discover Iceland’s Best Places to Visit',
            'text' => 'Whether you’re seeking a cozy escape or an unforgettable adventure, your journey begins here.',
            'alphabetical' => true,
        ],
    ],

    // The "About" panel: one card per page, keyed by page slug.
    'about' => [
        'about-us' => [
            'title' => 'About Us',
            'text' => 'Discover the land of fire and ice with Go Iceland Tours — your gateway to epic glaciers, cascading waterfalls, and unforgettable adventures across Iceland.',
        ],
        'testimonial' => [
            'title' => 'Testimonial',
            'text' => 'Hear from travellers who explored Iceland with us — real stories of breathtaking views, seamless planning, and once-in-a-lifetime experiences.',
        ],
        'travel-agents' => [
            'title' => 'Meet The Team',
            'text' => 'Meet the passionate travel experts behind Go Iceland Tours — a dedicated team committed to crafting unforgettable journeys across Iceland.',
        ],
        'terms-and-conditions' => [
            'title' => 'Terms and Conditions',
            'text' => 'Read the Go Iceland Tours Terms and Conditions to understand our booking policies, payment terms, and traveller guidelines for a smooth and secure experience.',
        ],
    ],
];
