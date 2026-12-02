{{--
    Top bar: tap-to-call phone, email, quick links and the enquiry modal trigger (Google Ads landing-page best practice).
    Inner pages (reference design) show Blogs | FAQs | Contact us on the right; the home page keeps the quote shortcuts.
--}}
@php $isHome = trim($__env->yieldContent('overlay')) === '1'; @endphp
<div class="relative z-50 bg-brand-navy text-[13px] text-white">
    <div class="mx-auto flex max-w-[1280px] flex-wrap items-center justify-between gap-x-6 gap-y-1 px-4 py-1.5 lg:px-14">
        <div class="flex flex-wrap items-center gap-x-6 gap-y-1">
            <a href="tel:{{ $site['phone_href'] }}" class="inline-flex items-center gap-2 font-medium hover:underline"><x-icon name="phone" class="h-4 w-4" />{{ $site['phone'] }}</a>
            <a href="mailto:{{ $site['email'] }}" class="inline-flex items-center gap-2 hover:underline"><x-icon name="mail" class="h-4 w-4" />{{ $site['email'] }}</a>
        </div>
        <div class="flex items-center gap-3">
            @unless ($isHome)
                <nav class="hidden items-center gap-3 sm:flex" aria-label="Quick">
                    <a href="{{ route('blog.index') }}" class="hover:underline">BLOGS</a><span aria-hidden="true">|</span>
                    <a href="{{ route('pages.show', 'faqs') }}" class="hover:underline">FAQS</a><span aria-hidden="true">|</span>
                    <a href="{{ route('pages.show', 'contact-us') }}" class="hover:underline">CONTACT US</a>
                </nav>
            @else
                <a href="{{ route('pages.show', 'contact-us') }}" x-data @click.prevent="$dispatch('open-enquiry', { form: 'header_modal', title: 'Get an Instant Quote' })" class="hover:underline">Get Instant Quote</a>
            @endunless
            <a href="{{ route('pages.show', 'contact-us') }}" x-data @click.prevent="$dispatch('open-enquiry', { form: 'header_modal' })"
               class="rounded bg-brand-cta px-3 py-1 font-medium text-white hover:brightness-110">Start Your Adventure</a>
        </div>
    </div>
</div>
