@extends('layouts.admin')
@section('title', 'Packages')
@section('content')
<div class="mb-4 flex flex-wrap items-center justify-between gap-2">
    <h1 class="text-2xl font-semibold">Packages</h1>
    <a class="a-btn" href="{{ route('admin.packages.create') }}">Add a package</a>
</div>
<form method="POST" action="{{ route('admin.packages.reorder') }}">
    @csrf
    <div class="a-card overflow-x-auto p-0">
        <table class="a-table">
            <thead><tr><th>Position</th><th>Title</th><th>Type</th><th>Nights</th><th>From</th><th>Published</th><th>Featured</th><th>Actions</th></tr></thead>
            <tbody>
            @foreach ($packages as $i => $p)
                <tr>
                    <td><label class="sr-only" for="pos-{{ $p->id }}">Position for {{ $p->title }}</label><input class="a-input !w-16" type="number" min="0" id="pos-{{ $p->id }}" name="positions[{{ $p->id }}]" value="{{ $p->sort_order }}"></td>
                    <td><a class="font-medium text-brand-primary underline" href="{{ route('admin.packages.edit', $p) }}">{{ $p->title }}</a></td>
                    <td>{{ $p->tourType->name }}</td>
                    <td>{{ $p->nights ?? 'n/a' }}</td>
                    <td>{{ $p->price_from ? '$'.number_format($p->price_from) : '[CONFIRM]' }}</td>
                    <td><button class="a-btn-ghost !py-1" form="t-{{ $p->id }}-is_published">{{ $p->is_published ? 'Published' : 'Draft' }}</button></td>
                    <td><button class="a-btn-ghost !py-1" form="t-{{ $p->id }}-is_featured">{{ $p->is_featured ? 'Featured' : 'No' }}</button></td>
                    <td class="whitespace-nowrap">
                        <a class="a-btn-ghost !py-1" href="{{ route('admin.packages.edit', $p) }}">Edit</a>
                        <button class="a-btn-ghost !py-1" form="d-{{ $p->id }}">Duplicate</button>
                        <button class="a-btn-danger !py-1" form="x-{{ $p->id }}" onclick="return confirm('Delete this package?')">Delete</button>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <p class="mt-3 text-sm text-gray-600">Packages show on the website lowest position first. Change the numbers, then press Save order.</p>
    <button class="a-btn-ghost mt-2">Save order</button>
</form>
@foreach ($packages as $p)
    <form id="t-{{ $p->id }}-is_published" method="POST" action="{{ route('admin.packages.toggle', [$p, 'is_published']) }}">@csrf</form>
    <form id="t-{{ $p->id }}-is_featured" method="POST" action="{{ route('admin.packages.toggle', [$p, 'is_featured']) }}">@csrf</form>
    <form id="d-{{ $p->id }}" method="POST" action="{{ route('admin.packages.duplicate', $p) }}">@csrf</form>
    <form id="x-{{ $p->id }}" method="POST" action="{{ route('admin.packages.destroy', $p) }}">@csrf @method('DELETE')</form>
@endforeach
@endsection
