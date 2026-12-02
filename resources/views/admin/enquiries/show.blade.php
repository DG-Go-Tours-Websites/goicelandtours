@extends('layouts.admin')
@section('title', 'Enquiry #'.$enquiry->id)
@section('content')
<p class="mb-2 text-sm"><a class="text-brand-primary underline" href="{{ route('admin.enquiries.index') }}">&larr; All enquiries</a></p>
<h1 class="mb-6 text-2xl font-semibold">{{ $enquiry->full_name }} <span class="text-base font-normal text-gray-600">· {{ $enquiry->created_at->format('d M Y H:i') }}</span></h1>
<div class="grid gap-6 lg:grid-cols-3">
    <div class="space-y-6 lg:col-span-2">
        <section class="a-card">
            <h2 class="mb-3 font-semibold">Contact</h2>
            <dl class="grid gap-2 text-sm sm:grid-cols-2">
                <div><dt class="text-gray-600">Email</dt><dd><a class="text-brand-primary underline" href="mailto:{{ $enquiry->email }}">{{ $enquiry->email }}</a></dd></div>
                <div><dt class="text-gray-600">Phone (E.164)</dt><dd><a class="text-brand-primary underline" href="tel:{{ $enquiry->phone_e164 }}">{{ $enquiry->phone_e164 }}</a></dd></div>
                <div><dt class="text-gray-600">Form</dt><dd>{{ $enquiry->form_name }}</dd></div>
                <div><dt class="text-gray-600">Package</dt><dd>{{ $enquiry->package_name ?: 'None' }}</dd></div>
                <div><dt class="text-gray-600">Preferred date</dt><dd>{{ $enquiry->preferred_date ?: 'Not given' }}</dd></div>
                <div><dt class="text-gray-600">Second quote from a partner</dt><dd>{{ $enquiry->second_quote ?: 'Not given' }}</dd></div>
                <div class="sm:col-span-2"><dt class="text-gray-600">Special request</dt><dd class="whitespace-pre-line">{{ $enquiry->special_request ?: 'None' }}</dd></div>
            </dl>
        </section>
        @if ($enquiry->quiz_answers)
        <section class="a-card">
            <h2 class="mb-3 font-semibold">Quiz answers</h2>
            <ul class="space-y-1 text-sm">@foreach ($enquiry->quiz_answers as $a)<li>{{ $a['question'] }} <strong>{{ $a['answer'] }}</strong></li>@endforeach</ul>
        </section>
        @endif
        <section class="a-card">
            <h2 class="mb-3 font-semibold">Consent evidence</h2>
            <dl class="space-y-2 text-sm">
                <div><dt class="text-gray-600">Consent given</dt><dd>{{ $enquiry->consent_given ? 'Yes' : 'No' }} at {{ $enquiry->consent_at }}</dd></div>
                <div><dt class="text-gray-600">Exact text shown</dt><dd class="rounded bg-gray-50 p-2">{{ $enquiry->consent_text }}</dd></div>
                <div><dt class="text-gray-600">Terms version</dt><dd>{{ $enquiry->terms_version }}</dd></div>
                <div><dt class="text-gray-600">IP address</dt><dd>{{ $enquiry->ip_address }}</dd></div>
                <div><dt class="text-gray-600">Page URL</dt><dd class="break-all">{{ $enquiry->page_url }}</dd></div>
                <div><dt class="text-gray-600">User agent</dt><dd class="break-all">{{ $enquiry->user_agent }}</dd></div>
            </dl>
        </section>
        <section class="a-card">
            <h2 class="mb-3 font-semibold">Tracking</h2>
            <div class="grid gap-4 text-sm md:grid-cols-2">
                @foreach (['First touch' => $enquiry->tracking_first, 'Last touch' => $enquiry->tracking_last] as $label => $t)
                    <div><h3 class="mb-1 font-medium">{{ $label }}</h3>
                        @if ($t)<dl class="space-y-0.5">@foreach ($t as $k => $v)@if ($v)<div class="break-all"><span class="text-gray-600">{{ $k }}:</span> {{ $v }}</div>@endif @endforeach</dl>@else<p class="text-gray-600">None captured</p>@endif
                    </div>
                @endforeach
            </div>
        </section>
    </div>
    <aside class="space-y-6">
        <form method="POST" action="{{ route('admin.enquiries.update', $enquiry) }}" class="a-card space-y-3">
            @csrf @method('PUT')
            <h2 class="font-semibold">Status and notes</h2>
            <div><label class="a-label" for="status">Status</label>
                <select class="a-input" id="status" name="status">@foreach ($statuses as $k => $v)<option value="{{ $k }}" @selected($enquiry->status === $k)>{{ $v }}</option>@endforeach</select></div>
            <div><label class="a-label" for="notes">Internal notes</label><textarea class="a-input" id="notes" name="notes" rows="6">{{ old('notes', $enquiry->notes) }}</textarea></div>
            <button class="a-btn w-full">Save</button>
        </form>
        <section class="a-card text-sm">
            <h2 class="mb-2 font-semibold">GoHighLevel sync</h2>
            <p>Status: <strong>{{ $enquiry->ghl_status }}</strong></p>
            @if ($enquiry->ghl_contact_id)<p class="break-all">Contact ID: {{ $enquiry->ghl_contact_id }}</p>@endif
            @if ($enquiry->ghl_error)<p class="text-red-700">{{ $enquiry->ghl_error }}</p>@endif
            @if ()<p class="text-gray-600">Last synced {{ ->format('d M Y H:i') }}</p>@endif
            @if ($enquiry->ghl_synced_at)<p class="text-gray-600">Last synced {{ $enquiry->ghl_synced_at->format('d M Y H:i') }}</p>@endif
            <form method="POST" action="{{ route('admin.enquiries.ghl-retry', $enquiry) }}" class="mt-3">@csrf<button class="a-btn-ghost w-full">Retry sync</button></form>
        </section>
        <form method="POST" action="{{ route('admin.enquiries.destroy', $enquiry) }}" onsubmit="return confirm('Delete this enquiry permanently?')">
            @csrf @method('DELETE')<button class="a-btn-danger w-full">Delete enquiry</button>
        </form>
    </aside>
</div>
@endsection
