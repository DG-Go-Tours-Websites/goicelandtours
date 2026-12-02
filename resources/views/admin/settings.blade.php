@extends('layouts.admin')
@section('title', 'Site settings')
@section('content')
<h1 class="mb-6 text-2xl font-semibold">Site settings</h1>
<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-6">
    @csrf @method('PUT')
    <section class="a-card grid gap-4 md:grid-cols-2">
        @foreach ($fields as $key => [$label, $hint])
            <div>
                <label class="a-label" for="{{ $key }}">{{ $label }}</label>
                <input class="a-input" id="{{ $key }}" name="{{ $key }}" value="{{ old($key, $values[$key]) }}" @if (str_contains($key, 'secret')) autocomplete="off" @endif>
                @if ($hint)<p class="mt-1 text-xs text-gray-600">{{ $hint }}</p>@endif
            </div>
        @endforeach
    </section>
    <section class="a-card grid gap-4 md:grid-cols-2">
        <div><label class="a-label" for="logo">Logo (replaces the header logo)</label><input class="a-input" type="file" id="logo" name="logo" accept="image/jpeg,image/png,image/webp">
            @if ($logo)<p class="mt-1 text-xs">Current: <img src="{{ asset('storage/'.$logo) }}" alt="Current logo" class="mt-1 h-12"></p>@endif</div>
        <div><label class="a-label" for="default_social_image">Default social sharing image</label><input class="a-input" type="file" id="default_social_image" name="default_social_image" accept="image/jpeg,image/png,image/webp"></div>
    </section>
    <section class="a-card text-sm">
        <h2 class="mb-2 font-semibold">GoHighLevel (status only)</h2>
        <p>API token: <strong>{{ $ghl['token'] ? 'set in .env' : 'not set' }}</strong> · Location ID: <strong>{{ $ghl['location'] ? 'set in .env' : 'not set' }}</strong></p>
        <p class="mt-1 text-gray-600">For security these live only in the server's <code>.env</code> file, never here. The sync is OFF until both are set.</p>
    </section>
    <button class="a-btn">Save settings</button>
</form>
@endsection
