{{-- Top bar: email, tap-to-call phone, instant quote link and the enquiry modal trigger (Google Ads landing-page best practice). --}}
<div class="relative z-50 bg-brand-navy text-[13px] text-white">
    <div class="mx-auto flex max-w-[1280px] flex-wrap items-center justify-between gap-x-6 gap-y-1 px-4 py-1.5 lg:px-14">
        <div class="flex flex-wrap items-center gap-x-5 gap-y-1">
            <a href="mailto:{{ $site['email'] }}" class="hover:underline">{{ $site['email'] }}</a>
            <a href="tel:{{ $site['phone_href'] }}" class="font-medium hover:underline">{{ $site['phone'] }}</a>
        </div>
        <div class="flex items-center gap-4">
            <a href="{{ route('pages.show', 'contact-us') }}" x-data @click.prevent="$dispatch('open-enquiry', { form: 'header_modal', title: 'Get an Instant Quote' })" class="hover:underline">Get Instant Quote</a>
            <a href="{{ route('pages.show', 'contact-us') }}" x-data @click.prevent="$dispatch('open-enquiry', { form: 'header_modal' })"
               class="rounded bg-brand-cta px-3 py-1 font-medium text-white hover:brightness-110">Start Your Adventure</a>
        </div>
    </div>
</div>
