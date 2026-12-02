<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Page;
use App\Models\Testimonial;

class PageController extends Controller
{
    public function show(string $page)
    {
        $model = Page::where('slug', $page)->firstOrFail();

        return view('pages.show', [
            'page' => $model,
            'faqs' => $page === 'faqs' ? Faq::active()->get() : collect(),
            'testimonials' => $page === 'testimonial' ? Testimonial::active()->get() : collect(),
            'seo' => [
                'title' => $model->seo_title ?: $model->title.' | Go Iceland Tours',
                // Never leave a page without a description: fall back to the start of its text.
                'description' => $model->meta_description ?: \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) $model->body))), 155) ?: $model->title.' | Go Iceland Tours',
                'noindex' => $model->noindex,
                'image' => $model->social_image,
            ],
        ]);
    }
}
