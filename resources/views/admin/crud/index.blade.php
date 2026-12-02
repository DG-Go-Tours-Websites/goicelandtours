@extends('layouts.admin')
@section('title', $def['title'])
@section('content')
<div class="mb-4 flex items-center justify-between gap-2">
    <h1 class="text-2xl font-semibold">{{ $def['title'] }}</h1>
    <a class="a-btn" href="{{ route('admin.crud.create', $kind) }}">Add {{ $def['singular'] }}</a>
</div>
<div class="a-card overflow-x-auto p-0">
    <table class="a-table">
        <thead><tr>@foreach ($def['columns'] as $label)<th>{{ $label }}</th>@endforeach<th>Actions</th></tr></thead>
        <tbody>
        @forelse ($rows as $row)
            <tr>
                @foreach ($def['columns'] as $col => $label)
                    <td>
                        @if (is_bool($row->{$col}) || in_array($col, ['is_active', 'is_placeholder'])){{ $row->{$col} ? 'Yes' : 'No' }}
                        @elseif ($loop->first)<a class="font-medium text-brand-primary underline" href="{{ route('admin.crud.edit', [$kind, $row->id]) }}">{{ $row->{$col} }}</a>
                        @else{{ \Illuminate\Support\Str::limit((string) $row->{$col}, 80) }}@endif
                    </td>
                @endforeach
                <td class="whitespace-nowrap">
                    <a class="a-btn-ghost !py-1" href="{{ route('admin.crud.edit', [$kind, $row->id]) }}">Edit</a>
                    <form method="POST" action="{{ route('admin.crud.destroy', [$kind, $row->id]) }}" class="inline" onsubmit="return confirm('Delete this {{ $def['singular'] }}?')">@csrf @method('DELETE')<button class="a-btn-danger !py-1">Delete</button></form>
                </td>
            </tr>
        @empty<tr><td colspan="{{ count($def['columns']) + 1 }}">Nothing here yet.</td></tr>@endforelse
        </tbody>
    </table>
</div>
@endsection
