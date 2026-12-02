@props(['href' => null, 'variant' => 'accent'])
@php
    $base = 'inline-flex items-center justify-center rounded px-5 py-3 text-sm font-medium transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-primary';
    $variants = [
        'accent' => 'bg-brand-accent text-white hover:brightness-110',
        'primary' => 'bg-brand-primary text-white hover:brightness-110',
        'outline' => 'border border-brand-primary text-brand-primary hover:bg-brand-tint',
        'light' => 'bg-white text-brand-navy hover:bg-brand-tint',
    ];
    $classes = $base.' '.($variants[$variant] ?? $variants['accent']);
@endphp
@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button {{ $attributes->merge(['type' => 'button', 'class' => $classes]) }}>{{ $slot }}</button>
@endif
