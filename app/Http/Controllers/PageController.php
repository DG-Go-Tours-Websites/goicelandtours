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
                'description' => $model->meta_description,
                'noindex' => $model->noindex,
                'image' => $model->social_image,
            ],
        ]);
    }
}
