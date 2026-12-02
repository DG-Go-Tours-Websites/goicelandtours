<?php

namespace App\Http\Controllers;

use App\Models\TourType;

class TourTypeController extends Controller
{
    public function show(TourType $tourType)
    {
        abort_unless($tourType->is_active, 404);

        return view('tour-types.show', [
            'tourType' => $tourType,
            'packages' => $tourType->packages()->published()->get(),
            'seo' => [
                'title' => $tourType->seo_title ?: $tourType->name.' Tours in Iceland | Go Iceland Tours',
                'description' => $tourType->meta_description ?: ($tourType->summary ?: 'Explore our '.$tourType->name.' Iceland tour packages.'),
            ],
        ]);
    }
}
