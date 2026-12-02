@extends('layouts.admin')
@section('title', 'Pages')
@section('content')
<h1 class="mb-4 text-2xl font-semibold">Pages</h1>
<div class="a-card overflow-x-auto p-0">
    <table class="a-table">
        <thead><tr><th>Page</th><th>URL</th><th>Search engines</th><th>Actions</th></tr></thead>
        <tbody>
        @foreach ($pages as $p)
            <tr><td><a class="font-medium text-brand-primary underline" href="{{ route('admin.pages.edit', $p) }}">{{ $p->title }}</a></td><td>/{{ $p->slug === 'home' ? '' : $p->slug }}</td><td>{{ $p->noindex ? 'Hidden (noindex)' : 'Indexed' }}</td><td><a class="a-btn-ghost !py-1" href="{{ route('admin.pages.edit', $p) }}">Edit</a></td></tr>
        @endforeach
        </tbody>
    </table>
</div>
<p class="mt-4 text-sm text-gray-600">Testimonials and FAQs have their own screens in the left menu.</p>
@endsection
