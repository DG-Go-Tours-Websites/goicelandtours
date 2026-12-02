@extends('layouts.admin')
@php
    $isNew = ! $package->exists;
    $lines = fn ($arr) => collect($arr ?? [])->implode("\n");
    $itin = collect($package->itinerary ?? [])->map(fn ($d) => ($d['title'] ?? '').' | '.str_replace(["\r", "\n\n", "\n"], ['', ' // ', ' '], $d['body'] ?? ''))->implode("\n");
    $faqs = collect($package->faqs ?? [])->map(fn ($f) => ($f['question'] ?? '').' | '.($f['answer'] ?? ''))->implode("\n");
@endphp
@section('title', $isNew ? 'New package' : 'Edit package')
@section('content')
<p class="mb-2 text-sm"><a class="text-brand-primary underline" href="{{ route('admin.packages.index') }}">&larr; All packages</a></p>
<h1 class="mb-6 text-2xl font-semibold">{{ $isNew ? 'New package' : 'Edit: '.$package->title }}</h1>

<form method="POST" action="{{ $isNew ? route('admin.packages.store') : route('admin.packages.update', $package) }}" class="space-y-6">
    @csrf @if (! $isNew) @method('PUT') @endif
    <section class="a-card grid gap-4 md:grid-cols-2">
        <div class="md:col-span-2"><label class="a-label" for="title">Title *</label><input class="a-input" id="title" name="title" value="{{ old('title', $package->title) }}" required></div>
        <div><label class="a-label" for="slug">URL slug (leave empty to generate)</label><input class="a-input" id="slug" name="slug" value="{{ old('slug', $package->slug) }}"></div>
        <div><label class="a-label" for="tour_type_id">Tour type *</label>
            <select class="a-input" id="tour_type_id" name="tour_type_id" required>@foreach ($tourTypes as $t)<option value="{{ $t->id }}" @selected(old('tour_type_id', $package->tour_type_id) == $t->id)>{{ $t->name }}</option>@endforeach</select></div>
        <div><label class="a-label" for="destination_id">Destination</label>
            <select class="a-input" id="destination_id" name="destination_id"><option value="">None</option>@foreach ($destinations as $d)<option value="{{ $d->id }}" @selected(old('destination_id', $package->destination_id) == $d->id)>{{ $d->name }}</option>@endforeach</select></div>
        <div><label class="a-label" for="nights">Nights</label><input class="a-input" type="number" min="0" id="nights" name="nights" value="{{ old('nights', $package->nights) }}"></div>
        <div><label class="a-label" for="price_from">"From" price</label><input class="a-input" type="number" step="0.01" min="0" id="price_from" name="price_from" value="{{ old('price_from', $package->price_from) }}"></div>
        <div><label class="a-label" for="price_was">Struck-through "was" price (optional)</label><input class="a-input" type="number" step="0.01" min="0" id="price_was" name="price_was" value="{{ old('price_was', $package->price_was) }}"></div>
        <div><label class="a-label" for="currency">Currency (3 letters)</label><input class="a-input" id="currency" name="currency" maxlength="3" value="{{ old('currency', $package->currency) }}" required></div>
        <div class="md:col-span-2"><label class="a-label" for="summary">Short summary</label><textarea class="a-input" id="summary" name="summary" rows="2">{{ old('summary', $package->summary) }}</textarea></div>
        <div class="flex flex-wrap gap-6 md:col-span-2">
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $package->is_published))> Published</label>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $package->is_featured))> Featured on the home page</label>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="noindex" value="1" @checked(old('noindex', $package->noindex))> Hide from search engines (noindex)</label>
        </div>
    </section>

    <section class="a-card space-y-4">
        <h2 class="font-semibold">Content</h2>
        <div><label class="a-label" for="description">Full description</label>
            <textarea class="a-input font-mono" id="description" name="description" rows="10">{{ old('description', $package->description) }}</textarea>
            <p class="mt-1 text-xs text-gray-600">Basic HTML allowed: &lt;p&gt; &lt;strong&gt; &lt;em&gt; &lt;ul&gt;&lt;li&gt; &lt;h2&gt; &lt;h3&gt; &lt;a href&gt;. Anything else is removed when saved.</p></div>
        <div class="grid gap-4 md:grid-cols-2">
            <div><label class="a-label" for="highlights">Highlights (one per line)</label><textarea class="a-input" id="highlights" name="highlights" rows="6">{{ old('highlights', $lines($package->highlights)) }}</textarea></div>
            <div><label class="a-label" for="itinerary">Day-by-day itinerary (one day per line: <em>Title | Description</em>, with // between paragraphs)</label><textarea class="a-input" id="itinerary" name="itinerary" rows="6">{{ old('itinerary', $itin) }}</textarea></div>
            <div><label class="a-label" for="inclusions">Inclusions (one per line)</label><textarea class="a-input" id="inclusions" name="inclusions" rows="5">{{ old('inclusions', $lines($package->inclusions)) }}</textarea></div>
            <div><label class="a-label" for="exclusions">Exclusions (one per line)</label><textarea class="a-input" id="exclusions" name="exclusions" rows="5">{{ old('exclusions', $lines($package->exclusions)) }}</textarea></div>
            <div class="md:col-span-2"><label class="a-label" for="faqs">Package FAQs (one per line: <em>Question | Answer</em>)</label><textarea class="a-input" id="faqs" name="faqs" rows="5">{{ old('faqs', $faqs) }}</textarea></div>
        </div>
    </section>

    <section class="a-card grid gap-4 md:grid-cols-2">
        <h2 class="font-semibold md:col-span-2">Search and sharing</h2>
        <div><label class="a-label" for="seo_title">SEO title (max 70)</label><input class="a-input" id="seo_title" name="seo_title" maxlength="70" value="{{ old('seo_title', $package->seo_title) }}"></div>
        <div><label class="a-label" for="meta_description">Meta description (max 170)</label><input class="a-input" id="meta_description" name="meta_description" maxlength="170" value="{{ old('meta_description', $package->meta_description) }}"></div>
        <div class="md:col-span-2"><label class="a-label" for="social_image">Social image path (set from an uploaded image below if wanted)</label><input class="a-input" id="social_image" name="social_image" value="{{ old('social_image', $package->social_image) }}"></div>
    </section>
    <button class="a-btn">Save package</button>
</form>

@unless ($isNew)
<section class="a-card mt-8 space-y-4">
    <h2 class="font-semibold">Gallery images</h2>
    <p class="text-sm text-gray-600">Images are converted to WebP with responsive sizes. JPG, PNG or WebP, up to 6 MB. Alt text is required.</p>
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($package->images as $img)
            <div class="rounded border p-3">
                <img src="{{ $img->full_url }}" alt="{{ $img->alt }}" class="mb-2 aspect-video w-full rounded object-cover" loading="lazy">
                <form method="POST" action="{{ route('admin.packages.images.update', [$package, $img]) }}" class="space-y-2">
                    @csrf @method('PUT')
                    <label class="a-label" for="alt-{{ $img->id }}">Alt text</label><input class="a-input" id="alt-{{ $img->id }}" name="alt" value="{{ $img->alt }}" required>
                    <label class="a-label" for="ord-{{ $img->id }}">Position</label><input class="a-input" type="number" min="0" id="ord-{{ $img->id }}" name="sort_order" value="{{ $img->sort_order }}">
                    <button class="a-btn-ghost">Save</button>
                </form>
                <form method="POST" action="{{ route('admin.packages.images.destroy', [$package, $img]) }}" class="mt-2" onsubmit="return confirm('Remove this image?')">@csrf @method('DELETE')<button class="a-btn-danger">Remove</button></form>
            </div>
        @endforeach
    </div>
    <form method="POST" action="{{ route('admin.packages.images.store', $package) }}" enctype="multipart/form-data" class="grid gap-3 border-t pt-4 md:grid-cols-3">
        @csrf
        <div><label class="a-label" for="image">New image</label><input class="a-input" type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" required></div>
        <div><label class="a-label" for="alt">Alt text *</label><input class="a-input" id="alt" name="alt" required maxlength="200"></div>
        <div><label class="a-label" for="kind">Type</label><select class="a-input" id="kind" name="kind"><option value="photo">Photo (can be the cover)</option><option value="map">Itinerary route map</option></select></div>
        <div class="flex items-end"><button class="a-btn">Upload image</button></div>
    </form>
</section>
@endunless
@endsection
