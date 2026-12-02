{{-- Responsive WebP image with srcset, explicit width/height (no layout shift). --}}
@props(['key', 'alt' => null, 'sizes' => '100vw', 'eager' => false])
@php
    $p = config('photos.'.$key) ?? config('photos.'.config('photos.default'));
    $key = config('photos.'.$key) ? $key : config('photos.default');
    $srcset = collect([480, 800, 1600])->map(fn ($w) => asset("images/photos/{$key}-{$w}.webp")." {$w}w")->implode(', ');
@endphp
<img src="{{ asset("images/photos/{$key}-800.webp") }}" srcset="{{ $srcset }}" sizes="{{ $sizes }}"
     width="{{ $p['w'] }}" height="{{ $p['h'] }}" alt="{{ $alt ?? $p['alt'] }}"
     @if ($eager) fetchpriority="high" @else loading="lazy" decoding="async" @endif
     {{ $attributes->merge(['class' => 'object-cover']) }}>
