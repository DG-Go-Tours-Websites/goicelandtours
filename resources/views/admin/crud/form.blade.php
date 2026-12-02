@extends('layouts.admin')
@php $isNew = ! $row->exists; @endphp
@section('title', ($isNew ? 'Add ' : 'Edit ').$def['singular'])
@section('content')
<p class="mb-2 text-sm"><a class="text-brand-primary underline" href="{{ route('admin.crud.index', $kind) }}">&larr; {{ $def['title'] }}</a></p>
<h1 class="mb-6 text-2xl font-semibold">{{ $isNew ? 'Add' : 'Edit' }} {{ $def['singular'] }}</h1>
<form method="POST" action="{{ $isNew ? route('admin.crud.store', $kind) : route('admin.crud.update', [$kind, $row->id]) }}" class="a-card max-w-3xl space-y-4">
    @csrf @if (! $isNew) @method('PUT') @endif
    @foreach ($def['fields'] as $name => [$label, $type])
        @php $value = old($name, $isNew ? ($type === 'checkbox' ? true : null) : $row->{$name}); @endphp
        @if ($type === 'checkbox')
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="{{ $name }}" value="1" @checked($value)> {{ $label }}</label>
        @else
            <div>
                <label class="a-label" for="{{ $name }}">{{ $label }}</label>
                @if ($type === 'textarea')<textarea class="a-input" id="{{ $name }}" name="{{ $name }}" rows="5">{{ $value }}</textarea>
                @else<input class="a-input" id="{{ $name }}" name="{{ $name }}" type="{{ $type === 'number' ? 'number' : 'text' }}" value="{{ $value }}">@endif
            </div>
        @endif
    @endforeach
    <button class="a-btn">Save</button>
</form>
@endsection
