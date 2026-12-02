@props(['kicker' => null, 'title', 'sub' => null, 'tag' => 'h2', 'align' => 'center'])
<div {{ $attributes->merge(['class' => 'mb-10 '.($align === 'center' ? 'text-center mx-auto max-w-3xl' : '')]) }}>
    @if ($kicker)<p class="mb-2 text-sm font-medium uppercase tracking-wide text-brand-accent">{{ $kicker }}</p>@endif
    <{{ $tag }} class="text-3xl md:text-4xl font-semibold text-brand-navy">{{ $title }}</{{ $tag }}>
    @if ($sub)<p class="mt-3 text-brand-ink/80">{{ $sub }}</p>@endif
</div>
