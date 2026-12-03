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
     class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-2 sm:p-4" role="dialog" aria-modal="true" aria-labelledby="enquiry-modal-title">
    <div class="quote-popup relative max-h-full w-full max-w-[960px] overflow-y-auto bg-white px-4 pb-4 pt-3 shadow-2xl sm:px-8 sm:pb-6" @click.outside="open = false">
        <button type="button" x-ref="close" @click="open = false" class="absolute right-3 top-1 rounded p-2 text-3xl leading-none text-gray-600 focus-visible:outline-2 focus-visible:outline-brand-primary" aria-label="Close">&times;</button>
        <img src="{{ $site['logo'] ? asset('storage/'.$site['logo']) : asset('images/brand/logo.webp') }}" width="160" height="66" alt="{{ $site['brand'] }}" loading="lazy" class="qp-logo mx-auto h-12 w-auto sm:h-[52px]">
        <h2 id="enquiry-modal-title" class="qp-title mt-2 px-8 text-center font-sans text-[20px] font-bold leading-7 text-[#333] sm:text-[26px] sm:leading-8" :class="ctx.form !== 'header_modal' && (ctx.title || '').length > 36 && 'qp-long'"
            x-text="ctx.form === 'header_modal' || ! ctx.title ? 'Start Your Iceland Tour Quote' : ctx.title">Start Your Iceland Tour Quote</h2>
        <template x-if="open">
            <div class="mt-3"><x-enquiry-form :dynamic="true" layout="quote" /></div>
        </template>
    </div>
</div>
