<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Package;
use App\Models\Page;
use App\Models\QuizStep;
use App\Models\Testimonial;
use App\Models\TourType;

class HomeController extends Controller
{
    public function __invoke()
    {
        $tourTypes = TourType::active()->get();

        return view('home', [
            'homeSections' => Page::where('slug', 'home')->value('sections') ?? [],
            'quizSteps' => QuizStep::active()->with('options')->get(),
            'tourTypes' => $tourTypes,
            // One carousel per tour type, as on the reference site.
            'groups' => $tourTypes->mapWithKeys(fn ($t) => [$t->slug => Package::published()->with('tourType')->where('tour_type_id', $t->id)->take(8)->get()]),
            'ticker' => Package::published()->take(9)->pluck('title'),
            'testimonials' => Testimonial::active()->get(),
            'faqs' => Faq::active()->where('group', 'home')->get(),
            'articles' => Page::where('slug', 'like', 'blog/%')->orderByDesc('created_at')->take(3)->get(),
            'seo' => [
                'title' => 'Iceland Getaways, Vacation Packages & Tours | Go Iceland Tours',
                'description' => 'Personalised Iceland tours: self-drive, chauffeur-driven and coach packages built around your style, budget and schedule.',
            ],
        ]);
    }
}
