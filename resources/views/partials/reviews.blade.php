{{-- "What Our Customers Are Saying" (reference block on package and inner pages). --}}
@php $reviews = \App\Models\Testimonial::active()->get()->values(); @endphp
@if ($reviews->isNotEmpty())
<section class="{{ $bg ?? 'bg-brand-tint' }} py-[50px] lg:pb-[120px] lg:pt-[98px] [&_figure]:bg-[#fafafa] [&_figure]:py-6 [&_figure_a]:text-[12px] [&_figure_a]:text-[#1a66d6]">
    <div class="mx-auto max-w-site px-4 text-center lg:px-[60px]">
        <h2 class="text-[30px] leading-9 lg:text-[44px] lg:leading-[53px]">What Our Customers Are Saying</h2>
        @include('partials.review-carousel', ['reviews' => $reviews, 'badge' => $badge ?? true])
    </div>
</section>
@endif
