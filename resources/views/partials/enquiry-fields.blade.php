{{--
    The shared enquiry fields: contact details, optional extras, honeypot, REQUIRED consent, reCAPTCHA, submit.
    Included by <x-enquiry-form> (plain/modal forms) and <x-quiz-card> (final quiz step).
    Variables: $uid, $extras (bool), $dynamic (bool: hidden values come from Alpine `ctx`), $siteKey, $consentCompany
--}}
<div class="grid gap-3 sm:grid-cols-2">
    <x-form-field name="first_name" label="First name" :uid="$uid" required autocomplete="given-name" />
    <x-form-field name="last_name" label="Last name" :uid="$uid" required autocomplete="family-name" />
</div>
<x-form-field name="email" label="Email" type="email" :uid="$uid" required autocomplete="email" />

<div class="grid grid-cols-[9rem_1fr] gap-3">
    <x-form-field name="country_code" label="Country code" :uid="$uid" required>
        <select id="{{ $uid }}-country_code" name="country_code" required class="w-full rounded border border-gray-400 bg-white px-2 py-2">
            @foreach (config('countries') as [$country, $dial])
                <option value="{{ $dial }}" @selected(old('country_code', '+1') === $dial && ($loop->first || old('country_code')))>{{ $country }} ({{ $dial }})</option>
            @endforeach
        </select>
    </x-form-field>
    <x-form-field name="phone" label="Phone" type="tel" :uid="$uid" required autocomplete="tel-national" />
</div>

<x-form-field name="preferred_date" label="Preferred travel date (approx.)" :uid="$uid" placeholder="e.g. June 2027" />

@if ($extras)
    <div class="grid gap-3 sm:grid-cols-3">
        <x-form-field name="time_of_year" label="Time of year" :uid="$uid">
            <select id="{{ $uid }}-time_of_year" name="time_of_year" class="w-full rounded border border-gray-400 bg-white px-2 py-2">
                <option value="">Select</option>
                @foreach (['Spring', 'Summer', 'Autumn', 'Winter'] as $o)<option>{{ $o }}</option>@endforeach
            </select>
        </x-form-field>
        <x-form-field name="group_size" label="Group size" :uid="$uid">
            <select id="{{ $uid }}-group_size" name="group_size" class="w-full rounded border border-gray-400 bg-white px-2 py-2">
                <option value="">Select</option>
                @foreach (['1', '2', '3', '4', '5', '6', '7', '8', '9', '10+'] as $o)<option>{{ $o }}</option>@endforeach
            </select>
        </x-form-field>
        <x-form-field name="nights" label="Nights" :uid="$uid">
            <select id="{{ $uid }}-nights" name="nights" class="w-full rounded border border-gray-400 bg-white px-2 py-2">
                <option value="">Select</option>
                @foreach (['3', '4', '5', '6', '7', '8', '9', '10', '11', '12', '13', '14+'] as $o)<option>{{ $o }}</option>@endforeach
            </select>
        </x-form-field>
    </div>
@endif

<x-form-field name="second_quote" label="Would you like a second quote from a partner?" :uid="$uid">
    {{-- [CONFIRM: option wording] --}}
    <select id="{{ $uid }}-second_quote" name="second_quote" class="w-full rounded border border-gray-400 bg-white px-2 py-2">
        <option value="">Select</option>
        @foreach (['Yes', 'No', 'Maybe'] as $o)<option @selected(old('second_quote') === $o)>{{ $o }}</option>@endforeach
    </select>
</x-form-field>

<x-form-field name="special_request" label="Special request" :uid="$uid">
    <textarea id="{{ $uid }}-special_request" name="special_request" rows="3" class="w-full rounded border border-gray-400 bg-white px-3 py-2">{{ old('special_request') }}</textarea>
</x-form-field>

{{-- Honeypot: hidden from people and screen readers; bots fill it in and are rejected. --}}
<div class="absolute -left-[9999px]" aria-hidden="true">
    <label for="{{ $uid }}-website">Leave this field empty</label>
    <input id="{{ $uid }}-website" type="text" name="website" tabindex="-1" autocomplete="off">
</div>

{{-- REQUIRED consent. Unticked by default. Exact wording is defined in App\Support\Consent. --}}
<div>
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
<div>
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

<p x-show="message" x-text="message" x-cloak class="rounded bg-red-50 p-3 text-sm text-red-800" role="alert"></p>

<button type="submit" :disabled="sending" class="w-full rounded bg-brand-accent px-5 py-3 font-medium text-white hover:brightness-110 disabled:opacity-60 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-primary">
    <span x-show="!sending">Send my enquiry</span><span x-show="sending" x-cloak>Sending…</span>
</button>
