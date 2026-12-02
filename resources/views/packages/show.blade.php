@extends('layouts.app')
@section('content')
<section class="bg-gradient-to-br from-brand-navy to-brand-primary py-12 text-white">
    <div class="mx-auto max-w-site px-4">
        <nav aria-label="Breadcrumb" class="text-sm text-white/80">
            <a href="{{ route('home') }}" class="underline">Home</a> /
            <a href="{{ route('tour-types.show', $package->tourType->slug) }}" class="underline">{{ $package->tourType->name }}</a>
        </nav>
        <h1 class="mt-3 text-3xl md:text-4xl font-semibold text-white">{{ $package->title }}</h1>
        <p class="mt-2 text-white/90">@if ($package->nights){{ $package->nights }} Nights · @endif{{ $package->tourType->name }}@if ($package->destination) · {{ $package->destination->name }}@endif</p>
    </div>
</section>
<section class="py-12">
    <div class="mx-auto max-w-site px-4 grid gap-10 lg:grid-cols-3">
        <div class="lg:col-span-2 space-y-8">
            <x-photo :key="$package->photo_key" :eager="true" sizes="(min-width:1024px) 800px, 100vw" class="aspect-[16/9] w-full rounded-lg" />
            @if ($package->summary)<p class="text-lg">{{ $package->summary }}</p>@endif
            @if ($package->description){!! $package->description !!}@else
                <p class="rounded bg-brand-tint p-4 text-sm">[CONFIRM: full description, itinerary, inclusions and exclusions to be added in the admin.]</p>
            @endif
            @if ($package->itinerary)
                <div><h2 class="mb-3 text-2xl font-semibold text-brand-navy">Itinerary</h2>
                    @foreach ($package->itinerary as $day)<h3 class="mt-4 font-semibold">Day {{ $day['day'] ?? $loop->iteration }}: {{ $day['title'] ?? '' }}</h3><p>{{ $day['body'] ?? '' }}</p>@endforeach
                </div>
            @endif
        </div>
        <aside class="h-fit rounded-lg border-2 border-brand-accent p-6">
            @if ($package->price_from)
                <p class="text-sm text-brand-ink/70">From</p>
                <p class="text-3xl font-semibold text-brand-secondary">${{ number_format($package->price_from) }}</p>
            @else<p class="text-sm">[CONFIRM: price]</p>@endif
            <x-button :href="route('pages.show', 'contact-us')" x-data @click.prevent="$dispatch('open-enquiry', { form: 'package_quote', packageId: {{ $package->id }}, title: 'Get a Quote: {{ addslashes($package->title) }}' })" class="mt-4 w-full">Get a Quote</x-button>
            <x-button :href="route('pages.show', 'contact-us')" x-data @click.prevent="$dispatch('open-enquiry', { form: 'ask_question', packageId: {{ $package->id }}, title: 'Ask Us a Question: {{ addslashes($package->title) }}' })" variant="light" class="mt-3 w-full border border-brand-tint-2">Ask Us a Question</x-button>
            <x-button :href="'tel:'.$site['phone_href']" variant="outline" class="mt-3 w-full">Call {{ $site['phone'] }}</x-button>
        </aside>
    </div>
</section>
@push('head')
@include('partials.breadcrumbs', ['crumbs' => [['Home', route('home')], [$package->tourType->name, route('tour-types.show', $package->tourType->slug)], [$package->title, url()->current()]]])
<script type="application/ld+json">
{!! json_encode(['@context' => 'https://schema.org', '@type' => 'TouristTrip', 'name' => $package->title, 'description' => $package->summary ?: $package->title, 'touristType' => $package->tourType->name], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
</script>
@endpush
@endsection
