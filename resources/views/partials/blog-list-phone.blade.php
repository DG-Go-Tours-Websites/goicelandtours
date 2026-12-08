{{-- "Our Blog Posts" on the travel guide page, as on the reference. --}}
@php $posts = \App\Models\Page::where('slug', 'like', 'blog/%')->orderByDesc('created_at')->take(6)->get(); @endphp
@if ($posts->isNotEmpty())
<section class="bg-white px-4 pb-12 lg:px-[60px] lg:pb-[90px]"><div class="mx-auto max-w-site">
    <h2 class="text-[30px] leading-9 lg:text-4xl">Our Blog Posts</h2>
    <div class="mt-5 space-y-4 md:grid md:grid-cols-2 md:gap-6 md:space-y-0 lg:grid-cols-3">
        @foreach ($posts as $a)
            @php $url = route('blog.show', \Illuminate\Support\Str::after($a->slug, 'blog/')); @endphp
            <article class="border border-gray-100 bg-white p-2 shadow-md">
                @if (! empty($a->sections['image']))<x-ref-image :path="$a->sections['image']" sizes="100vw" class="aspect-[3/2] w-full" />@endif
                <div class="px-1 pb-3 pt-3">
                    <h3 class="text-[17px] leading-6 !text-brand-primary"><a href="{{ $url }}">{{ $a->title }}</a></h3>
                    <p class="mt-1 text-[15px] leading-7">{{ \Illuminate\Support\Str::limit(trim(html_entity_decode(strip_tags((string) $a->body))), 110, '[...]') }}</p>
                    <a href="{{ $url }}" class="mt-3 inline-block rounded-sm bg-brand-primary px-5 py-2 text-xs font-semibold text-white">Read Now<span class="sr-only">: {{ $a->title }}</span></a>
                </div>
            </article>
        @endforeach
    </div>
    <a href="{{ route('blog.index') }}" class="mt-5 inline-block rounded-md bg-brand-primary px-4 py-2.5 font-semibold text-white">See All Blog Posts &rarr;</a>
</div></section>
@endif
