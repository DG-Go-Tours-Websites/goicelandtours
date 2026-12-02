@extends('layouts.app')
@section('content')
<x-page-hero title="Blogs" variant="find" photo="skogafoss" :quiz-steps="$quizSteps" />
<x-trust-band />
<section class="bg-white py-14">
    <div class="mx-auto grid max-w-[1280px] gap-8 px-4 md:grid-cols-3 lg:px-[60px]">
        @forelse ($articles as $a)
            <article class="overflow-hidden rounded-lg bg-white shadow-md">
                <x-photo :key="$loop->index % 2 ? 'skogafoss' : 'ringroad'" sizes="(min-width:768px) 380px, 100vw" class="aspect-[16/10] w-full" />
                <div class="p-5">
                    <p class="text-xs font-semibold uppercase tracking-wide text-brand-cta">Blog · {{ $a->created_at?->format('F j, Y') }}</p>
                    <h2 class="mt-2 text-xl"><a href="{{ route('blog.show', \Illuminate\Support\Str::after($a->slug, 'blog/')) }}" class="hover:text-brand-primary">{{ $a->title }}</a></h2>
                    <a href="{{ route('blog.show', \Illuminate\Support\Str::after($a->slug, 'blog/')) }}" class="mt-3 inline-block text-sm font-bold uppercase text-brand-primary">Read More<span class="sr-only"> about {{ $a->title }}</span></a>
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
