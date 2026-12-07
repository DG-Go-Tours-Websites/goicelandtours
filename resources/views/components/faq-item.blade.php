@props(['question', 'open' => false])
<div x-data="{ open: {{ $open ? 'true' : 'false' }} }" class="border-b border-brand-tint-2 last:border-b-0">
    <h3>
        <button type="button" class="flex w-full items-center justify-between gap-4 py-5 text-left text-[17px] font-semibold leading-6 text-[#0e3c66] lg:py-6 lg:text-[22px] lg:leading-7"
                @click="open = !open" :aria-expanded="open">
            <span>{{ $question }}</span>
            <span aria-hidden="true" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#01529c] text-white"><x-icon name="arrow-right" class="h-[18px] w-[18px] transition-transform" x-bind:class="open ? 'rotate-90' : ''" /></span>
        </button>
    </h3>
    {{-- Content stays in the HTML (crawlable); x-cloak hides it only visually. --}}
    <div x-show="open" x-collapse x-cloak><div class="pb-5 text-[15px] leading-[30px] text-[#333] lg:text-[16px]">{{ $slot }}</div></div>
</div>