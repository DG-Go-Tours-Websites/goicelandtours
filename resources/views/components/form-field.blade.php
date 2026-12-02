{{--
    Labelled form control with inline errors from BOTH the server (no-JS / redirect back) and Alpine (`errors`).
    Default control is an <input>; pass a slot to use a select/textarea instead (give it id="{{ $id }}").
--}}
@props(['name', 'label', 'uid', 'type' => 'text', 'required' => false, 'autocomplete' => null, 'placeholder' => null, 'labelClass' => 'mb-1 block text-sm font-medium text-brand-navy'])
@php $id = $uid.'-'.$name; @endphp
<div {{ $attributes->only('class') }}>
    <label for="{{ $id }}" class="{{ $labelClass }}">{{ $label }}@if ($required) <span class="text-brand-secondary" aria-hidden="true">*</span>@endif</label>
    @if ($slot->isEmpty())
        <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name) }}" @required($required)
               @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif @if ($placeholder) placeholder="{{ $placeholder }}" @endif
               aria-describedby="{{ $id }}-err"
               class="w-full rounded border border-gray-400 bg-white px-3 py-2 text-brand-ink focus:border-brand-primary focus:outline-2 focus:outline-brand-primary">
    @else
        {{ $slot }}
    @endif
    <div id="{{ $id }}-err" role="alert" class="text-sm text-red-700">
        <template x-if="errors['{{ $name }}']"><p x-text="errors['{{ $name }}'][0]"></p></template>
        @error($name)<p>{{ $message }}</p>@enderror
    </div>
</div>
