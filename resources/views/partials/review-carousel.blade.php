{{-- Google rating badge and a looping row of reviews (three in view). Variable: $reviews (collection of Testimonial) --}}
@if ($badge ?? true)<div class="mx-auto mt-6 inline-flex items-center gap-4 rounded border-t-4 border-gray-700 bg-white py-3 pl-4 pr-5 text-left shadow-md">
    <img src="{{ asset('images/ref/home/google-g.svg') }}" alt="Google" width="50" height="50">
    <span><span class="block text-[12px] font-semibold leading-3 text-[#535353]">Google Rating</span>
        <span class="mt-1 flex items-center gap-1.5"><span class="text-[24px] font-semibold leading-6 text-[#8a6700]">4.8</span><img src="{{ asset('images/ref/home/stars-gold.webp') }}" alt="" width="83" height="14"></span>
        <a href="{{ route('pages.show', 'testimonial') }}" class="mt-1 block text-[10px] font-light leading-[10px] text-[#535353]">See all our reviews</a></span>
</div>@endif
<div class="relative mt-10 text-center lg:px-[60px]" x-data="carousel({{ $reviews->count() }})" @mouseenter="hover = true" @mouseleave="hover = false" @focusin="hover = true" @focusout="hover = false" @touchstart.passive="stop()">
    <div x-ref="track" @scroll.passive="sync()" class="no-scrollbar flex snap-x snap-mandatory gap-2.5 overflow-x-auto" tabindex="0" role="group" aria-label="Customer reviews">
        @foreach ($reviews->concat($reviews->take(3)) as $t)
            <figure class="w-full shrink-0 snap-start px-4 py-3 sm:w-[calc(50%-5px)] lg:w-[calc(33.333%-7px)]" @if ($loop->index >= $reviews->count()) aria-hidden="true" inert @endif>
                <x-avatar :testimonial="$t" />
                <figcaption class="mt-2 text-[12px] leading-[18px] text-[#6a6868]">{{ $t->name }}</figcaption>
                <img src="{{ asset('images/ref/home/stars-gold.webp') }}" alt="5 out of 5 stars" width="83" height="14" loading="lazy" class="mx-auto mt-3">
                <p class="mt-3 text-[12px] leading-[18px] text-[#6a6868]">{{ $t->location }}</p>
                <blockquote class="mt-6 font-alt text-[16px] leading-[18px] text-[#6b6b6b]">“{{ $t->quote }}”</blockquote>
                <a href="{{ route('pages.show', 'testimonial') }}" class="mt-9 inline-flex items-center gap-2 text-[14px] text-brand-primary hover:underline"><img src="{{ asset('images/ref/home/google-g.svg') }}" alt="" width="16" height="16">See it on Google</a>
            </figure>
        @endforeach
    </div>
    <button type="button" @click="stop(); move(-1)" class="absolute left-0 top-1/2 hidden h-8 w-8 items-center justify-center rounded-full border border-gray-400 text-gray-500 hover:text-brand-primary lg:flex" aria-label="Previous review"><x-icon name="arrow-left" class="h-4 w-4" /></button>
    <button type="button" @click="stop(); move(1)" class="absolute right-0 top-1/2 hidden h-8 w-8 items-center justify-center rounded-full border border-gray-400 text-gray-500 hover:text-brand-primary lg:flex" aria-label="Next review"><x-icon name="arrow-right" class="h-4 w-4" /></button>
</div>
