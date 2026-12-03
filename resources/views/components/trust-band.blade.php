{{-- Blue three-column reassurance band used under inner-page heroes. Text is editable by passing $items. --}}
@props(['swipe' => false, 'items' => [['bus', 'Prioritizing Your Safety', 'Your safety is our top priority. Every tour meets the highest safety standards for your peace of mind.'], ['badge', 'Expertly Certified Guides', 'Our guides are fully trained and certified in first aid and safety protocols for your protection.'], ['coin', 'Unbeatable Offers', 'Our packages are budget-friendly and packed with fun, ensuring you enjoy every moment.']]])
<section class="bg-brand-primary py-10 text-center text-white">
    <ul class="mx-auto grid max-w-site gap-8 px-4 md:grid-cols-3 lg:px-14 {{ $swipe ? 'm-swipe [--m-w:100%] [--m-gap:2rem]' : '' }}" @if ($swipe) x-data x-dots @endif>
        @foreach ($items as [$icon, $title, $text])
            <li><x-icon :name="$icon" class="mx-auto h-12 w-12" /><h2 class="mt-4 text-[24px] leading-[29px] !text-white">{{ $title }}</h2><p class="mx-auto mt-[17px] max-w-sm font-lead text-[16px] leading-6">{{ $text }}</p></li>
        @endforeach
    </ul>
</section>
