{{--
    "Start Your Iceland Tour Quote" fields (reference pop-up): large boxes with the label shown as placeholder text.
    Labels stay in the HTML for screen readers. Variables: as for partials.enquiry-submit.
--}}
@php
    $box = 'w-full border border-[#ccc] bg-[#f7f7f7] px-4 py-3.5 text-base text-brand-ink placeholder:text-gray-500 focus:border-brand-primary focus:outline-2 focus:outline-brand-primary';
    $counts = array_merge(range(1, 15), ['15+']);
@endphp
<div class="qf-names grid gap-2 sm:grid-cols-2 sm:gap-3">
    @foreach ([['first_name', 'First Name', 'given-name'], ['last_name', 'Last Name', 'family-name']] as [$name, $label, $auto])
        <x-form-field :name="$name" :label="$label" :uid="$uid" label-class="sr-only">
            <input id="{{ $uid }}-{{ $name }}" name="{{ $name }}" type="text" required autocomplete="{{ $auto }}" placeholder="{{ $label }}" aria-describedby="{{ $uid }}-{{ $name }}-err" class="{{ $box }}">
        </x-form-field>
    @endforeach
</div>
<x-form-field class="qf-half-wide" name="email" label="Email" :uid="$uid" label-class="sr-only">
    <input id="{{ $uid }}-email" name="email" type="email" required autocomplete="email" placeholder="Email" aria-describedby="{{ $uid }}-email-err" class="{{ $box }}">
</x-form-field>
<x-form-field class="qf-half-wide" name="phone" label="Phone number with country code" :uid="$uid" label-class="sr-only">
    <input id="{{ $uid }}-phone" name="phone" type="tel" required autocomplete="tel" placeholder="(+ Country code) - Phone number" aria-describedby="{{ $uid }}-phone-err" class="{{ $box }}">
    <template x-if="errors['country_code']"><p class="text-sm text-red-700" x-text="errors['country_code'][0]"></p></template>
</x-form-field>
@foreach ([
    ['tour_type', 'Select a tour type', ['By Coach with other travellers', 'Self drive', 'With a tour guide driving', "Don't know"]],
    ['days', 'How many days?', $counts],
    ['group_size', 'How many people?', $counts],
] as [$name, $label, $options])
    <x-form-field :class="$name === 'tour_type' ? 'qf-half-wide' : 'qf-half'" :name="$name" :label="$label" :uid="$uid" label-class="sr-only">
        <div class="relative">
        <select id="{{ $uid }}-{{ $name }}" name="{{ $name }}" aria-describedby="{{ $uid }}-{{ $name }}-err" class="{{ $box }} appearance-none pr-12">
            <option value="">{{ $label }}</option>
            @foreach ($options as $o)<option>{{ $o }}</option>@endforeach
        </select>
        <x-icon name="chevron-down" class="pointer-events-none absolute right-3 top-1/2 h-7 w-7 -translate-y-1/2 text-gray-600" />
        </div>
    </x-form-field>
@endforeach
<x-form-field class="qf-half-wide" name="preferred_date" label="Preferred Travel Date (approx.)" :uid="$uid" label-class="sr-only">
    <input id="{{ $uid }}-preferred_date" name="preferred_date" type="text" placeholder="Preferred Travel Date (approx.)" aria-describedby="{{ $uid }}-preferred_date-err" class="{{ $box }}">
</x-form-field>
<x-form-field name="special_request" label="Special Request" :uid="$uid" label-class="sr-only">
    <textarea id="{{ $uid }}-special_request" name="special_request" rows="4" placeholder="Special Request" aria-describedby="{{ $uid }}-special_request-err" class="{{ $box }}"></textarea>
</x-form-field>

@include('partials.enquiry-submit', ['submitLabel' => 'Submit'])
