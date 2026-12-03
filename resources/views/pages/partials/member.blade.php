{{-- Team member card (reference: portrait left, name, short bio, orange "See More"). --}}
@php $initials = collect(explode(' ', $m['name'] ?? '?'))->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->implode(''); @endphp
<article x-data="{ open: false }" class="flex gap-5 max-md:flex-col max-md:gap-4 rounded-2xl bg-white p-4 max-md:p-0 max-md:pb-5 shadow-[0_2px_10px_rgba(0,0,0,.18)]">
    @if (! empty($m['photo']))<img src="{{ asset($m['photo']) }}" alt="{{ $m['name'] }}" width="144" height="160" loading="lazy" class="aspect-square w-full shrink-0 rounded-t-2xl object-cover object-top md:aspect-auto md:h-40 md:w-36 md:rounded-2xl">
    @else<span class="flex h-40 w-full md:w-36 shrink-0 items-center justify-center rounded-2xl bg-brand-primary text-4xl font-bold text-white" aria-hidden="true">{{ $initials }}</span>@endif
    <div class="flex min-w-0 flex-1 flex-col items-center justify-center text-center max-md:items-start max-md:px-5 max-md:text-left">
        <h3 class="text-[21px] font-semibold leading-[21px] !text-black">{{ $m['name'] ?? '' }}</h3>
        @if (! empty($m['role']))<p class="text-xs font-medium text-brand-navy">{{ $m['role'] }}</p>@endif
        <p class="mt-5 text-[16px] leading-[23px] text-[#545454] lg:text-[18px]" :class="open ? '' : 'line-clamp-3'">{{ $m['bio'] ?? '' }}</p>
        <button type="button" @click="open = !open" :aria-expanded="open" class="mt-3 rounded-full bg-brand-accent max-md:bg-brand-primary px-6 py-2 font-alt text-[15px] font-medium leading-[15px] text-white" x-text="open ? 'See Less' : 'See More'">See More</button>
    </div>
</article>
