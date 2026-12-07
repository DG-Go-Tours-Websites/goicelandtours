{{--
    "Ready to Start?" block (reference: text on a coloured panel, photo beside it). Variants: blue (FAQs), dark (Testimonials).
    The reference text still talks about Ireland, so it is reworded for Iceland here.
--}}
@props(['variant' => 'blue'])
@php $dark = $variant === 'dark'; @endphp
<section class="grid overflow-hidden lg:grid-cols-2 {{ $dark ? 'bg-[#001c25]' : 'bg-[#01529c]' }}">
    <div class="px-5 py-10 text-white lg:flex lg:min-h-[713px] lg:flex-col lg:justify-center lg:py-12 {{ $dark ? 'lg:pl-[84px] lg:pr-10' : 'lg:pl-[30px] lg:pr-10' }}">
        <h2 class="text-[34px] font-bold leading-[42px] !text-white lg:text-[56px] lg:leading-[67px]">Ready to Start?</h2>
        <div class="mt-5 space-y-5 text-[16px] font-medium leading-6 lg:max-w-[700px] lg:text-[20px] lg:leading-8">
            <p>As you can see, Go Iceland Tours provide the very best in self-driving vacations of Iceland. Our staff are expertly prepared to help you get the best out of our Iceland car tours.</p>
            <p>Click here to enquire about booking one of our Iceland driving tours today. We can customise any vacation to suit your needs, desires and availability. We want to ensure you take a vacation to remember for all the right reasons.</p>
            <p>If you’re interested in a self drive tour of Iceland, please don’t hesitate to get in touch for more information. Your best driving tour of Iceland is just a click away!</p>
        </div>
        <div class="mt-7">
            <a href="{{ route('pages.show', 'contact-us') }}" x-data @click.prevent="$dispatch('open-enquiry', { form: 'header_modal' })"
               class="inline-flex items-center justify-center rounded-[20px] px-6 py-3 text-[18px] font-medium leading-6 text-white hover:brightness-110 lg:text-[24px] lg:leading-6 {{ $dark ? 'bg-[#ff9e0d] !text-[#001c25]' : 'bg-[#dc1f34]' }}">Get Free Quote</a>
        </div>
    </div>
    <img src="{{ asset('images/ref/pages/ready-to-start.webp') }}" alt="" width="1000" height="563" loading="lazy" class="h-[260px] w-full object-cover sm:h-[360px] lg:h-full">
</section>