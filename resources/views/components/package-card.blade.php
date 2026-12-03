{{--
    Package card (reference design). Social-proof badges (hours left, booked this month, review count) only show
    when the package has those values; they are editable per package and listed in the docs.
--}}
@props(['package', 'gps' => false, 'full' => false])
@php
    $type = $package->tourType;
    $quote = "\$dispatch('open-enquiry', { form: 'package_quote', packageId: {$package->id}, title: 'Get a Quote: ".addslashes($package->title)."' })";
    $ask = "\$dispatch('open-enquiry', { form: 'ask_question', packageId: {$package->id}, title: 'Ask Us a Question: ".addslashes($package->title)."' })";
@endphp
<article class="flex h-full flex-col overflow-hidden rounded bg-white shadow-md">
    <div class="relative aspect-[9/4] md:aspect-[7/5]">
        <x-package-image :package="$package" sizes="(min-width:1024px) 360px, (min-width:640px) 50vw, 100vw" class="h-full w-full" />
        @if ($package->hours_left)
            <span class="absolute right-3 top-3 inline-flex items-center gap-1 rounded-full bg-brand-gold px-3 py-1 text-[14px] font-semibold leading-5 text-[#001c25]"><x-icon name="clock" class="h-4 w-4" />{{ $package->hours_left }} hours left</span>
        @endif
        @if ($package->booked_this_month)
            <span class="absolute bottom-2 left-2 max-md:hidden inline-flex items-center gap-1.5 rounded-lg bg-brand-navy px-3 py-1.5 text-[12px] font-medium leading-5 text-white"><x-icon name="group" class="h-4 w-4" />{{ $package->booked_this_month }} people booked this month</span>
        @endif
    </div>

    <div class="relative flex flex-1 flex-col px-5 pb-6 pt-4">
        @if ($package->price_from)
            {{-- Price ribbon: the reference's artwork (153x155), overlapping the photo --}}
            <div class="absolute -top-9 right-[5px] z-10 flex max-md:top-2 max-md:origin-top-right max-md:scale-[0.64] h-[155px] w-[153px] flex-col items-center bg-contain bg-center bg-no-repeat pt-[31px] text-center text-white" style="background-image:url('{{ asset('images/ref/home/ribbon-card.svg') }}')" aria-label="From ${{ number_format($package->price_from) }}">
                @if ($package->price_was)<span class="text-[14px] font-medium leading-[14px] line-through">${{ (int) $package->price_was }}</span>@else<span class="h-[7px]" aria-hidden="true"></span>@endif
                <span class="pl-2.5 text-[20px] font-bold leading-[25px]">From<br>${{ (int) $package->price_from }}</span>
            </div>
        @endif

        <h3 class="pr-[105px] md:pr-[138px] text-[18px] font-semibold leading-[22px] text-[#001c25] lg:text-[22px] lg:leading-[26px]">
            <a href="{{ route('packages.show', $package->slug) }}" class="hover:text-brand-primary">{{ $package->title }}</a>
        </h3>
        @if ($package->nights)<p class="mt-px text-[16px] font-medium leading-[35px] text-[#011221]">(<span class="text-brand-primary">{{ $package->nights }} Nights</span> Tour)</p>@endif
        @if ($package->review_count)
            <p class="flex items-center gap-1 max-md:hidden font-system text-[16px] leading-6 text-[#333]">
                <span class="flex text-[#e6a23c]" role="img" aria-label="5 out of 5 stars">@for ($i = 0; $i < 5; $i++)<x-icon name="star" class="h-4 w-4" />@endfor</span>
                <a href="{{ route('pages.show', 'testimonial') }}" class="font-semibold text-brand-primary underline">{{ $package->review_count }}</a> Reviews
            </p>
        @endif

        <ul class="mt-4 grid max-md:hidden grid-cols-[auto_auto] justify-between gap-x-3 text-[14px] font-medium leading-[21px] text-brand-navy">
            <li class="flex items-start gap-1.5"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-brand-primary" />7 Days Customer Support</li>
            @if ($gps || $type->slug === 'self-drive')<li class="flex items-start gap-1.5"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-brand-primary" />Free GPS</li>@endif
            <li class="flex items-start gap-1.5"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-brand-primary" />Customised Itinerary</li>
        </ul>

        @if ($package->summary)<p class="max-md:hidden mt-[34px] {{ $full ? '' : 'line-clamp-3' }} text-[16px] leading-6 text-black">{{ $package->summary }}</p>@endif
        <a href="{{ route('packages.show', $package->slug) }}" class="mt-3 text-[14px] font-bold leading-[22px] text-brand-primary underline lg:text-[16px]">More info...<span class="sr-only"> about {{ $package->title }}</span></a>

        <div class="mt-auto space-y-2 pt-5">
            @unless ($package->price_from)<p class="text-xs text-brand-ink/80">Contact us for pricing</p>@endunless
            <a href="{{ route('pages.show', 'contact-us') }}" x-data @click.prevent="{{ $quote }}"
               class="block rounded-full bg-brand-primary px-5 py-[11px] text-center text-[20px] font-medium leading-[30px] text-white transition hover:brightness-110">Get a Quote</a>
            <a href="{{ route('pages.show', 'contact-us') }}" x-data @click.prevent="{{ $ask }}"
               class="block max-md:hidden rounded-full border border-brand-cta px-5 py-2.5 text-center text-[20px] font-medium leading-[30px] text-brand-cta transition hover:bg-brand-cta hover:text-white">Ask us a Question</a>
        </div>
    </div>
</article>
