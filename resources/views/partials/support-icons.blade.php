{{--
    The dark block of four support icons above the footer. Phones only by default, as on the reference's other pages;
    pass 'desktop' => true for the Testimonials and FAQs pages, which show it on every screen.
    Optional: 'first' (first label), 'icons' (picture name prefix: support-N or faq-support-N).
--}}
@php
    $desktop = $desktop ?? false;
    $labels = [$first ?? '24/7 Customer Support', 'Customizable Itineraries', 'Safety First Approaches', 'Experienced Local Guides'];
    $folder = ['faq-support' => 'images/ref/pages/faq-support-', 'testimonial-support' => 'images/ref/pages/testimonial-support-'][$icons ?? ''] ?? 'images/ref/home/support-';
@endphp
<section class="{{ $desktop ? 'bg-white md:py-[50px]' : 'md:hidden' }}">
    <div class="bg-[#001c25] px-4 py-10 text-white {{ $desktop ? 'mx-auto md:max-w-[1400px] md:py-[50px]' : '' }}">
        <ul class="mx-auto grid grid-cols-2 gap-x-4 gap-y-8 text-center {{ $desktop ? 'md:grid-cols-4 md:gap-x-10' : '' }}">
            @foreach ($labels as $i => $label)
                <li><img src="{{ asset($folder.($i + 1).'.webp') }}" alt="" width="94" height="93" loading="lazy" class="mx-auto h-[72px] w-auto {{ $desktop ? 'md:h-[90px]' : '' }}"><span class="mx-auto mt-3 block max-w-[130px] text-[14px] font-semibold leading-5 {{ $desktop ? 'md:mt-5 md:max-w-[305px] md:text-[28px] md:leading-[35px]' : '' }}">{{ $label }}</span></li>
            @endforeach
        </ul>
    </div>
</section>