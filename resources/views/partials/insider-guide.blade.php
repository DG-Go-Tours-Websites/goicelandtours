{{-- "Your Insider's Guide to Iceland": the three latest articles (reference block). --}}
@php $latest = \App\Models\Page::where('slug', 'like', 'blog/%')->orderByDesc('created_at')->take(3)->get(); @endphp
@if ($latest->isNotEmpty())
<section class="bg-white py-[50px] lg:pb-[150px] lg:pt-[118px]">
    <div class="mx-auto max-w-site px-4 lg:px-[60px]">
        <p class="text-center font-guide text-[15.6px] uppercase leading-6 text-[#001c25]">Your Insider’s Guide to Iceland</p>
        <h2 class="mx-auto mt-3 max-w-md text-center font-guide text-[40px] font-semibold leading-[48px] lg:text-[60px] lg:leading-[72px]">Explore Our <span class="text-brand-primary">Travel Guide</span></h2>
        <div class="mt-10 grid gap-8 md:grid-cols-3 lg:mt-3">
            @foreach ($latest as $a)
                @php $url = route('blog.show', \Illuminate\Support\Str::after($a->slug, 'blog/')); @endphp
                <article class="overflow-hidden bg-[#f7f8fa] shadow-md">
                    @if (! empty($a->sections['image']))<x-ref-image :path="$a->sections['image']" sizes="(min-width:768px) 420px, 100vw" class="aspect-[16/9] w-full" />@endif
                    <div class="p-5">
                        <p class="flex items-center gap-4 text-[12px] uppercase text-[#6a6868] lg:text-[15.6px] lg:font-medium"><span>Travel Guide</span><span aria-hidden="true">&bull;</span><span>{{ $a->created_at?->format('F j, Y') }}</span></p>
                        <h3 class="mt-2 font-guide text-[20px] font-semibold leading-[28px] lg:min-h-[150px] lg:text-[26px] lg:leading-[34px]"><a href="{{ $url }}" class="hover:text-brand-primary">{{ $a->title }}</a></h3>
                        <a href="{{ $url }}" class="mt-5 flex w-fit items-center gap-2 border-t border-gray-300 pr-24 pt-5 font-guide text-[15px] font-semibold uppercase leading-4 text-brand-primary">Read More<span class="sr-only"> about {{ $a->title }}</span><x-icon name="arrow-right" class="h-4 w-4" /></a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif
