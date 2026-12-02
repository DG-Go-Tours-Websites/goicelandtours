<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Package;
use App\Models\Testimonial;
use App\Models\TourType;

class HomeController extends Controller
{
    public function __invoke()
    {
        return view('home', [
            'homeSections' => \App\Models\Page::where('slug', 'home')->value('sections') ?? [],
            'quizSteps' => \App\Models\QuizStep::active()->with('options')->get(),
            'tourTypes' => TourType::active()->get(),
            'featured' => Package::published()->with('tourType')->where('is_featured', true)->take(6)->get(),
            'testimonials' => Testimonial::active()->get(),
            'faqs' => Faq::active()->where('group', 'home')->get(),
            'seo' => [
                'title' => 'Iceland Getaways, Vacation Packages & Tours | Go Iceland Tours',
                'description' => 'Personalised Iceland tours: self-drive, chauffeur-driven and coach packages built around your style, budget and schedule.',
            ],
        ]);
    }
}
