{{-- Team member card (reference: portrait left, name, short bio, orange "See More"). Portrait is an initials circle until real photos are supplied. --}}
@php $initials = collect(explode(' ', $m['name'] ?? '?'))->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->implode(''); @endphp
<article x-data="{ open: false }" class="flex gap-5 rounded-2xl bg-white p-4 shadow-[0_2px_10px_rgba(0,0,0,.18)]">
    <span class="flex h-40 w-36 shrink-0 items-center justify-center rounded-2xl bg-brand-primary text-4xl font-bold text-white" aria-hidden="true">{{ $initials }}</span>
    <div class="flex min-w-0 flex-1 flex-col items-center justify-center text-center">
        <h3 class="text-xl text-brand-sky">{{ $m['name'] ?? '' }}</h3>
        @if (! empty($m['role']))<p class="text-xs font-medium text-brand-navy">{{ $m['role'] }}</p>@endif
        <p class="mt-2 text-sm text-brand-primary" :class="open ? '' : 'line-clamp-3'">{{ $m['bio'] ?? '' }}</p>
        <button type="button" @click="open = !open" :aria-expanded="open" class="mt-3 rounded-full bg-brand-accent px-6 py-1.5 text-sm font-bold text-white" x-text="open ? 'See Less' : 'See More'">See More</button>
    </div>
</article>
