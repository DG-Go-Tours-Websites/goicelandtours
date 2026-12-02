@props(['question'])
<div x-data="{ open: false }" class="border-b border-brand-tint-2">
    <h3>
        <button type="button" class="flex w-full items-center justify-between gap-4 py-4 text-left font-medium text-brand-navy"
                @click="open = !open" :aria-expanded="open">
            <span>{{ $question }}</span>
            <span aria-hidden="true" class="text-brand-accent" x-text="open ? '−' : '+'">+</span>
        </button>
    </h3>
    {{-- Content stays in the HTML (crawlable); x-cloak hides it only visually. --}}
    <div x-show="open" x-cloak class="pb-4 text-brand-ink/90">{{ $slot }}</div>
</div>
