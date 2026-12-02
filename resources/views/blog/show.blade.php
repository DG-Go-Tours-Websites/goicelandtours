@extends('layouts.app')
@section('content')
<section class="bg-brand-grey py-10">
    <div class="mx-auto max-w-3xl px-4">
        <p class="text-sm font-semibold uppercase tracking-wide text-brand-cta">Blog · {{ $article->created_at?->format('F j, Y') }}</p>
        <h1 class="mt-2 text-3xl sm:text-4xl">{{ $article->h1 ?: $article->title }}</h1>
    </div>
</section>
<article class="py-10">
    <div class="mx-auto max-w-3xl space-y-4 px-4 text-[17px] leading-relaxed [&_h2]:mt-8 [&_h2]:text-3xl [&_h3]:mt-6 [&_h3]:text-2xl [&_ul]:list-disc [&_ul]:pl-6 [&_a]:text-brand-primary [&_a]:underline">
        {!! $article->body !!}
        <div class="mt-10 rounded-lg bg-brand-tint p-6 text-center">
            <p class="text-xl font-semibold text-brand-navy">Ready to plan your Iceland trip?</p>
            <a href="{{ route('pages.show', 'contact-us') }}" x-data @click.prevent="$dispatch('open-enquiry', { form: 'header_modal' })" class="mt-4 inline-block rounded bg-brand-cta px-10 py-3 font-bold text-white no-underline hover:brightness-110" style="color:#fff">Get a Free Quote</a>
        </div>
    </div>
</article>
@push('head')
@include('partials.breadcrumbs', ['crumbs' => [['Home', route('home')], ['Blogs', route('blog.index')], [$article->title, url()->current()]]])
<script type="application/ld+json">
{!! json_encode(['@context' => 'https://schema.org', '@type' => 'BlogPosting', 'headline' => $article->title, 'datePublished' => $article->created_at?->toIso8601String(), 'author' => ['@type' => 'Organization', 'name' => $site['brand']]], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
</script>
@endpush
@endsection
