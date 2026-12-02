@extends('layouts.admin')
@section('title', 'Edit page')
@section('content')
<p class="mb-2 text-sm"><a class="text-brand-primary underline" href="{{ route('admin.pages.index') }}">&larr; Pages</a></p>
<h1 class="mb-6 text-2xl font-semibold">Edit: {{ $page->title }}</h1>
@if (in_array($page->slug, ['terms-and-conditions', 'privacy-policy']))
    <p class="mb-4 rounded border border-yellow-300 bg-yellow-50 p-3 text-sm">This is a <strong>starter template, not legal advice</strong>. Have it reviewed by a lawyer. Saving a change creates a new terms version, which is stored with every later enquiry.</p>
@endif
<form method="POST" action="{{ route('admin.pages.update', $page) }}" class="space-y-6">
    @csrf @method('PUT')
    <section class="a-card grid gap-4 md:grid-cols-2">
        <div><label class="a-label" for="title">Page title</label><input class="a-input" id="title" name="title" value="{{ old('title', $page->title) }}" required></div>
        <div><label class="a-label" for="h1">Main heading (H1)</label><input class="a-input" id="h1" name="h1" value="{{ old('h1', $page->h1) }}"></div>
        <div><label class="a-label" for="seo_title">SEO title (max 70)</label><input class="a-input" id="seo_title" name="seo_title" maxlength="70" value="{{ old('seo_title', $page->seo_title) }}"></div>
        <div><label class="a-label" for="meta_description">Meta description (max 170)</label><input class="a-input" id="meta_description" name="meta_description" maxlength="170" value="{{ old('meta_description', $page->meta_description) }}"></div>
        <label class="flex items-center gap-2 text-sm md:col-span-2"><input type="checkbox" name="noindex" value="1" @checked(old('noindex', $page->noindex))> Hide this page from search engines (noindex)</label>
    </section>
    @if ($page->slug === 'home')
        <section class="a-card space-y-4">
            <h2 class="font-semibold">Home page text</h2>
            @foreach ($homeSections as $key => $label)
                <div><label class="a-label" for="s-{{ $key }}">{{ $label }}</label><textarea class="a-input" id="s-{{ $key }}" name="sections[{{ $key }}]" rows="2">{{ old('sections.'.$key, $page->sections[$key] ?? '') }}</textarea></div>
            @endforeach
            <p class="text-xs text-gray-600">Leave a box empty to use the built-in wording.</p>
        </section>
    @else
        <section class="a-card">
            <label class="a-label" for="body">Page content</label>
            <textarea class="a-input font-mono" id="body" name="body" rows="18">{{ old('body', $page->body) }}</textarea>
            <p class="mt-1 text-xs text-gray-600">Basic HTML allowed: &lt;p&gt; &lt;strong&gt; &lt;em&gt; &lt;ul&gt;&lt;li&gt; &lt;h2&gt; &lt;h3&gt; &lt;a href&gt;. Anything else is removed when saved.</p>
        </section>
    @endif
    <button class="a-btn">Save page</button>
</form>
@endsection
