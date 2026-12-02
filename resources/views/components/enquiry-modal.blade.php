{{--
    Single enquiry modal used site-wide, styled like the reference "GET QUOTE" pop-up. Open it from anywhere with:
      <a href="/contact-us" x-data @click.prevent="$dispatch('open-enquiry', { form: 'package_quote', packageId: 12, title: 'Get a Quote: ...' })">
    General quote buttons (header_modal) show the reference heading; package and question forms show their own title.
    The href is a no-JavaScript fallback. The form (and Google's reCAPTCHA script) is only created when the modal opens.
--}}
<div x-data="{ open: false, ctx: { form: 'header_modal', packageId: '', title: '' } }"
     @open-enquiry.window="ctx = Object.assign({ form: 'header_modal', packageId: '', title: '' }, $event.detail || {}); open = true; $nextTick(() => $refs.close.focus())"
     @keydown.escape.window="open = false"
     x-show="open" x-cloak x-trap.noscroll="open"
     class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-3 sm:p-4" role="dialog" aria-modal="true" aria-labelledby="enquiry-modal-title">
    <div class="relative max-h-full w-full max-w-[720px] overflow-y-auto bg-white px-5 pb-8 pt-4 shadow-2xl sm:px-11" @click.outside="open = false">
        <button type="button" x-ref="close" @click="open = false" class="absolute right-3 top-1 rounded p-2 text-3xl leading-none text-gray-600 focus-visible:outline-2 focus-visible:outline-brand-primary" aria-label="Close">&times;</button>
        <img src="{{ $site['logo'] ? asset('storage/'.$site['logo']) : asset('images/brand/logo.webp') }}" width="160" height="66" alt="{{ $site['brand'] }}" loading="lazy" class="mx-auto h-[66px] w-auto">
        <h2 id="enquiry-modal-title" class="mt-5 text-center font-sans text-2xl font-bold text-[#333] sm:text-[32px]"
            x-text="ctx.form === 'header_modal' || ! ctx.title ? 'Start Your Iceland Tour Quote' : ctx.title">Start Your Iceland Tour Quote</h2>
        <template x-if="open">
            <div class="mt-6"><x-enquiry-form :dynamic="true" layout="quote" /></div>
        </template>
    </div>
</div>
