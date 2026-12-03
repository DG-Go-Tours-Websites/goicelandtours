{{-- Contact page fields, as on the reference form. Variables: as for partials.enquiry-submit. --}}
@php
    $box = 'w-full rounded border border-gray-400 bg-white px-3 py-2.5 text-brand-ink placeholder:text-gray-500';
    $counts = array_merge(range(1, 20), ['21+']);
@endphp
<div class="grid gap-4 sm:grid-cols-2">
    <x-form-field name="first_name" label="First Name" :uid="$uid" required autocomplete="given-name" placeholder="Enter first name" />
    <x-form-field name="last_name" label="Last Name" :uid="$uid" required autocomplete="family-name" placeholder="Enter last name" />
</div>
<x-form-field name="email" label="Email" type="email" :uid="$uid" required autocomplete="email" placeholder="Enter email address" />
<div>
    <x-form-field name="phone" label="Phone" type="tel" :uid="$uid" required autocomplete="tel" placeholder="(+ Country code) - Phone number" />
    <template x-if="errors['country_code']"><p class="text-sm text-red-700" x-text="errors['country_code'][0]"></p></template>
</div>
<x-form-field name="preferred_date" label="Proposed Travel Date" :uid="$uid" placeholder="Enter Date - DD/MM/YY" />
<div class="grid gap-4 sm:grid-cols-2">
    @foreach ([['group_size', 'Approx. Group Size', 'How many people?'], ['nights', 'Number of Nights', 'Number of Nights?']] as [$name, $label, $prompt])
        <x-form-field :name="$name" :label="$label" :uid="$uid">
            <select id="{{ $uid }}-{{ $name }}" name="{{ $name }}" class="{{ $box }}">
                <option value="">{{ $prompt }}</option>
                @foreach ($counts as $o)<option>{{ $o }}</option>@endforeach
            </select>
        </x-form-field>
    @endforeach
</div>
<x-form-field name="special_request" label="Any Special Request?" :uid="$uid">
    <textarea id="{{ $uid }}-special_request" name="special_request" rows="4" placeholder="Type here..." class="{{ $box }}">{{ old('special_request') }}</textarea>
</x-form-field>

@include('partials.enquiry-submit', ['submitLabel' => 'Submit Enquiry'])
