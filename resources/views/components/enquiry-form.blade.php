{{--
    The shared enquiry form (contact page, package quote, ask-a-question, header modal).
    Props:
      formName  hero_quiz | header_modal | package_quote | ask_question | contact
      package   optional Package model (its id is sent with the enquiry)
      extras    show time of year / group size / nights
      dynamic   modal mode: form_name and package_id come from the parent Alpine `ctx`
--}}
@props(['formName' => 'contact', 'package' => null, 'extras' => false, 'dynamic' => false, 'layout' => 'standard'])
@php
    $uid = 'f'.\Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(5));
    $siteKey = \App\Services\Recaptcha::siteKey();
    $consentCompany = \App\Models\SiteSetting::companyName();
@endphp
<form method="POST" action="{{ route('enquiry.store') }}" novalidate class="relative {{ $layout === 'quote' ? 'space-y-2' : 'space-y-4' }}"
      x-data="enquiryForm({ formName: '{{ $formName }}', eager: {{ $dynamic ? 'true' : 'false' }} })" @submit.prevent="submit($event)">
    @csrf
    @if ($dynamic)
        <input type="hidden" name="form_name" :value="ctx.form">
        <input type="hidden" name="package_id" :value="ctx.packageId">
    @else
        <input type="hidden" name="form_name" value="{{ $formName }}">
        @if ($package)<input type="hidden" name="package_id" value="{{ $package->id }}">@endif
    @endif

    <div x-show="done" x-cloak class="rounded bg-green-50 p-4 text-green-900" role="status">
        <strong>Thank you!</strong> Your enquiry has been sent. Taking you to the confirmation page…
    </div>
    <div x-show="!done" class="qp-fields {{ $layout === 'quote' ? 'space-y-2' : 'space-y-4' }}">
        @include(['quote' => 'partials.quote-fields', 'contact' => 'partials.contact-fields'][$layout] ?? 'partials.enquiry-fields', compact('uid', 'extras', 'dynamic', 'siteKey', 'consentCompany'))
    </div>
</form>
