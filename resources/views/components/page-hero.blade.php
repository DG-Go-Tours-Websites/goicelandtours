{{--
    Inner-page hero (reference design). Variants:
      title   : big uppercase page title + red banner "Complete the survey..." + quiz + "Search 100s of deals now"  (About, Team, Testimonials)
      find    : "Find the best value vacation / Trip to Iceland" headline + tagline + quiz (FAQs, Blogs)
      plain   : photo with just the title (Contact, legal pages)
    Text is passed in so it can come from the database / import.
--}}
@props(['title', 'variant' => 'title', 'photo' => 'ringroad', 'banner' => 'Complete the survey below for exclusive access to our top package deals', 'tagline' => 'Custom Tours, Great Deals, No Hidden Costs', 'subtitle' => null, 'quizSteps' => null, 'image' => null])
<section class="relative isolate overflow-hidden bg-brand-navy text-center text-white">
    @if ($image)<x-ref-image :path="$image" :eager="true" class="absolute inset-0 -z-20 h-full w-full" aria-hidden="true" />
    @else<x-photo :key="$photo" alt="" :eager="true" sizes="100vw" class="absolute inset-0 -z-20 h-full w-full" aria-hidden="true" />@endif
    <div class="hero-shade absolute inset-0 -z-10"></div>
    <div class="mx-auto max-w-site px-4 {{ $variant === 'plain' ? 'pb-20 pt-36 md:pt-44 lg:pb-24 lg:pt-48' : 'pb-10 pt-24 md:pt-32 lg:px-14 lg:pt-[152px]' }}">
        @if ($variant === 'find')
            <p class="font-display text-[15px] font-bold uppercase leading-7 !text-white md:text-5xl md:leading-tight">Find the best value vacation<span class="block text-brand-cta max-md:hidden">Trip to Iceland</span></p>
            <h1 class="mx-auto mt-6 max-w-3xl font-display text-xl font-semibold !text-white max-md:sr-only md:text-3xl">{{ $title }}</h1>
            @if ($tagline)<p class="mt-2 font-display text-lg font-semibold max-md:hidden">{{ $tagline }}</p>@endif
        @else
            <h1 class="text-[32px] font-bold uppercase leading-[40px] !text-white lg:text-[65px] lg:leading-[78px]">{{ $title }}</h1>
            @if ($subtitle)<p class="mt-2 text-lg">{{ $subtitle }}</p>@endif
            @if ($variant === 'title')<p class="mx-auto mt-5 inline-block max-w-xl bg-brand-cta px-6 py-3 max-md:hidden text-[16px] font-medium uppercase leading-6 lg:text-[20px] lg:leading-[30px]">{{ $banner }}</p>@endif
        @endif
        @if ($variant !== 'plain' && $quizSteps)
            <div class="mt-6"><x-quiz-card :steps="$quizSteps" /></div>
            @if ($variant === 'title')<p class="anim-pulse mt-8 text-[20px] font-bold uppercase leading-9 text-white md:text-[26px] lg:text-[40px] lg:leading-[65px]">Search 100s of deals now</p>@endif
        @endif
    </div>
</section>
