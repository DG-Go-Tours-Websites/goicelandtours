{{--
    Single enquiry modal used site-wide. Open it from anywhere with:
      <a href="/contact-us" x-data @click.prevent="$dispatch('open-enquiry', { form: 'package_quote', packageId: 12, title: 'Get a Quote' })">
    The href is a no-JavaScript fallback. The form (and Google's reCAPTCHA script) is only created when the modal opens.
--}}
<div x-data="{ open: false, ctx: { form: 'header_modal', packageId: '', title: '' } }"
     @open-enquiry.window="ctx = Object.assign({ form: 'header_modal', packageId: '', title: '' }, $event.detail || {}); open = true; $nextTick(() => $refs.close.focus())"
     @keydown.escape.window="open = false"
     x-show="open" x-cloak x-trap.noscroll="open"
     class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-black/60 p-4" role="dialog" aria-modal="true" aria-labelledby="enquiry-modal-title">
    <div class="relative my-8 w-full max-w-xl rounded-xl bg-white p-6 shadow-2xl" @click.outside="open = false">
        <button type="button" x-ref="close" @click="open = false" class="absolute right-3 top-3 rounded p-2 text-2xl leading-none text-brand-navy focus-visible:outline-2 focus-visible:outline-brand-primary" aria-label="Close">&times;</button>
        <h2 id="enquiry-modal-title" class="pr-8 text-xl font-semibold text-brand-navy" x-text="ctx.title || 'Fill out the form below and get exclusive access to our best tour packages.'"></h2>
        <template x-if="open">
            <div class="mt-4"><x-enquiry-form :dynamic="true" :extras="true" /></div>
        </template>
    </div>
</div>
