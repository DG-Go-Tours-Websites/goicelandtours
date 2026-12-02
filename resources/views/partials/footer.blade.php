{{-- Footer: contact details, quick links, legal links and the company name. --}}
<footer class="bg-brand-navy text-white">
    <div class="mx-auto max-w-site px-4 py-12 grid gap-10 md:grid-cols-3">
        <div>
            <img src="{{ asset('images/brand/logo-white.webp') }}" width="480" height="220" alt="{{ $site['brand'] }}" class="h-20 w-auto" loading="lazy">
            <h2 class="sr-only">{{ $site['brand'] }}</h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div><dt class="font-medium">Call Now</dt><dd><a class="hover:underline" href="tel:{{ $site['phone_href'] }}">{{ $site['phone'] }}</a></dd></div>
                <div><dt class="font-medium">Email</dt><dd><a class="hover:underline" href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a></dd></div>
                <div><dt class="font-medium">Address</dt><dd>{{ $site['address'] }}</dd></div>
            </dl>
        </div>
        <div>
            <h2 class="text-lg font-semibold text-white">Quick Links</h2>
            <ul class="mt-4 space-y-2 text-sm">
                <li><a class="hover:underline" href="{{ route('tour-types.show', 'self-drive') }}">Self Drive</a></li>
                <li><a class="hover:underline" href="{{ route('tour-types.show', 'private-escorted') }}">Chauffeur-Driven</a></li>
                <li><a class="hover:underline" href="{{ route('tour-types.show', 'coach-tours') }}">Coach Tours</a></li>
            </ul>
        </div>
        <div>
            <h2 class="text-lg font-semibold text-white">Pages</h2>
            <ul class="mt-4 space-y-2 text-sm">
                <li><a class="hover:underline" href="{{ route('pages.show', 'about-us') }}">About Us</a></li>
                <li><a class="hover:underline" href="{{ route('pages.show', 'contact-us') }}">Contact Us</a></li>
                <li><a class="hover:underline" href="{{ route('pages.show', 'faqs') }}">FAQ’s</a></li>
                <li><a class="hover:underline" href="{{ route('pages.show', 'terms-and-conditions') }}">Terms and Conditions</a></li>
                <li><a class="hover:underline" href="{{ route('pages.show', 'privacy-policy') }}">Privacy Policy</a></li>
            </ul>
        </div>
    </div>
    <div class="border-t border-white/10">
        <p class="mx-auto max-w-site px-4 pt-4 text-xs text-white/70">Photos: @foreach (config('photos') as $k => $p) @if (is_array($p) && isset($p['credit'])){{ $p['credit'] }}@if (! $loop->last); @endif @endif @endforeach via Wikimedia Commons.</p>
        <p class="mx-auto max-w-site px-4 py-4 text-xs text-white/80">
            &copy; {{ date('Y') }} {{ $site['company'] ?: $site['brand'] }}. All rights reserved.
            @if ($site['footer_text']) {{ $site['footer_text'] }} @endif
        </p>
    </div>
</footer>
