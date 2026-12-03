{{-- Package tile used in the category-page grid (reference design: label, title, struck-through price, nights + reviews, feature list, two buttons). --}}
@props(['package', 'currency' => '$', 'reviews' => null, 'compact' => false])
@php
    $quote = "\$dispatch('open-enquiry', { form: 'package_quote', packageId: {$package->id}, title: 'Get a Quote: ".addslashes($package->title)."' })";
    $ask = "\$dispatch('open-enquiry', { form: 'ask_question', packageId: {$package->id}, title: 'Ask Us a Question: ".addslashes($package->title)."' })";
@endphp
<article class="relative flex h-full flex-col overflow-hidden bg-[#f5f5f5] shadow-md">
    <x-package-image :package="$package" sizes="(min-width:1024px) 380px, (min-width:640px) 50vw, 100vw" class="aspect-[4/3] w-full lg:aspect-[443/300]" />
    <div class="flex flex-1 flex-col px-5 pb-5 pt-4 lg:pt-[21px]">
        <p class="flex items-center gap-2 text-[14px] uppercase leading-[21px] text-brand-navy {{ $compact ? 'max-md:hidden' : '' }}"><x-icon name="map" class="h-5 w-5 text-brand-gold" />Custom built itinerary</p>
        <h3 class="{{ $compact ? 'max-md:mt-0' : '' }} mt-5 text-[18px] font-semibold capitalize leading-[22px] text-brand-navy lg:mt-[25px] lg:text-[20px] lg:leading-6"><a href="{{ route('packages.show', $package->slug) }}" class="hover:text-brand-primary">{{ $package->title }}</a></h3>
        @if ($package->price_from)
            <p class="mt-3 flex items-baseline gap-3 lg:mt-5">
                @if ($package->price_was)<span class="text-[14px] font-medium leading-[14px] text-brand-navy line-through">From {{ $currency }}{{ (int) $package->price_was }}</span>@endif
                <span class="text-[24px] font-bold leading-6 text-brand-sky">From {{ $currency }}{{ (int) $package->price_from }}</span>
            </p>
        @else
            <p class="mt-3 text-xs text-brand-ink/80">Contact us for pricing</p>
        @endif
        <p class="mt-4 flex items-center gap-4 lg:mt-6 lg:pt-4 border-t border-gray-200 pt-3 text-[14px] uppercase leading-[21px] text-brand-navy">
            @if ($package->nights)<span class="inline-flex items-center gap-1.5"><x-icon name="calendar" class="h-4 w-4 text-brand-gold" />{{ $package->nights }} Nights</span>@endif
            @if ($reviews ?? $package->review_count)<span class="inline-flex items-center gap-1.5"><x-icon name="star" class="h-4 w-4 text-brand-gold" />{{ $reviews ?? $package->review_count }} Reviews</span>@endif
        </p>
        <p class="mt-5 text-[16px] font-medium leading-4 text-brand-navy {{ $compact ? 'max-md:hidden' : '' }}">Features</p>
        <ul class="mt-5 space-y-2.5 text-[16px] leading-6 text-brand-navy {{ $compact ? 'max-md:hidden' : '' }}">
            @foreach (array_filter(['7 Days Customer Support', 'Customised Itinerary', $package->tourType->slug === 'self-drive' ? 'Free GPS' : null]) as $f)
                <li class="flex items-center gap-2"><x-icon name="check" class="h-4 w-4 rounded bg-brand-gold/20 p-0.5 text-brand-gold" />{{ $f }}</li>
            @endforeach
        </ul>
        <a href="{{ route('packages.show', $package->slug) }}" class="mt-4 inline-flex items-center gap-1 font-quote text-[12px] font-medium leading-3 text-brand-primary">More Info <x-icon name="arrow-right" class="h-3 w-3" /><span class="sr-only"> about {{ $package->title }}</span></a>
        <div class="mt-auto flex flex-wrap gap-2 pt-4 lg:gap-5 lg:pt-[18px]">
            <a href="{{ route('pages.show', 'contact-us') }}" x-data @click.prevent="{{ $quote }}" class="rounded-[5px] bg-brand-primary px-5 py-2.5 text-center lg:flex-1 text-[16px] leading-4 text-white hover:brightness-110 {{ $compact ? 'max-md:w-full max-md:text-center' : '' }}">Get A Quote</a>
            <a href="{{ route('pages.show', 'contact-us') }}" x-data @click.prevent="{{ $ask }}" class="rounded-[5px] border border-brand-cta px-5 py-2.5 text-center lg:flex-1 text-[16px] leading-4 text-brand-cta hover:bg-brand-cta hover:text-white {{ $compact ? 'max-md:hidden' : '' }}">Ask a Question</a>
        </div>
    </div>
</article>
