<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Page;
use App\Models\QuizStep;
use App\Models\Testimonial;
use Illuminate\Support\Str;

class PageController extends Controller
{
    public function show(string $page)
    {
        $model = Page::where('slug', $page)->firstOrFail();

        return view('pages.show', [
            'page' => $model,
            'quizSteps' => QuizStep::active()->with('options')->get(),
            'faqs' => $page === 'faqs' ? Faq::active()->get() : collect(),
            'testimonials' => in_array($page, ['testimonial']) ? Testimonial::active()->get() : collect(),
            // Team members live on the "travel-agents" page (sections.members); the About page teases them.
            'members' => Page::where('slug', 'travel-agents')->value('sections')['members'] ?? [],
            'seo' => [
                'title' => $model->seo_title ?: $model->title.' | Go Iceland Tours',
                'noindex' => $model->noindex,
                'image' => $model->social_image,
                // Never leave a page without a description: fall back to the start of its text.
                'description' => $model->meta_description ?: Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) $model->body))), 155) ?: $model->title.' | Go Iceland Tours',
            ],
        ]);
    }
}
