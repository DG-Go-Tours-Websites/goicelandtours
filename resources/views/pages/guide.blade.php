@extends('layouts.app')
@section('content')
<div class="max-md:[&_h1]:text-[36px] max-md:[&_h1]:leading-[44px]">
    <x-page-hero :title="'Travel Guides — '.$page->title" variant="plain" :subtitle="$page->sections['subtitle'] ?? null" :image="\App\Support\Reference::image('guide-hero')" />
</div>
<x-trust-band :swipe="true" />
<article class="bg-white py-[50px] lg:py-[90px]">
    <div class="mx-auto max-w-site space-y-4 px-4 lg:px-[60px] text-[17px] leading-relaxed [&_a]:text-brand-primary [&_a]:underline [&_h2]:mt-8 [&_h2]:text-3xl [&_h3]:mt-6 [&_h3]:text-2xl [&_img]:h-auto [&_img]:w-full [&_img]:rounded-lg [&_ul]:list-disc [&_ul]:pl-6 max-md:text-[19px]" x-data x-phone-sections>
        <h2 class="!mt-0" data-title>{{ $page->h1 }}</h2>
        {!! $page->body !!}
        <p data-after><a href="{{ route('pages.show', 'travel-guide') }}">All travel guides</a></p>
    </div>
</article>
@include('partials.reviews')
@include('partials.support-icons')
@push('head')
@include('partials.breadcrumbs', ['crumbs' => [['Home', route('home')], ['Travel Guides', route('pages.show', 'travel-guide')], [$page->title, url()->current()]]])
@endpush
@endsection
