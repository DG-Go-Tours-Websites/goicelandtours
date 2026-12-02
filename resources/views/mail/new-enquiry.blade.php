<x-mail::message>
# New enquiry

**{{ $enquiry->full_name }}**
Email: {{ $enquiry->email }}
Phone: {{ $enquiry->phone_e164 }}
Form: {{ $enquiry->form_name }}
@if ($enquiry->package_name)
Package: {{ $enquiry->package_name }}
@endif
@if ($enquiry->preferred_date)
Preferred date: {{ $enquiry->preferred_date }}
@endif
@if ($enquiry->special_request)

Request: {{ $enquiry->special_request }}
@endif
@if ($enquiry->quiz_answers)

## Answers
@foreach ($enquiry->quiz_answers as $a)
- {{ $a['question'] }}: {{ $a['answer'] }}
@endforeach
@endif

<x-mail::button :url="url('/admin/enquiries/'.$enquiry->id)">View in admin</x-mail::button>
</x-mail::message>
