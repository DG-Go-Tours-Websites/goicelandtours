{{--
    Last step of the home quiz: the reference's short contact form, large boxes with the label as placeholder.
    Labels stay in the HTML for screen readers. Variables: as for partials.enquiry-submit.
--}}
@php
    $box = 'w-full border border-[#ccc] bg-[#f7f7f7] px-[15px] py-3 text-base text-brand-ink placeholder:text-[#777] focus:border-brand-primary focus:outline-2 focus:outline-brand-primary';
@endphp
@foreach ([
    ['first_name', 'First Name', 'text', 'given-name', true],
    ['last_name', 'Last Name', 'text', 'family-name', true],
    ['email', 'Email', 'email', 'email', true],
    ['phone', '(+ Country code) - Phone number', 'tel', 'tel', true],
    ['preferred_date', 'Proposed Travel Date', 'text', null, false],
] as [$name, $label, $type, $auto, $required])
    <x-form-field :name="$name" :label="$label" :uid="$uid" label-class="sr-only">
        <input id="{{ $uid }}-{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name) }}" @required($required) @if ($auto) autocomplete="{{ $auto }}" @endif
               placeholder="{{ $label }}" aria-describedby="{{ $uid }}-{{ $name }}-err" class="{{ $box }} h-[50px]">
        @if ($name === 'phone')
            <template x-if="errors['country_code']"><p class="text-sm text-red-700" x-text="errors['country_code'][0]"></p></template>
        @endif
    </x-form-field>
@endforeach
<x-form-field name="special_request" label="Special Request" :uid="$uid" label-class="sr-only">
    <textarea id="{{ $uid }}-special_request" name="special_request" placeholder="Special Request" aria-describedby="{{ $uid }}-special_request-err" class="{{ $box }} block h-32 sm:h-[200px]">{{ old('special_request') }}</textarea>
</x-form-field>

@include('partials.enquiry-submit', ['submitLabel' => 'Submit'])
