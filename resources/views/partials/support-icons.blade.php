{{-- Phones: the dark block of four support icons above the footer, as on the reference. --}}
<section class="bg-[#021c25] px-4 py-10 text-white md:hidden">
    <ul class="grid grid-cols-2 gap-x-4 gap-y-8 text-center">
        @foreach (['24/7 Customer Support', 'Customizable Itineraries', 'Safety First Approaches', 'Experienced Local Guides'] as $i => $label)
            <li><img src="{{ asset('images/ref/home/support-'.($i + 1).'.webp') }}" alt="" width="94" height="93" loading="lazy" class="mx-auto h-[72px] w-auto"><span class="mx-auto mt-3 block max-w-[130px] text-[14px] font-semibold leading-5">{{ $label }}</span></li>
        @endforeach
    </ul>
</section>
