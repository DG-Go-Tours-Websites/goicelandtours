{{-- Reviewer picture, or initials when there is none. --}}
@props(['testimonial'])
@if ($testimonial->photo)
    <img src="{{ asset($testimonial->photo) }}" alt="" width="56" height="56" loading="lazy" class="mx-auto h-14 w-14 rounded-full object-cover">
@else
    <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-brand-primary text-lg font-semibold text-white" aria-hidden="true">{{ collect(explode(' ', $testimonial->name))->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->implode('') }}</span>
@endif
