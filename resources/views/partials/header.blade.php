{{--
    Header, the same on every page: transparent with white text over the page's top banner, solid white once scrolled.
    Pages without a banner declare @section('plain-top', '1'); the layout then puts a navy band behind it.
--}}
@php
    $navTypes = \App\Models\TourType::active()->with(['packages' => fn ($q) => $q->published()->limit(10)])->get();
    $logo = $site['logo'] ? asset('storage/'.$site['logo']) : asset('images/brand/logo.webp');
    $menu = config('megamenu');
    $linkBase = 'inline-flex items-center gap-1 whitespace-nowrap px-1 py-2 text-[13px] leading-6 xl:px-2 xl:text-[15px] min-[1440px]:px-[15px] min-[1440px]:text-[16px] font-medium uppercase transition-colors';
    $linkOpen = 'group-hover:!text-brand-cta group-focus-within:!text-brand-cta';
    $panel = 'absolute inset-x-0 top-full z-50 hidden max-h-[calc(100vh-8rem)] overflow-y-auto bg-brand-tint-2 text-brand-navy shadow-xl group-hover:block group-focus-within:block';
    $linkAlpine = "scrolled ? 'text-brand-navy hover:text-brand-primary' : 'text-white hover:text-white/80'";
@endphp
<div x-data="{ open: false, scrolled: false }" x-init="scrolled = window.scrollY > 60" @scroll.window.passive="scrolled = window.scrollY > 60"
     class="absolute inset-x-0 top-0 z-40" :class="scrolled ? '!fixed bg-white shadow-md' : ''">
    <header class="mx-auto flex max-w-site items-center justify-between gap-4 px-4 lg:gap-3 lg:px-6 min-[1440px]:gap-4 min-[1440px]:px-14 h-16 md:h-24"
            :class="scrolled && 'md:!h-16'">
        <a href="{{ route('home') }}" class="flex shrink-0 items-center" aria-label="{{ $site['brand'] }} home">
            <img x-show="!scrolled" src="{{ asset('images/brand/logo-white.webp') }}" srcset="{{ asset('images/brand/logo-white-240.webp') }} 240w, {{ asset('images/brand/logo-white.webp') }} 420w" sizes="(min-width: 1024px) 210px, 105px" width="420" height="193" alt="{{ $site['brand'] }}" class="h-12 w-auto md:h-20 lg:h-24">
            <img x-show="scrolled" x-cloak src="{{ $logo }}" width="160" height="66" alt="{{ $site['brand'] }}" class="h-12 w-auto">
        </a>

        <nav class="hidden items-center gap-0 self-stretch lg:flex min-[1440px]:gap-1" aria-label="Main">
            <a href="{{ route('home') }}" class="{{ $linkBase }}" :class="{{ $linkAlpine }}">Home</a>
            @foreach ($navTypes as $type)
                @php
                    $m = $menu['tour_types'][$type->slug] ?? [];
                    $links = $type->packages->map(function ($p) use ($m) {
                        $prefix = $m['prefix'] ?? null;
                        $label = $prefix && ! str_starts_with($p->title, $prefix) ? "{$prefix} {$p->title}" : $p->title;

                        return ['label' => $label, 'url' => route('packages.show', $p->slug)];
                    });
                    if ($m['alphabetical'] ?? false) {
                        $links = $links->sortBy('label', SORT_NATURAL | SORT_FLAG_CASE);
                    }
                    $typeUrl = route('tour-types.show', $type->slug);
                    $image = "images/menu/{$type->slug}.webp";
                @endphp
                {{-- The group is not "relative", so its panel spans the full width of the header wrapper. --}}
                <div class="group flex items-center self-stretch">
                    <a href="{{ $typeUrl }}" class="{{ $linkBase }} {{ $linkOpen }}" :class="{{ $linkAlpine }}">
                        {{ $m['label'] ?? $type->name }}<x-icon name="chevron-down" class="h-4 w-4" />
                    </a>
                    <div class="{{ $panel }}">
                        <div class="mx-auto grid max-w-site grid-cols-10 gap-5 px-6 py-5 xl:px-14">
                            <div class="col-span-3 pt-7">
                                <a href="{{ $typeUrl }}" class="block" tabindex="-1" aria-hidden="true">
                                    @if (file_exists(public_path($image)))
                                        <img src="{{ asset($image) }}" width="600" height="338" alt="" loading="lazy" decoding="async" class="aspect-video w-full object-cover">
                                    @else
                                        <x-photo :key="config('photos.tour_types.'.$type->slug, config('photos.default'))" alt="" sizes="30vw" class="aspect-video w-full" />
                                    @endif
                                </a>
                                <p class="mt-4 font-display text-xl font-semibold"><a href="{{ $typeUrl }}" class="hover:text-brand-cta">{{ $m['title'] ?? $type->name }}</a></p>
                                @isset($m['text'])<p class="mt-3 font-display text-sm leading-snug">{{ $m['text'] }}</p>@endisset
                            </div>
                            <div class="col-span-7 pt-7 xl:pl-4">
                                <p class="font-display text-2xl font-bold xl:text-4xl">{{ $menu['links_heading'] }}</p>
                                <ul class="mt-7 grid grid-cols-2 gap-x-8 gap-y-5">
                                    @foreach ($links as $link)
                                        <li>
                                            <a href="{{ $link['url'] }}" class="flex items-start gap-3 font-display text-sm font-medium hover:text-brand-cta xl:text-[15px]">
                                                <x-icon name="diamond" class="mt-0.5 h-5 w-5 shrink-0 text-brand-cta" />{{ $link['label'] }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                                <a href="{{ $typeUrl }}" class="mt-8 inline-flex items-center gap-2 font-display text-lg font-semibold hover:text-brand-cta">View More Packages<x-icon name="arrow-right" class="h-5 w-5" /></a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
            <div class="group flex items-center self-stretch">
                <a href="{{ route('pages.show', 'about-us') }}" class="{{ $linkBase }} {{ $linkOpen }}" :class="{{ $linkAlpine }}">About<x-icon name="chevron-down" class="h-4 w-4" /></a>
                <div class="{{ $panel }}">
                    <ul class="mx-auto grid max-w-site grid-cols-4 px-6 py-5 xl:px-14">
                        @foreach ($menu['about'] as $slug => $card)
                            <li>
                                <a href="{{ route('pages.show', $slug) }}" class="block h-full bg-brand-tint-3 px-4 pb-5 pt-4 transition-colors hover:bg-brand-blush">
                                    <img src="{{ asset("images/menu/{$slug}.webp") }}" width="600" height="338" alt="" loading="lazy" decoding="async" class="aspect-video w-full object-cover">
                                    <span class="mt-4 block font-display text-xl font-semibold">{{ $card['title'] }}</span>
                                    <span class="mt-3 block text-sm leading-snug">{{ $card['text'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <a href="{{ route('pages.show', 'contact-us') }}" class="{{ $linkBase }}" :class="{{ $linkAlpine }}" @if (request()->is('contact-us')) aria-current="page" @endif>Contact Us</a>
        </nav>

        <button type="button" class="rounded-sm border p-0.5 lg:hidden border-current" @click="open = !open" :aria-expanded="open" aria-controls="mobile-nav" aria-label="Toggle menu"
                :class="scrolled ? 'border-brand-navy text-brand-navy' : 'text-white'">
            <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
    </header>

    <nav id="mobile-nav" x-show="open" x-cloak class="space-y-1 border-t bg-white px-4 py-3 lg:hidden" aria-label="Mobile">
        <a class="block py-2 font-medium uppercase text-brand-navy" href="{{ route('home') }}">Home</a>
        @foreach ($navTypes as $type)
            <a class="block py-2 font-medium uppercase text-brand-navy" href="{{ route('tour-types.show', $type->slug) }}">{{ $menu['tour_types'][$type->slug]['label'] ?? $type->name }}</a>
        @endforeach
        <a class="block py-2 font-medium uppercase text-brand-navy" href="{{ route('pages.show', 'about-us') }}">About Us</a>
        <a class="block py-2 font-medium uppercase text-brand-navy" href="{{ route('pages.show', 'contact-us') }}">Contact Us</a>
        <a class="mt-2 block rounded bg-brand-cta px-4 py-3 text-center font-medium text-white" href="tel:{{ $site['phone_href'] }}">Call {{ $site['phone'] }}</a>
    </nav>
</div>
