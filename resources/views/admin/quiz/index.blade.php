@extends('layouts.admin')
@section('title', 'Quiz')
@section('content')
<h1 class="mb-2 text-2xl font-semibold">Hero quiz</h1>
<p class="mb-4 text-sm text-gray-600">Steps run in the order shown (lowest position first). The contact form always comes last.</p>
<div class="a-card mb-6 overflow-x-auto p-0">
    <table class="a-table">
        <thead><tr><th>Position</th><th>Question</th><th>Type</th><th>Options</th><th>Active</th><th>Actions</th></tr></thead>
        <tbody>
        @foreach ($steps as $s)
            <tr>
                <td>{{ $s->sort_order }}</td>
                <td><a class="font-medium text-brand-primary underline" href="{{ route('admin.quiz.edit', $s) }}">{{ $s->question }}</a></td>
                <td>{{ $s->type === 'select' ? 'Dropdown' : 'Tiles' }}</td>
                <td>{{ $s->options_count }}</td>
                <td>{{ $s->is_active ? 'Yes' : 'No' }}</td>
                <td><a class="a-btn-ghost !py-1" href="{{ route('admin.quiz.edit', $s) }}">Edit</a></td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
<form method="POST" action="{{ route('admin.quiz.steps.store') }}" class="a-card grid max-w-3xl gap-3 md:grid-cols-3">
    @csrf
    <h2 class="font-semibold md:col-span-3">Add a step</h2>
    <div class="md:col-span-2"><label class="a-label" for="question">Question</label><input class="a-input" id="question" name="question" required maxlength="200"></div>
    <div><label class="a-label" for="type">Answer style</label><select class="a-input" id="type" name="type"><option value="tiles">Tiles (click to advance)</option><option value="select">Dropdown (Next button)</option></select></div>
    <div><button class="a-btn">Add step</button></div>
</form>
@endsection
