@props(['package'])
<article class="flex flex-col overflow-hidden rounded-lg border border-brand-tint-2 bg-white shadow-sm">
    <div class="relative aspect-[4/3]">
        <x-photo :key="$package->photo_key" sizes="(min-width:1024px) 380px, (min-width:640px) 50vw, 100vw" class="h-full w-full" />
        <span class="absolute bottom-3 left-3 rounded bg-white/90 px-2 py-1 text-xs font-medium text-brand-navy">{{ $package->tourType->name }}</span>
    </div>
    <div class="flex flex-1 flex-col p-4">
        <h3 class="text-lg font-semibold text-brand-navy">
            <a href="{{ route('packages.show', $package->slug) }}" class="hover:text-brand-primary">{{ $package->title }}</a>
        </h3>
        @if ($package->nights)<p class="mt-1 text-sm text-brand-ink/80">{{ $package->nights }} Nights Tour</p>@endif
        <p class="mt-3 text-sm text-brand-ink/80">7 Days Customer Support · Customised Itinerary @if ($package->tourType->slug === 'self-drive')· Free GPS @endif</p>
        <div class="mt-auto pt-4">
            @if ($package->price_from)
                <p class="text-brand-secondary">
                    @if ($package->price_was)<span class="mr-2 text-sm text-brand-ink/80 line-through">${{ number_format($package->price_was) }}</span>@endif
                    <span class="text-xl font-semibold">From ${{ number_format($package->price_from) }}</span>
                </p>
            @else
                <p class="text-sm text-brand-ink/70">[CONFIRM: price] Contact us for pricing</p>
            @endif
            <div class="mt-3 flex flex-wrap gap-2">
                <x-button :href="route('packages.show', $package->slug)" variant="outline" class="!px-3 !py-2">More info<span class="sr-only"> about {{ $package->title }}</span></x-button>
                <x-button :href="route('pages.show', 'contact-us')" x-data @click.prevent="$dispatch('open-enquiry', { form: 'package_quote', packageId: {{ $package->id }}, title: 'Get a Quote: {{ addslashes($package->title) }}' })" class="!px-3 !py-2">Get a Quote</x-button>
            </div>
        </div>
    </div>
</article>
