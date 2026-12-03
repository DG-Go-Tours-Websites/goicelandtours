{{-- Shared end of every enquiry form: honeypot, REQUIRED consent, reCAPTCHA, submit. Variables: $uid, $dynamic, $siteKey, $consentCompany, $submitLabel --}}
{{-- Honeypot: hidden from people and screen readers; bots fill it in and are rejected. --}}
<div class="absolute -left-[9999px]" aria-hidden="true">
    <label for="{{ $uid }}-website">Leave this field empty</label>
    <input id="{{ $uid }}-website" type="text" name="website" tabindex="-1" autocomplete="off">
</div>

{{-- REQUIRED consent. Unticked by default. Exact wording is defined in App\Support\Consent. --}}
<div class="qs-consent">
    <div class="flex items-start gap-3">
        <input id="{{ $uid }}-consent" type="checkbox" name="consent" value="1" required aria-describedby="{{ $uid }}-consent-err"
               class="mt-1 h-5 w-5 shrink-0 rounded border-gray-400 text-brand-primary focus:outline-2 focus:outline-brand-primary">
        <label for="{{ $uid }}-consent" class="text-xs leading-relaxed text-brand-ink">{{ \App\Support\Consent::BEFORE }}<a href="{{ route('pages.show', 'terms-and-conditions') }}" target="_blank" rel="noopener" class="font-medium text-brand-primary underline">{{ \App\Support\Consent::TERMS }}</a>{{ \App\Support\Consent::MIDDLE }}<a href="{{ route('pages.show', 'privacy-policy') }}" target="_blank" rel="noopener" class="font-medium text-brand-primary underline">{{ \App\Support\Consent::PRIVACY }}</a>{{ \App\Support\Consent::after($consentCompany) }}</label>
    </div>
    <div id="{{ $uid }}-consent-err" role="alert" class="text-sm text-red-700">
        <template x-if="errors['consent']"><p x-text="errors['consent'][0]"></p></template>
        @error('consent')<p>{{ $message }}</p>@enderror
    </div>
</div>

{{-- reCAPTCHA v2 checkbox (explicit rendering, so several can live on one page, including in the modal). --}}
<div class="qs-captcha">
    <div x-ref="captcha" data-sitekey="{{ $siteKey }}"></div>
    @unless ($dynamic)
        <noscript>
            {{-- Google's no-JavaScript fallback so the plain form still works without JS. --}}
            <div style="width:302px;height:422px;position:relative">
                <iframe src="https://www.google.com/recaptcha/api/fallback?k={{ $siteKey }}" title="reCAPTCHA" style="width:302px;height:422px;border:0"></iframe>
            </div>
            <textarea name="g-recaptcha-response" class="w-full rounded border p-2 text-xs" placeholder="Paste the code from the box above"></textarea>
        </noscript>
    @endunless
    <div role="alert" class="text-sm text-red-700">
        <template x-if="errors['g-recaptcha-response']"><p x-text="errors['g-recaptcha-response'][0]"></p></template>
        @error('g-recaptcha-response')<p>{{ $message }}</p>@enderror
    </div>
</div>

<p x-show="message" x-text="message" x-cloak class="qs-message rounded bg-red-50 p-3 text-sm text-red-800" role="alert"></p>

<button type="submit" :disabled="sending" class="qs-send w-full rounded bg-brand-cta px-5 py-3 font-medium text-white hover:brightness-110 disabled:opacity-60 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-primary">
    <span x-show="!sending">{{ $submitLabel ?? 'Send my enquiry' }}</span><span x-show="sending" x-cloak>Sending…</span>
</button>
