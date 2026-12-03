@extends('layouts.app')
{{--
    Package detail page, laid out like the reference: photo hero, "Package includes" card, special-offer box with the
    price ribbon, itinerary accordion, highlights accordions and an enquiry form on a navy page.
    Content comes from the package record (Admin → Packages) or the WordPress import.
--}}
@section('content')
@php
    $quote = "\$dispatch('open-enquiry', { form: 'package_quote', packageId: {$package->id}, title: 'Get a Quote: ".addslashes($package->title)."' })";
    $includes = $package->inclusions ?: [];
    $days = $package->itinerary ?: [];
@endphp

{{-- HERO --}}
<section class="relative isolate overflow-hidden bg-brand-navy pb-[110px] pt-24 text-center text-white md:pt-32 lg:pb-[168px] lg:pt-[152px]">
    <x-package-image :package="$package" alt="" :eager="true" sizes="100vw" class="absolute inset-0 -z-20 h-full w-full" aria-hidden="true" />
    <div class="hero-shade absolute inset-0 -z-10"></div>
    <div class="mx-auto max-w-site px-4 lg:px-[60px]">
        <nav aria-label="Breadcrumb" class="sr-only"><a href="{{ route('home') }}" class="underline">Home</a> / <a href="{{ route('tour-types.show', $package->tourType->slug) }}" class="underline">{{ $package->tourType->name }}</a></nav>
        <h1 class="text-[40px] font-semibold leading-[52px] !text-white lg:text-[55px] lg:leading-[72px]">{{ $package->title }}</h1>
        <a href="{{ route('pages.show', 'contact-us') }}" x-data @click.prevent="{{ $quote }}" class="mt-9 inline-block rounded-[32px] bg-brand-cta px-[60px] py-[15px] text-[20px] font-medium leading-[30px] text-white lg:text-[24px] hover:brightness-110">Get a Quote</a>
        @if ($package->nights)<p class="mt-9 flex items-center justify-center gap-2 lg:mt-[27px] text-[25px] font-semibold leading-[38px] text-[#fbbc05]"><x-icon name="pin" class="h-5 w-5" />{{ $package->nights }} Nights Trip</p>@endif
        <div class="mx-auto mt-4 w-fit rounded-md bg-brand-tint px-8 py-3 text-brand-navy shadow lg:mt-14 lg:px-11">
            <span class="flex justify-center text-brand-gold" role="img" aria-label="5 out of 5 stars">@for ($i = 0; $i < 5; $i++)<x-icon name="star" class="h-3 w-3" />@endfor</span>
            <img src="{{ asset('images/ref/home/google-word.webp') }}" alt="Google" width="96" height="33" class="mx-auto my-1 h-8 w-auto">
            <p class="font-panel text-[19px] font-semibold leading-7">Excellent{{ \App\Support\GoogleReviews::count() ? ' • '.number_format(\App\Support\GoogleReviews::count()).'+ Reviews' : '' }}</p>
        </div>
    </div>
</section>

<div class="bg-brand-navy pb-16 lg:pb-[90px]">
    <div class="relative z-10 mx-auto -mt-14 max-w-[1390px] space-y-4 px-3 lg:space-y-6 lg:px-0">

        {{-- PACKAGE INCLUDES + SPECIAL OFFER --}}
        <section class="rounded-2xl bg-white p-6 sm:p-10 lg:px-[60px] lg:pb-10 lg:pt-[60px]">
            <h2 class="text-center text-[30px] font-semibold uppercase leading-9 !text-black lg:text-[35px]">Package Includes</h2>
            @if ($includes)
                <ul class="mt-6 grid gap-x-10 gap-y-[15px] lg:mt-[34px] lg:gap-x-[30px] font-system text-[16px] font-semibold leading-[21px] text-[#011221] sm:grid-cols-2">@foreach ($includes as $inc)<li class="flex items-start gap-3"><x-icon name="check" class="mt-0.5 h-5 w-5 shrink-0 rounded-full bg-brand-primary p-1 text-white" />{{ $inc }}</li>@endforeach</ul>
            @else
                <p class="mt-6 text-center text-sm">Ask us for the full list of what is included.</p>
            @endif

            <div class="mt-8 grid items-center gap-6 rounded-xl border border-brand-primary/60 bg-brand-tint p-6 sm:grid-cols-2 lg:mt-[60px] lg:items-start lg:px-[31px] lg:pb-8 lg:pt-5">
                <p class="flex items-center justify-center gap-1 text-[28px] font-bold leading-[46px] text-brand-primary sm:col-span-2"><img src="{{ asset('images/ref/home/package-fire.webp') }}" alt="" class="h-7 w-auto">SPECIAL OFFER<img src="{{ asset('images/ref/home/package-bolt.webp') }}" alt="" class="h-7 w-auto"></p>
                <div>
                    <h3 class="mt-5 lg:-mt-2.5 text-[30px] leading-[44px] !text-black lg:text-[34px] lg:leading-[54px]">Book with Confidence</h3>
                    <ul class="mt-5 text-[22px] font-medium leading-[29px] text-brand-navy lg:leading-[54px]">
                        @foreach ([['map', 'Local Guides'], ['star', '4.8 Star Rated on Google'], ['bus', 'Guaranteed Departures'], ['badge', 'Expertly Designed Itineraries']] as [$ic, $lb])
                            <li class="flex items-center gap-3"><x-icon :name="$ic" class="h-6 w-6 text-brand-primary [stroke-width:2.4]" />{{ $lb }}</li>
                        @endforeach
                    </ul>
                </div>
                <div class="text-center lg:-mt-10">
                    @if ($package->price_from)
                        {{-- Price ribbon: the reference's artwork --}}
                        <div class="mx-auto flex h-[246px] w-[200px] flex-col items-center bg-contain bg-center bg-no-repeat pt-[55px] text-white" style="background-image:url('{{ asset('images/ref/home/ribbon-package.webp') }}')" role="group" aria-label="Package price">
                            @if ($package->old_price)<span class="text-[20px] font-medium leading-[27px]">From: <s>${{ (int) $package->old_price }}</s></span>@else<span class="h-[14px]" aria-hidden="true"></span>@endif
                            <span class="text-[24px] font-bold leading-[37px]">{{ $package->old_price ? 'Now:' : 'From' }}</span>
                            <span class="text-[34px] font-bold leading-[37px]">${{ (int) $package->price_from }}</span>
                        </div>
                    @else
                        <p class="text-sm">Contact us for pricing</p>
                    @endif
                    <a href="{{ route('pages.show', 'contact-us') }}" x-data @click.prevent="{{ $quote }}" class="mt-2 inline-block rounded-2xl bg-brand-primary px-6 py-3 lg:mt-8 text-[18px] font-medium leading-6 text-white lg:text-[24px] hover:brightness-110">Check Availability</a>
                </div>
            </div>
        </section>

        {{-- DETAILED ITINERARY --}}
        <section class="rounded-2xl bg-white p-6 sm:p-10 lg:px-[60px] lg:pb-[78px] lg:pt-[60px]">
            <h2 class="text-center text-[30px] leading-[45px] !text-black lg:text-[40px] lg:leading-[60px]">Detailed Itinerary</h2>
            @if ($package->summary)<p class="mt-5 text-[18px] font-medium leading-[23px] text-[#05140b] max-md:text-center lg:text-[20px] lg:leading-8">{{ $package->summary }}</p>@endif
            @if ($package->description)<div class="prose-content mt-4 space-y-3 leading-relaxed text-brand-ink [&_h2]:text-2xl [&_h3]:text-xl [&_ul]:list-disc [&_ul]:pl-6">{!! $package->description !!}</div>@endif
            <div class="relative mt-5 overflow-hidden rounded-3xl">
                @if ($package->banner_image)<x-ref-image :path="$package->banner_image" :alt="$package->title" sizes="(min-width:1024px) 1200px, 100vw" class="aspect-[7/8] w-full md:aspect-[2/1] lg:aspect-[20/9]" />
                @else<x-package-image :package="$package" sizes="(min-width:1024px) 1200px, 100vw" class="aspect-[7/8] w-full md:aspect-[2/1] lg:aspect-[20/9]" />@endif
                <div class="absolute inset-x-0 bottom-0 flex items-center gap-3 bg-gradient-to-t from-black/70 to-transparent p-6 text-white lg:gap-[15px] lg:px-[30px] lg:pb-8">
                    <x-icon name="pin" class="h-9 w-9 lg:h-[50px] lg:w-[50px]" /><div><p class="text-[20px] font-semibold leading-7 lg:text-[30px] lg:leading-[43px]">{{ $package->title }}</p>@if ($package->nights)<p class="text-[18px] font-bold leading-[27px] lg:text-[25px] lg:leading-[38px]">({{ $package->nights }} Nights Tour)</p>@endif</div>
                </div>
            </div>
            @if ($package->price_from)
                <p class="mt-5 flex items-center gap-3 lg:mt-7 lg:gap-[15px]"><x-icon name="tag" class="h-9 w-9 -rotate-12 text-brand-cta [stroke-width:2.4] lg:h-[55px] lg:w-[55px]" /><span><span class="block text-[20px] font-bold leading-6 text-gray-600">From</span><span class="text-[35px] font-bold leading-[37px] text-brand-ink">${{ (int) $package->price_from }}</span></span></p>
            @endif
            <hr class="my-6 border-gray-300 lg:mb-[46px] lg:mt-[75px]">
            <div class="space-y-1.5">
                @forelse ($days as $d)
                    <div x-data="{ open: false }" class="bg-brand-tint-2">
                        <h3><button type="button" @click="open = !open" :aria-expanded="open" class="flex w-full items-center justify-between gap-3 px-4 py-5 text-left font-system text-[18px] font-bold leading-[22px] text-brand-primary lg:px-[21px] lg:py-[22px]"><span>Day {{ $d['day'] ?? $loop->iteration }}: {{ $d['title'] ?? '' }}</span><x-icon name="chevron-down" class="h-6 w-6 shrink-0 -rotate-90 transition" x-bind:class="open ? '!rotate-0' : ''" /></button></h3>
                        <div x-show="open" x-collapse x-cloak class="space-y-3 bg-white px-4 py-3 text-sm leading-relaxed">
                            @if (! empty($d['images']))<div class="grid gap-3 sm:grid-cols-2">@foreach ($d['images'] as $src)<img src="{{ asset($src) }}" alt="{{ $d['title'] ?? $package->title }}" width="800" height="450" loading="lazy" class="aspect-video w-full rounded object-cover">@endforeach</div>@endif
                            @foreach (array_filter(explode("\n\n", $d['body'] ?? '')) as $para)<p>{{ $para }}</p>@endforeach
                        </div>
                    </div>
                @empty
                    <p class="rounded bg-brand-tint p-4 text-sm">Ask us for the day-by-day itinerary.</p>
                @endforelse
            </div>
        </section>

        {{-- HIGHLIGHTS / EXCLUSIONS / FAQS: blue accordions --}}
        <section class="space-y-2 rounded-2xl bg-white p-6 sm:p-8 lg:space-y-3.5 lg:p-[60px]">
            @php
                $sections = array_merge(
                    [['Tour Highlights', $package->highlights ?: [], 'list']],
                    array_map(fn ($x) => [$x['title'], $x['items'], 'list'], $package->extra_sections ?: []),
                    [['Map', $package->maps->all(), 'map'], ['Not Included', $package->exclusions ?: [], 'list'], ['Package FAQs', $package->faqs ?: [], 'faq']],
                );
            @endphp
            @foreach ($sections as [$label, $items, $kind])
                @continue(empty($items))
                <div x-data="{ open: false }" class="overflow-hidden rounded-xl bg-brand-primary text-white">
                    <h3><button type="button" @click="open = !open" :aria-expanded="open" class="flex w-full items-center justify-between px-5 py-[18px] text-left text-[20px] font-bold leading-7 !text-white lg:px-[27px] lg:py-[22px] lg:text-[24px]"><span>{{ $label }}</span><span class="flex h-8 w-8 items-center justify-center rounded-full bg-white text-brand-primary"><x-icon name="arrow-right" class="h-4 w-4 transition" x-bind:class="open ? 'rotate-90' : ''" /></span></button></h3>
                    <div x-show="open" x-collapse x-cloak class="bg-white px-5 py-4 text-sm text-brand-ink">
                        @if ($kind === 'map')@foreach ($items as $m)<img src="{{ $m->full_url }}" srcset="{{ $m->srcset() }}" sizes="(min-width:1024px) 900px, 100vw" width="{{ $m->width }}" height="{{ $m->height }}" alt="{{ $m->alt }}" loading="lazy" class="mx-auto mb-3 h-auto w-full max-w-xl rounded">@endforeach
                        @elseif ($kind === 'list')<ul class="list-disc space-y-1 pl-5">@foreach ($items as $it)<li>{{ $it }}</li>@endforeach</ul>
                        @else @foreach ($items as $f)<p class="mb-2"><strong>{{ $f['question'] }}</strong><br>{{ $f['answer'] }}</p>@endforeach @endif
                    </div>
                </div>
            @endforeach
        </section>

        {{-- ENQUIRE NOW --}}
        <section class="rounded-2xl bg-white p-6 sm:p-10 lg:p-[60px]" id="enquire">
            <h2 class="text-center text-[25px] font-semibold leading-[38px] !text-black lg:text-[40px] lg:leading-[60px]">Enquire Now!</h2>
            <p class="mb-6 mt-5 text-center font-panel text-[22px] leading-[33px] text-black">Check availability and start your booking…</p>
            <div class="pkg-quote mx-auto max-w-[980px]"><x-enquiry-form form-name="package_quote" :package="$package" layout="quote" /></div>
        </section>
    </div>
</div>

@include('partials.reviews')
@include('partials.insider-guide')

@push('head')
@include('partials.breadcrumbs', ['crumbs' => [['Home', route('home')], [$package->tourType->name, route('tour-types.show', $package->tourType->slug)], [$package->title, url()->current()]]])
<script type="application/ld+json">
{!! json_encode(['@context' => 'https://schema.org', '@type' => 'TouristTrip', 'name' => $package->title, 'description' => $package->summary ?: $package->title, 'touristType' => $package->tourType->name], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
</script>
@endpush
@endsection
