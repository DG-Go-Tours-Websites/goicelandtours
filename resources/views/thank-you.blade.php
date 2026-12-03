@extends('layouts.app')
@section('plain-top', '1')
@section('content')
@php $ty = \App\Support\Reference::all()['thank_you'] ?? null; @endphp
<section class="py-16 max-md:pt-0">
    <div class="mx-auto max-w-4xl px-4 text-center">
        <h1 class="text-3xl font-semibold text-brand-navy max-md:-mx-4 max-md:bg-brand-primary max-md:px-4 max-md:py-4 max-md:text-[18px] max-md:!text-white sm:text-4xl">{{ $ty['title'] ?? 'Thank you for your enquiry' }}</h1>
        @forelse ($ty['paragraphs'] ?? [] as $p)<p class="mt-4 text-lg">{{ $p }}</p>@empty<p class="mt-4 text-lg">One of our Iceland travel experts will be in touch shortly with your tailored quote.</p>@endforelse
        <p class="mt-4">Need us sooner? Call <a class="font-medium text-brand-primary underline" href="tel:{{ $site['phone_href'] }}">{{ $site['phone'] }}</a>.</p>
    </div>
    @if (! empty($ty['cards']))
        <div class="mx-auto mt-10 grid max-w-site gap-8 px-4 md:grid-cols-2 lg:px-[60px]">
            @foreach ($ty['cards'] as $card)
                @php $slug = str_contains($card['name'], 'Self') ? 'self-drive' : 'private-escorted'; @endphp
                <article class="overflow-hidden rounded-lg bg-white shadow-md">
                    @if ($card['image'])<x-ref-image :path="$card['image']" :alt="$card['name']" sizes="(min-width:768px) 620px, 100vw" class="aspect-[16/9] w-full" />@endif
                    <div class="p-6">
                        <h2 class="text-2xl">{{ $card['name'] }}</h2>
                        <p class="mt-2 text-sm font-semibold text-brand-cta">Custom Built Itinerary</p>
                        <p class="mt-3">{{ $card['text'] }}</p>
                        <a href="{{ route('tour-types.show', $slug) }}" class="mt-4 inline-block font-bold text-brand-primary underline">More Details...<span class="sr-only"> about {{ $card['name'] }}</span></a>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
    <p class="mt-10 text-center"><x-button :href="route('home')">Back to home</x-button></p>
</section>
@push('head')
<script>
    // Conversion event for Google Tag Manager / Google Ads. Attach the Ads conversion to this event in GTM.
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({ event: 'enquiry_thank_you', form_name: @json(session('enquiry_form')) });
</script>
@endpush
@endsection
