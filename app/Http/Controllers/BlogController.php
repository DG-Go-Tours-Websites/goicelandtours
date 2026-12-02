<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\QuizStep;
use Illuminate\Support\Str;

/** Blog articles are stored as editable pages with slugs like "blog/my-article". */
class BlogController extends Controller
{
    public function index()
    {
        return view('blog.index', [
            'quizSteps' => QuizStep::active()->with('options')->get(),
            'articles' => Page::where('slug', 'like', 'blog/%')->orderByDesc('created_at')->get(),
            'seo' => [
                'title' => 'Iceland Travel Blog | Go Iceland Tours',
                'description' => 'Travel tips and ideas for planning your Iceland trip: tour styles, what to expect and when to go.',
            ],
        ]);
    }

    public function show(string $slug)
    {
        $article = Page::where('slug', 'blog/'.$slug)->firstOrFail();

        return view('blog.show', [
            'article' => $article,
            'seo' => [
                'title' => $article->seo_title ?: $article->title.' | Go Iceland Tours',
                'description' => $article->meta_description ?: Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) $article->body))), 155),
                'noindex' => $article->noindex,
            ],
        ]);
    }
}
