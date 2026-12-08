@extends('layouts.admin')
@section('title', 'Site settings')
@section('content')
<h1 class="mb-4 text-2xl font-semibold">Site settings</h1>
@include('admin.partials.settings-tabs')
<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-6">
    @csrf @method('PUT')
    <section class="a-card grid gap-4 md:grid-cols-2">
        @foreach ($fields as $key => [$label, $hint])
            <div>
                <label class="a-label" for="{{ $key }}">{{ $label }}</label>
                <input class="a-input" id="{{ $key }}" name="{{ $key }}" value="{{ old($key, $values[$key]) }}">
                @if ($hint)<p class="mt-1 text-xs text-gray-600">{{ $hint }}</p>@endif
            </div>
        @endforeach
    </section>
    <section class="a-card grid gap-4 md:grid-cols-2">
        <div><label class="a-label" for="logo">Logo (replaces the header logo)</label><input class="a-input" type="file" id="logo" name="logo" accept="image/jpeg,image/png,image/webp">
            @if ($logo)<p class="mt-1 text-xs">Current: <img src="{{ asset('storage/'.$logo) }}" alt="Current logo" class="mt-1 h-12"></p>@endif</div>
        <div><label class="a-label" for="default_social_image">Default social sharing image</label><input class="a-input" type="file" id="default_social_image" name="default_social_image" accept="image/jpeg,image/png,image/webp"></div>
    </section>
    <button class="a-btn">Save settings</button>
</form>

<section class="a-card mt-8">
    <h2 class="text-lg font-semibold">Speed</h2>
    <p class="mt-1 text-sm text-gray-600">
        <strong>Speed up the site</strong> stores the site's settings, routes and page templates ready-made, which makes every page load sooner (the same as running <code>php artisan optimize</code>).
        After that, changes made in the <code>.env</code> file only show once you press <strong>Clear caches</strong>. Settings saved on this page and content edits in the admin are not affected.
    </p>
    <form method="POST" action="{{ route('admin.settings.caches') }}" class="mt-4 flex flex-wrap gap-3">
        @csrf
        <button name="action" value="build" class="a-btn">Speed up the site</button>
        <button name="action" value="clear" class="a-btn" style="background:#6b7280">Clear caches</button>
    </form>
</section>@endsection
