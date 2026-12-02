{{--
    Package card (reference design). Social-proof badges (hours left, booked this month, review count) only show
    when the package has those values; they are editable per package and flagged [CONFIRM] in the docs.
--}}
@props(['package'])
@php
    $type = $package->tourType;
    $quote = "\$dispatch('open-enquiry', { form: 'package_quote', packageId: {$package->id}, title: 'Get a Quote: ".addslashes($package->title)."' })";
    $ask = "\$dispatch('open-enquiry', { form: 'ask_question', packageId: {$package->id}, title: 'Ask Us a Question: ".addslashes($package->title)."' })";
@endphp
<article class="flex h-full flex-col overflow-hidden rounded bg-white shadow-md">
    <div class="relative aspect-[7/5]">
        <x-package-image :package="$package" sizes="(min-width:1024px) 360px, (min-width:640px) 50vw, 100vw" class="h-full w-full" />
        @if ($package->hours_left)
            <span class="absolute right-0 top-3 inline-flex items-center gap-1 rounded-l-full bg-brand-gold px-3 py-1 text-sm font-medium text-brand-navy"><x-icon name="clock" class="h-4 w-4" />{{ $package->hours_left }} hours left</span>
        @endif
        @if ($package->booked_this_month)
            <span class="absolute bottom-0 left-2 inline-flex items-center gap-1.5 rounded-t bg-brand-navy px-3 py-1.5 text-xs font-semibold text-white"><x-icon name="group" class="h-4 w-4" />{{ $package->booked_this_month }} people booked this month</span>
        @endif
    </div>

    <div class="relative flex flex-1 flex-col px-5 pb-6 pt-4">
        @if ($package->price_from)
            {{-- Red price ribbon --}}
            <div class="absolute -top-8 right-4 z-10 h-[104px] w-[100px] text-center text-white" aria-label="From ${{ number_format($package->price_from) }}">
                <div class="absolute bottom-0 left-1 h-9 w-8 rotate-[18deg] bg-brand-cta [clip-path:polygon(0_0,100%_0,100%_100%,50%_75%,0_100%)]"></div>
                <div class="absolute bottom-0 right-1 h-9 w-8 -rotate-[18deg] bg-brand-cta [clip-path:polygon(0_0,100%_0,100%_100%,50%_75%,0_100%)]"></div>
                <div class="absolute inset-x-0 top-0 flex h-[88px] flex-col items-center justify-center bg-brand-cta leading-tight [clip-path:polygon(25%_0,75%_0,100%_50%,75%_100%,25%_100%,0_50%)]">
                    @if ($package->price_was)<span class="text-xs line-through">${{ number_format($package->price_was) }}</span>@endif
                    <span class="text-lg font-bold leading-none">From</span>
                    <span class="text-lg font-bold leading-none">${{ number_format($package->price_from) }}</span>
                </div>
            </div>
        @endif

        <h3 class="pr-[104px] font-display text-[22px] font-semibold leading-tight text-brand-navy">
            <a href="{{ route('packages.show', $package->slug) }}" class="hover:text-brand-primary">{{ $package->title }}</a>
        </h3>
        @if ($package->nights)<p class="mt-2 text-[15px] text-brand-navy">(<span class="text-brand-primary">{{ $package->nights }} Nights</span> Tour)</p>@endif
        @if ($package->review_count)
            <p class="mt-2 flex items-center gap-1 text-sm text-brand-navy">
                <span class="flex text-[#e6a23c]" role="img" aria-label="5 out of 5 stars">@for ($i = 0; $i < 5; $i++)<x-icon name="star" class="h-4 w-4" />@endfor</span>
                <a href="{{ route('pages.show', 'testimonial') }}" class="font-medium text-brand-primary underline">{{ $package->review_count }}</a> Reviews
            </p>
        @endif

        <ul class="mt-4 grid grid-cols-2 gap-x-3 gap-y-1 text-sm text-brand-navy">
            <li class="flex items-start gap-1.5"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-brand-primary" />7 Days Customer Support</li>
            @if ($type->slug === 'self-drive')<li class="flex items-start gap-1.5"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-brand-primary" />Free GPS</li>@endif
            <li class="flex items-start gap-1.5"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-brand-primary" />Customised Itinerary</li>
        </ul>

        @if ($package->summary)<p class="mt-4 line-clamp-4 text-[15px] leading-relaxed text-brand-ink">{{ $package->summary }}</p>@endif
        <a href="{{ route('packages.show', $package->slug) }}" class="mt-4 text-[15px] font-bold text-brand-primary underline">More info...<span class="sr-only"> about {{ $package->title }}</span></a>

        <div class="mt-auto space-y-2 pt-5">
            @unless ($package->price_from)<p class="text-xs text-brand-ink/80">[CONFIRM: price] Contact us for pricing</p>@endunless
            <a href="{{ route('pages.show', 'contact-us') }}" x-data @click.prevent="{{ $quote }}"
               class="block rounded-full bg-brand-primary px-5 py-3 text-center font-medium text-white transition hover:brightness-110">Get a Quote</a>
            <a href="{{ route('pages.show', 'contact-us') }}" x-data @click.prevent="{{ $ask }}"
               class="block rounded-full border border-brand-cta px-5 py-3 text-center font-medium text-brand-cta transition hover:bg-brand-cta hover:text-white">Ask us a Question</a>
        </div>
    </div>
</article>
