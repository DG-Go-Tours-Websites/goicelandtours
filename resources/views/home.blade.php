@extends('layouts.app')

{{-- The header floats transparently over the hero on this page (see partials/header.blade.php). --}}
@section('overlay', '1')

@section('content')
@php
    $s = fn ($k, $default) => ($homeSections[$k] ?? null) ?: $default;
    $open = fn ($form = 'header_modal', $title = null) => "\$dispatch('open-enquiry', { form: '{$form}'".($title ? ", title: '".addslashes($title)."'" : '').' })';
    $categoryIcon = ['self-drive' => 'steering', 'private-escorted' => 'guide', 'coach-tours' => 'bus'];
    $groupBlurb = ['self-drive' => 'Enjoy Freedom & Flexibility', 'private-escorted' => 'Enjoy Comfort & Convenience', 'coach-tours' => 'Relax & Explore with Others'];
    $groupTitle = ['self-drive' => 'Self-Drive Tours Packages', 'private-escorted' => 'Chauffeur Driven Packages', 'coach-tours' => 'Coach Tours Packages'];
@endphp

{{-- 1. HERO: aurora background, centred message, quiz card, rating pill and a ticker of popular packages --}}
<section class="relative isolate overflow-hidden bg-brand-navy pt-32 text-center text-white lg:pt-40">
    <x-photo key="aurora" alt="" :eager="true" sizes="100vw" class="absolute inset-0 -z-20 h-full w-full" aria-hidden="true" />
    <div class="absolute inset-0 -z-10 bg-gradient-to-b from-brand-navy/45 via-brand-navy/10 to-brand-navy/70"></div>
    <div class="mx-auto max-w-[1280px] px-4 pb-10 lg:px-14">
        <ul class="flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-[13px] font-medium uppercase tracking-wide sm:text-sm">
            <li class="flex items-center gap-2"><x-icon name="pin" class="h-4 w-4" />214 Tour Locations</li>
            <li class="hidden h-4 w-px bg-white/60 sm:block" aria-hidden="true"></li>
            <li class="flex items-center gap-2"><x-icon name="route" class="h-4 w-4" />149 PRIVATE Tours</li>
            <li class="hidden h-4 w-px bg-white/60 sm:block" aria-hidden="true"></li>
            <li class="flex items-center gap-2"><x-icon name="users" class="h-4 w-4" />12 Professional Guides</li>
        </ul>
        <h1 class="mx-auto mt-5 max-w-4xl font-display text-[2rem] font-bold uppercase leading-[1.1] !text-white sm:text-5xl lg:text-[3.4rem]">
            {{ $s('hero_h1', 'Find the Best Value vacation') }}
            <span class="mt-3 inline-block rounded bg-brand-primary px-5 py-1.5 sm:mt-4">{{ $s('hero_h1_accent', 'Trip to Iceland') }}</span>
        </h1>
        <p class="mx-auto mt-5 max-w-xl font-display text-lg font-semibold leading-snug tracking-wide text-white sm:text-2xl">{{ $s('hero_sub', 'Complete the Survey Below for Exclusive Access to Our Top Package Deals') }}</p>

        <div class="mt-6"><x-quiz-card :steps="$quizSteps" /></div>

        <p class="mt-10 font-display text-3xl font-bold text-white/85 sm:text-4xl">Search 100s Of Deals Now</p>
        <div class="mx-auto mt-5 inline-flex flex-wrap items-center justify-center gap-x-6 gap-y-1 rounded-xl bg-white/20 px-6 py-3 backdrop-blur">
            <span class="font-serif text-3xl leading-none">Google</span>
            <span class="flex text-brand-gold" aria-hidden="true">@for ($i = 0; $i < 5; $i++)<x-icon name="star" class="h-5 w-5" />@endfor</span>
            <span class="text-sm font-semibold">Excellent • 192+ reviews</span>
        </div>
    </div>
    {{-- Ticker of popular packages (decorative; hidden from assistive tech, paused for reduced motion) --}}
    <div class="overflow-hidden border-t border-white/10 py-6" aria-hidden="true">
        <div class="marquee flex w-max items-center gap-8 whitespace-nowrap text-[15px] text-white">
            @foreach ([1, 2] as $_)
                @foreach ($ticker as $title)<span>{{ $title }}</span><x-icon name="arrow-right" class="h-5 w-8 text-white/80" />@endforeach
            @endforeach
        </div>
    </div>
</section>

{{-- 2. TRUST ROW --}}
<section class="bg-brand-grey py-12">
    <ul class="mx-auto grid max-w-[1280px] gap-10 px-4 text-center md:grid-cols-3 lg:px-14">
        @foreach ([['bus', 'Prioritizing Your Safety', 'Your safety is our top priority. Every tour meets the highest safety standards for your peace of mind.'], ['badge', 'Expertly Certified Guides', 'Our guides are fully trained and certified in first aid and safety protocols for your protection.'], ['coin', 'Unbeatable Offers', 'Our packages are budget-friendly and packed with fun, ensuring you enjoy every moment.']] as [$icon, $title, $text])
            <li>
                <x-icon :name="$icon" class="mx-auto h-14 w-14 text-brand-primary" />
                <h2 class="mt-4 text-2xl text-brand-navy">{{ $title }}</h2>
                <p class="mx-auto mt-3 max-w-sm font-display text-[15px] text-brand-navy">{{ $text }}</p>
            </li>
        @endforeach
    </ul>
</section>

{{-- 3. INTRO (image left, text right) --}}
<section class="bg-white py-14 lg:py-20">
    <div class="mx-auto grid max-w-[1280px] items-center gap-8 px-4 lg:grid-cols-2 lg:gap-10 lg:px-[60px]">
        <x-photo key="gullfoss" sizes="(min-width:1024px) 560px, 100vw" class="aspect-[560/474] w-full" />
        <div>
            @php $introTitle = $s('intro_title', 'Iceland Getaways, Vacation Packages & Tours'); $first = strtok($introTitle, ' '); @endphp
            <h2 class="text-3xl leading-tight sm:text-[40px]"><span class="text-brand-primary">{{ $first }}</span> {{ trim(substr($introTitle, strlen($first))) }}</h2>
            <div class="mt-6 space-y-3 font-display text-[17px] font-light leading-relaxed text-brand-ink">
                <p>{{ $s('intro_p1', 'Discover Iceland like a local with Go Iceland Tours! We specialize in personalized travel packages, from budget adventures to luxury escapes, tailored to your style and budget.') }}</p>
                <p>{{ $s('intro_p2', 'Our Icelandic team brings insider knowledge of hidden gems and iconic sites for an unforgettable experience.') }}</p>
                <p><a href="{{ route('pages.show', 'contact-us') }}" x-data @click.prevent="{{ $open('header_modal', 'Plan your dream trip') }}" class="text-brand-primary underline">Click here to plan your dream trip</a> today!</p>
                <p>At Go Iceland Tours, we cover Iceland from coast to coast, showcasing iconic landmarks and hidden gems. Enjoy a hassle-free, tailored journey that fits your budget and schedule—no surprises, just unforgettable experiences.</p>
                <p>From solo trips to group adventures, we offer affordable options for every traveler. Whether it’s a quick escape or a bucket-list journey, your dream Icelandic adventure starts here!</p>
            </div>
            <a href="{{ route('pages.show', 'contact-us') }}" x-data @click.prevent="{{ $open() }}" class="mt-7 inline-block rounded bg-brand-cta px-14 py-4 text-lg font-bold text-white hover:brightness-110">Get Quote Now</a>
        </div>
    </div>
</section>

{{-- 4. CHOOSE A CATEGORY --}}
<section class="bg-brand-grey py-14 lg:py-20" id="tour-types">
    <div class="mx-auto max-w-[1280px] px-4 lg:px-[60px]">
        <h2 class="mb-12 text-center text-4xl sm:text-5xl">Choose A Category</h2>
        <div class="grid gap-8 md:grid-cols-3">
            @foreach ($tourTypes as $type)
                <article class="flex flex-col overflow-hidden rounded-lg bg-white shadow-md">
                    <div class="relative">
                        <x-photo :key="config('photos.tour_types.'.$type->slug)" sizes="(min-width:768px) 380px, 100vw" class="aspect-[367/205] w-full" />
                        <span class="absolute -bottom-12 right-4 flex h-[110px] w-[110px] items-center justify-center rounded-full border-4 border-white bg-brand-cta text-white" aria-hidden="true"><x-icon :name="$categoryIcon[$type->slug] ?? 'route'" class="h-14 w-14" /></span>
                    </div>
                    <div class="flex flex-1 flex-col px-5 pb-6 pt-5">
                        <h3 class="text-[26px] text-brand-navy">{{ $type->name }}</h3>
                        <p class="mt-2 flex items-center gap-2 text-lg text-brand-navy"><x-icon name="calendar" class="h-5 w-5 text-brand-cta" />Custom Built Itinerary</p>
                        @if ($type->review_count)
                            <p class="mt-2 flex items-center gap-2 text-sm">
                                <span class="flex text-brand-gold" role="img" aria-label="5 out of 5 stars">@for ($i = 0; $i < 5; $i++)<x-icon name="star" class="h-4 w-4" />@endfor</span>
                                <a href="{{ route('pages.show', 'testimonial') }}" class="font-bold text-brand-primary underline">{{ $type->review_count }} reviews</a>
                            </p>
                        @endif
                        <hr class="my-4 border-gray-300">
                        <p class="flex-1 font-display text-[15px] font-light leading-relaxed text-brand-ink">{{ $type->summary }}</p>
                        <a href="{{ route('tour-types.show', $type->slug) }}" class="mt-5 inline-flex items-center gap-2 text-[15px] font-semibold text-brand-primary">More Info <x-icon name="arrow-right" class="h-4 w-4" /><span class="sr-only"> about {{ $type->name }} tours</span></a>
                        <a href="{{ route('pages.show', 'contact-us') }}" x-data @click.prevent="{{ $open('header_modal', 'Get a Quote: '.$type->name) }}" class="mt-5 block rounded bg-brand-cta px-5 py-3.5 text-center text-lg text-white hover:brightness-110">Get a Quote</a>
                        <a href="{{ route('pages.show', 'contact-us') }}" x-data @click.prevent="{{ $open('ask_question', 'Ask Us a Question: '.$type->name) }}" class="mt-3 block rounded border border-brand-cta px-5 py-3.5 text-center text-lg text-brand-cta hover:bg-brand-cta hover:text-white">Ask Us A Question</a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- 5. SECOND INTRO (text left, image right on large screens as on the reference: image left, text right) --}}
<section class="bg-white py-14 lg:py-20">
    <div class="mx-auto grid max-w-[1280px] items-center gap-8 px-4 lg:grid-cols-2 lg:gap-10 lg:px-[60px]">
        <x-photo key="hero" sizes="(min-width:1024px) 580px, 100vw" class="aspect-[580/513] w-full" />
        <div>
            <h2 class="text-3xl leading-tight sm:text-[40px]"><span class="text-brand-primary">Cheap Tours And Packages</span> Getaways, All Over Iceland To Suit All Tastes</h2>
            <div class="mt-6 space-y-4 font-display text-[17px] font-light leading-relaxed text-brand-ink">
                <p>Iceland is a land of myths, Vikings, and breathtaking landscapes. From lava fields to the northern lights, it offers both thrilling adventures and serene escapes.</p>
                <p>Our tours cover it all—volcanic wonders, black sand beaches, charming towns, and vibrant cities that blend seamlessly with untamed nature. Whether you seek history, romance, or adventure, Iceland delivers an unforgettable experience.</p>
                <p>For those with Nordic roots, Iceland is more than a destination—it’s a journey into your heritage. Explore the land of fire and ice and create memories that will last a lifetime.</p>
            </div>
            <a href="{{ route('pages.show', 'contact-us') }}" x-data @click.prevent="{{ $open() }}" class="mt-7 inline-block rounded bg-brand-cta px-14 py-4 text-lg font-bold text-white hover:brightness-110">Get Quote Now</a>
        </div>
    </div>
</section>

{{-- 6. PACKAGES: a banner + carousel per tour type --}}
<section class="bg-white pb-14 lg:pb-20" id="packages">
    <div class="mx-auto max-w-[1280px] px-4 lg:px-[60px]">
        <h2 class="text-3xl sm:text-[40px]">Best All-Inclusive Tours for Stress-Free, Luxury Travel</h2>
        <p class="mt-4 max-w-none font-display text-[17px] font-light leading-relaxed text-brand-ink">From accommodations and meals to transfers and curated activities, these top-rated all-inclusive tours give you maximum value and comfort. Explore the packages travelers love most.</p>

        @foreach ($tourTypes as $type)
            @php $list = $groups[$type->slug] ?? collect(); @endphp
            @continue($list->isEmpty())
            <div class="mt-12 grid gap-6 lg:grid-cols-[minmax(0,3fr)_minmax(0,7.5fr)]" x-data="{ page: 0, pages: {{ max(1, (int) ceil($list->count() / 2)) }},
                    go(d) { const t = $refs.track; t.scrollBy({ left: d * t.clientWidth, behavior: 'smooth' }); },
                    sync() { const t = $refs.track; this.page = Math.round(t.scrollLeft / t.clientWidth); } }">
                <a href="{{ route('tour-types.show', $type->slug) }}" class="group relative flex min-h-[320px] flex-col items-center justify-end overflow-hidden bg-brand-navy p-8 text-center text-white lg:min-h-full">
                    <x-photo :key="config('photos.tour_types.'.$type->slug)" alt="" sizes="(min-width:1024px) 380px, 100vw" class="absolute inset-0 h-full w-full transition duration-500 group-hover:scale-105" aria-hidden="true" />
                    <span class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-black/30"></span>
                    <span class="relative"><x-icon :name="$categoryIcon[$type->slug] ?? 'route'" class="mx-auto h-16 w-16" /></span>
                    <span class="relative mt-4 font-display text-3xl font-semibold leading-tight sm:text-4xl">{{ $groupTitle[$type->slug] ?? $type->name }}</span>
                    <span class="relative mt-4 font-display text-xl font-semibold text-white/90">{{ $groupBlurb[$type->slug] ?? '' }}</span>
                </a>
                <div class="relative min-w-0">
                    <div x-ref="track" @scroll.passive="sync()" class="no-scrollbar flex snap-x snap-mandatory gap-6 overflow-x-auto scroll-smooth pb-3" tabindex="0" role="group" aria-label="{{ $type->name }} packages">
                        @foreach ($list as $package)
                            <div class="w-full shrink-0 snap-start sm:w-[calc(50%-12px)]"><x-package-card :package="$package" /></div>
                        @endforeach
                    </div>
                    <button type="button" @click="go(-1)" class="absolute -left-4 top-24 hidden h-12 w-12 items-center justify-center rounded-full bg-brand-navy/80 text-white shadow hover:bg-brand-navy lg:flex" aria-label="Previous packages"><x-icon name="arrow-left" class="h-6 w-6" /></button>
                    <button type="button" @click="go(1)" class="absolute -right-4 top-24 hidden h-12 w-12 items-center justify-center rounded-full bg-brand-navy/80 text-white shadow hover:bg-brand-navy lg:flex" aria-label="Next packages"><x-icon name="arrow-right" class="h-6 w-6" /></button>
                    <div class="mt-4 flex justify-center gap-3" aria-hidden="true">
                        <template x-for="i in pages" :key="i"><span class="h-1.5 w-20" :class="page === i - 1 ? 'bg-brand-cta' : 'bg-brand-cta/20'"></span></template>
                    </div>
                    <p class="mt-3 text-center"><a href="{{ route('tour-types.show', $type->slug) }}" class="text-sm font-semibold text-brand-primary underline">View all {{ $type->name }} packages</a></p>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- 7. TESTIMONIALS --}}
<section class="bg-brand-grey py-14 lg:py-20">
    <div class="mx-auto max-w-[1280px] px-4 text-center lg:px-14">
        <h2 class="mx-auto max-w-lg text-4xl sm:text-5xl">What Our Customers Are Saying</h2>
        <div class="mx-auto mt-8 inline-block rounded border-t-4 border-gray-700 bg-white px-6 py-4 text-left shadow-md">
            <p class="text-xs font-bold text-gray-600">Google Rating</p>
            <p class="flex items-center gap-2 text-brand-gold"><span class="text-2xl font-bold text-brand-navy">4.8</span><span class="flex" aria-hidden="true">@for ($i = 0; $i < 5; $i++)<x-icon name="star" class="h-4 w-4" />@endfor</span></p>
            <p class="text-[10px] text-gray-600">See all our reviews</p>
        </div>
        <div class="mt-10 grid gap-8 md:grid-cols-3">
            @foreach ($testimonials->take(3) as $t)
                <figure class="px-2">
                    <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-brand-primary text-lg font-semibold text-white" aria-hidden="true">{{ collect(explode(' ', $t->name))->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->implode('') }}</span>
                    <figcaption class="mt-2 text-sm text-gray-700">{{ $t->name }}</figcaption>
                    <p class="mt-2 flex justify-center text-[#e6a23c]" role="img" aria-label="5 out of 5 stars">@for ($i = 0; $i < 5; $i++)<x-icon name="star" class="h-4 w-4" />@endfor</p>
                    <p class="mt-2 text-xs text-gray-700">{{ $t->location }}</p>
                    <blockquote class="mt-3 text-[15px] leading-relaxed text-gray-700">“{{ $t->quote }}”</blockquote>
                </figure>
            @endforeach
        </div>
        <p class="mt-6 text-xs text-brand-ink/80">[CONFIRM: reviews are verified and genuine before launch]</p>
    </div>
</section>

{{-- 8. COUNTERS + CALL TO ACTION --}}
<section class="relative isolate overflow-hidden bg-brand-navy py-16 text-center text-white lg:py-20">
    <x-photo key="ringroad" alt="" sizes="100vw" class="absolute inset-0 -z-20 h-full w-full" aria-hidden="true" />
    <div class="absolute inset-0 -z-10 bg-brand-navy/75"></div>
    <div class="mx-auto max-w-4xl px-4">
        <x-icon name="percent" class="mx-auto h-24 w-24" />
        <h2 class="mt-6 text-3xl font-semibold leading-snug !text-white sm:text-[40px]">{!! nl2br(e($s('cta_title', "Embark on Your Next Adventure
Book Your Dream Tour Today!"))) !!}</h2>
        <p class="mt-3 text-white/90">{{ $s('cta_text', '') }}</p>
        <dl class="mt-10 grid grid-cols-2 gap-4 sm:grid-cols-4">
            @foreach ([[214, 'Iceland Locations'], [149, 'Private Tours'], [12, 'Personal Advisors'], [7, 'Days Support']] as [$n, $label])
                <div class="rounded-xl border-2 border-white px-3 py-5" x-data="countUp({{ $n }})" x-init="start()">
                    <dd class="text-5xl font-bold leading-none" x-text="shown">{{ $n }}</dd>
                    <dt class="mt-2 text-sm font-medium uppercase tracking-wide">{{ $label }}</dt>
                </div>
            @endforeach
        </dl>
        <a href="{{ route('pages.show', 'contact-us') }}" x-data @click.prevent="{{ $open() }}" class="mt-10 inline-block rounded bg-brand-cta px-14 py-4 text-xl font-semibold text-white hover:brightness-110">Get Free Quote</a>
    </div>
</section>

{{-- 9. A LIFETIME EXPERIENCE --}}
<section class="bg-brand-grey py-14 lg:py-20">
    <div class="mx-auto max-w-[1280px] px-4 lg:px-[60px]">
        <h2 class="mx-auto max-w-5xl text-center text-3xl sm:text-5xl">A Lifetime Experience. Fulfill your Bucket List!</h2>
        <p class="mx-auto mt-5 max-w-3xl text-center font-display text-lg font-light text-brand-navy">At Go Iceland Tours, we take pride in our deep connection to Iceland. Our passionate local guides go beyond the ordinary—uncovering hidden gems, sharing captivating stories, and bringing Iceland’s history, culture, and landscapes to life. Experience the authentic Iceland that only locals can offer!</p>
        <div class="mt-10 grid gap-5 md:grid-cols-12">
            @foreach ([['aurora', 'Northern Lights', 'md:col-span-7'], ['skogafoss', 'Skógafoss', 'md:col-span-5'], ['hero', 'Jökulsárlón', 'md:col-span-4'], ['reynisfjara', 'Reynisfjara', 'md:col-span-4'], ['gullfoss', 'Gullfoss', 'md:col-span-4']] as [$key, $label, $span])
                <figure class="relative h-64 overflow-hidden sm:h-80 {{ $span }}">
                    <x-photo :key="$key" sizes="(min-width:768px) 600px, 100vw" class="h-full w-full" />
                    <figcaption class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/70 to-transparent p-4 text-2xl font-semibold text-white">{{ $label }}</figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>

{{-- 10. HASSLE-FREE PAYMENTS --}}
<section class="bg-white py-14 lg:py-20">
    <div class="mx-auto max-w-[1280px] px-4 lg:px-[60px]">
        <h2 class="mx-auto max-w-4xl text-center text-3xl sm:text-5xl">Enjoy Hassle-Free Payments with Our Easy Online Booking System</h2>
        <p class="mx-auto mt-5 max-w-3xl text-center font-display text-lg font-light text-brand-navy">Group trips are meant to be fun, not frustrating. Our hassle-free payment system handles everything for you, so you can book faster and keep your group organized with ease.</p>
        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([['group', 'No More Payment Hassles', 'Each traveler can pay individually online—making group payment management effortless and stress-free.'], ['bolt', 'Fast & Secure Payments', 'Experience quick, safe, and reliable transactions from anywhere, giving you total peace of mind.'], ['check', 'Instant Booking Confirmation', 'As soon as your group completes payment, your booking confirmation is sent instantly for seamless planning.'], ['card', 'Flexible Payment Options', 'Pick the payment option that works best for everyone, ensuring a smooth and flexible booking experience.']] as [$icon, $title, $text])
                <div class="rounded-lg bg-brand-tint p-6 text-center">
                    <x-icon :name="$icon" class="mx-auto h-10 w-10 text-brand-primary" />
                    <h3 class="mt-3 text-xl">{{ $title }}</h3>
                    <p class="mt-2 text-[15px] text-brand-ink">{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 11. PARTNERS (logos belong to third parties: supply your own) --}}
<section class="bg-brand-grey py-12">
    <div class="mx-auto max-w-[1280px] px-4 text-center lg:px-14">
        <h2 class="text-3xl sm:text-4xl">Our Partners</h2>
        <ul class="mt-8 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
            @for ($i = 1; $i <= 6; $i++)<li class="flex h-20 items-center justify-center rounded border border-dashed border-gray-400 bg-white text-xs text-gray-600">[CONFIRM: partner logo {{ $i }}]</li>@endfor
        </ul>
    </div>
</section>

{{-- 12. ARTICLES --}}
@if ($articles->isNotEmpty())
<section class="bg-white py-14 lg:py-20">
    <div class="mx-auto max-w-[1280px] px-4 lg:px-[60px]">
        <h2 class="mb-10 text-center text-3xl sm:text-5xl">Our Articles</h2>
        <div class="grid gap-8 md:grid-cols-3">
            @foreach ($articles as $a)
                <article class="overflow-hidden rounded-lg bg-white shadow-md">
                    <x-photo :key="$loop->index % 2 ? 'skogafoss' : 'ringroad'" sizes="(min-width:768px) 380px, 100vw" class="aspect-[16/10] w-full" />
                    <div class="p-5">
                        <p class="text-xs font-semibold uppercase tracking-wide text-brand-cta">Blog · {{ $a->created_at?->format('F j, Y') }}</p>
                        <h3 class="mt-2 text-xl"><a href="{{ route('blog.show', \Illuminate\Support\Str::after($a->slug, 'blog/')) }}" class="hover:text-brand-primary">{{ $a->title }}</a></h3>
                        <a href="{{ route('blog.show', \Illuminate\Support\Str::after($a->slug, 'blog/')) }}" class="mt-3 inline-block text-sm font-bold uppercase text-brand-primary">Read More<span class="sr-only"> about {{ $a->title }}</span></a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- 13. HOW IT WORKS + FAQ (kept for the Google Ads landing page brief; FAQ also emits FAQPage structured data) --}}
<section class="bg-brand-tint py-14">
    <div class="mx-auto max-w-[1280px] px-4 lg:px-[60px]">
        <h2 class="mb-10 text-center text-3xl sm:text-4xl">How It Works</h2>
        <ol class="grid gap-6 md:grid-cols-3">
            @foreach ([['Tell us your plans', 'Answer a few quick questions about when, how and with whom you want to travel.'], ['Get your tailored quote', 'Our Icelandic team builds a custom itinerary and quote around your style and budget.'], ['Book and enjoy', 'Confirm your trip and travel with 7 days a week customer support.']] as $i => [$t, $d])
                <li class="rounded-lg bg-white p-6 shadow-sm">
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-brand-cta font-semibold text-white" aria-hidden="true">{{ $i + 1 }}</span>
                    <h3 class="mt-4 text-lg">{{ $t }}</h3>
                    <p class="mt-2 text-sm">{{ $d }}</p>
                </li>
            @endforeach
        </ol>
        <p class="mt-3 text-center text-xs text-brand-ink/80">[CONFIRM: step wording]</p>
    </div>
</section>
<section class="bg-white py-14">
    <div class="mx-auto max-w-3xl px-4">
        <h2 class="mb-8 text-center text-3xl sm:text-4xl">Frequently Asked Questions</h2>
        <div class="rounded-lg border border-brand-tint-2 px-6">
            @foreach ($faqs->take(8) as $faq)
                <x-faq-item :question="$faq->question">{{ $faq->answer }}</x-faq-item>
            @endforeach
        </div>
        <p class="mt-4 text-center"><a href="{{ route('pages.show', 'faqs') }}" class="font-medium text-brand-primary underline">See all FAQs</a></p>
    </div>
</section>

@push('head')
<link rel="preload" as="image" href="{{ asset('images/photos/aurora-1600.webp') }}" imagesrcset="{{ asset('images/photos/aurora-480.webp') }} 480w, {{ asset('images/photos/aurora-800.webp') }} 800w, {{ asset('images/photos/aurora-1600.webp') }} 1600w" imagesizes="100vw" fetchpriority="high">
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        ['@type' => 'TravelAgency', 'name' => $site['brand'], 'url' => url('/'), 'telephone' => $site['phone'], 'email' => $site['email']],
        ['@type' => 'FAQPage', 'mainEntity' => $faqs->take(8)->map(fn ($f) => ['@type' => 'Question', 'name' => $f->question, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f->answer]])->values()],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
</script>
@endpush
@endsection
