@extends('layouts.app')
@section('plain-top', '1')
@section('content')
<section class="bg-brand-grey py-10">
    <div class="mx-auto max-w-site px-4 lg:px-[60px]">
        <p class="text-sm font-semibold uppercase tracking-wide text-[#d01b30]">Blog · {{ $article->created_at?->format('F j, Y') }}</p>
        <h1 class="mt-2 text-3xl sm:text-4xl">{{ $article->h1 ?: $article->title }}</h1>
    </div>
</section>
<article class="py-10">
    <div class="mx-auto max-w-site space-y-4 px-4 lg:px-[60px] text-[17px] leading-relaxed [&_h2]:mt-8 [&_h2]:text-3xl [&_h3]:mt-6 [&_h3]:text-2xl [&_ul]:list-disc [&_ul]:pl-6 [&_img]:h-auto [&_img]:w-full [&_img]:rounded-lg [&_a]:text-brand-primary [&_a]:underline max-md:text-[16px] max-md:[&_h2]:text-[28px]">
        @if (! empty($article->sections['image']))<x-ref-image :path="$article->sections['image']" :eager="true" sizes="(min-width:768px) 768px, 100vw" class="h-auto w-full rounded-lg" />@endif
        @php $body = (string) $article->body; if (! str_contains($body, '<h2')) { $body = preg_replace(['/<h3(\s|>)/i', '/<\/h3>/i'], ['<h2 class="!mt-6 !text-2xl"$1', '</h2>'], $body); } @endphp
        {!! $body !!}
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
