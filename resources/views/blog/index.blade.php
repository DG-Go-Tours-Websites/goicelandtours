@extends('layouts.app')
@section('content')
<x-page-hero title="Blogs" variant="find" :image="\App\Support\Reference::image('find-hero')" :quiz-steps="$quizSteps" />
<x-trust-band :swipe="true" />
<section class="bg-white py-[50px] lg:py-[90px]">
    <div class="mx-auto grid max-w-site gap-8 px-4 md:grid-cols-3 lg:px-[60px]">
        @forelse ($articles as $a)
            <article class="overflow-hidden rounded-lg bg-white shadow-md">
                @if (! empty($a->sections['image']))<x-ref-image :path="$a->sections['image']" sizes="(min-width:768px) 380px, 100vw" class="aspect-[16/10] w-full" />@else<x-photo :key="$loop->index % 2 ? 'skogafoss' : 'ringroad'" sizes="(min-width:768px) 380px, 100vw" class="aspect-[16/10] w-full" />@endif
                <div class="p-5">
                    <p class="text-xs font-semibold uppercase tracking-wide text-brand-cta">Blog · {{ $a->created_at?->format('F j, Y') }}</p>
                    <h2 class="mt-2 text-xl max-md:text-[18px] max-md:[&_a]:text-brand-primary"><a href="{{ route('blog.show', \Illuminate\Support\Str::after($a->slug, 'blog/')) }}" class="hover:text-brand-primary">{{ $a->title }}</a></h2>
                    <p class="mt-2 leading-7 md:hidden">{{ \Illuminate\Support\Str::limit(trim(html_entity_decode(strip_tags((string) $a->body))), 110, '[...]') }}</p>
                    <a href="{{ route('blog.show', \Illuminate\Support\Str::after($a->slug, 'blog/')) }}" class="mt-3 inline-block text-sm font-bold uppercase text-brand-primary max-md:rounded-sm max-md:bg-brand-primary max-md:px-5 max-md:py-2 max-md:text-xs max-md:normal-case max-md:text-white">Read More<span class="sr-only"> about {{ $a->title }}</span></a>
                </div>
            </article>
        @empty
            <p>No articles yet.</p>
        @endforelse
    </div>
</section>
@push('head')
@include('partials.breadcrumbs', ['crumbs' => [['Home', route('home')], ['Blogs', url()->current()]]])
@endpush
@endsection
