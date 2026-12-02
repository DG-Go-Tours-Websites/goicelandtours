@extends('layouts.app')
{{--
    Category landing page (Self Drive / Chauffeur Driven / Coach Tours), laid out like the reference.
    Wording below is neutral placeholder text marked [CONFIRM]; real copy is loaded from your WordPress export
    (php artisan import:wordpress) into tour_types.content, which overrides these defaults.
--}}
@section('content')
@php
    $c = $tourType->content ?? [];
    $t = fn ($k, $d = '') => ($c[$k] ?? null) ?: $d;
    $open = fn ($form = 'header_modal', $title = null) => "\$dispatch('open-enquiry', { form: '{$form}'".($title ? ", title: '".addslashes($title)."'" : '').' })';
    $photo = config('photos.tour_types.'.$tourType->slug, 'ringroad');
@endphp

{{-- HERO --}}
<section class="relative isolate overflow-hidden bg-brand-navy text-center text-white">
    <x-photo :key="$photo" alt="" :eager="true" sizes="100vw" class="absolute inset-0 -z-20 h-full w-full" aria-hidden="true" />
    <div class="absolute inset-0 -z-10 bg-gradient-to-b from-brand-navy/50 via-brand-navy/25 to-brand-navy/75"></div>
    <div class="mx-auto max-w-[1280px] px-4 pb-12 pt-14 lg:px-14 lg:pt-20">
        <p class="flex items-center justify-center gap-2 text-sm"><span class="flex text-brand-gold" aria-hidden="true">@for ($i = 0; $i < 5; $i++)<x-icon name="star" class="h-4 w-4" />@endfor</span>{{ $t('hero_rating', 'Excellent • [CONFIRM: review count] Reviews on Google') }}</p>
        <h1 class="mx-auto mt-4 max-w-4xl font-display text-4xl font-bold uppercase leading-tight !text-white sm:text-6xl">{{ $t('h1', $tourType->name.' tours in Iceland') }}</h1>
        <p class="mt-3 font-display text-2xl font-semibold uppercase text-brand-gold sm:text-3xl">{{ $t('h1_accent', $tourType->tagline) }}</p>
        <p class="mx-auto mt-4 max-w-xl font-display text-lg font-semibold">{{ $t('hero_sub', 'Complete the survey below and get your tailored quote') }}</p>
        <div class="mt-6"><x-quiz-card :steps="$quizSteps" /></div>
        <p class="mt-8 font-display text-3xl font-bold !text-white/90">Search 100s Of Deals Now</p>
    </div>
</section>

{{-- STAT BAND --}}
<section class="bg-brand-navy py-8 text-white">
    <dl class="mx-auto grid max-w-[1280px] grid-cols-2 gap-6 px-4 lg:grid-cols-4 lg:px-14">
        @foreach ([['pin', 214, 'Iceland Locations'], ['route', 149, $tourType->name.' Tours'], ['users', 12, 'Personal Advisors'], ['headset', 7, 'Days Support']] as [$icon, $n, $label])
            <div class="flex items-center gap-3"><x-icon :name="$icon" class="h-8 w-8 text-brand-accent" /><div><dd class="text-2xl font-bold leading-none" x-data="countUp({{ $n }})" x-init="start()" x-text="shown">{{ $n }}</dd><dt class="text-xs uppercase">{{ $label }}</dt></div></div>
        @endforeach
    </dl>
</section>

{{-- BENEFITS --}}
<section class="bg-brand-tint py-12">
    <ul class="mx-auto grid max-w-[1280px] gap-8 px-4 text-center sm:grid-cols-2 lg:grid-cols-4 lg:px-14">
        @foreach ([['check', 'Transparent pricing'], ['badge', 'Best price promise [CONFIRM]'], ['map', 'Planned by Iceland locals'], ['coin', 'Early-booking offers [CONFIRM]']] as [$icon, $label])
            <li><x-icon :name="$icon" class="mx-auto h-12 w-12 text-brand-primary" /><h2 class="mt-3 text-xl">{{ $label }}</h2><p class="mx-auto mt-2 max-w-[14rem] text-sm text-brand-ink/80">[CONFIRM: short supporting line]</p></li>
        @endforeach
    </ul>
</section>

{{-- INTRO --}}
<section class="bg-white py-14 lg:py-20">
    <div class="mx-auto grid max-w-[1280px] items-center gap-8 px-4 lg:grid-cols-2 lg:gap-12 lg:px-[60px]">
        <x-photo :key="$photo" sizes="(min-width:1024px) 600px, 100vw" class="aspect-[4/3] w-full" />
        <div>
            <h2 class="text-3xl leading-tight sm:text-4xl">{{ $t('intro_title', $tourType->name.' holidays, planned around you') }}</h2>
            <p class="mt-5 font-display text-[17px] font-light leading-relaxed">{{ $t('intro_text', $tourType->summary) }}</p>
            <ul class="mt-6 space-y-3">
                @foreach ($c['bullets'] ?? [['[CONFIRM: benefit]', '[CONFIRM: supporting line]'], ['[CONFIRM: benefit]', '[CONFIRM: supporting line]'], ['[CONFIRM: benefit]', '[CONFIRM: supporting line]']] as [$bt, $bd])
                    <li class="flex gap-3"><x-icon name="check" class="mt-1 h-5 w-5 shrink-0 text-brand-primary" /><p class="text-sm"><strong class="text-brand-primary">{{ $bt }}</strong><br>{{ $bd }}</p></li>
                @endforeach
            </ul>
            <a href="{{ route('pages.show', 'contact-us') }}" x-data @click.prevent="{{ $open('header_modal', 'Get a Quote: '.$tourType->name) }}" class="mt-7 inline-block rounded bg-brand-cta px-12 py-4 text-lg font-bold text-white hover:brightness-110">Get Quote Now</a>
        </div>
    </div>
</section>

{{-- PACKAGE GRID --}}
<section class="bg-brand-grey py-14 lg:py-20" id="packages">
    <div class="mx-auto max-w-[1280px] px-4 lg:px-[60px]">
        <h2 class="mx-auto max-w-2xl text-center text-4xl sm:text-5xl">{{ $t('grid_title', 'Premium '.$tourType->name.' Tour Packages') }}</h2>
        <p class="mx-auto mt-4 max-w-4xl text-center font-display text-base font-light">{{ $t('grid_text', '[CONFIRM: introduction to the packages below]') }}</p>
        <div class="mt-10 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($packages as $package)<x-package-tile :package="$package" />@endforeach
        </div>
    </div>
</section>

{{-- WHAT YOU'LL ENJOY: two panels --}}
<section class="bg-white py-14 lg:py-20">
    <div class="mx-auto max-w-[1280px] px-4 lg:px-[60px]">
        <h2 class="mx-auto max-w-3xl text-center text-3xl sm:text-5xl">{{ $t('enjoy_title', 'What you’ll enjoy with our '.strtolower($tourType->name).' tours') }}</h2>
        <div class="mt-10 grid overflow-hidden md:grid-cols-2">
            <div class="bg-brand-primary p-8 text-white">
                <p class="text-xs font-semibold">With Go Iceland {{ $tourType->name }}</p>
                <h3 class="mt-2 text-2xl !text-white">[CONFIRM: panel heading]</h3>
                <ul class="mt-5 space-y-3">@for ($i = 0; $i < 4; $i++)<li class="rounded border border-white/30 bg-white/10 px-4 py-3 text-sm"><strong>[CONFIRM: benefit]</strong><br>[CONFIRM: supporting line]</li>@endfor</ul>
                <a href="{{ route('pages.show', 'contact-us') }}" x-data @click.prevent="{{ $open('header_modal', 'Plan your '.$tourType->name.' tour') }}" class="mt-5 flex items-center justify-center gap-2 bg-brand-cta px-6 py-3 font-semibold text-white">Plan your tour <x-icon name="arrow-right" class="h-4 w-4" /></a>
            </div>
            <div class="bg-brand-tint p-8">
                <p class="text-xs font-semibold text-brand-navy">Planning it yourself</p>
                <h3 class="mt-2 text-2xl">Common <span class="text-brand-primary">challenges</span></h3>
                <ul class="mt-5 space-y-3">@for ($i = 0; $i < 4; $i++)<li class="flex gap-3 bg-white px-4 py-3 text-sm"><span class="font-bold text-brand-cta" aria-hidden="true">&times;</span><span><strong>[CONFIRM: challenge]</strong><br>[CONFIRM: detail]</span></li>@endfor</ul>
                <a href="{{ route('pages.show', 'contact-us') }}" x-data @click.prevent="{{ $open() }}" class="mt-5 flex items-center justify-center gap-2 rounded-full bg-brand-primary px-6 py-3 font-semibold text-white">Let Us Handle Everything <x-icon name="arrow-right" class="h-4 w-4" /></a>
            </div>
        </div>
    </div>
</section>

{{-- THREE STEPS --}}
<section class="bg-brand-tint py-14 lg:py-20">
    <div class="mx-auto max-w-[1280px] px-4 lg:px-[60px]">
        <h2 class="mx-auto max-w-3xl text-center text-3xl sm:text-5xl">{{ $t('steps_title', 'Plan your '.strtolower($tourType->name).' Iceland adventure in 3 simple steps') }}</h2>
        <ol class="mt-10 grid gap-6 md:grid-cols-3">
            @foreach ([['calendar', 'Choose your dates & interests'], ['map', 'Get your custom itinerary'], ['car', 'Book and enjoy']] as $i => [$icon, $label])
                <li class="relative rounded-lg bg-brand-navy p-8 text-center text-white"><span class="absolute left-5 top-3 text-4xl font-bold text-white/15" aria-hidden="true">0{{ $i + 1 }}</span><x-icon :name="$icon" class="mx-auto h-10 w-10" /><h3 class="mt-4 text-xl !text-white">{{ $label }}</h3><p class="mt-2 text-sm text-white/80">[CONFIRM: step description]</p></li>
            @endforeach
        </ol>
    </div>
</section>

{{-- FAQ + TESTIMONIALS --}}
<section class="bg-brand-grey py-14">
    <div class="mx-auto max-w-3xl px-4">
        <h2 class="mb-8 text-center text-3xl sm:text-4xl">Frequently Asked Questions</h2>
        <div class="space-y-3">@foreach ($faqs->take(6) as $faq)<div class="bg-white px-5"><x-faq-item :question="$faq->question">{{ $faq->answer }}</x-faq-item></div>@endforeach</div>
    </div>
</section>
<section class="bg-gradient-to-b from-[#1d3a6b] to-brand-navy py-14 text-white">
    <div class="mx-auto max-w-[1280px] px-4 text-center lg:px-14">
        <p class="text-sm uppercase tracking-widest text-brand-gold">Testimonials</p>
        <h2 class="mt-2 text-3xl !text-white sm:text-5xl">What Our Travellers Are Saying</h2>
        <div class="mt-10 grid gap-6 text-left md:grid-cols-3">
            @foreach ($testimonials->take(3) as $tm)
                <figure class="rounded-lg border border-white/15 bg-white/5 p-6"><blockquote class="text-sm italic leading-relaxed text-white/90">“{{ $tm->quote }}”</blockquote><figcaption class="mt-5 border-t border-white/15 pt-4 text-sm"><span class="flex text-brand-gold" role="img" aria-label="5 out of 5 stars">@for ($i = 0; $i < 5; $i++)<x-icon name="star" class="h-4 w-4" />@endfor</span><strong class="mt-1 block">{{ $tm->name }}</strong><span class="text-brand-gold">{{ $tm->location }}</span></figcaption></figure>
            @endforeach
        </div>
    </div>
</section>

@push('head')
@include('partials.breadcrumbs', ['crumbs' => [['Home', route('home')], [$tourType->name, url()->current()]]])
@endpush
@endsection
