{{--
    A package's cover photo. Uses the first gallery image (Admin → Packages, or php artisan import:images) with a responsive
    srcset; falls back to the keyword-matched stand-in photo from config/photos.php when the package has none.
--}}
@props(['package', 'sizes' => '100vw', 'eager' => false, 'alt' => null])
@php $img = $package->cover; @endphp
@if ($img)
    <img src="{{ $img::url(str_starts_with($img->path, 'images/') && ! is_file(public_path($img->src(800))) ? $img->path : $img->src(800)) }}" srcset="{{ $img->srcset() }}" sizes="{{ $sizes }}"
         width="{{ $img->width ?: 1600 }}" height="{{ $img->height ?: 1000 }}" alt="{{ $alt ?? $img->alt }}"
         @if ($eager) fetchpriority="high" @else loading="lazy" decoding="async" @endif
         {{ $attributes->merge(['class' => 'object-cover']) }}>
@else
    <x-photo :key="$package->photo_key" :alt="$alt" :sizes="$sizes" :eager="$eager" {{ $attributes }} />
@endif
