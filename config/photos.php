<?php

/*
 * Free-licence photos stored in public/images/photos as {key}-{width}.webp.
 * width/height are the 1600px version (used to reserve space and avoid layout shift).
 * Full source and licence details: docs/reference/IMAGE_CREDITS.md
 */
return [
    'hero' => ['w' => 1600, 'h' => 832, 'alt' => 'Icebergs floating on Jökulsárlón glacier lagoon in Iceland', 'credit' => 'Jakub Hałun, CC BY 4.0'],
    'skogafoss' => ['w' => 1600, 'h' => 1068, 'alt' => 'Skógafoss waterfall on Iceland’s south coast', 'credit' => 'Jakub Hałun, CC BY 4.0'],
    'gullfoss' => ['w' => 1600, 'h' => 1200, 'alt' => 'Gullfoss waterfall on the Golden Circle, Iceland', 'credit' => 'SinaSabet28, CC0'],
    'reynisfjara' => ['w' => 1600, 'h' => 1066, 'alt' => 'Black sand beach at Reynisfjara, Iceland', 'credit' => 'Rucksack Magazine, CC0'],
    'aurora' => ['w' => 1600, 'h' => 1068, 'alt' => 'Northern lights over the Icelandic landscape', 'credit' => 'Francisco Diez, CC BY 2.0'],
    'ringroad' => ['w' => 1600, 'h' => 1062, 'alt' => 'Open road through the Icelandic countryside', 'credit' => 'Ben & Gab, CC BY 2.0'],

    // Which photo a package or tour type shows (first keyword found in the title wins).
    'keywords' => [
        'northern lights' => 'aurora', 'aurora' => 'aurora', 'arctic' => 'aurora',
        'glacier' => 'hero', 'ice lagoon' => 'hero', 'beneath ice' => 'hero',
        'waterfall' => 'skogafoss', 'south iceland' => 'skogafoss',
        'golden circle' => 'gullfoss',
        'black sand' => 'reynisfjara', 'coastal' => 'reynisfjara', 'south coast' => 'reynisfjara',
    ],
    'tour_types' => ['self-drive' => 'ringroad', 'private-escorted' => 'gullfoss', 'coach-tours' => 'skogafoss'],
    'default' => 'ringroad',
];
