<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\QuizStep;
use App\Models\Testimonial;
use App\Models\TourType;

class TourTypeController extends Controller
{
    public function show(TourType $tourType)
    {
        abort_unless($tourType->is_active, 404);

        return view('tour-types.show', [
            'tourType' => $tourType,
            'packages' => $tourType->packages()->with('tourType')->published()->get(),
            'quizSteps' => QuizStep::active()->with('options')->get(),
            'faqs' => Faq::active()->where('group', 'home')->get(),
            'testimonials' => Testimonial::active()->get(),
            'seo' => [
                'title' => $tourType->seo_title ?: $tourType->name.' Tours in Iceland | Go Iceland Tours',
                'description' => $tourType->meta_description ?: ($tourType->summary ?: 'Explore our '.$tourType->name.' Iceland tour packages.'),
            ],
        ]);
    }
}
