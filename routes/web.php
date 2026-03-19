<?php

use Illuminate\Support\Facades\Route;

// Route::statamic('example', 'example-view', [
//    'title' => 'Example'
// ]);

// Artikel index
Route::statamic('/artikel', 'collections/artikel/index', ['title' => 'Alle Artikel']);

// Category pages (taxonomy terms) — explicit routes so title is available in <title> tag
$kategorien = [
    'ayurveda'         => 'Ayurveda',
    'bewegung'         => 'Bewegung',
    'ernaehrung'       => 'Ernährung',
    'hormongesundheit' => 'Hormongesundheit',
    'meditation'       => 'Meditation & Mindset',
    'schlaf'           => 'Schlaf',
    'stressmanagement' => 'Stressmanagement',
    'yoga'             => 'Yoga',
];

foreach ($kategorien as $slug => $title) {
    Route::statamic("/themen/{$slug}", 'taxonomies/kategorien/show', [
        'slug'  => $slug,
        'title' => $title,
    ]);
}
