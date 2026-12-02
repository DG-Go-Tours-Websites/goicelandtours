{{-- "What Our Customers Are Saying" (reference block on package and inner pages). --}}
@php $reviews = \App\Models\Testimonial::active()->get()->values(); @endphp
@if ($reviews->isNotEmpty())
<section class="bg-brand-tint py-[50px] lg:py-[90px]">
    <div class="mx-auto max-w-site px-4 text-center lg:px-[60px]">
        <h2 class="text-[30px] leading-9 lg:text-[44px] lg:leading-[53px]">What Our Customers Are Saying</h2>
        @include('partials.review-carousel', ['reviews' => $reviews])
    </div>
</section>
@endif
