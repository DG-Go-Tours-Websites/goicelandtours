{{-- Package tile used in the category-page grid (reference design: label, title, struck-through price, nights + reviews, feature list, two buttons). --}}
@props(['package'])
@php
    $quote = "\$dispatch('open-enquiry', { form: 'package_quote', packageId: {$package->id}, title: 'Get a Quote: ".addslashes($package->title)."' })";
    $ask = "\$dispatch('open-enquiry', { form: 'ask_question', packageId: {$package->id}, title: 'Ask Us a Question: ".addslashes($package->title)."' })";
@endphp
<article class="flex h-full flex-col overflow-hidden bg-white shadow-md">
    <x-package-image :package="$package" sizes="(min-width:1024px) 380px, (min-width:640px) 50vw, 100vw" class="aspect-[4/3] w-full" />
    <div class="flex flex-1 flex-col px-5 pb-6 pt-4">
        <p class="flex items-center gap-2 text-xs font-medium uppercase tracking-wide text-brand-navy"><x-icon name="map" class="h-5 w-5 text-brand-gold" />Custom built itinerary</p>
        <h3 class="mt-4 font-display text-[19px] font-semibold leading-snug text-brand-navy"><a href="{{ route('packages.show', $package->slug) }}" class="hover:text-brand-primary">{{ $package->title }}</a></h3>
        @if ($package->price_from)
            <p class="mt-3 flex items-baseline gap-3">
                @if ($package->price_was)<span class="text-xs text-brand-navy line-through">From ${{ number_format($package->price_was) }}</span>@endif
                <span class="font-display text-2xl font-bold text-brand-primary">From ${{ number_format($package->price_from) }}</span>
            </p>
        @else
            <p class="mt-3 text-xs text-brand-ink/80">[CONFIRM: price]</p>
        @endif
        <p class="mt-4 flex items-center gap-4 border-t border-gray-200 pt-3 text-xs font-medium uppercase text-brand-navy">
            @if ($package->nights)<span class="inline-flex items-center gap-1.5"><x-icon name="calendar" class="h-4 w-4 text-brand-gold" />{{ $package->nights }} Nights</span>@endif
            @if ($package->review_count)<span class="inline-flex items-center gap-1.5"><x-icon name="star" class="h-4 w-4 text-brand-gold" />{{ $package->review_count }} Reviews</span>@endif
        </p>
        <p class="mt-3 text-sm font-semibold text-brand-navy">Features</p>
        <ul class="mt-2 space-y-1.5 text-sm text-brand-navy">
            @foreach (array_filter(['7 Days Customer Support', 'Customised Itinerary', $package->tourType->slug === 'self-drive' ? 'Free GPS' : null]) as $f)
                <li class="flex items-center gap-2"><x-icon name="check" class="h-4 w-4 rounded bg-brand-gold/20 p-0.5 text-brand-gold" />{{ $f }}</li>
            @endforeach
        </ul>
        <a href="{{ route('packages.show', $package->slug) }}" class="mt-3 inline-flex items-center gap-1 text-xs font-semibold text-brand-primary">More Info <x-icon name="arrow-right" class="h-3 w-3" /><span class="sr-only"> about {{ $package->title }}</span></a>
        <div class="mt-auto flex flex-wrap gap-2 pt-4">
            <a href="{{ route('pages.show', 'contact-us') }}" x-data @click.prevent="{{ $quote }}" class="rounded-sm bg-brand-primary px-5 py-2.5 text-sm font-medium text-white hover:brightness-110">Get A Quote</a>
            <a href="{{ route('pages.show', 'contact-us') }}" x-data @click.prevent="{{ $ask }}" class="rounded-sm border border-brand-cta px-5 py-2.5 text-sm text-brand-cta hover:bg-brand-cta hover:text-white">Ask a Question</a>
        </div>
    </div>
</article>
