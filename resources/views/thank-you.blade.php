@extends('layouts.app')
@section('content')
<section class="py-16">
    <div class="mx-auto max-w-2xl px-4 text-center">
        <h1 class="text-4xl font-semibold text-brand-navy">Thank you for your enquiry</h1>
        <p class="mt-4 text-lg">One of our Iceland travel experts will be in touch shortly with your tailored quote.</p>
        <p class="mt-2">Need us sooner? Call <a class="font-medium text-brand-primary underline" href="tel:{{ $site['phone_href'] }}">{{ $site['phone'] }}</a>.</p>
        <x-button :href="route('home')" class="mt-8">Back to home</x-button>
    </div>
</section>
@push('head')
<script>
    // Conversion event for Google Tag Manager / Google Ads. Attach the Ads conversion to this event in GTM.
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({ event: 'enquiry_thank_you', form_name: @json(session('enquiry_form')) });
</script>
@endpush
@endsection
