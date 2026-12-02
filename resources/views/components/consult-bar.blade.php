{{-- Sticky bottom bar (reference design): always-visible click-to-call and quote button. --}}
<div class="fixed inset-x-0 bottom-0 z-40 border-t border-gray-200 bg-[#ecf0f1] shadow-[0_-2px_8px_rgba(0,0,0,.08)]">
    <div class="mx-auto flex max-w-[1280px] items-center justify-between gap-3 px-4 py-2 lg:px-14">
        <p class="hidden text-[17px] text-brand-navy sm:block">Consult with our Travel Specialists at</p>
        <a href="tel:{{ $site['phone_href'] }}" class="inline-flex items-center gap-2 text-lg font-medium italic text-brand-primary"><x-icon name="phone" class="h-5 w-5 text-brand-cta" />{{ $site['phone'] }}</a>
        <a href="{{ route('pages.show', 'contact-us') }}" x-data @click.prevent="$dispatch('open-enquiry', { form: 'header_modal', title: 'Get a Quote' })"
           class="inline-flex items-center gap-2 rounded-sm bg-brand-cta px-6 py-2.5 text-[15px] uppercase text-white hover:brightness-110">Get Quote <x-icon name="arrow-right" class="h-4 w-4" /></a>
    </div>
</div>
