{{-- Sticky bottom bar (reference design): click-to-call and quote button; on phones only the quote button, centred. --}}
<div class="fixed inset-x-0 bottom-0 z-40 h-[60px] bg-[#ecf0f1] lg:h-[72px] shadow-[0_-2px_8px_rgba(0,0,0,.08)]">
    <div class="mx-auto flex h-full max-w-site items-center justify-center gap-3 px-4 md:justify-between lg:px-[60px] xl:justify-start xl:gap-0">
        <p class="hidden text-[17px] text-brand-navy sm:block lg:text-[22px] lg:font-medium lg:leading-[22px] xl:basis-[35%]">Consult with our Travel Specialists at</p>
        <a href="tel:{{ $site['phone_href'] }}" class="hidden items-center gap-2.5 text-lg italic text-brand-primary md:inline-flex lg:text-[25px] lg:leading-[38px] xl:basis-[36%]"><x-icon name="phone-solid" class="h-[22px] w-[22px] text-brand-cta" />{{ $site['phone'] }}</a>
        <a href="{{ route('pages.show', 'contact-us') }}" x-data @click.prevent="$dispatch('open-enquiry', { form: 'header_modal', title: 'Get a Quote' })"
           class="inline-flex shrink-0 items-center gap-2 bg-brand-cta px-6 py-2.5 text-[15px] uppercase text-white hover:brightness-110 lg:h-[52px] lg:w-[250px] lg:justify-center lg:py-0 lg:text-[20px] lg:font-light lg:leading-[22px]">Get Quote <x-icon name="arrow-right" class="h-4 w-4" /></a>
    </div>
</div>
