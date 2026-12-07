{{-- A picture from public/images (path ends "-1600.webp" or "-800.webp"); smaller sizes are offered when they exist. --}}
@props(['path', 'alt' => '', 'sizes' => '100vw', 'eager' => false])
@php
    $set = [];
    if (preg_match('/^(.*)-1600\.webp$/', $path, $m)) {
        foreach ([480, 640, 800, 1600] as $w) {
            if (is_file(public_path("{$m[1]}-{$w}.webp"))) {
                $set[] = asset("{$m[1]}-{$w}.webp")." {$w}w";
            }
        }
    }
@endphp
<img src="{{ asset($path) }}" @if ($set) srcset="{{ implode(', ', $set) }}" sizes="{{ $sizes }}" @endif alt="{{ $alt }}"
     @if ($eager) fetchpriority="high" @else loading="lazy" decoding="async" @endif
     {{ $attributes->merge(['class' => 'object-cover']) }}>
