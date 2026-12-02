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
    <select id="{{ $uid }}-second_quote" name="second_quote" class="w-full rounded border border-gray-400 bg-white px-2 py-2">
        <option value="">Select</option>
        @foreach (['Yes', 'No', 'Maybe'] as $o)<option @selected(old('second_quote') === $o)>{{ $o }}</option>@endforeach
    </select>
</x-form-field>

<x-form-field name="special_request" label="Special request" :uid="$uid">
    <textarea id="{{ $uid }}-special_request" name="special_request" rows="3" class="w-full rounded border border-gray-400 bg-white px-3 py-2">{{ old('special_request') }}</textarea>
</x-form-field>

@include('partials.enquiry-submit')
