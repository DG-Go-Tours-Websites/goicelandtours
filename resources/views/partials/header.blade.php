{{--
    Header. On pages that define @section('overlay', '1') (the home page) it floats transparently over the hero with
    white text, then turns solid white once the page is scrolled. Elsewhere it is a normal sticky white bar.
--}}
@php
    $overlay = trim($__env->yieldContent('overlay')) === '1';
    $navTypes = \App\Models\TourType::active()->with(['packages' => fn ($q) => $q->published()->limit(10)])->get();
    $logo = $site['logo'] ? asset('storage/'.$site['logo']) : asset('images/brand/logo.webp');
    $linkBase = 'inline-flex items-center gap-1 px-3 py-2 text-[14px] font-medium uppercase transition-colors';
    $linkSolid = 'text-brand-primary hover:text-brand-navy';
    $linkAlpine = "scrolled ? 'text-brand-navy hover:text-brand-primary' : 'text-white hover:text-white/80'";
@endphp
<div x-data="{ open: false, scrolled: false }" @scroll.window.passive="scrolled = window.scrollY > 60"
     @if ($overlay)
         :class="scrolled ? 'fixed inset-x-0 top-0 z-40 bg-white shadow-md' : 'absolute inset-x-0 top-9 z-40'"
     @else
         class="sticky top-0 z-40 bg-brand-tint-2 shadow-sm"
     @endif>
    <header class="mx-auto flex max-w-[1280px] items-center justify-between gap-4 px-4 lg:px-14 {{ $overlay ? '' : 'h-20' }}"
            @if ($overlay) :class="scrolled ? 'h-16' : 'h-24'" @endif>
        <a href="{{ route('home') }}" class="flex shrink-0 items-center" aria-label="{{ $site['brand'] }} home">
            @if ($overlay)
                <img x-show="!scrolled" src="{{ asset('images/brand/logo-white.webp') }}" width="480" height="220" alt="{{ $site['brand'] }}" class="h-20 w-auto lg:h-24">
                <img x-show="scrolled" x-cloak src="{{ $logo }}" width="160" height="66" alt="{{ $site['brand'] }}" class="h-12 w-auto">
            @else
                <img src="{{ $logo }}" width="160" height="66" alt="{{ $site['brand'] }}" class="h-14 w-auto">
            @endif
        </a>

        <nav class="hidden items-center gap-1 lg:flex" aria-label="Main">
            <a href="{{ route('home') }}" class="{{ $linkBase }} {{ $overlay ? '' : $linkSolid }}" @if ($overlay) :class="{{ $linkAlpine }}" @endif>Home</a>
            @foreach ($navTypes as $type)
                <div class="group relative">
                    <a href="{{ route('tour-types.show', $type->slug) }}" class="{{ $linkBase }} {{ $overlay ? '' : $linkSolid }}" @if ($overlay) :class="{{ $linkAlpine }}" @endif>
                        {{ $type->name }}<x-icon name="chevron-down" class="h-4 w-4" />
                    </a>
                    <div class="invisible absolute left-0 top-full z-50 w-80 rounded bg-white p-4 text-brand-navy opacity-0 shadow-xl transition group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100">
                        <ul class="space-y-1">
                            @foreach ($type->packages as $p)
                                <li><a href="{{ route('packages.show', $p->slug) }}" class="block py-1 text-sm hover:text-brand-primary">{{ $p->title }}</a></li>
                            @endforeach
                        </ul>
                        <a href="{{ route('tour-types.show', $type->slug) }}" class="mt-2 inline-block text-sm font-semibold text-brand-cta">View More Packages</a>
                    </div>
                </div>
            @endforeach
            <div class="group relative">
                <a href="{{ route('pages.show', 'about-us') }}" class="{{ $linkBase }} {{ $overlay ? '' : $linkSolid }}" @if ($overlay) :class="{{ $linkAlpine }}" @endif>About<x-icon name="chevron-down" class="h-4 w-4" /></a>
                <div class="invisible absolute right-0 top-full z-50 w-56 rounded bg-white p-4 text-brand-navy opacity-0 shadow-xl transition group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100">
                    <ul class="space-y-1 text-sm">
                        <li><a class="block py-1 hover:text-brand-primary" href="{{ route('pages.show', 'about-us') }}">About Us</a></li>
                        <li><a class="block py-1 hover:text-brand-primary" href="{{ route('pages.show', 'testimonial') }}">Testimonial</a></li>
                        <li><a class="block py-1 hover:text-brand-primary" href="{{ route('pages.show', 'travel-agents') }}">Meet The Team</a></li>
                        <li><a class="block py-1 hover:text-brand-primary" href="{{ route('pages.show', 'terms-and-conditions') }}">Terms and Conditions</a></li>
                    </ul>
                </div>
            </div>
        </nav>

        @unless ($overlay)
            <a href="{{ route('pages.show', 'contact-us') }}" x-data @click.prevent="$dispatch('open-enquiry', { form: 'header_modal' })" class="hidden rounded-full bg-brand-cta px-7 py-2.5 text-[15px] font-semibold uppercase text-white hover:brightness-110 lg:inline-block">Enquire</a>
        @endunless
        <button type="button" class="p-2 lg:hidden {{ $overlay ? '' : 'text-brand-navy' }}" @click="open = !open" :aria-expanded="open" aria-controls="mobile-nav" aria-label="Toggle menu"
                @if ($overlay) :class="scrolled ? 'text-brand-navy' : 'text-white'" @endif>
            <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
    </header>

    <nav id="mobile-nav" x-show="open" x-cloak class="space-y-1 border-t bg-white px-4 py-3 lg:hidden" aria-label="Mobile">
        <a class="block py-2 font-medium uppercase text-brand-navy" href="{{ route('home') }}">Home</a>
        @foreach ($navTypes as $type)
            <a class="block py-2 font-medium uppercase text-brand-navy" href="{{ route('tour-types.show', $type->slug) }}">{{ $type->name }}</a>
        @endforeach
        <a class="block py-2 font-medium uppercase text-brand-navy" href="{{ route('pages.show', 'about-us') }}">About Us</a>
        <a class="block py-2 font-medium uppercase text-brand-navy" href="{{ route('pages.show', 'contact-us') }}">Contact Us</a>
        <a class="mt-2 block rounded bg-brand-cta px-4 py-3 text-center font-medium text-white" href="tel:{{ $site['phone_href'] }}">Call {{ $site['phone'] }}</a>
    </nav>
</div>
