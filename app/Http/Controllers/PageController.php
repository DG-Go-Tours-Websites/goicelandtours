<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Package;
use App\Models\Page;
use App\Models\QuizStep;
use App\Models\Testimonial;
use App\Models\TourType;
use Illuminate\Support\Str;

class PageController extends Controller
{
    /** A travel guide article (pages.slug "travel-guide/..."). */
    public function guide(string $slug)
    {
        $model = Page::where('slug', 'travel-guide/'.$slug)->firstOrFail();

        return view('pages.guide', ['page' => $model, 'seo' => [
            'title' => $model->seo_title ?: $model->title.' | Go Iceland Tours',
            'description' => $model->meta_description ?: Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) $model->body))), 155),
            'noindex' => $model->noindex,
        ]]);
    }

    /** Marketing pages that share the category-page layout. */
    private function landing(Page $page)
    {
        $content = $page->sections;
        $listed = array_flip($content['packages'] ?? []);

        return view('tour-types.show', [
            'tourType' => new TourType(['name' => $page->title, 'slug' => $page->slug, 'content' => $content]),
            'packages' => Package::published()->with('tourType')->whereIn('slug', array_keys($listed))->get()->sortBy(fn ($p) => $listed[$p->slug])->values(),
            'quizSteps' => QuizStep::active()->with('options')->get(),
            'faqs' => Faq::active()->where('group', 'home')->get(),
            'testimonials' => Testimonial::active()->get(),
            'seo' => [
                'title' => $page->seo_title ?: $page->title.' in Iceland | Go Iceland Tours',
                'description' => $page->meta_description ?: $page->title.' with Go Iceland Tours.',
                'noindex' => $page->noindex,
            ],
        ]);
    }

    public function show(string $page)
    {
        $model = Page::where('slug', $page)->firstOrFail();
        if (($model->sections['layout'] ?? null) === 'landing') {
            return $this->landing($model);
        }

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
