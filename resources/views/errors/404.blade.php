@extends('layouts.app', ['seo' => ['title' => 'Page not found | Go Iceland Tours', 'noindex' => true]])
@section('plain-top', '1')
@section('content')
<section class="py-20">
    <div class="mx-auto max-w-2xl px-4 text-center">
        <p class="text-sm font-medium uppercase tracking-wide text-brand-cta">Error 404</p>
        <h1 class="mt-2 text-4xl font-semibold text-brand-navy">We couldn’t find that page</h1>
        <p class="mt-4 text-lg">The page may have moved. Try one of these instead, or call us on <a class="font-medium text-brand-primary underline" href="tel:{{ $site['phone_href'] }}">{{ $site['phone'] }}</a>.</p>
        <div class="mt-8 flex flex-wrap justify-center gap-3">
            <x-button :href="route('home')">Back to home</x-button>
            <x-button :href="route('packages.index')" variant="outline">Browse packages</x-button>
        </div>
    </div>
</section>
@endsection
