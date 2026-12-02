{{-- Footer: reassurance strip, contact details, quick links, legal links and the company name. --}}
<footer class="bg-brand-navy text-white">
    <div class="border-b border-white/15">
        <ul class="mx-auto grid max-w-[1280px] grid-cols-2 gap-6 px-4 py-8 text-center lg:grid-cols-4 lg:px-14">
            @foreach ([['headset', '7 Days Support'], ['map', 'Customizable Itineraries'], ['shield', 'Safety First Approaches'], ['guide', 'Experienced Local Guides']] as [$icon, $label])
                <li class="flex flex-col items-center gap-2"><x-icon :name="$icon" class="h-9 w-9" /><span class="text-sm font-medium">{{ $label }}</span></li>
            @endforeach
        </ul>
    </div>
    <div class="mx-auto grid max-w-[1280px] gap-10 px-4 py-12 md:grid-cols-2 lg:grid-cols-4 lg:px-14">
        <div>
            <img src="{{ asset('images/brand/logo-white.webp') }}" width="480" height="220" alt="{{ $site['brand'] }}" class="h-20 w-auto" loading="lazy">
            <h2 class="sr-only">{{ $site['brand'] }}</h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div><dt class="font-semibold">Call Now</dt><dd><a class="hover:underline" href="tel:{{ $site['phone_href'] }}">{{ $site['phone'] }}</a></dd></div>
                <div><dt class="font-semibold">Email</dt><dd><a class="hover:underline" href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a></dd></div>
                <div><dt class="font-semibold">Address</dt><dd>{{ $site['address'] }}</dd></div>
            </dl>
        </div>
        <div>
            <h2 class="text-lg font-semibold !text-white">Quick Links</h2>
            <ul class="mt-4 space-y-2 text-sm">
                <li><a class="hover:underline" href="{{ route('tour-types.show', 'self-drive') }}">Self Drive</a></li>
                <li><a class="hover:underline" href="{{ route('tour-types.show', 'private-escorted') }}">Chauffeur-Driven</a></li>
                <li><a class="hover:underline" href="{{ route('tour-types.show', 'coach-tours') }}">Coach Tours</a></li>
            </ul>
        </div>
        <div>
            <h2 class="text-lg font-semibold !text-white">Pages</h2>
            <ul class="mt-4 space-y-2 text-sm">
                <li><a class="hover:underline" href="{{ route('pages.show', 'about-us') }}">About Us</a></li>
                <li><a class="hover:underline" href="{{ route('pages.show', 'contact-us') }}">Contact Us</a></li>
                <li><a class="hover:underline" href="{{ route('blog.index') }}">Blogs</a></li>
                <li><a class="hover:underline" href="{{ route('pages.show', 'faqs') }}">FAQ’s</a></li>
                <li><a class="hover:underline" href="{{ route('pages.show', 'terms-and-conditions') }}">Terms and Conditions</a></li>
                <li><a class="hover:underline" href="{{ route('pages.show', 'privacy-policy') }}">Privacy Policy</a></li>
            </ul>
        </div>
        <div>
            <h2 class="text-lg font-semibold !text-white">Get In Touch</h2>
            <p class="mt-4 text-sm leading-relaxed text-white/90">Our service at {{ $site['brand'] }} offers a truly personalized experience, tailored to your adventure. With exclusive recommendations, VIP perks, and insider access to Iceland’s best-kept secrets, we ensure an unforgettable, authentic journey through Iceland’s stunning landscapes.</p>
            <a href="{{ route('pages.show', 'contact-us') }}" x-data @click.prevent="$dispatch('open-enquiry', { form: 'header_modal', title: 'Get an Instant Quote' })" class="mt-5 inline-block rounded bg-brand-cta px-6 py-3 font-semibold text-white hover:brightness-110">Get an Instant Quote</a>
        </div>
    </div>
    <div class="border-t border-white/10">
        <p class="mx-auto max-w-[1280px] px-4 pt-4 text-xs text-white/70 lg:px-14">Photos: @foreach (config('photos') as $k => $p) @if (is_array($p) && isset($p['credit'])){{ $p['credit'] }}@if (! $loop->last); @endif @endif @endforeach via Wikimedia Commons.</p>
        <p class="mx-auto max-w-[1280px] px-4 py-4 text-xs text-white/80 lg:px-14">
            &copy; {{ date('Y') }} {{ $site['company'] ?: $site['brand'] }}. All rights reserved.
            @if ($site['footer_text']) {{ $site['footer_text'] }} @endif
        </p>
    </div>
</footer>
