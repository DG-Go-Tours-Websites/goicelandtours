@extends('layouts.app')

@section('content')
@php
    $s = fn ($k, $default) => ($homeSections[$k] ?? null) ?: $default;
    $ref = fn ($k) => \App\Support\Reference::image($k);
    $open = fn ($form = 'header_modal', $title = null) => "\$dispatch('open-enquiry', { form: '{$form}'".($title ? ", title: '".addslashes($title)."'" : '').' })';
    $categoryIcon = ['self-drive' => 'steering', 'private-escorted' => 'guide', 'coach-tours' => 'bus'];
    $groupBlurb = ['self-drive' => 'Enjoy Freedom & Flexibility', 'private-escorted' => 'Enjoy Comfort & Luxury', 'coach-tours' => 'Relax & Explore with Others'];
    $groupTitle = ['self-drive' => 'Self-Drive Tours Packages', 'private-escorted' => 'Chauffeur Driven Packages', 'coach-tours' => 'Coach Tours Packages'];
@endphp

{{-- 1. HERO: aurora background, centred message, quiz card, rating pill and a ticker of popular packages --}}
<section class="relative isolate overflow-hidden bg-brand-navy pt-20 text-center text-white md:pt-32 lg:pt-[168px]">
    <x-ref-image :path="$ref('hero')" :eager="true" class="absolute inset-0 -z-20 h-full w-full" aria-hidden="true" />
    <div class="absolute inset-0 -z-10 bg-gradient-to-b from-brand-navy/45 via-brand-navy/10 to-brand-navy/70"></div>
    <div class="mx-auto max-w-site px-4 pb-10 lg:px-14">
        <ul class="hidden flex-wrap items-center justify-center gap-x-6 gap-y-2 text-[12px] font-normal uppercase leading-[21px] tracking-[0.5px] text-white/90 sm:text-[14px] md:flex">
            <li class="flex items-center gap-2"><x-icon name="pin" class="h-4 w-4" />214 Tour Locations</li>
            <li class="hidden h-4 w-px bg-white/60 sm:block" aria-hidden="true"></li>
            <li class="flex items-center gap-2"><x-icon name="route" class="h-4 w-4" />149 PRIVATE Tours</li>
            <li class="hidden h-4 w-px bg-white/60 sm:block" aria-hidden="true"></li>
            <li class="flex items-center gap-2"><x-icon name="users" class="h-4 w-4" />12 Professional Guides</li>
        </ul>
        <h1 class="mx-auto mt-5 max-w-4xl text-[28px] font-black uppercase leading-[34px] !text-white lg:text-[44px] lg:leading-[53px]">
            {{ $s('hero_h1', 'Find the Best Value vacation') }}
            <span class="mt-2.5 inline-block rounded bg-brand-primary max-md:hidden px-5 py-1.5 text-[22px] font-bold leading-[26px] lg:mt-[15px] lg:text-[38px] lg:leading-[46px]">{{ $s('hero_h1_accent', 'Trip to Iceland') }}</span>
        </h1>
        <p class="mx-auto mt-4 max-w-xl text-[18px] font-semibold capitalize leading-[22px] tracking-[1px] text-white max-md:hidden lg:text-[22px] lg:leading-[26px]">{{ $s('hero_sub', 'Complete the Survey Below for Exclusive Access to Our Top Package Deals') }}</p>

        <div class="mt-6 max-md:mt-5"><x-quiz-card :steps="$quizSteps" /></div>

        <p class="anim-pulse mt-10 text-[22px] font-bold capitalize leading-[22px] text-white lg:text-[32px] lg:leading-8">Search 100s Of Deals Now</p>
        <div class="mx-auto mt-5 inline-flex flex-wrap items-center justify-center gap-x-3 gap-y-1 rounded-xl bg-white/20 px-4 py-2 backdrop-blur md:gap-x-6 md:px-6 md:py-3">
            <img src="{{ asset('images/ref/home/google-white.webp') }}" alt="Google" width="120" height="42" class="h-6 w-auto md:h-[42px]">
            <img src="{{ asset('images/ref/home/stars-white.webp') }}" alt="5 stars" width="117" height="20" class="h-3 w-auto md:h-5">
            <span class="font-system text-[11px] font-bold leading-[18px] md:text-[14px]">Excellent{{ \App\Support\GoogleReviews::count() ? ' • '.number_format(\App\Support\GoogleReviews::count()).'+ reviews' : '' }}</span>
        </div>
    </div>
    {{-- Ticker of popular packages (decorative; hidden from assistive tech, paused for reduced motion) --}}
    <div class="overflow-hidden border-t border-white/10 py-6" aria-hidden="true">
        <div class="marquee flex w-max items-center gap-8 whitespace-nowrap text-[16px] leading-[22px] text-white lg:text-[18px]">
            @foreach ([1, 2] as $_)
                @foreach ($ticker as $title)<span>{{ $title }}</span><x-icon name="arrow-right" class="h-5 w-8 text-white/80" />@endforeach
            @endforeach
        </div>
    </div>
</section>

{{-- 2. TRUST ROW --}}
<section class="hidden bg-brand-grey py-12 md:block lg:py-[63px]">
    <ul class="mx-auto grid max-w-site gap-10 px-4 text-center md:grid-cols-3 lg:px-14">
        @foreach ([['bus', 'Prioritizing Your Safety', 'Your safety is our top priority. Every tour meets the highest safety standards for your peace of mind.'], ['badge', 'Expertly Certified Guides', 'Our guides are fully trained and certified in first aid and safety protocols for your protection.'], ['coin', 'Unbeatable Offers', 'Our packages are budget-friendly and packed with fun, ensuring you enjoy every moment.']] as [$icon, $title, $text])
            <li>
                <x-icon :name="$icon" class="mx-auto h-[60px] w-[60px] text-brand-primary" />
                <h2 class="mt-4 text-[24px] leading-[29px]">{{ $title }}</h2>
                <p class="mx-auto mt-[17px] max-w-sm font-lead text-[16px] leading-6 text-brand-navy">{{ $text }}</p>
            </li>
        @endforeach
    </ul>
</section>

{{-- 3. INTRO (image left, text right) --}}
<section class="bg-white py-[50px] lg:py-[90px]">
    <div class="mx-auto grid max-w-site items-center gap-8 px-4 lg:grid-cols-2 lg:gap-10 lg:px-[60px]">
        <x-ref-image :path="$ref('intro_1')" alt="Iceland getaways" sizes="(min-width:1024px) 560px, 100vw" class="aspect-[700/452] w-full" />
        <div>
            @php $introTitle = $s('intro_title', 'Iceland Getaways, Vacation Packages & Tours'); $first = strtok($introTitle, ' '); @endphp
            <h2 class="t-h2-md"><span class="text-brand-primary">{{ $first }}</span> {!! str_replace('Getaways, ', 'Getaways,<br class="hidden lg:block"> ', e(trim(substr($introTitle, strlen($first))))) !!}</h2>
            <div class="t-lead mt-5 space-y-5 md:hidden">
                <p>Explore Iceland with personalized travel packages designed around your style, budget, and schedule. From budget adventures to luxury escapes, our local Icelandic team shares insider knowledge, hidden gems, and iconic sights.</p>
                <p>Solo trip or group adventure—your unforgettable Iceland journey starts here.</p>
            </div>
            <div class="t-lead mt-5 hidden md:block">
                <p>{{ $s('intro_p1', 'Discover Iceland like a local with Go Iceland Tours! We specialize in personalized travel packages, from budget adventures to luxury escapes, tailored to your style and budget.') }}</p>
                <p>{{ $s('intro_p2', 'Our Icelandic team brings insider knowledge of hidden gems and iconic sites for an unforgettable experience.') }}</p>
                <p><a href="{{ route('pages.show', 'contact-us') }}" x-data @click.prevent="{{ $open('header_modal', 'Plan your dream trip') }}" class="text-brand-primary underline">Click here to plan your dream trip</a> today!</p>
                <p>At Go Iceland Tours, we cover Iceland from coast to coast, showcasing iconic landmarks and hidden gems. Enjoy a hassle-free, tailored journey that fits your budget and schedule—no surprises, just unforgettable experiences.</p>
                <p>From solo trips to group adventures, we offer affordable options for every traveler. Whether it’s a quick escape or a bucket-list journey, your dream Icelandic adventure starts here!</p>
            </div>
            <a href="{{ route('pages.show', 'contact-us') }}" x-data @click.prevent="{{ $open() }}" class="btn-ref mt-10">Get Quote Now</a>
        </div>
    </div>
</section>

{{-- 4. CHOOSE A CATEGORY --}}
<section class="bg-brand-grey py-[50px] lg:py-[90px]" id="tour-types">
    <div class="mx-auto max-w-site px-4 lg:px-[60px]">
        <h2 class="t-h2 mb-10 text-center">Choose A Category</h2>
        <div class="m-swipe grid gap-8 max-md:-mx-4 max-md:scroll-px-4 max-md:px-4 max-md:pb-2 max-md:[--m-w:86%] md:grid-cols-3" x-data x-dots>
            @foreach ($tourTypes as $type)
                <article class="flex flex-col overflow-hidden rounded-lg bg-white shadow-md max-md:rounded-2xl">
                    <div class="relative">
                        <x-ref-image :path="$ref('cat_'.$type->slug)" :alt="$type->name.' tours'" class="aspect-[367/205] w-full" />
                        <img src="{{ asset('images/ref/home/cat-icon-'.$type->slug.'.webp') }}" srcset="{{ asset('images/ref/home/cat-icon-'.$type->slug.'-140.webp') }} 140w, {{ asset('images/ref/home/cat-icon-'.$type->slug.'.webp') }} 266w" sizes="(min-width: 768px) 114px, 76px" alt="" width="114" height="114" loading="lazy" class="absolute -bottom-12 right-4 h-[114px] w-[114px] rounded-full bg-white max-md:-bottom-8 max-md:h-[76px] max-md:w-[76px] max-md:shadow-lg max-md:ring-4 max-md:ring-white">
                    </div>
                    <div class="flex flex-1 flex-col px-5 pb-6 pt-5">
                        <h3 class="text-[22px] font-semibold capitalize leading-[22px] lg:text-[24px] lg:leading-6">{{ $type->name }}</h3>
                        <p class="mt-2.5 flex items-center gap-2 text-[18px] font-medium leading-[27px] text-brand-navy max-md:text-[15px]"><x-icon name="calendar" class="h-5 w-5 text-brand-cta" />Custom Built Itinerary</p>
                        <p class="mt-5 flex items-center gap-2 text-[15px] font-semibold leading-[15px] max-md:mt-3">
                            <img src="{{ asset('images/ref/home/stars-gold.webp') }}" alt="5 out of 5 stars" width="83" height="14" loading="lazy">
                            <a href="{{ route('pages.show', 'testimonial') }}" class="font-bold text-brand-primary underline">{{ \App\Support\GoogleReviews::count() ? number_format(\App\Support\GoogleReviews::count()).'+ Google reviews' : 'Read our reviews' }}</a>
                        </p>
                        <hr class="my-4 border-gray-300">
                        <p class="flex-1 font-lead text-[14px] font-light leading-[21px] text-[#021322] max-md:line-clamp-4 max-md:flex-none max-md:leading-[22px] lg:text-[16px]">{{ $type->summary }}</p>
                        <div class="max-md:mt-auto max-md:grid max-md:grid-cols-2 max-md:gap-2.5 max-md:pt-4">
                        <a href="{{ route('tour-types.show', $type->slug) }}" class="mt-7 inline-flex items-center gap-2 text-[15px] font-medium leading-[15px] text-brand-primary max-md:order-2 max-md:!mt-0 max-md:h-12 max-md:justify-center max-md:rounded-lg max-md:border max-md:border-brand-primary">More Info <x-icon name="arrow-right" class="h-4 w-4" /><span class="sr-only"> about {{ $type->name }} tours</span></a>
                        <a href="{{ route('pages.show', 'contact-us') }}" x-data @click.prevent="{{ $open('header_modal', 'Get a Quote: '.$type->name) }}" class="mt-10 block whitespace-nowrap rounded-[5px] bg-brand-cta p-[15px] text-center text-[16px] leading-6 text-white hover:brightness-110 max-md:order-1 max-md:!mt-0 max-md:flex max-md:h-12 max-md:items-center max-md:justify-center max-md:rounded-lg max-md:!p-0 max-md:font-medium lg:text-[20px]">Get a Quote</a>
                        <a href="{{ route('pages.show', 'contact-us') }}" x-data @click.prevent="{{ $open('ask_question', 'Ask Us a Question: '.$type->name) }}" class="max-md:hidden mt-3 block rounded-[5px] border border-brand-cta p-[14px] text-center text-[16px] leading-6 text-brand-cta hover:bg-brand-cta hover:text-white lg:text-[20px]">Ask Us A Question</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- 5. SECOND INTRO (text left, image right on large screens as on the reference: image left, text right) --}}
<section class="bg-white py-[50px] lg:py-[90px]">
    <div class="mx-auto grid max-w-site items-center gap-8 px-4 lg:grid-cols-2 lg:gap-10 lg:px-[60px]">
        <x-ref-image :path="$ref('intro_2')" alt="Tours all over Iceland" sizes="(min-width:1024px) 580px, 100vw" class="aspect-[676/440] w-full" />
        <div>
            <h2 class="t-h2-sm capitalize"><span class="text-brand-primary">Cheap Tours And Packages</span> Getaways,<br class="hidden lg:block"> All Over Iceland To Suit All Tastes</h2>
            <div class="t-lead mt-5 space-y-5 md:hidden">
                <p>Explore Iceland’s legendary landscapes, Viking heritage, and natural wonders—from volcanic fields and black sand beaches to charming towns and the magical Northern Lights.</p>
                <p>Whether you seek adventure, romance, history, or a journey into your Nordic roots, Iceland offers an unforgettable experience.</p>
            </div>
            <div class="t-lead mt-5 space-y-[22px] max-md:hidden">
                <p>Iceland is a land of myths, Vikings, and breathtaking landscapes. From lava fields to the northern lights, it offers both thrilling adventures and serene escapes.</p>
                <p>Our tours cover it all—volcanic wonders, black sand beaches, charming towns, and vibrant cities that blend seamlessly with untamed nature. Whether you seek history, romance, or adventure, Iceland delivers an unforgettable experience.</p>
                <p>For those with Nordic roots, Iceland is more than a destination—it’s a journey into your heritage. Explore the land of fire and ice and create memories that will last a lifetime.</p>
            </div>
            <a href="{{ route('pages.show', 'contact-us') }}" x-data @click.prevent="{{ $open() }}" class="btn-ref mt-10">Get Quote Now</a>
        </div>
    </div>
</section>

{{-- 6. PACKAGES: a banner + carousel per tour type --}}
<section class="bg-white pb-14 lg:pb-20" id="packages">
    <div class="mx-auto max-w-site px-4 lg:px-[60px]">
        <h2 class="t-h2-sm">Best All-Inclusive Tours for Stress-Free, Luxury Travel</h2>
        <p class="t-lead mt-5">From accommodations and meals to transfers and curated activities, these top-rated all-inclusive tours give you maximum value and comfort. Explore the packages travelers love most.</p>

        @foreach ($tourTypes as $type)
            @php
                $list = $groups[$type->slug] ?? collect();
                $flip = $loop->even; // rows alternate: banner left, then banner right, as on the reference
                $slides = $list->take(6); // as on the reference: six in the wide-screen carousel, every package in the phone one
            @endphp
            @continue($list->isEmpty())
            <div class="mt-12 grid gap-6 {{ $loop->first ? '' : 'lg:mt-[170px]' }} {{ $flip ? 'lg:grid-cols-[minmax(0,7.5fr)_minmax(0,3fr)]' : 'lg:grid-cols-[minmax(0,3fr)_minmax(0,7.5fr)]' }}" x-data="carousel({{ $slides->count() }})">
                <a href="{{ route('tour-types.show', $type->slug) }}" class="group relative flex min-h-[190px] flex-col md:min-h-[320px] items-center justify-end overflow-hidden bg-brand-navy p-5 text-center text-white md:p-8 lg:min-h-full {{ $flip ? 'lg:order-last' : '' }}">
                    <x-ref-image :path="$ref('tile_'.$type->slug)" class="absolute inset-0 h-full w-full transition duration-500 group-hover:scale-105" aria-hidden="true" />
                    <span class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-black/30"></span>
                    <img src="{{ asset('images/ref/banner-icon-'.$type->slug.'.webp') }}" alt="" width="70" height="70" loading="lazy" class="relative mx-auto h-16 w-auto brightness-0 invert">
                    <span class="relative mt-4 text-[25px] font-medium leading-[28px] lg:text-[40px] lg:leading-[44px]">{{ $groupTitle[$type->slug] ?? $type->name }}</span>
                    <span class="relative mt-5 text-[18px] font-medium leading-5 text-brand-tint-2 lg:text-[22px] lg:leading-6">{{ $groupBlurb[$type->slug] ?? '' }}</span>
                </a>
                <div class="relative min-w-0" @mouseenter="hover = true" @mouseleave="hover = false" @focusin="hover = true" @focusout="hover = false" @touchstart.passive="stop()">
                    <div x-ref="track" @scroll.passive="sync()" class="no-scrollbar flex snap-x snap-mandatory gap-6 overflow-x-auto pb-3 max-md:-mx-4 max-md:scroll-px-4 max-md:gap-3 max-md:px-4" tabindex="0" role="group" aria-label="{{ $type->name }} packages">
                        @foreach ($slides as $package)
                            <div class="w-[86%] shrink-0 snap-start md:w-[calc(50%-12px)]">@include('partials.home-package')</div>
                        @endforeach
                        {{-- Phones only: the packages beyond the wide-screen carousel's six (they follow in order, since the copies are hidden on phones). --}}
                        @php $more = $list->slice(6)->values(); @endphp
                        {{-- Copies of the first two cards so the loop runs on without a jump; hidden from keyboard and screen readers. --}}
                        @foreach ($list->take(2) as $package)
                            <div class="w-full shrink-0 snap-start max-md:hidden md:w-[calc(50%-12px)]" aria-hidden="true" inert>@include('partials.home-package')</div>
                        @endforeach
                        @foreach ($more as $package)
                            <div class="w-[86%] shrink-0 snap-start md:hidden">@include('partials.home-package')</div>
                        @endforeach
                    </div>
                    <button type="button" @click="stop(); move(-1)" class="absolute -left-4 top-24 hidden h-12 w-12 items-center justify-center rounded-full bg-brand-navy/80 text-white shadow hover:bg-brand-navy lg:flex" aria-label="Previous package"><x-icon name="arrow-left" class="h-6 w-6" /></button>
                    <button type="button" @click="stop(); move(1)" class="absolute -right-4 top-24 hidden h-12 w-12 items-center justify-center rounded-full bg-brand-navy/80 text-white shadow hover:bg-brand-navy lg:flex" aria-label="Next package"><x-icon name="arrow-right" class="h-6 w-6" /></button>
                    {{-- Phones: arrows and position, since there can be a dozen packages --}}
                    @if ($list->count() > 1)
                        <div class="mt-1 flex items-center justify-center gap-4 md:hidden">
                            <button type="button" @click="stop(); move(-1)" class="flex h-11 w-11 items-center justify-center rounded-full border border-brand-primary text-brand-primary active:bg-brand-primary active:text-white" aria-label="Previous package"><x-icon name="arrow-left" class="h-5 w-5" /></button>
                            <div class="w-28 text-center">
                                <p class="text-[14px] font-semibold tabular-nums text-brand-navy"><span x-text="page + 1">1</span> / {{ $list->count() }}</p>
                                <div class="mt-1.5 h-1 overflow-hidden rounded bg-brand-cta/20" aria-hidden="true"><div class="h-full bg-brand-cta transition-all" :style="`width:${(page + 1) / {{ $list->count() }} * 100}%`"></div></div>
                            </div>
                            <button type="button" @click="stop(); move(1)" class="flex h-11 w-11 items-center justify-center rounded-full border border-brand-primary text-brand-primary active:bg-brand-primary active:text-white" aria-label="Next package"><x-icon name="arrow-right" class="h-5 w-5" /></button>
                        </div>
                    @endif
                    <div class="mt-2 flex justify-center gap-2 max-md:hidden sm:gap-3">
                        @foreach ($slides as $package)
                            <button type="button" @click="stop(); go({{ $loop->index }})" class="group/bar w-full max-w-20 py-2" aria-label="Show package {{ $loop->iteration }}: {{ $package->title }}" :aria-current="page === {{ $loop->index }}">
                                <span class="block h-1.5 transition-colors" :class="page === {{ $loop->index }} ? 'bg-brand-cta' : 'bg-brand-cta/20 group-hover/bar:bg-brand-cta/50'"></span>
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- 7. TESTIMONIALS: three in view, looping --}}
<section class="bg-[#fafafa] py-[50px] lg:py-[90px]">
    <div class="mx-auto max-w-site px-4 text-center lg:px-[60px]">
        <h2 class="t-h2 mx-auto max-w-lg">What Our Customers Are Saying</h2>
        @include('partials.review-carousel', ['reviews' => $testimonials->values()])
    </div>
</section>


{{-- 8. COUNTERS + CALL TO ACTION --}}
<section class="relative isolate overflow-hidden bg-brand-navy py-16 text-center text-white max-md:py-11 lg:py-20">
    <x-ref-image :path="$ref('cta')" class="absolute inset-0 -z-20 h-full w-full" aria-hidden="true" />
    <div class="absolute inset-0 -z-10 bg-brand-navy/75"></div>
    <div class="mx-auto max-w-site px-4 lg:px-[60px]">
        <x-icon name="percent" class="mx-auto h-24 w-24 max-md:h-16 max-md:w-16" />
        <h2 class="mt-6 text-[25px] font-semibold leading-[38px] !text-white max-md:mt-4 max-md:text-balance max-md:text-[clamp(18px,5.2vw,23px)] max-md:leading-[1.45] lg:text-[40px] lg:leading-[60px]">{!! nl2br(e($s('cta_title', "Embark on Your Next Adventure
Book Your Dream Tour Today!"))) !!}</h2>
        <p class="mt-3 text-white/90">{{ $s('cta_text', '') }}</p>
        <dl class="mx-auto mt-10 grid max-w-[1020px] grid-cols-4 gap-2 max-md:mt-7 max-md:max-w-sm max-md:grid-cols-2 max-md:gap-3 md:gap-[22px]">
            @foreach ([[214, 'Iceland Locations', 'pin'], [149, 'Private Tours', 'route'], [12, 'Personal Advisors', 'users'], [7, 'Days Support', 'headset']] as [$n, $label, $icon])
                <div class="rounded-xl border-2 border-white px-1 py-5 max-md:flex max-md:flex-col max-md:items-center max-md:rounded-2xl max-md:border max-md:border-white/35 max-md:bg-white/10 max-md:px-2 max-md:py-4 max-md:backdrop-blur-sm md:px-3" x-data="countUp({{ $n }})" x-init="start()">
                    <x-icon :name="$icon" class="mb-1.5 h-6 w-6 text-brand-gold md:hidden" />
                    <dd class="text-[22px] font-bold leading-[30px] max-md:text-[34px] max-md:leading-10 md:text-[40px] md:leading-[48px] lg:text-[48px] lg:leading-[58px]" x-text="shown">{{ $n }}</dd>
                    <dt class="mx-auto mt-[5px] max-w-[110px] font-lead text-[10px] font-light uppercase leading-[14px] max-md:mt-0.5 max-md:max-w-none max-md:text-[12px] max-md:font-normal max-md:leading-4 max-md:tracking-wide md:text-[14px] md:leading-[19px] lg:text-[16px]">{{ $label }}</dt>
                </div>
            @endforeach
        </dl>
        <a href="{{ route('pages.show', 'contact-us') }}" x-data @click.prevent="{{ $open() }}" class="mt-10 inline-block rounded-[3px] bg-brand-cta px-14 py-5 text-[20px] font-semibold leading-6 text-white hover:brightness-110 max-md:mt-7 max-md:block max-md:w-full max-md:max-w-sm max-md:mx-auto max-md:rounded-lg max-md:py-4 max-md:text-[18px] lg:text-[24px]">Get Free Quote</a>
    </div>
</section>

{{-- 9. A LIFETIME EXPERIENCE --}}
<section class="bg-brand-grey py-[50px] lg:py-[90px]">
    <div class="mx-auto max-w-site px-4 lg:px-[60px]">
        <h2 class="t-h2 mx-auto max-w-5xl text-center">A Lifetime Experience. Fulfill your Bucket List!</h2>
        <p class="mx-auto mt-5 max-w-3xl text-center font-lead text-[14px] font-light leading-[22px] text-[#021a29] lg:text-[20px] lg:leading-[26px]">At Go Iceland Tours, we take pride in our deep connection to Iceland. Our passionate local guides go beyond the ordinary—uncovering hidden gems, sharing captivating stories, and bringing Iceland’s history, culture, and landscapes to life. Experience the authentic Iceland that only locals can offer!</p>
        {{-- [picture number, name, tall?] per column --}}
        <div class="m-swipe m-swipe-flat mt-10 grid gap-5 md:grid-cols-3" x-data x-dots="figure">
            @foreach ([[[0, 'Northern Sky', false], [1, 'Borgarfjörður', true]], [[2, 'Höfn', true], [3, 'Blue Lagoon', false]], [[4, 'JÖKULSÁRLÓN', false], [5, 'Egilsstaðir', true]]] as $column)
                <div class="flex flex-col gap-6">
                    @foreach ($column as [$i, $label, $tall])
                        <figure class="relative overflow-hidden {{ $tall ? 'h-[420px] lg:h-[580px]' : 'h-[260px] lg:h-[350px]' }}">
                            <x-ref-image :path="$ref('place_'.$i)" :alt="$label" sizes="(min-width:768px) 460px, 100vw" class="h-full w-full" />
                            <figcaption class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/70 to-transparent p-6 text-[30px] font-semibold leading-9 text-white">{{ $label }}</figcaption>
                        </figure>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 10. HASSLE-FREE PAYMENTS --}}
<section class="bg-white py-[50px] lg:py-[90px]">
    <div class="mx-auto max-w-site px-4 lg:px-[60px]">
        <h2 class="t-h2 mx-auto max-w-4xl text-center">Enjoy Hassle-Free Payments with Our Easy Online Booking System</h2>
        <p class="t-sub mx-auto mt-5 max-w-3xl text-center text-[#021a29]">Group trips are meant to be fun, not frustrating. Our hassle-free payment system handles everything for you, so you can book faster and keep your group organized with ease.</p>
        @php $perks = [
            ['No More Payment Hassles', 'Each traveler can pay individually online—making group payment management effortless and stress-free.'],
            ['Fast & Secure Payments', 'Experience quick, safe, and reliable transactions from anywhere, giving you total peace of mind.'],
            ['Instant Booking Confirmation', 'As soon as your group completes payment, your booking confirmation is sent instantly for seamless planning.'],
            ['Flexible Payment Options', 'Pick the payment option that works best for everyone, ensuring a smooth and flexible booking experience.'],
        ]; @endphp
        <div class="mt-10" x-data="carousel(4)" @mouseenter="hover = true" @mouseleave="hover = false" @focusin="hover = true" @focusout="hover = false" @touchstart.passive="stop()">
            <div x-ref="track" @scroll.passive="sync()" class="no-scrollbar flex snap-x snap-mandatory gap-5 overflow-x-auto pt-3 lg:grid lg:!cursor-auto lg:select-text lg:grid-cols-4 lg:overflow-visible" tabindex="0" role="group" aria-label="Payment benefits">
                @foreach (array_merge($perks, $perks) as $i => [$title, $text])
                    @php $filled = $i % 4 === 0; @endphp
                    <div class="min-h-[320px] w-[80%] shrink-0 snap-start border border-brand-primary p-7 text-left transition-transform hover:-translate-y-2.5 sm:w-[calc(50%-10px)] lg:w-auto {{ $i >= 4 ? 'lg:hidden' : '' }} {{ $filled ? 'bg-brand-primary text-white' : 'bg-white text-brand-navy' }}" @if ($i >= 4) aria-hidden="true" inert @endif>
                        <img src="{{ asset('images/ref/home/pay-'.($i % 4 + 1).'.webp') }}" alt="" width="56" height="56" loading="lazy" class="h-14 w-14 brightness-0 {{ $filled ? 'invert' : '' }}">
                        <h3 class="mt-7 text-[18px] leading-[23px] lg:text-[20px] lg:leading-[25px] {{ $filled ? '!text-white' : '' }}">{{ $title }}</h3>
                        <p class="mt-4 font-lead text-[16px] font-light leading-[22px] lg:text-[18px]">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- 11. PARTNERS: a continuous logo strip (stands still, wrapped, for reduced motion) --}}
<section class="bg-brand-navy py-[50px] text-center lg:py-[90px]">
    <img src="{{ asset('images/ref/home/partners-icon.webp') }}" alt="" width="67" height="76" loading="lazy" class="mx-auto h-[76px] w-auto">
    <h2 class="mt-5 text-[25px] uppercase leading-[35px] !text-white lg:text-[40px] lg:leading-10">Our Partners</h2>
    <div class="partners mt-12 overflow-hidden lg:mt-[70px]">
        <div class="partners-track flex w-max items-center">
            @foreach ([false, true] as $copy)
                <ul class="partners-set flex shrink-0 items-center" @if ($copy) aria-hidden="true" @endif>
                    @for ($i = 0; $i < 8; $i++)
                        @if ($ref('partner_'.$i))<li class="flex h-[90px] w-[170px] shrink-0 items-center justify-center px-2.5 sm:w-[230px] lg:w-[265px]"><img src="{{ asset($ref('partner_'.$i)) }}" alt="{{ $copy ? '' : 'Partner brand logo' }}" loading="lazy" class="max-h-full max-w-full object-contain"></li>@endif
                    @endfor
                </ul>
            @endforeach
        </div>
    </div>
</section>

{{-- 12. ARTICLES --}}
@if ($articles->isNotEmpty())
<section class="hidden bg-[#f7f8fa] py-[50px] md:block lg:py-[90px]">
    <div class="mx-auto max-w-site px-4 lg:px-[60px]">
        <h2 class="t-h2 mb-10 text-center">Our Articles</h2>
        <div class="grid gap-8 md:grid-cols-3">
            @foreach ($articles as $a)
                <article class="overflow-hidden bg-[#f7f8fa] shadow-md">
                    @if (! empty($a->sections['image']))<x-ref-image :path="$a->sections['image']" sizes="(min-width:768px) 380px, 100vw" class="aspect-[16/10] w-full" />@else<x-photo :key="$loop->index % 2 ? 'skogafoss' : 'ringroad'" sizes="(min-width:768px) 380px, 100vw" class="aspect-[16/10] w-full" />@endif
                    <div class="p-5">
                        <p class="flex items-center gap-3 text-[13px] text-gray-500"><span class="flex items-center gap-1.5 uppercase"><x-icon name="badge" class="h-4 w-4 text-brand-primary" />Blog</span><span aria-hidden="true">|</span><span class="flex items-center gap-1.5"><x-icon name="calendar" class="h-4 w-4 text-brand-primary" />{{ $a->created_at?->format('F j, Y') }}</span></p>
                        <h3 class="mt-2 text-[20px] font-semibold leading-[26px]"><a href="{{ route('blog.show', \Illuminate\Support\Str::after($a->slug, 'blog/')) }}" class="hover:text-brand-primary">{{ $a->title }}</a></h3>
                        <a href="{{ route('blog.show', \Illuminate\Support\Str::after($a->slug, 'blog/')) }}" class="mt-5 flex w-fit items-center gap-2 border-t border-gray-300 pt-5 pr-24 text-[16px] font-semibold uppercase leading-4 text-brand-primary">Read More<span class="sr-only"> about {{ $a->title }}</span><x-icon name="arrow-right" class="h-4 w-4" /></a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

@push('head')
<link rel="preload" as="image" href="{{ asset($ref('hero')) }}" fetchpriority="high">
<script type="application/ld+json">
{!! json_encode(['@context' => 'https://schema.org', '@type' => 'TravelAgency', 'name' => $site['brand'], 'url' => url('/'), 'telephone' => $site['phone'], 'email' => $site['email']], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
</script>
@endpush
@endsection
