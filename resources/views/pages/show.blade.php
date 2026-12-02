@extends('layouts.app')
@section('content')
<section class="bg-brand-tint py-10">
    <div class="mx-auto max-w-site px-4"><h1 class="text-3xl md:text-4xl font-semibold text-brand-navy">{{ $page->h1 ?: $page->title }}</h1></div>
</section>
<section class="py-10">
    <div class="mx-auto max-w-3xl px-4 space-y-4 [&_h2]:mt-8 [&_h2]:text-2xl [&_h3]:mt-6 [&_h3]:text-lg [&_ul]:list-disc [&_ul]:pl-6">
        {!! $page->body !!}
        @foreach ($faqs as $faq)<x-faq-item :question="$faq->question">{{ $faq->answer }}</x-faq-item>@endforeach
        @foreach ($testimonials as $t)
            <figure class="rounded-lg border border-brand-tint-2 p-6"><blockquote>“{{ $t->quote }}”</blockquote><figcaption class="mt-2 text-sm font-medium text-brand-navy">{{ $t->name }}</figcaption></figure>
        @endforeach
    </div>
</section>
@endsection
