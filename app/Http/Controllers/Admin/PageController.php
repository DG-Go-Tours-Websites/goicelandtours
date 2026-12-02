<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Support\Html;
use Illuminate\Http\Request;

class PageController extends Controller
{
    /** Editable text blocks on the home page (key => label). Stored in pages.sections for the `home` page. */
    public const HOME_SECTIONS = [
        'hero_h1' => 'Hero heading (first line)',
        'hero_h1_accent' => 'Hero heading (highlighted second line)',
        'hero_sub' => 'Hero sub-heading',
        'intro_title' => 'Intro heading',
        'intro_p1' => 'Intro paragraph 1',
        'intro_p2' => 'Intro paragraph 2',
        'cta_title' => 'Final call-to-action heading',
        'cta_text' => 'Final call-to-action text',
    ];

    public function index()
    {
        return view('admin.pages.index', ['pages' => Page::orderBy('title')->get()]);
    }

    public function edit(Page $page)
    {
        return view('admin.pages.edit', ['page' => $page, 'homeSections' => self::HOME_SECTIONS]);
    }

    public function update(Request $request, Page $page)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'h1' => ['nullable', 'string', 'max:200'],
            'body' => ['nullable', 'string', 'max:100000'],
            'seo_title' => ['nullable', 'string', 'max:70'],
            'meta_description' => ['nullable', 'string', 'max:170'],
            'sections' => ['nullable', 'array'],
            'sections.*' => ['nullable', 'string', 'max:1000'],
        ]);
        $data['body'] = Html::clean($data['body'] ?? '');
        $data['noindex'] = $request->boolean('noindex');
        if ($page->slug === 'home') {
            $data['sections'] = array_map('strip_tags', array_intersect_key($data['sections'] ?? [], self::HOME_SECTIONS));
        } else {
            unset($data['sections']);
        }
        // Legal pages: changing the text starts a new terms version (stored with each later enquiry).
        if (in_array($page->slug, ['terms-and-conditions', 'privacy-policy']) && $data['body'] !== $page->body) {
            $data['terms_version'] = now()->format('Y-m-d.His');
        }
        $page->update($data);

        return back()->with('status', 'Page saved.');
    }
}
