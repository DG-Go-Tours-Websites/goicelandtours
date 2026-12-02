{{-- Sticky header: logo + navigation (tour-type dropdowns on desktop, accordion on mobile). --}}
@php
    $navTypes = \App\Models\TourType::active()->with(['packages' => fn ($q) => $q->published()->limit(10)])->get();
@endphp
<header class="sticky top-0 z-40 bg-white shadow-sm" x-data="{ open: false }">
    <div class="mx-auto max-w-site px-4 flex items-center justify-between h-16">
        <a href="{{ route('home') }}" class="flex items-center" aria-label="{{ $site['brand'] }} home">
            {{-- Logo is 160x66 (the only size available on the reference site); a hi-res original is listed in CONTENT_TO_CONFIRM.md --}}
            <img src="{{ $site['logo'] ? asset('storage/'.$site['logo']) : asset('images/brand/logo.webp') }}" width="160" height="66" alt="{{ $site['brand'] }}" class="h-12 w-auto">

        </a>

        <nav class="hidden lg:flex items-center gap-1" aria-label="Main">
            <a href="{{ route('home') }}" class="px-3 py-2 text-sm font-medium uppercase text-brand-navy hover:text-brand-primary">Home</a>
            @foreach ($navTypes as $type)
                <div class="relative group">
                    <a href="{{ route('tour-types.show', $type->slug) }}"
                       class="px-3 py-2 text-sm font-medium uppercase text-brand-navy hover:text-brand-primary">{{ $type->name }}</a>
                    <div class="invisible absolute left-0 top-full w-80 bg-white p-3 shadow-lg opacity-0 transition group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100">
                        <ul class="space-y-1">
                            @foreach ($type->packages as $p)
                                <li><a href="{{ route('packages.show', $p->slug) }}" class="block py-1 text-sm text-brand-navy hover:text-brand-primary">{{ $p->title }}</a></li>
                            @endforeach
                        </ul>
                        <a href="{{ route('tour-types.show', $type->slug) }}" class="mt-2 inline-block text-sm font-medium text-brand-accent">View More Packages</a>
                    </div>
                </div>
            @endforeach
            <div class="relative group">
                <a href="{{ route('pages.show', 'about-us') }}" class="px-3 py-2 text-sm font-medium uppercase text-brand-navy hover:text-brand-primary">About</a>
                <div class="invisible absolute right-0 top-full w-56 bg-white p-3 shadow-lg opacity-0 transition group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100">
                    <ul class="space-y-1 text-sm text-brand-navy">
                        <li><a class="block py-1 hover:text-brand-primary" href="{{ route('pages.show', 'about-us') }}">About Us</a></li>
                        <li><a class="block py-1 hover:text-brand-primary" href="{{ route('pages.show', 'testimonial') }}">Testimonial</a></li>
                        <li><a class="block py-1 hover:text-brand-primary" href="{{ route('pages.show', 'travel-agents') }}">Meet The Team</a></li>
                        <li><a class="block py-1 hover:text-brand-primary" href="{{ route('pages.show', 'terms-and-conditions') }}">Terms and Conditions</a></li>
                    </ul>
                </div>
            </div>
        </nav>

        <a href="tel:{{ $site['phone_href'] }}" class="hidden lg:inline-block rounded bg-brand-primary px-4 py-2 text-sm font-medium text-white hover:brightness-110">Call {{ $site['phone'] }}</a>

        <button type="button" class="lg:hidden p-2" @click="open = !open" :aria-expanded="open" aria-controls="mobile-nav" aria-label="Toggle menu">
            <svg class="h-6 w-6 text-brand-navy" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
    </div>

    <nav id="mobile-nav" x-show="open" x-cloak class="lg:hidden border-t bg-white px-4 py-3 space-y-1" aria-label="Mobile">
        <a class="block py-2 font-medium uppercase text-brand-navy" href="{{ route('home') }}">Home</a>
        @foreach ($navTypes as $type)
            <a class="block py-2 font-medium uppercase text-brand-navy" href="{{ route('tour-types.show', $type->slug) }}">{{ $type->name }}</a>
        @endforeach
        <a class="block py-2 font-medium uppercase text-brand-navy" href="{{ route('pages.show', 'about-us') }}">About Us</a>
        <a class="block py-2 font-medium uppercase text-brand-navy" href="{{ route('pages.show', 'contact-us') }}">Contact Us</a>
        <a class="mt-2 block rounded bg-brand-primary px-4 py-3 text-center font-medium text-white" href="tel:{{ $site['phone_href'] }}">Call {{ $site['phone'] }}</a>
    </nav>
</header>
