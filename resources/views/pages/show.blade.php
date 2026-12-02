@extends('layouts.app')
{{-- One template per inner page, laid out like the reference. Body text comes from the page record (Admin → Pages) / the WordPress import. --}}
@section('content')
@php
    $slug = $page->slug;
    $prose = 'space-y-4 text-[17px] leading-relaxed [&_h2]:mt-8 [&_h2]:text-3xl [&_h2]:text-brand-primary [&_h3]:mt-6 [&_h3]:text-xl [&_h3]:text-brand-primary [&_ul]:list-disc [&_ul]:pl-6 [&_a]:text-brand-cta [&_a]:underline';
    $hero = ['about-us' => 'aurora', 'testimonial' => 'skogafoss', 'travel-agents' => 'skogafoss', 'faqs' => 'skogafoss', 'contact-us' => 'skogafoss', 'terms-and-conditions' => 'reynisfjara', 'privacy-policy' => 'reynisfjara'][$slug] ?? 'ringroad';
@endphp

@switch($slug)

{{-- ABOUT US --}}
@case('about-us')
    <x-page-hero :title="$page->h1 ?: $page->title" variant="title" :photo="$hero" :quiz-steps="$quizSteps" />
    <x-trust-band />
    <section class="bg-white py-14 lg:py-20">
        <div class="mx-auto grid max-w-[1280px] items-start gap-10 px-4 lg:grid-cols-2 lg:px-[60px]">
            <div><h2 class="text-4xl sm:text-5xl">About <span class="text-brand-primary">Us</span></h2><div class="mt-6 {{ $prose }}">{!! $page->body !!}</div></div>
            <x-photo key="aurora" sizes="(min-width:1024px) 560px, 100vw" class="aspect-[4/3] w-full rounded-lg" />
        </div>
    </section>
    @if (! empty($members))
    <section class="bg-brand-grey py-14"><div class="mx-auto max-w-[1280px] px-4 lg:px-[60px]">
        <h2 class="text-center text-4xl sm:text-5xl">Meet <span class="text-brand-primary">Our Team</span></h2>
        <div class="mt-10 grid gap-6 md:grid-cols-3">@foreach (array_slice($members, 0, 6) as $m)@include('pages.partials.member', ['m' => $m, 'compact' => true])@endforeach</div>
        <p class="mt-8 text-center"><a href="{{ route('pages.show', 'travel-agents') }}" class="font-semibold text-brand-primary underline">Meet the whole team</a></p>
    </div></section>
    @endif
@break

{{-- TESTIMONIALS --}}
@case('testimonial')
    <x-page-hero :title="$page->h1 ?: $page->title" variant="title" :photo="$hero" :quiz-steps="$quizSteps" />
    <x-trust-band :items="[['bus', 'Safety First', 'Your safety is our top priority. We ensure all our tours follow the highest safety standards.'], ['badge', 'Certified Guides', 'Our guides are trained and certified in first aid and safety protocols.'], ['coin', 'Best Deals', 'Packages that are budget friendly and fun filled, so you enjoy every moment.']]" />
    <section class="bg-brand-grey py-14 lg:py-20"><div class="mx-auto max-w-[1280px] px-4 text-center lg:px-14">
        <h2 class="text-4xl sm:text-5xl">What Our Customers Are Saying</h2>
        <div class="mx-auto mt-8 inline-block rounded border-t-4 border-gray-700 bg-white px-6 py-4 text-left shadow-md"><p class="text-xs font-bold text-gray-600">Google Rating</p><p class="flex items-center gap-2"><span class="text-2xl font-bold text-brand-navy">4.8</span><span class="flex text-brand-gold" aria-hidden="true">@for ($i = 0; $i < 5; $i++)<x-icon name="star" class="h-4 w-4" />@endfor</span></p><p class="text-[10px] text-gray-600">See all our reviews</p></div>
        <div class="mt-10 grid gap-8 md:grid-cols-3">
            @foreach ($testimonials as $t)
                <figure class="px-2"><span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-brand-primary text-lg font-semibold text-white" aria-hidden="true">{{ collect(explode(' ', $t->name))->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->implode('') }}</span><figcaption class="mt-2 text-sm text-gray-700">{{ $t->name }}</figcaption><p class="mt-2 flex justify-center text-[#e6a23c]" role="img" aria-label="5 out of 5 stars">@for ($i = 0; $i < 5; $i++)<x-icon name="star" class="h-4 w-4" />@endfor</p><p class="mt-2 text-xs text-gray-700">{{ $t->location }}</p><blockquote class="mt-3 text-[15px] leading-relaxed text-gray-700">“{{ $t->quote }}”</blockquote></figure>
            @endforeach
        </div>
        <p class="mt-6 text-xs text-brand-ink/80">[CONFIRM: reviews are verified and genuine before launch]</p>
    </div></section>
@break

{{-- TEAM --}}
@case('travel-agents')
    <x-page-hero :title="$page->h1 ?: $page->title" variant="title" :photo="$hero" :quiz-steps="$quizSteps" />
    <section class="bg-white py-14 lg:py-20"><div class="mx-auto max-w-[1100px] px-4">
        <h2 class="text-center text-4xl sm:text-5xl">Travel <span class="text-brand-sky">Agents</span></h2>
        <p class="mt-3 text-center">Always near you</p>
        <div class="mt-10 grid gap-6 md:grid-cols-2">
            @forelse ($members as $m)@include('pages.partials.member', ['m' => $m, 'compact' => false])@empty<p class="md:col-span-2 text-center text-sm">[CONFIRM: team members, supply names, roles and bios via the import or Admin → Pages]</p>@endforelse
        </div>
        @if ($page->body)<div class="mt-10 {{ $prose }}">{!! $page->body !!}</div>@endif
    </div></section>
@break

{{-- FAQS --}}
@case('faqs')
    <x-page-hero :title="$page->h1 ?: $page->title" variant="find" :photo="$hero" :quiz-steps="$quizSteps" />
    <x-trust-band :items="[['bus', 'Safety First', 'Your safety is our top priority. We ensure all our tours follow the highest safety standards.'], ['badge', 'Certified Guides', 'Our guides are trained and certified in first aid and safety protocols.'], ['coin', 'Best Deals', 'Packages that are budget friendly and fun filled, so you enjoy every moment.']]" />
    <section class="bg-brand-grey py-14"><div class="mx-auto max-w-5xl px-4">
        <h2 class="text-center text-3xl sm:text-5xl">Frequently Asked Questions (FAQs)</h2>
        <div class="mt-5 text-lg leading-relaxed text-brand-ink">{!! $page->body !!}</div>
        <div class="mt-8 space-y-3">
            @foreach ($faqs as $faq)<div class="rounded-lg border border-brand-tint-2 bg-white px-5"><x-faq-item :question="($loop->iteration).'. '.$faq->question">{{ $faq->answer }}</x-faq-item></div>@endforeach
        </div>
    </div></section>
@break

{{-- CONTACT --}}
@case('contact-us')
    <x-page-hero :title="$page->h1 ?: $page->title" variant="plain" :photo="$hero" />
    <section class="bg-white py-14"><div class="mx-auto grid max-w-[1280px] gap-10 px-4 lg:grid-cols-2 lg:px-[60px]">
        <div><x-enquiry-form form-name="contact" :extras="true" /></div>
        <div>
            <h2 class="text-3xl text-brand-primary sm:text-4xl">Contact Information</h2>
            @if ($page->body)<div class="mt-4 {{ $prose }}">{!! $page->body !!}</div>@endif
            <dl class="mt-5 space-y-4">
                @foreach ([['Email:', $site['email'], 'mailto:'.$site['email']], ['Telephone:', $site['phone'], 'tel:'.$site['phone_href']], ['Location:', $site['address'], null]] as [$label, $value, $href])
                    <div class="rounded-lg bg-brand-tint p-4 shadow-sm"><dt class="font-semibold text-brand-primary">{{ $label }}</dt><dd class="font-semibold text-brand-primary">@if ($href)<a href="{{ $href }}" class="hover:underline">{{ $value }}</a>@else{{ $value }}@endif</dd></div>
                @endforeach
            </dl>
        </div>
    </div></section>
@break

{{-- TERMS / PRIVACY and any other page --}}
@default
    <x-page-hero :title="$page->h1 ?: $page->title" variant="plain" :photo="$hero" :subtitle="$page->terms_version ? 'Version: '.$page->terms_version : null" />
    <section class="bg-white py-14"><div class="mx-auto max-w-[1100px] px-4 {{ $prose }}">{!! $page->body !!}</div></section>
@endswitch

@push('head')
@include('partials.breadcrumbs', ['crumbs' => [['Home', route('home')], [$page->title, url()->current()]]])
@endpush
@endsection
