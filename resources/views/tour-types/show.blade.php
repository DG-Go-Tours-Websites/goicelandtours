@extends('layouts.app')
@section('content')
<section class="bg-gradient-to-br from-brand-navy to-brand-primary py-12 text-white">
    <div class="mx-auto max-w-site px-4">
        <p class="text-sm font-medium uppercase tracking-wide text-brand-gold">{{ $tourType->tagline }}</p>
        <h1 class="mt-2 text-4xl font-semibold text-white">{{ $tourType->name }} Tours in Iceland</h1>
        @if ($tourType->summary)<p class="mt-4 max-w-3xl text-white/90">{{ $tourType->summary }}</p>@endif
        <x-button :href="route('pages.show', 'contact-us').'?type='.$tourType->slug" class="mt-6">Get a Quote</x-button>
    </div>
</section>
<section class="py-12">
    <div class="mx-auto max-w-site px-4">
        <h2 class="mb-8 text-2xl font-semibold text-brand-navy">{{ $tourType->name }} Packages</h2>
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($packages as $package)<x-package-card :package="$package" />@endforeach
        </div>
    </div>
</section>
@endsection
