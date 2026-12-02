@extends('layouts.app')

@section('content')
{{-- HERO: message match with the ad, trust badges, quiz card on the right (below text on mobile). --}}
<section class="relative isolate overflow-hidden bg-brand-navy text-white">
    <x-photo key="hero" alt="" :eager="true" sizes="100vw" class="absolute inset-0 -z-20 h-full w-full" aria-hidden="true" />
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-brand-navy/90 via-brand-navy/75 to-brand-navy/50"></div>
    <div class="mx-auto max-w-site px-4 py-12 lg:py-16 grid gap-10 lg:grid-cols-2 lg:items-center">
        <div>
            <ul class="mb-6 flex flex-wrap gap-x-6 gap-y-2 text-sm font-medium">
                <li>214 Tour Locations</li>
                <li>149 PRIVATE Tours</li>
                <li>12 Professional Guides</li>
            </ul>
            <h1 class="text-4xl md:text-5xl font-semibold leading-tight text-white">Find the Best Value vacation <span class="block text-brand-gold">Trip to Iceland</span></h1>
            <p class="mt-4 text-lg text-white/90">Complete the Survey Below for Exclusive Access to Our Top Package Deals</p>
            <ul class="mt-8 grid gap-4 sm:grid-cols-3">
                <li class="rounded-lg bg-white/10 p-4"><h2 class="text-base font-semibold text-white">Prioritizing Your Safety</h2><p class="mt-1 text-sm text-white/85">Your safety is our top priority. Every tour meets the highest safety standards for your peace of mind.</p></li>
                <li class="rounded-lg bg-white/10 p-4"><h2 class="text-base font-semibold text-white">Expertly Certified Guides</h2><p class="mt-1 text-sm text-white/85">Our guides are fully trained and certified in first aid and safety protocols for your protection.</p></li>
                <li class="rounded-lg bg-white/10 p-4"><h2 class="text-base font-semibold text-white">Unbeatable Offers</h2><p class="mt-1 text-sm text-white/85">Our packages are budget-friendly and packed with fun, ensuring you enjoy every moment.</p></li>
            </ul>
            <p class="mt-6 inline-block rounded bg-white/15 px-3 py-1 text-sm">Google Excellent • 192+ reviews</p>
        </div>

        {{-- QUIZ CARD: the multi-step quiz replaces this block in Phase 3. --}}
        <div class="rounded-xl border-4 border-brand-accent bg-white p-6 text-brand-ink shadow-xl" id="quiz">
            <h2 class="text-center text-xl font-bold uppercase tracking-wide text-brand-navy">Start Your Adventure</h2>
            <p class="mt-3 text-center text-sm">The enquiry quiz is added in the next build phase. Until then, speak to us directly:</p>
            <div class="mt-5 flex flex-col gap-3">
                <x-button :href="'tel:'.$site['phone_href']">Call {{ $site['phone'] }}</x-button>
                <x-button :href="route('pages.show', 'contact-us')" variant="outline">Get a Quote</x-button>
            </div>
            <p class="mt-4 text-center text-xs text-brand-ink/70">Takes less than 30 seconds</p>
        </div>
    </div>
</section>

{{-- INTRO / WHY TRAVELLERS CHOOSE US --}}
<section class="bg-white py-14">
    <div class="mx-auto max-w-3xl px-4 text-center">
        <h2 class="text-3xl md:text-4xl font-semibold text-brand-navy">Iceland Getaways, Vacation Packages &amp; Tours</h2>
        <p class="mt-4 text-brand-ink/90">Discover Iceland like a local with Go Iceland Tours! We specialize in personalized travel packages, from budget adventures to luxury escapes, tailored to your style and budget.</p>
        <p class="mt-3 text-brand-ink/90">Our Icelandic team brings insider knowledge of hidden gems and iconic sites for an unforgettable experience.</p>
        <x-button :href="route('pages.show', 'contact-us')" class="mt-6">Get Quote Now</x-button>
    </div>
</section>

{{-- TOUR TYPES --}}
<section class="bg-brand-tint py-14" id="tour-types">
    <div class="mx-auto max-w-site px-4">
        <x-section-heading title="Choose A Category" />
        <div class="grid gap-6 md:grid-cols-3">
            @foreach ($tourTypes as $type)
                <article class="flex flex-col overflow-hidden rounded-lg bg-white shadow-sm">
                    <x-photo :key="config('photos.tour_types.'.$type->slug)" sizes="(min-width:768px) 380px, 100vw" class="aspect-[3/2] w-full" />
                    <div class="flex flex-1 flex-col p-6">
                    <h3 class="text-xl font-semibold text-brand-navy">{{ $type->name }}</h3>
                    <p class="text-sm font-medium text-brand-accent">{{ $type->tagline }}</p>
                    @if ($type->review_count)<p class="mt-1 text-xs text-brand-ink/70">{{ $type->review_count }} reviews</p>@endif
                    <p class="mt-3 flex-1 text-sm">{{ $type->summary }}</p>
                    <div class="mt-5 flex flex-wrap gap-2">
                        <x-button :href="route('tour-types.show', $type->slug)" variant="outline" class="!px-3 !py-2">More Info</x-button>
                        <x-button :href="route('pages.show', 'contact-us').'?type='.$type->slug" class="!px-3 !py-2">Get a Quote</x-button>
                        <x-button :href="route('pages.show', 'contact-us').'?ask=1'" variant="light" class="!px-3 !py-2 border border-brand-tint-2">Ask Us A Question</x-button>
                    </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- FEATURED PACKAGES (from the database) --}}
<section class="bg-white py-14">
    <div class="mx-auto max-w-site px-4">
        <x-section-heading kicker="Enjoy Freedom &amp; Flexibility" title="Best All-Inclusive Tours for Stress-Free, Luxury Travel"
            sub="From accommodations and meals to transfers and curated activities, these top-rated all-inclusive tours give you maximum value and comfort." />
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($featured as $package)
                <x-package-card :package="$package" />
            @endforeach
        </div>
        <div class="mt-8 text-center"><x-button :href="route('packages.index')" variant="primary">View More Packages</x-button></div>
    </div>
</section>

{{-- HOW IT WORKS --}}
<section class="bg-brand-tint py-14">
    <div class="mx-auto max-w-site px-4">
        <x-section-heading title="How It Works" />
        <ol class="grid gap-6 md:grid-cols-3">
            @foreach ([['Tell us your plans', 'Answer a few quick questions about when, how and with whom you want to travel.'], ['Get your tailored quote', 'Our Icelandic team builds a custom itinerary and quote around your style and budget.'], ['Book and enjoy', 'Confirm your trip and travel with 7 days a week customer support.']] as $i => [$t, $d])
                <li class="rounded-lg bg-white p-6 shadow-sm">
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-brand-accent font-semibold text-white" aria-hidden="true">{{ $i + 1 }}</span>
                    <h3 class="mt-4 text-lg font-semibold text-brand-navy">{{ $t }}</h3>
                    <p class="mt-2 text-sm">{{ $d }}</p>
                </li>
            @endforeach
        </ol>
        <p class="mt-4 text-center text-xs text-brand-ink/60">[CONFIRM: step wording]</p>
    </div>
</section>

{{-- TESTIMONIALS --}}
<section class="bg-white py-14">
    <div class="mx-auto max-w-site px-4">
        <x-section-heading title="What Our Customers Are Saying" />
        <div class="grid gap-6 md:grid-cols-3">
            @foreach ($testimonials->take(3) as $t)
                <figure class="rounded-lg border border-brand-tint-2 p-6">
                    <blockquote class="text-sm">“{{ $t->quote }}”</blockquote>
                    <figcaption class="mt-4 text-sm font-medium text-brand-navy">{{ $t->name }} @if ($t->location)<span class="font-normal text-brand-ink/70">· {{ $t->location }}</span>@endif</figcaption>
                </figure>
            @endforeach
        </div>
        <p class="mt-4 text-center text-xs text-brand-ink/60">[CONFIRM: reviews are verified and genuine before launch]</p>
    </div>
</section>

{{-- FAQ (also emitted as FAQPage structured data) --}}
<section class="bg-brand-tint py-14">
    <div class="mx-auto max-w-3xl px-4">
        <x-section-heading title="Frequently Asked Questions" />
        <div class="rounded-lg bg-white px-6">
            @foreach ($faqs->take(8) as $faq)
                <x-faq-item :question="$faq->question">{{ $faq->answer }}</x-faq-item>
            @endforeach
        </div>
        <p class="mt-4 text-center"><a href="{{ route('pages.show', 'faqs') }}" class="font-medium text-brand-primary underline">See all FAQs</a></p>
    </div>
</section>

{{-- FINAL CTA --}}
<section class="bg-brand-primary py-14 text-center text-white">
    <div class="mx-auto max-w-3xl px-4">
        <h2 class="text-3xl font-semibold text-white">Embark on Your Next Adventure. Book Your Dream Tour Today!</h2>
        <p class="mt-3 text-white/90">Our service at Go Iceland Tours offers a truly personalized experience, tailored to your adventure.</p>
        <div class="mt-6 flex flex-wrap justify-center gap-3">
            <x-button :href="route('pages.show', 'contact-us')">Get Free Quote</x-button>
            <x-button :href="'tel:'.$site['phone_href']" variant="light">Call {{ $site['phone'] }}</x-button>
        </div>
    </div>
</section>

@push('head')
<link rel="preload" as="image" href="{{ asset('images/photos/hero-1600.webp') }}" imagesrcset="{{ asset('images/photos/hero-480.webp') }} 480w, {{ asset('images/photos/hero-800.webp') }} 800w, {{ asset('images/photos/hero-1600.webp') }} 1600w" imagesizes="100vw" fetchpriority="high">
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
