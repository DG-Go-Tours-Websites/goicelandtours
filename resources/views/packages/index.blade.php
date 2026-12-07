@extends('layouts.app')
@section('plain-top', '1')
@section('content')
<section class="bg-brand-tint py-10">
    <div class="mx-auto max-w-site px-4 lg:px-[60px]">
        <h1 class="text-3xl md:text-4xl font-semibold text-brand-navy">Iceland Tour Packages</h1>
        <form method="get" class="mt-6 flex flex-wrap items-end gap-4" aria-label="Filter packages">
            <div>
                <label for="type" class="block text-sm font-medium">Tour type</label>
                <select id="type" name="type" class="mt-1 rounded border border-gray-300 bg-white px-3 py-2">
                    <option value="">All tour types</option>
                    @foreach ($tourTypes as $t)<option value="{{ $t->slug }}" @selected(request('type') === $t->slug)>{{ $t->name }}</option>@endforeach
                </select>
            </div>
            <div>
                <label for="destination" class="block text-sm font-medium">Destination</label>
                <select id="destination" name="destination" class="mt-1 rounded border border-gray-300 bg-white px-3 py-2">
                    <option value="">All destinations</option>
                    @foreach ($destinations as $d)<option value="{{ $d->slug }}" @selected(request('destination') === $d->slug)>{{ $d->name }}</option>@endforeach
                </select>
            </div>
            <x-button type="submit" variant="primary">Filter</x-button>
        </form>
    </div>
</section>
<section class="py-10">
    <div class="mx-auto max-w-site px-4 lg:px-[60px]">
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($packages as $package)<x-package-card :package="$package" :level="2" />@empty<p>No packages match those filters.</p>@endforelse
        </div>
        <div class="mt-8">{{ $packages->links() }}</div>
    </div>
</section>
@push('head')
@include('partials.breadcrumbs', ['crumbs' => [['Home', route('home')], ['Packages', url()->current()]]])
@endpush
@endsection
