@extends('layouts.app')
@section('content')
<section class="bg-brand-tint py-10">
    <div class="mx-auto max-w-site px-4"><h1 class="text-3xl md:text-4xl font-semibold text-brand-navy">{{ $page->h1 ?: $page->title }}</h1></div>
</section>
<section class="py-10">
    <div class="mx-auto max-w-3xl px-4 space-y-4 [&_h2]:mt-8 [&_h2]:text-2xl [&_h3]:mt-6 [&_h3]:text-lg [&_ul]:list-disc [&_ul]:pl-6">
        {!! $page->body !!}
        @if ($page->slug === 'contact-us')
            <div class="not-prose rounded-xl border-2 border-brand-accent p-6"><x-enquiry-form form-name="contact" :extras="true" /></div>
            <dl class="space-y-2 text-sm"><div><dt class="font-semibold">Email</dt><dd><a class="text-brand-primary underline" href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a></dd></div><div><dt class="font-semibold">Telephone</dt><dd><a class="text-brand-primary underline" href="tel:{{ $site['phone_href'] }}">{{ $site['phone'] }}</a></dd></div><div><dt class="font-semibold">Location</dt><dd>{{ $site['address'] }}</dd></div></dl>
        @endif
        @foreach ($faqs as $faq)<x-faq-item :question="$faq->question">{{ $faq->answer }}</x-faq-item>@endforeach
        @foreach ($testimonials as $t)
            <figure class="rounded-lg border border-brand-tint-2 p-6"><blockquote>“{{ $t->quote }}”</blockquote><figcaption class="mt-2 text-sm font-medium text-brand-navy">{{ $t->name }}</figcaption></figure>
        @endforeach
    </div>
</section>
@push('head')
@include('partials.breadcrumbs', ['crumbs' => [['Home', route('home')], [$page->title, url()->current()]]])
@endpush
@endsection
