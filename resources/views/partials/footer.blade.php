{{-- Footer: reassurance strip, contact details, quick links, legal links and the company name. --}}
<footer class="bg-brand-navy text-white">
    @php $home = request()->routeIs('home'); @endphp
    @if ($home)
    {{-- Reassurance strip: three in view, looping, on the light blue band --}}
    <div class="bg-brand-tint-2 py-5 text-brand-navy">
        @php $promises = [['support-1', '7 Days Support'], ['support-2', 'Customizable Itineraries'], ['support-3', 'Safety First Approaches'], ['support-4', 'Experienced Local Guides']]; @endphp
        <div class="mx-auto max-w-site px-4 lg:px-[60px]" x-data="carousel(4)" @mouseenter="hover = true" @mouseleave="hover = false" @focusin="hover = true" @focusout="hover = false" @touchstart.passive="stop()">
            <div x-ref="track" @scroll.passive="sync()" class="no-scrollbar flex snap-x snap-mandatory gap-2.5 overflow-x-auto" tabindex="0" role="group" aria-label="Our promises">
                @foreach (array_merge($promises, array_slice($promises, 0, 3)) as $i => [$picture, $label])
                    <div class="flex w-full shrink-0 snap-start flex-col items-center gap-5 py-3 text-center sm:w-[calc(50%-5px)] lg:w-[calc(33.333%-7px)]" @if ($i >= 4) aria-hidden="true" inert @endif>
                        <img src="{{ asset("images/ref/home/{$picture}.webp") }}" alt="" width="94" height="93" loading="lazy" class="h-[93px] w-auto">
                        <span class="font-lead text-[18px] leading-7 lg:text-[20px] lg:leading-[35px]">{{ $label }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif
    <div class="mx-auto grid max-w-site gap-10 px-4 py-12 md:grid-cols-2 lg:grid-cols-[1.2fr_1fr_1fr_1.5fr] xl:grid-cols-[308px_238px_238px_1fr] lg:px-[60px] lg:py-[90px]">
        <dl class="space-y-5 font-lead text-[16px] leading-6 text-brand-tint {{ $home ? '' : 'lg:pt-[23px] [&_a]:font-sans [&_a]:text-[18px] [&_a]:font-medium [&_a]:text-[#ff7385] [&_dt]:!text-[16px] [&_dt]:!font-medium [&_dt]:!normal-case' }} [&_dt]:mb-2 [&_dt]:flex [&_dt]:items-center [&_dt]:gap-2 [&_dt]:font-sans [&_dt]:text-[18px] [&_dt]:font-semibold [&_dt]:uppercase [&_dt]:leading-[19px] [&_dt]:text-brand-tint-2">
            <div><dt><x-icon name="phone" class="h-5 w-5" />Call Now</dt><dd><a class="hover:underline" href="tel:{{ $site['phone_href'] }}">{{ $site['phone'] }}</a></dd></div>
            <div><dt><x-icon name="mail" class="h-5 w-5" />Email</dt><dd><a class="hover:underline" href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a></dd></div>
            <div><dt><x-icon name="pin" class="h-5 w-5" />Address</dt><dd>{{ $site['address'] }}</dd></div>
        </dl>
        <div>
            <h2 class="text-[20px] font-semibold uppercase leading-5 !text-brand-tint-2">Quick Links</h2>
            <ul class="mt-[35px] space-y-[15px] {{ $home ? 'font-lead' : 'font-sans' }} text-[18px] font-light leading-5">
                <li><a class="hover:underline" href="{{ route('tour-types.show', 'self-drive') }}">Self Drive</a></li>
                <li><a class="hover:underline" href="{{ route('tour-types.show', 'private-escorted') }}">Chauffeur-Driven</a></li>
                <li><a class="hover:underline" href="{{ route('tour-types.show', 'coach-tours') }}">Coach Tours</a></li>
            </ul>
            <h2 class="mt-10 text-[20px] font-semibold uppercase leading-5 !text-brand-tint-2">Get In Touch</h2>
            @php $facebook = \App\Models\SiteSetting::get('social_facebook'); $instagram = \App\Models\SiteSetting::get('social_instagram'); @endphp
            <div class="mt-5 flex gap-3">
                {{-- The icon links once a Facebook address is saved in Site settings. --}}
                <{{ $facebook ? 'a href='.$facebook.' target=_blank rel=noopener' : 'span' }} class="flex h-9 w-9 items-center justify-center rounded bg-white font-sans text-[26px] font-bold leading-none text-brand-primary" aria-label="Facebook">f</{{ $facebook ? 'a' : 'span' }}>
                @if ($instagram)<a href="{{ $instagram }}" target="_blank" rel="noopener" class="inline-block rounded bg-white px-3 py-1.5 text-sm font-semibold text-brand-primary">Instagram</a>@endif
            </div>        </div>
        <div>
            <h2 class="text-[20px] font-semibold uppercase leading-5 !text-brand-tint-2">Pages</h2>
            <ul class="mt-[35px] space-y-[15px] {{ $home ? 'font-lead' : 'font-sans' }} text-[18px] font-light leading-5">
                <li><a class="hover:underline" href="{{ route('pages.show', 'about-us') }}">About Us</a></li>
                <li><a class="hover:underline" href="{{ route('pages.show', 'contact-us') }}">Contact Us</a></li>
                <li><a class="hover:underline" href="{{ route('blog.index') }}">Blogs</a></li>
                <li><a class="hover:underline" href="{{ route('pages.show', 'faqs') }}">FAQ’s</a></li>
                <li><a class="hover:underline" href="{{ route('pages.show', 'terms-and-conditions') }}">Terms and Conditions</a></li>
                <li><a class="hover:underline" href="{{ route('pages.show', 'privacy-policy') }}">Privacy Policy</a></li>
            </ul>
        </div>
        <div>
            <img src="{{ asset('images/brand/logo-white.webp') }}" srcset="{{ asset('images/brand/logo-white-240.webp') }} 240w, {{ asset('images/brand/logo-white.webp') }} 420w" sizes="(min-width: 1024px) 210px, 105px" width="420" height="193" alt="{{ $site['brand'] }}" class="{{ $home ? 'h-[83px]' : 'h-[66px]' }} w-auto" loading="lazy">
            <h2 class="sr-only">{{ $site['brand'] }}</h2>
            <p class="mt-6 {{ $home ? 'font-lead' : 'font-sans' }} text-[18px] font-light leading-[25px]">Our service at {{ $site['brand'] }} offers a truly personalized experience, tailored to your adventure. With exclusive recommendations, VIP perks, and insider access to Iceland’s best-kept secrets, we ensure an unforgettable, authentic journey through Iceland’s stunning landscapes.</p>
        </div>
    </div>
    @if (request()->attributes->get('stock_photo'))
        <p class="mx-auto max-w-site px-4 py-3 text-xs text-white/70 lg:px-14">Photos: @foreach (config('photos') as $k => $p) @if (is_array($p) && isset($p['credit'])){{ $p['credit'] }}@if (! $loop->last); @endif @endif @endforeach via Wikimedia Commons.</p>
    @endif
    @unless ($home)
        <div class="bg-brand-primary py-3 text-center text-[14px] lg:text-[17px] lg:font-light">&copy; {{ date('Y') }} goicelandtours&nbsp; All rights reserved @if ($site['footer_text']) {{ $site['footer_text'] }} @endif</div>
    @endunless
</footer>
