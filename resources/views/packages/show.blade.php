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
<section class="relative isolate overflow-hidden bg-brand-navy pb-24 pt-14 text-center text-white">
    <x-package-image :package="$package" alt="" :eager="true" sizes="100vw" class="absolute inset-0 -z-20 h-full w-full" aria-hidden="true" />
    <div class="absolute inset-0 -z-10 bg-brand-navy/45"></div>
    <div class="mx-auto max-w-4xl px-4">
        <nav aria-label="Breadcrumb" class="mb-3 text-xs text-white/80"><a href="{{ route('home') }}" class="underline">Home</a> / <a href="{{ route('tour-types.show', $package->tourType->slug) }}" class="underline">{{ $package->tourType->name }}</a></nav>
        <h1 class="font-display text-4xl font-semibold !text-white sm:text-5xl">{{ $package->title }}</h1>
        <a href="{{ route('pages.show', 'contact-us') }}" x-data @click.prevent="{{ $quote }}" class="mt-5 inline-block rounded-full bg-brand-cta px-10 py-3 text-lg font-medium text-white hover:brightness-110">Get a Quote</a>
        @if ($package->nights)<p class="mt-5 inline-flex items-center gap-2 text-xl font-semibold text-brand-gold"><x-icon name="pin" class="h-5 w-5" />{{ $package->nights }} Nights Trip</p>@endif
        @if ($package->review_count)
            <div class="mx-auto mt-4 w-fit rounded bg-white px-8 py-3 text-brand-navy shadow">
                <span class="flex justify-center text-brand-gold" role="img" aria-label="5 out of 5 stars">@for ($i = 0; $i < 5; $i++)<x-icon name="star" class="h-3 w-3" />@endfor</span>
                <p class="text-sm font-medium">Excellent • {{ $package->review_count }} Reviews</p>
            </div>
        @endif
    </div>
</section>

<div class="bg-brand-navy pb-16">
    <div class="relative z-10 mx-auto -mt-14 max-w-[1000px] space-y-4 px-3">

        {{-- PACKAGE INCLUDES + SPECIAL OFFER --}}
        <section class="rounded-2xl bg-white p-6 sm:p-10">
            <h2 class="text-center text-2xl uppercase text-brand-ink sm:text-3xl">Package Includes</h2>
            @if ($includes)
                <ul class="mt-6 grid gap-x-10 gap-y-3 text-sm sm:grid-cols-2">@foreach ($includes as $inc)<li class="flex items-start gap-3"><x-icon name="check" class="mt-0.5 h-5 w-5 shrink-0 rounded-full bg-brand-primary p-1 text-white" />{{ $inc }}</li>@endforeach</ul>
            @else
                <p class="mt-6 rounded bg-brand-tint p-4 text-sm">[CONFIRM: add the inclusions in Admin → Packages, or run the WordPress import.]</p>
            @endif

            <div class="mt-8 grid items-center gap-6 rounded-xl border border-brand-primary/40 bg-brand-tint p-6 sm:grid-cols-2">
                <div>
                    <p class="text-center text-xl font-bold text-brand-primary sm:text-left">SPECIAL OFFER</p>
                    <h3 class="mt-3 text-2xl text-brand-ink">Book with Confidence</h3>
                    <ul class="mt-4 space-y-3 text-[17px] text-brand-navy">
                        @foreach ([['map', 'Local Guides'], ['star', '[CONFIRM: rating] Star Rated on Google'], ['bus', 'Guaranteed Departures [CONFIRM]'], ['badge', 'Expertly Designed Itineraries']] as [$ic, $lb])
                            <li class="flex items-center gap-3"><x-icon :name="$ic" class="h-6 w-6 text-brand-primary" />{{ $lb }}</li>
                        @endforeach
                    </ul>
                </div>
                <div class="text-center">
                    @if ($package->price_from)
                        <div class="relative mx-auto h-[190px] w-[170px] text-white" aria-label="From ${{ number_format($package->price_from) }}">
                            <div class="absolute bottom-0 left-4 h-16 w-12 rotate-[18deg] bg-brand-cta [clip-path:polygon(0_0,100%_0,100%_100%,50%_75%,0_100%)]"></div>
                            <div class="absolute bottom-0 right-4 h-16 w-12 -rotate-[18deg] bg-brand-cta [clip-path:polygon(0_0,100%_0,100%_100%,50%_75%,0_100%)]"></div>
                            <div class="absolute inset-x-0 top-0 flex h-[160px] flex-col items-center justify-center bg-brand-cta leading-tight [clip-path:polygon(25%_0,75%_0,100%_50%,75%_100%,25%_100%,0_50%)]">
                                @if ($package->price_was)<span class="text-sm line-through">${{ number_format($package->price_was) }}</span>@endif
                                <span class="text-xl font-semibold">From</span><span class="text-3xl font-bold">${{ number_format($package->price_from) }}</span>
                            </div>
                        </div>
                    @else
                        <p class="text-sm">[CONFIRM: price]</p>
                    @endif
                    <a href="{{ route('pages.show', 'contact-us') }}" x-data @click.prevent="{{ $quote }}" class="mt-2 inline-block rounded-lg bg-brand-primary px-8 py-3 text-lg font-semibold text-white hover:brightness-110">Check Availability</a>
                </div>
            </div>
        </section>

        {{-- DETAILED ITINERARY --}}
        <section class="rounded-2xl bg-white p-6 sm:p-10">
            <h2 class="text-center text-2xl text-brand-ink sm:text-3xl">Detailed Itinerary</h2>
            @if ($package->summary)<p class="mt-5 leading-relaxed text-brand-ink">{{ $package->summary }}</p>@endif
            @if ($package->description)<div class="prose-content mt-4 space-y-3 leading-relaxed text-brand-ink [&_h2]:text-2xl [&_h3]:text-xl [&_ul]:list-disc [&_ul]:pl-6">{!! $package->description !!}</div>@endif
            <div class="relative mt-5 overflow-hidden rounded-3xl">
                <x-package-image :package="$package" sizes="(min-width:1024px) 900px, 100vw" class="aspect-[2/1] w-full" />
                <div class="absolute inset-x-0 bottom-0 flex items-center gap-3 bg-gradient-to-t from-black/70 to-transparent p-6 text-white">
                    <x-icon name="pin" class="h-9 w-9" /><div><p class="text-xl font-semibold">{{ $package->title }}</p>@if ($package->nights)<p class="font-semibold">({{ $package->nights }} Nights Tour)</p>@endif</div>
                </div>
            </div>
            @if ($package->price_from)
                <p class="mt-5 flex items-center gap-3"><x-icon name="coin" class="h-9 w-9 text-brand-cta" /><span><span class="block text-xs text-gray-600">From</span><span class="font-display text-3xl font-bold text-brand-ink">${{ number_format($package->price_from) }}</span></span></p>
            @endif
            <hr class="my-6 border-gray-300">
            <div class="space-y-3">
                @forelse ($days as $d)
                    <div x-data="{ open: false }" class="border border-brand-primary/30 bg-brand-tint-2">
                        <h3><button type="button" @click="open = !open" :aria-expanded="open" class="flex w-full items-center justify-between px-4 py-3 text-left text-[15px] font-bold uppercase text-brand-primary"><span>Day {{ $d['day'] ?? $loop->iteration }}: {{ $d['title'] ?? '' }}</span><x-icon name="chevron-down" class="h-4 w-4 transition" x-bind:class="open ? 'rotate-180' : ''" /></button></h3>
                        <div x-show="open" x-cloak class="bg-white px-4 py-3 text-sm">{{ $d['body'] ?? '' }}</div>
                    </div>
                @empty
                    <p class="rounded bg-brand-tint p-4 text-sm">[CONFIRM: day-by-day itinerary: add it in Admin → Packages, or run the WordPress import.]</p>
                @endforelse
            </div>
        </section>

        {{-- HIGHLIGHTS / EXCLUSIONS / FAQS: blue accordions --}}
        <section class="space-y-2 rounded-2xl bg-white p-6 sm:p-8">
            @foreach ([['Tour Highlights', $package->highlights ?: [], 'list'], ['Map', $package->maps->all(), 'map'], ['Not Included', $package->exclusions ?: [], 'list'], ['Package FAQs', $package->faqs ?: [], 'faq']] as [$label, $items, $kind])
                @continue(empty($items))
                <div x-data="{ open: false }" class="overflow-hidden rounded-xl bg-brand-primary text-white">
                    <h3><button type="button" @click="open = !open" :aria-expanded="open" class="flex w-full items-center justify-between px-5 py-4 text-left text-lg font-semibold !text-white"><span>{{ $label }}</span><span class="flex h-8 w-8 items-center justify-center rounded-full bg-white text-brand-primary"><x-icon name="arrow-right" class="h-4 w-4 transition" x-bind:class="open ? 'rotate-90' : ''" /></span></button></h3>
                    <div x-show="open" x-cloak class="bg-white px-5 py-4 text-sm text-brand-ink">
                        @if ($kind === 'map')@foreach ($items as $m)<img src="{{ asset('storage/'.$m->src(1600)) }}" srcset="{{ $m->srcset() }}" sizes="(min-width:1024px) 900px, 100vw" width="{{ $m->width }}" height="{{ $m->height }}" alt="{{ $m->alt }}" loading="lazy" class="mx-auto mb-3 h-auto w-full max-w-xl rounded">@endforeach
                        @elseif ($kind === 'list')<ul class="list-disc space-y-1 pl-5">@foreach ($items as $it)<li>{{ $it }}</li>@endforeach</ul>
                        @else @foreach ($items as $f)<p class="mb-2"><strong>{{ $f['question'] }}</strong><br>{{ $f['answer'] }}</p>@endforeach @endif
                    </div>
                </div>
            @endforeach
        </section>

        {{-- ENQUIRE NOW --}}
        <section class="mx-auto max-w-[820px] rounded-2xl bg-white p-6 sm:p-10" id="enquire">
            <h2 class="text-center text-3xl text-brand-ink">Enquire Now!</h2>
            <p class="mb-6 mt-2 text-center">Check availability and start your booking…</p>
            <x-enquiry-form form-name="package_quote" :package="$package" :extras="true" />
        </section>
    </div>
</div>

@push('head')
@include('partials.breadcrumbs', ['crumbs' => [['Home', route('home')], [$package->tourType->name, route('tour-types.show', $package->tourType->slug)], [$package->title, url()->current()]]])
<script type="application/ld+json">
{!! json_encode(['@context' => 'https://schema.org', '@type' => 'TouristTrip', 'name' => $package->title, 'description' => $package->summary ?: $package->title, 'touristType' => $package->tourType->name], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
</script>
@endpush
@endsection
