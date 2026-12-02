@extends('layouts.admin')
@section('title', 'Edit quiz step')
@section('content')
<p class="mb-2 text-sm"><a class="text-brand-primary underline" href="{{ route('admin.quiz.index') }}">&larr; Quiz steps</a></p>
<h1 class="mb-6 text-2xl font-semibold">Edit step</h1>
<form method="POST" action="{{ route('admin.quiz.steps.update', $step) }}" class="a-card mb-6 grid max-w-3xl gap-3 md:grid-cols-2">
    @csrf @method('PUT')
    <div class="md:col-span-2"><label class="a-label" for="question">Question</label><input class="a-input" id="question" name="question" value="{{ old('question', $step->question) }}" required></div>
    <div><label class="a-label" for="type">Answer style</label><select class="a-input" id="type" name="type"><option value="tiles" @selected($step->type === 'tiles')>Tiles</option><option value="select" @selected($step->type === 'select')>Dropdown</option></select></div>
    <div><label class="a-label" for="sort_order">Position</label><input class="a-input" type="number" min="0" id="sort_order" name="sort_order" value="{{ $step->sort_order }}"></div>
    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked($step->is_active)> Active (shown in the quiz)</label>
    <div class="md:col-span-2"><button class="a-btn">Save step</button></div>
</form>

<h2 class="mb-3 text-lg font-semibold">Options</h2>
<div class="a-card mb-4 space-y-3">
    @forelse ($options as $o)
        <div class="flex flex-wrap items-end gap-2 border-b pb-3">
            <form method="POST" action="{{ route('admin.quiz.options.update', $o) }}" class="flex flex-1 flex-wrap items-end gap-2">
                @csrf @method('PUT')
                <div class="min-w-48 flex-1"><label class="a-label" for="l{{ $o->id }}">Label</label><input class="a-input" id="l{{ $o->id }}" name="label" value="{{ $o->label }}" required></div>
                <div class="w-24"><label class="a-label" for="i{{ $o->id }}">Icon</label><input class="a-input" id="i{{ $o->id }}" name="icon" value="{{ $o->icon }}" maxlength="20" placeholder="emoji"></div>
                <div class="w-20"><label class="a-label" for="p{{ $o->id }}">Position</label><input class="a-input" type="number" min="0" id="p{{ $o->id }}" name="sort_order" value="{{ $o->sort_order }}"></div>
                <label class="flex items-center gap-2 pb-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked($o->is_active)> Active</label>
                <button class="a-btn-ghost">Save</button>
            </form>
            <form method="POST" action="{{ route('admin.quiz.options.destroy', $o) }}" onsubmit="return confirm('Delete this option?')">@csrf @method('DELETE')<button class="a-btn-danger">Delete</button></form>
        </div>
    @empty<p class="text-sm text-gray-600">No options yet.</p>@endforelse
</div>
<form method="POST" action="{{ route('admin.quiz.options.store', $step) }}" class="a-card grid max-w-3xl gap-3 md:grid-cols-3">
    @csrf
    <div class="md:col-span-2"><label class="a-label" for="newlabel">New option label</label><input class="a-input" id="newlabel" name="label" required maxlength="120"></div>
    <div><label class="a-label" for="newicon">Icon (optional emoji)</label><input class="a-input" id="newicon" name="icon" maxlength="20"></div>
    <div><button class="a-btn">Add option</button></div>
</form>
<form method="POST" action="{{ route('admin.quiz.steps.destroy', $step) }}" class="mt-8" onsubmit="return confirm('Delete this whole step and its options?')">@csrf @method('DELETE')<button class="a-btn-danger">Delete this step</button></form>
@endsection
