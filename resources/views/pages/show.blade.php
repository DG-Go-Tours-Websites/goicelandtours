@extends('layouts.app')
{{-- One template per inner page, laid out like the reference. Body text comes from the page record (Admin → Pages) / the WordPress import. --}}
@section('content')
@php
    $slug = $page->slug;
    $prose = 'space-y-4 text-[17px] leading-relaxed [&_h2]:mt-8 [&_h2]:text-3xl [&_h2]:text-brand-primary [&_h3]:mt-6 [&_h3]:text-xl [&_h3]:text-brand-primary [&_ul]:list-disc [&_ul]:pl-6 [&_ol]:list-decimal [&_ol]:pl-6 [&_a]:text-brand-cta [&_a]:underline';
    $hero = ['about-us' => 'aurora', 'testimonial' => 'skogafoss', 'travel-agents' => 'skogafoss', 'faqs' => 'skogafoss', 'contact-us' => 'skogafoss', 'terms-and-conditions' => 'reynisfjara', 'privacy-policy' => 'reynisfjara'][$slug] ?? 'ringroad';
@endphp

@switch($slug)

{{-- ABOUT US --}}
@case('about-us')
    <x-page-hero :title="$page->h1 ?: $page->title" variant="title" :photo="$hero" :image="$page->sections['hero'] ?? null" :quiz-steps="$quizSteps" />
    <x-trust-band :swipe="true" />
    @php [$aboutText, $aboutWhy] = array_pad(explode('<h3', (string) $page->body, 2), 2, null); @endphp
    <section class="bg-white py-[50px] lg:py-[90px] max-md:pb-0">
        <div class="mx-auto grid max-w-site items-start gap-10 px-4 lg:grid-cols-2 lg:px-[60px]">
            <div><h2 class="text-[32px] leading-[42px] lg:text-[48px] lg:leading-[62px]">About <span class="text-brand-primary">Us</span></h2>@if (! empty($page->sections['image']))<x-ref-image :path="$page->sections['image']" sizes="100vw" class="mt-5 aspect-[2/1] w-full rounded-lg md:hidden" aria-hidden="true" />@endif<div class="mt-[22px] space-y-3.5 text-[16px] font-medium leading-[26px] text-[#323232] lg:text-[20px] lg:leading-8 [&_h3]:mt-8 [&_h3]:text-[28px] [&_h3]:font-semibold [&_h3]:leading-[40px] [&_h3]:text-brand-primary lg:[&_h3]:text-[40px] lg:[&_h3]:leading-[62px] [&_li]:font-light [&_strong]:font-normal [&_ul]:list-disc [&_ul]:pl-6">{!! $aboutText !!}@if ($aboutWhy !== null)<div class="space-y-3.5 max-md:-mx-4 max-md:!mt-8 max-md:bg-brand-primary max-md:px-6 max-md:py-10 max-md:text-[14px] max-md:leading-[22px] max-md:text-white max-md:[&_h3]:!mt-0 max-md:[&_h3]:!text-white max-md:[&_ul]:list-none max-md:[&_ul]:space-y-4 max-md:[&_ul]:pl-0 max-md:[&_li]:before:mr-2 max-md:[&_li]:before:content-['✔'] max-md:[&_strong]:font-semibold">@if (! empty($page->sections['team_banner']))<x-ref-image :path="$page->sections['team_banner']" sizes="100vw" class="-mx-6 -mt-10 mb-8 aspect-[13/10] w-[calc(100%+3rem)] max-w-none md:hidden" aria-hidden="true" />@endif<h3{!! $aboutWhy !!}</div>@endif</div></div>
            @if (! empty($page->sections['image']))<x-ref-image :path="$page->sections['image']" alt="Go Iceland Tours" sizes="(min-width:1024px) 560px, 100vw" class="h-auto w-full rounded-lg max-md:hidden" />@else<x-photo key="aurora" sizes="(min-width:1024px) 560px, 100vw" class="aspect-[4/3] w-full rounded-lg" />@endif
        </div>
    </section>
    @if (! empty($page->sections['team']))
    <section class="relative isolate overflow-hidden bg-brand-navy py-[50px] lg:py-[90px] text-center max-md:hidden">
        @if (! empty($page->sections['team_banner']))<x-ref-image :path="$page->sections['team_banner']" class="absolute inset-0 -z-20 h-full w-full" aria-hidden="true" /><div class="absolute inset-0 -z-10 bg-brand-navy/60"></div>@endif
        <h2 class="t-h2 !text-white">Meet Our Team</h2>
    </section>
    <section class="bg-brand-grey py-[50px] lg:py-[90px]"><div class="mx-auto max-w-site px-4 lg:px-[60px]">
        <h2 class="mb-6 text-center text-[35px] leading-[44px] md:hidden">Meet <span class="block text-brand-primary">Our Team</span></h2>
        <div class="m-swipe grid gap-6 [--m-w:100%] [--m-gap:2rem] md:grid-cols-2 lg:grid-cols-3" x-data x-dots>@foreach ($page->sections['team'] as $m)@include('pages.partials.member', ['m' => $m, 'compact' => true])@endforeach</div>
        <p class="mt-8 text-center"><a href="{{ route('pages.show', 'travel-agents') }}" class="font-semibold text-brand-primary underline">Meet the whole team</a></p>
    </div></section>
    @endif
    @include('partials.reviews')
    @include('partials.insider-guide')
@break

{{-- TESTIMONIALS --}}
@case('testimonial')
    <x-page-hero :title="$page->h1 ?: $page->title" variant="title" :photo="$hero" :image="$page->sections['hero'] ?? null" :quiz-steps="$quizSteps" />
    <x-trust-band :items="[['bus', 'Safety First', 'Your safety is our top priority. We ensure that all our tours adhere to the highest safety standards.'], ['badge', 'Certified Guides', 'Our guides are fully trained and certified in first aid and safety protocols.'], ['coin', 'Best Deals', 'Our packages are pocket friendly and fun filled. We ensure that you enjoy every moment.']]" />
    <section class="bg-brand-grey py-[50px] lg:py-[90px]"><div class="mx-auto max-w-site px-4 text-center lg:px-14">
        <h2 class="text-4xl sm:text-5xl">What Our Customers Are Saying</h2>
        <div class="mx-auto mt-8 inline-block rounded border-t-4 border-gray-700 bg-white px-6 py-4 text-left shadow-md"><p class="text-xs font-bold text-gray-600">Google Rating</p><p class="flex items-center gap-2"><span class="text-2xl font-bold text-brand-navy">4.8</span><span class="flex text-brand-gold" aria-hidden="true">@for ($i = 0; $i < 5; $i++)<x-icon name="star" class="h-4 w-4" />@endfor</span></p><p class="text-[10px] text-gray-600">See all our reviews</p></div>
        <div class="m-swipe mt-10 grid gap-8 [--m-w:100%] [--m-gap:2rem] md:grid-cols-3" x-data x-dots>
            @foreach ($testimonials as $t)
                <figure class="px-2"><x-avatar :testimonial="$t" /><figcaption class="mt-2 text-sm text-gray-700">{{ $t->name }}</figcaption><p class="mt-2 flex justify-center text-[#e6a23c]" role="img" aria-label="5 out of 5 stars">@for ($i = 0; $i < 5; $i++)<x-icon name="star" class="h-4 w-4" />@endfor</p><p class="mt-2 text-xs text-gray-700">{{ $t->location }}</p><blockquote class="mt-3 text-[15px] leading-relaxed text-gray-700">“{{ $t->quote }}”</blockquote></figure>
            @endforeach
        </div>
    </div></section>
    @include('partials.support-icons')
@break

{{-- TEAM --}}
@case('travel-agents')
    <x-page-hero :title="$page->h1 ?: $page->title" variant="title" :photo="$hero" :image="$page->sections['hero'] ?? null" :quiz-steps="$quizSteps" />
    <section class="bg-white py-[50px] lg:py-[90px]"><div class="mx-auto max-w-site px-4 lg:px-[60px]">
        <h2 class="text-center text-4xl sm:text-5xl">Travel <span class="text-brand-sky">Agents</span></h2>
        <p class="mt-3 text-center">Always near you</p>
        <div class="mt-10 grid gap-6 md:grid-cols-2">
            @forelse ($members as $m)@include('pages.partials.member', ['m' => $m, 'compact' => false])@empty<p class="md:col-span-2 text-center text-sm">Our team details are coming soon.</p>@endforelse
        </div>
        @if ($page->body)<div class="mt-10 {{ $prose }}">{!! $page->body !!}</div>@endif
    </div></section>
    @if ($contact = $page->sections['contact'] ?? null)
    <section class="bg-brand-tint py-[50px] lg:py-[90px] text-center"><div class="mx-auto max-w-4xl px-4">
        <h2 class="text-3xl sm:text-4xl">{{ $contact['title'] }}</h2>
        @foreach ($contact['paragraphs'] as $p)<p class="mt-4 text-[17px] leading-relaxed">{{ $p }}</p>@endforeach
        <a href="{{ route('pages.show', 'contact-us') }}" x-data @click.prevent="$dispatch('open-enquiry', { form: 'header_modal' })" class="mt-7 inline-block rounded max-md:rounded-full bg-brand-cta px-12 py-4 text-lg font-bold text-white hover:brightness-110">{{ $contact['button'] }}</a>
    </div></section>
    @endif
@break

{{-- FAQS --}}
@case('faqs')
    <x-page-hero :title="$page->h1 ?: $page->title" variant="find" :photo="$hero" :image="$page->sections['hero'] ?? null" :quiz-steps="$quizSteps" />
    <x-trust-band :items="[['bus', 'Safety First', 'Your safety is our top priority. We ensure that all our tours adhere to the highest safety standards.'], ['badge', 'Certified Guides', 'Our guides are fully trained and certified in first aid and safety protocols.'], ['coin', 'Best Deals', 'Our packages are pocket friendly and fun filled. We ensure that you enjoy every moment.']]" />
    <section class="bg-brand-grey py-[50px] lg:py-[90px]"><div class="mx-auto max-w-site px-4 lg:px-[60px]">
        <h2 class="text-center text-3xl sm:text-5xl">Frequently Asked Questions (FAQs)</h2>
        <div class="mt-5 text-lg leading-relaxed text-brand-ink max-md:text-center max-md:text-[14px]">{!! $page->body !!}</div>
        <div class="mt-8 space-y-3 max-md:[&_button]:text-[18px] max-md:[&_button]:font-semibold" x-data="{ all: false }">
            @foreach ($faqs as $faq)<div class="rounded-lg border border-brand-tint-2 bg-white px-5" @if ($loop->index >= 9) :class="all || 'max-md:hidden'" @endif><x-faq-item :question="($loop->iteration).'. '.$faq->question" :phone-open="$loop->first">{{ $faq->answer }}</x-faq-item></div>@endforeach
            @if ($faqs->count() > 9)<p class="text-center md:hidden" x-show="! all"><button type="button" @click="all = true" class="rounded bg-brand-primary px-5 py-2.5 uppercase text-white">Load more</button></p>@endif
        </div>
    </div></section>
    @include('partials.reviews')
    @include('partials.support-icons')
@break

{{-- CONTACT --}}
@case('contact-us')
    <x-page-hero :title="$page->h1 ?: $page->title" variant="plain" :photo="$hero" :image="$page->sections['hero'] ?? null" />
    <section class="bg-white py-[50px] lg:py-[90px]"><div class="mx-auto grid max-w-site gap-10 px-4 lg:grid-cols-2 lg:px-[60px]">
        <div><x-enquiry-form form-name="contact" layout="contact" /></div>
        <div>
            <h2 class="text-3xl text-brand-primary sm:text-4xl">Contact Information</h2>
            @if ($page->body)<div class="mt-4 {{ $prose }}">{!! $page->body !!}</div>@endif
            <dl class="mt-5 space-y-4">
                @foreach ([['Email:', $site['email'], 'mailto:'.$site['email']], ['Telephone:', $site['phone'], 'tel:'.$site['phone_href']], ['Location:', $site['address'], null]] as [$label, $value, $href])
                    <div class="rounded-lg bg-brand-tint p-4 shadow-sm"><dt class="font-semibold text-brand-primary">{{ $label }}</dt><dd class="font-semibold text-brand-primary">@if ($href)<a href="{{ $href }}" class="hover:underline">{{ $value }}</a>@else{{ $value }}@endif</dd></div>
                @endforeach
            </dl>
            <h2 class="mt-8 text-[19px]"><a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($site['address']) }}" target="_blank" rel="noopener" class="hover:text-brand-primary">Find Us on <span class="text-brand-primary underline">Google Maps</span></a></h2>
        </div>
    </div></section>
@break

{{-- TRAVEL GUIDE INDEX --}}
@case('travel-guide')
    <x-page-hero :title="$page->title" variant="plain" :image="\App\Support\Reference::image('guide-hero')" />
    <x-trust-band :swipe="true" />
    <section class="bg-white py-[50px] lg:py-[90px]"><div class="mx-auto max-w-site px-4 lg:px-[60px]">
        <h2 class="text-center text-3xl sm:text-5xl">Get Deep Insights About Iceland</h2>
        <div class="mt-4 text-center {{ $prose }}">{!! $page->body !!}</div>
        @foreach ($page->sections['groups'] ?? [] as $heading => $cards)
            <h2 class="mt-12 text-2xl sm:text-3xl">{{ $heading }}</h2>
            <div class="mt-6 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($cards as $card)
                    <a href="{{ route('guides.show', $card['slug']) }}" class="relative block overflow-hidden rounded-lg bg-white shadow-md">
                        @if ($card['image'])<x-ref-image :path="$card['image']" sizes="(min-width:1024px) 420px, 100vw" class="aspect-[11/10] w-full md:aspect-[16/10]" />@endif
                        <h3 class="p-5 text-lg max-md:absolute max-md:inset-x-0 max-md:bottom-0 max-md:bg-gradient-to-t max-md:from-black/80 max-md:to-transparent max-md:pt-14 max-md:!text-white">{{ $card['title'] }}</h3>
                    </a>
                @endforeach
            </div>
        @endforeach
    </div></section>
    @include('partials.blog-list-phone')
    <div class="max-md:hidden">@include('partials.insider-guide')</div>
    @include('partials.reviews')
    @include('partials.support-icons')
@break

{{-- TERMS / PRIVACY and any other page --}}
@default
    <x-page-hero :title="$page->h1 ?: $page->title" variant="plain" :photo="$hero" :image="$page->sections['hero'] ?? null" :subtitle="null" />
    <section class="bg-white py-[50px] lg:py-[90px]"><div class="mx-auto max-w-site px-4 lg:px-[60px] {{ $prose }} max-md:text-[18px] max-md:[&_h2]:text-[25px]">{!! $page->body !!}</div></section>
@endswitch

@push('head')
@include('partials.breadcrumbs', ['crumbs' => [['Home', route('home')], [$page->title, url()->current()]]])
@endpush
@endsection
