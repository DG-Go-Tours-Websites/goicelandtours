@extends('layouts.app')
{{--
    Category and landing pages (Self Drive, Chauffeur Driven, Coach Tours, Northern Lights...), matched section by
    section to the reference. Wording and pictures come from tour_types.content (or the landing page's sections):
    see ReferenceSeeder. A section is left out when it has no content.
--}}
{{-- Self Drive, Chauffeur Driven and Coach Tours have the home page's header: transparent over the hero, white once scrolled. --}}
@php $overlayHeader = in_array($tourType->slug, ['self-drive', 'private-escorted', 'coach-tours'], true); @endphp
@if ($overlayHeader)
    @section('overlay', '1')
@endif

@section('content')
@php
    $c = $tourType->content ?? [];
    $t = fn ($k, $d = '') => ($c[$k] ?? null) ?: $d;
    $open = fn ($form = 'header_modal', $title = null) => "\$dispatch('open-enquiry', { form: '{$form}'".($title ? ", title: '".addslashes($title)."'" : '').' })';
    $photo = config('photos.tour_types.'.$tourType->slug, 'ringroad');
    $pageFaqs = ! empty($c['faqs']) ? collect($c['faqs']) : $faqs->take(6)->map(fn ($f) => ['question' => $f->question, 'answer' => $f->answer]);
    $quotes = collect(! empty($c['quotes']) ? $c['quotes'] : $testimonials->take(3)->map(fn ($m) => ['quote' => $m->quote, 'name' => $m->name, 'when' => $m->location, 'avatar' => $m->photo])->all())->values();
    $quoteButton = function (string $label, string $class, ?string $title = null, bool $arrow = false) use ($open) {
        $icon = $arrow ? ' &nbsp;&rarr;' : '';

        return new \Illuminate\Support\HtmlString('<a href="'.e(route('pages.show', 'contact-us')).'" x-data @click.prevent="'.e($open('header_modal', $title)).'" class="'.e($class).'">'.e($label).$icon.'</a>');
    };
    $ticker = \App\Models\Package::published()->whereHas('tourType', fn ($q) => $q->where('slug', 'private-escorted'))->pluck('title');
    $iceberg = \App\Support\Reference::image('iceberg');
    $perPage = 6;
    $pages = (int) ceil($packages->count() / $perPage);
    // On phones the reference keeps the full layout on these two pages and a shorter one everywhere else.
    $full = in_array(request()->path(), ['northern-lights-tour', 'route-tours'], true);
@endphp

{{-- HERO --}}
<section class="relative isolate overflow-hidden bg-brand-navy text-center text-white">
    @if (! empty($c['hero_image']))<x-ref-image :path="$c['hero_image']" :eager="true" class="absolute inset-0 -z-20 h-full w-full" aria-hidden="true" />
    @else<x-photo :key="$photo" alt="" :eager="true" sizes="100vw" class="absolute inset-0 -z-20 h-full w-full" aria-hidden="true" />@endif
    <div class="absolute inset-0 -z-10 bg-black/40"></div>
    <div class="mx-auto max-w-site px-4 pb-12 lg:px-[60px] lg:pb-[118px] {{ $overlayHeader ? 'pt-24 md:pt-32 lg:pt-[168px]' : 'pt-14 lg:pt-[260px]' }}">
        @if ($t('hero_rating'))<p class="flex items-center justify-center gap-2 text-[16px] leading-4 max-md:hidden"><img src="{{ asset('images/ref/home/stars-gold.webp') }}" alt="" width="83" height="14">{{ \App\Support\GoogleReviews::label() }}</p>@endif
        <h1 class="mx-auto mt-[30px] max-w-4xl text-[32px] font-extrabold uppercase leading-[38px] !text-white lg:text-[62px] lg:leading-[56px]">{{ $t('h1', $tourType->name.' tours in Iceland') }}</h1>
        <p class="mt-2.5 text-[20px] font-bold uppercase leading-6 text-[#eeaf44] lg:mt-[15px] lg:text-[38px] lg:leading-[46px]">{{ $t('h1_accent', $tourType->tagline) }}</p>
        <p class="mx-auto mt-[15px] max-w-[480px] text-[16px] font-semibold capitalize leading-[19px] tracking-[1px] lg:text-[22px] lg:leading-[26px]">{{ $t('hero_sub', 'Complete the survey below and get your tailored quote') }}</p>
        <div class="mt-8 [&_#quiz]:max-w-[852px] [&_#quiz]:border-brand-primary"><x-quiz-card :steps="$quizSteps" /></div>
        <p class="anim-pulse mt-10 text-[22px] font-bold capitalize leading-[22px] text-white lg:mt-[59px] lg:text-[28px] lg:leading-7">Search 100s Of Deals Now</p>
        @if (! empty($c['trust']))
            <ul class="m-swipe mt-8 flex flex-wrap justify-center gap-5 [--m-w:100%] [--m-gap:2rem] lg:mt-[40px]" x-data x-dots @if ($tourType->slug !== 'luxury-tours') data-reveal="1100" @endif>
                @foreach (collect($c['trust'])->sortByDesc(fn ($l) => str_starts_with($l, 'Tailored'))->values() as $i => $line)
                    <li class="flex max-w-[172px] items-center gap-2.5 max-md:max-w-none max-md:justify-center rounded-[7px] border-2 border-[#f7f1de]/10 bg-[#f7f1de]/10 px-3 py-2 text-left text-[11px] font-semibold leading-[14px] text-[#f7f1de]"><x-icon :name="['plane', 'badge', 'trophy'][$i % 3]" class="h-[30px] w-[30px] shrink-0 text-[#d99726]" /><span>{!! preg_replace('/(10 Years|10,000\+|4\.9\/5)/', '<span class="text-[#eeaf44]">$1</span>', e($line)) !!}</span></li>
                @endforeach
            </ul>
        @endif
    </div>
</section>

{{-- STAT BAND --}}
@if (! empty($c['stats']))
<section class="bg-[#142952] py-8 text-white {{ $full ? '' : 'max-md:hidden' }}">
    <dl class="m-swipe mx-auto grid max-w-[1140px] grid-cols-2 gap-6 px-4 [--m-w:calc(50%_-_1rem)] [--m-gap:2rem] lg:grid-cols-4" x-data x-dots>
        @foreach ($c['stats'] as $i => [$n, $label])
            <div class="flex items-center justify-center gap-2.5"><x-icon :name="['pin', 'badge', 'users', 'headset'][$i % 4]" class="h-6 w-6 text-[#ff9e0d]" /><div><dd class="text-[20px] font-bold leading-6">{{ $n }}</dd><dt class="font-lead text-[14px] uppercase leading-[21px]">{{ $label }}</dt></div></div>
        @endforeach
    </dl>
</section>
@endif

{{-- BENEFITS --}}
@if (! empty($c['benefits']))
<section class="bg-brand-tint py-12 lg:py-[80px] {{ $full ? '' : 'max-md:hidden' }}">
    <ul class="m-swipe mx-auto grid max-w-site gap-8 px-4 text-center [--m-w:100%] [--m-gap:2rem] sm:grid-cols-2 lg:grid-cols-4 lg:px-[60px]" x-data x-dots>
        @foreach ($c['benefits'] as $i => [$title, $text])
            <li><x-icon :name="['x-circle', 'check-circle', 'map-pin-area', 'tag'][$i % 4]" class="mx-auto h-[50px] w-[50px] text-brand-primary" /><h2 class="mx-auto mt-6 max-w-[230px] text-[20px] leading-6 text-[#141d2e] lg:text-[24px]">{{ $title }}</h2><p class="mx-auto mt-5 max-w-[17rem] font-lead text-[15px] leading-[22.5px] text-[#676f73]">{{ $text }}</p></li>
        @endforeach
    </ul>
</section>
@endif

{{-- INTRO --}}
<section class="bg-white py-[50px] lg:py-[140px]">
    <div class="mx-auto grid max-w-site items-center gap-8 px-4 lg:gap-10 lg:px-[60px] {{ empty($c['intro_image']) ? 'text-center' : 'lg:grid-cols-2' }}">
        @if (! empty($c['intro_image']))<x-ref-image :path="$c['intro_image']" :alt="$t('intro_title', $tourType->name)" sizes="(min-width:1024px) 650px, 100vw" class="aspect-[10/7] w-full md:aspect-[675/639]" />@endif
        <div class="{{ empty($c['intro_image']) ? 'mx-auto max-w-4xl [&_li]:text-left' : '' }} {{ $full ? '' : 'max-md:text-center' }}">
            @php $words = explode(' ', $t('intro_title', $tourType->name.' holidays, planned around you')); @endphp
            <h2 class="text-[25px] leading-[35px] lg:text-[38px] lg:leading-[45.6px]"><span class="text-brand-primary">{{ implode(' ', array_slice($words, 0, 2)) }}</span> {{ implode(' ', array_slice($words, 2)) }}</h2>
            @foreach (explode("\n\n", $t('intro_text', (string) $tourType->summary)) as $p)<p class="t-lead mt-5">{{ $p }}</p>@endforeach
            @if (! empty($c['bullets']))
                <ul class="mt-7 space-y-7 {{ $full ? '' : 'max-md:hidden' }}">
                    @foreach ($c['bullets'] as $i => [$bt, $bd])
                        <li class="flex gap-4"><x-icon :name="['map', 'clock', 'compass', 'car'][$i % 4]" class="h-[25px] w-[25px] shrink-0 text-brand-primary" /><p class="font-alt text-[16px] leading-6 text-[#6b6b6b]">@if ($bt)<strong class="mb-[5px] block text-[15px] font-semibold leading-[18px] text-brand-primary">{{ $bt }}:</strong>@endif{{ $bd }}</p></li>
                    @endforeach
                </ul>
            @endif
            @if ($t('intro_outro'))<p class="t-lead mt-5 {{ $full ? '' : 'max-md:hidden' }}">{{ $c['intro_outro'] }}</p>@endif
            <div class="mt-5">{{ $quoteButton('Get Quote Now', 'btn-ref', 'Get a Quote: '.$tourType->name) }}</div>
        </div>
    </div>
</section>

{{-- PACKAGE GRID: six to a page (every card stays in the HTML) --}}
<section class="bg-[#f6f7f9] py-[50px] lg:py-[90px]" id="packages" x-data="{ page: 1 }">
    <div class="mx-auto max-w-site px-4 lg:px-[60px]">
        <h2 class="mx-auto max-w-[500px] text-center text-[25px] leading-[35px] lg:text-[52px] lg:leading-[52px]">{{ $t('grid_title', 'Premium '.$tourType->name.' Tour Packages') }}</h2>
        @if ($t('grid_text'))<p class="t-lead mx-auto mt-5 text-center">{{ $c['grid_text'] }}</p>@endif
        <div class="mt-10 grid gap-[18px] sm:grid-cols-2 lg:mt-[50px] lg:grid-cols-3 lg:gap-[30px]">
            @foreach ($packages->values() as $i => $package)
                <div x-show="page === {{ intdiv($i, $perPage) + 1 }}" @if ($i >= $perPage) x-cloak @endif><x-package-tile :package="$package" :compact="! $full" /></div>
            @endforeach
        </div>
        @if ($pages > 1)
            <nav class="mt-6 flex justify-center gap-3 lg:mt-3" aria-label="Package pages">
                @for ($n = 1; $n <= $pages; $n++)
                    <button type="button" @click="page = {{ $n }}" :aria-current="page === {{ $n }}" :class="page === {{ $n }} ? 'text-[#333]' : 'text-[#cc3366] hover:underline'" class="px-1 font-serif text-[16px]">{{ $n }}</button>
                @endfor
            </nav>
        @endif
    </div>
</section>

{{-- TICKER --}}
@if ($ticker->isNotEmpty())
<div class="overflow-hidden bg-brand-primary py-6 text-white" aria-hidden="true">
    {{-- These pages run left to right, the way the arrows point, as on the reference; the others run the opposite way. pr-8 keeps the loop seamless. --}}
    <div class="marquee {{ in_array($tourType->slug, ['self-drive', 'private-escorted', 'coach-tours', 'small-group-tours', 'private-tours', 'group-tours']) ? 'marquee-reverse' : '' }} flex w-max items-center gap-8 whitespace-nowrap pr-8 text-[18px] font-light leading-[22px]">
        @foreach ([1, 2] as $_)@foreach ($ticker as $title)<span>{{ $title }}</span><x-icon name="arrow-right" class="h-5 w-8 text-white/80" />@endforeach @endforeach
    </div>
</div>
@endif

{{-- BAND --}}
@if (! empty($c['band']['title']))
<section class="relative isolate overflow-hidden bg-white py-[50px] text-center lg:py-[90px]">
    @if ($iceberg)<x-ref-image :path="$iceberg" class="absolute inset-0 -z-10 h-full w-full opacity-[0.06]" aria-hidden="true" />@endif
    <div class="mx-auto max-w-4xl px-4">
        <p class="text-[14px] uppercase leading-4 tracking-[1px] text-brand-navy lg:text-[16px]">{{ $c['band']['eyebrow'] }}</p>
        <h2 class="mx-auto mt-5 max-w-xl text-[25px] leading-[35px] lg:text-[42px] lg:leading-[42px]">{{ $c['band']['title'] }}</h2>
        <p class="mx-auto mt-5 max-w-[850px] text-[16px] font-light leading-[22px] text-brand-navy lg:text-[20px] lg:leading-[26px]">{{ $c['band']['text'] }}</p>
        <div class="mt-5">{{ $quoteButton($c['band']['button'], 'btn-ref'.($tourType->slug === 'self-drive' ? '' : ' anim-breathe')) }}</div>
    </div>
</section>
@endif

{{-- DESTINATIONS --}}
@if (! empty($c['routes']))
<section class="bg-gradient-to-b from-[#08142b] to-[#142952] py-[50px] text-center text-white lg:pb-[70px] lg:pt-[90px]">
    <div class="mx-auto max-w-site px-4 lg:px-[60px]">
        <p class="text-[14px] uppercase leading-4 tracking-[1px] text-[#e8b130] lg:text-[16px]">{{ $t('routes_kicker') }}</p>
        <h2 class="t-h2-48 mt-5 !text-[#f7f1de]">{{ $t('routes_title') }}</h2>
        <p class="t-intro mx-auto mt-5 max-w-[975px]">{{ $t('routes_text') }}</p>
        <ul class="mt-10 grid gap-5 text-left sm:grid-cols-2 lg:mt-[70px] lg:grid-cols-4 lg:px-[10px] {{ $full ? 'max-md:grid-cols-2 max-md:gap-3' : 'm-swipe' }}" @unless ($full) x-data x-dots @endunless>
            @foreach ($c['routes'] as $r)
                <li class="relative overflow-hidden rounded-[10px] bg-brand-navy md:h-[390px] {{ $full ? 'h-[190px]' : 'h-[270px]' }}">
                    @if ($r['image'])<x-ref-image :path="$r['image']" :alt="$r['title']" sizes="(min-width:1024px) 320px, 50vw" class="h-full w-full" />@endif
                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/85 to-transparent p-3 md:p-7"><h3 class="text-[18px] font-semibold leading-[18px] !text-[#f7f1de] lg:text-[20px] lg:leading-5">{{ $r['title'] }}</h3><p class="mt-[5px] font-lead text-[14px] font-semibold leading-[14px] text-[#d99726]">{{ $r['sub'] }}</p></div>
                </li>
            @endforeach
        </ul>
        <div class="mt-7 lg:mt-[52px]">{{ $quoteButton('Get Quote Now', 'btn-ref') }}</div>
    </div>
</section>
@endif

{{-- COMPARISON: heading, then two edge-to-edge panels --}}
@if (! empty($c['panel_good']))
<section class="bg-white pt-[50px] lg:pt-[75px]">
    <div class="px-4 pb-[40px] text-center lg:pb-[60px]">
        <h2 class="text-[25px] leading-[35px] lg:text-[52px] lg:leading-[52px]">{{ $t('enjoy_title') }}</h2>
        <p class="t-intro mx-auto mt-5 max-w-[975px] text-brand-navy">{{ $t('enjoy_text') }}</p>
    </div>
    <div class="grid md:grid-cols-2">
        @foreach ([['panel_good', true], ['panel_bad', false]] as [$key, $good])
            @php $panel = $c[$key]; $headingWords = explode(' ', $panel['heading']); $last = ! $good && count($headingWords) > 1 ? array_pop($headingWords) : null; @endphp
            <div class="px-4 py-[50px] lg:py-[60px] {{ $good ? 'bg-brand-primary text-white md:pr-14' : 'bg-brand-tint text-brand-navy md:pl-14' }}">
                <div class="max-w-[600px] max-md:text-center {{ $good ? 'md:ml-auto' : 'md:mr-auto' }}">
                    <p class="flex items-center gap-2 text-[14px] font-semibold leading-[21px] max-md:justify-center"><x-icon :name="$good ? 'check' : 'briefcase'" class="h-4 w-4 {{ $good ? '' : 'text-brand-cta' }}" />{{ $panel['label'] }}</p>
                    <h3 class="mt-2 text-[24px] font-extrabold leading-[30px] lg:text-[30px] lg:leading-9 {{ $good ? '!text-white' : '' }}">{{ implode(' ', $headingWords) }}@if ($last) <span class="text-brand-primary">{{ $last }}</span>@endif</h3>
                    <ul class="mt-7 space-y-[11px] max-md:grid max-md:grid-cols-2 max-md:gap-3 max-md:space-y-0">
                        @foreach ($panel['items'] as [$it, $id])
                            <li class="flex items-start gap-3 max-md:flex-col max-md:items-center max-md:gap-1.5 rounded-[5px] border border-white/35 px-4 py-3 font-panel text-[12px] leading-[19px] lg:text-[15px] lg:leading-[23px] {{ $good ? 'bg-white/20' : 'bg-white' }}"><span class="mt-1 flex h-4 w-4 shrink-0 items-center justify-center rounded-sm text-[11px] font-bold {{ $good ? 'bg-white text-brand-primary' : 'bg-brand-cta text-white' }}" aria-hidden="true">{!! $good ? '&#10003;' : '&#10005;' !!}</span><span><strong class="block text-[14px] font-semibold leading-[19px] lg:text-[16px]">{{ $it }}</strong>{{ $id }}</span></li>
                        @endforeach
                    </ul>
                    <div class="mt-4">{{ $quoteButton($panel['button'], 'block px-6 py-[21px] text-center text-[18px] font-bold leading-[18px] text-white hover:brightness-110 '.($good ? 'rounded-[3px] bg-brand-cta lg:!text-[20px]' : 'rounded-[50px] bg-brand-primary lg:!text-[22px]'), null, true) }}</div>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endif

{{-- THREE STEPS --}}
@if (! empty($c['steps']))
<section class="relative isolate overflow-hidden bg-white py-[50px] text-center lg:py-[90px]">
    @if ($iceberg)<x-ref-image :path="$iceberg" class="absolute inset-0 -z-10 h-full w-full opacity-[0.025]" aria-hidden="true" />@endif
    <div class="mx-auto max-w-site px-4 lg:px-[60px]">
        <h2 class="mx-auto max-w-3xl text-[25px] leading-[35px] lg:text-[52px] lg:leading-[52px]">{{ $t('steps_title') }}</h2>
        {{-- As on the reference: a looping carousel (three in view with the next one peeking in, two on tablets, one on phones). --}}
        @php $steps = collect($c['steps'])->values(); $count = $steps->count(); @endphp
        <div class="mt-5" x-data="carousel({{ $count }})" @mouseenter="hover = true" @mouseleave="hover = false" @focusin="hover = true" @focusout="hover = false" @touchstart.passive="stop()">
            <ol x-ref="track" data-reveal-group @scroll.passive="sync()" class="no-scrollbar flex snap-x snap-mandatory gap-2.5 overflow-x-auto overflow-y-hidden pb-[26px] pt-5 lg:pt-10" tabindex="0" aria-label="{{ $t('steps_title') }}">
                @foreach ($steps->concat($steps)->take($count + 4) as $i => [$label, $text])
                    <li class="flex w-[76%] shrink-0 snap-start md:w-[calc((100%-90px)/2)] md:px-2.5 lg:w-[calc((100%-100px)/3)]" @if ($loop->index >= $count) aria-hidden="true" inert @endif>
                        <div data-reveal="300" class="relative isolate min-h-[350px] w-full overflow-hidden rounded-[10px] border border-white/20 bg-[#122549] px-5 pb-8 pt-9 text-white lg:px-[30px]" style="background-image: radial-gradient(circle, transparent 20%, #122549 100%), repeating-linear-gradient(45deg, rgba(255,255,255,.03) 0, rgba(255,255,255,.03) 1px, transparent 1px, transparent 20px)">
                            <img src="{{ asset('images/ref/step-iceberg.webp') }}" alt="" width="800" height="534" loading="lazy" class="pointer-events-none absolute inset-x-0 top-[226px] h-auto w-full opacity-10">
                            <span class="absolute left-5 top-5 text-[50px] font-bold leading-[50px] text-[#ffb000]/10" aria-hidden="true">0{{ $loop->index % $count + 1 }}</span>
                            <span class="relative mx-auto flex h-[76px] w-[70px] items-center justify-center rounded-full bg-[#09142a]/[0.38]"><x-icon :name="['calendar', 'map', 'car'][$loop->index % $count % 3]" class="h-[30px] w-[30px]" /></span>
                            <h3 class="relative mt-5 text-[18px] capitalize leading-[22px] !text-white lg:text-[22px] lg:leading-[22px] lg:tracking-[1px]">{{ $label }}</h3>
                            <p class="relative mx-auto mt-5 max-w-[350px] font-lead text-[14px] font-light leading-[21px] text-white/90 lg:text-[16px] lg:leading-[20.8px]">{{ $text }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
            <div class="flex justify-center gap-2 md:hidden">
                @for ($n = 0; $n < $count; $n++)
                    <button type="button" @click="stop(); go({{ $n }})" class="w-9 py-2.5" aria-label="Show step {{ $n + 1 }}" :aria-current="page === {{ $n }}"><span class="block h-1" :class="page === {{ $n }} ? 'bg-brand-cta' : 'bg-brand-navy/25'"></span></button>
                @endfor
            </div>
        </div>
        <div class="mt-5">{{ $quoteButton('Get Instant Quote', 'btn-ref lg:!text-[20px] lg:!leading-5') }}</div>
    </div>
</section>
@endif

{{-- WHY TRAVEL WITH US --}}
@if (! empty($c['why']['title']))
<section class="relative isolate overflow-hidden bg-brand-navy py-[50px] text-center text-white lg:py-[90px]">
    @if (! empty($c['why']['image']))<x-ref-image :path="$c['why']['image']" class="absolute inset-0 -z-20 h-full w-full" aria-hidden="true" /><div class="absolute inset-0 -z-10 bg-[#122549]/[0.93]"></div>@endif
    <div class="mx-auto max-w-site px-4 lg:px-[60px]">
        <h2 class="text-[25px] leading-[30px] !text-[#f7f1de] lg:text-[48px] lg:leading-[48px]">{{ $c['why']['title'] }}</h2>
        <p class="mx-auto mt-5 max-w-[960px] font-lead text-[15px] font-light leading-6 lg:text-[18px] lg:leading-[27px]">{{ $c['why']['text'] }}</p>
        <dl class="mx-auto mt-10 grid max-w-[940px] grid-cols-2 gap-6 sm:grid-cols-4">
            @foreach ($c['why']['counters'] as [$n, $label])
                <div class="flex min-h-[170px] flex-col items-center justify-center rounded-lg border border-[#f7f1de]/10 bg-[#09142a]/40 px-3" x-data="countUp({{ (int) $n }})" x-init="start()"><dd class="text-[40px] font-bold leading-[48px] lg:text-[48px] lg:font-semibold" x-text="shown">{{ $n }}</dd><dt class="font-lead text-[14px] font-light leading-[19px] text-brand-tint lg:text-[16px] lg:leading-10">{{ $label }}</dt></div>
            @endforeach
        </dl>
        <hr class="mt-10 border-white/20">
        <div class="mt-9">{{ $quoteButton('Get Instant Quote', 'btn-ref', null, true) }}</div>
    </div>
</section>
@endif

{{-- LIFETIME EXPERIENCE: three staggered columns --}}
@if (! empty($c['places']))
<section class="bg-[#f5f5f5] py-[50px] lg:py-[90px]">
    <div class="mx-auto max-w-site px-4 lg:px-[60px]">
        <h2 class="mx-auto max-w-[850px] text-center text-[25px] capitalize leading-[35px] lg:text-[52px] lg:leading-[52px]">{{ $t('lifetime_title') }}</h2>
        <p class="mx-auto mt-5 max-w-[975px] text-center text-[16px] font-light leading-[22px] text-brand-navy lg:text-[18px] lg:leading-[27px]">{{ $t('lifetime_text') }}</p>
        <div class="m-swipe m-swipe-flat mt-8 grid gap-5 md:grid-cols-[459fr_431fr_459fr] lg:mt-[56px]" x-data x-dots="figure">
            @foreach ([[[0, false], [1, true]], [[2, true], [3, false]], [[4, false], [5, true]]] as $column)
                <div class="flex flex-col gap-6">
                    @foreach ($column as [$i, $tall])
                        @continue(empty($c['places'][$i]))
                        <figure class="relative overflow-hidden bg-brand-navy {{ $tall ? 'h-[420px] lg:h-[580px]' : 'h-[260px] lg:h-[350px]' }}">
                            @if ($c['places'][$i]['image'])<x-ref-image :path="$c['places'][$i]['image']" :alt="$c['places'][$i]['title']" sizes="(min-width:768px) 460px, 100vw" class="h-full w-full" />@endif
                            <figcaption class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/70 to-transparent p-6 text-[30px] font-semibold leading-9 text-white">{{ $c['places'][$i]['title'] }}</figcaption>
                        </figure>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- CLOSING TEXT --}}
@if ($t('closing_title'))
<section class="bg-[#122549] py-[50px] text-center text-white lg:py-[90px]">
    <div class="mx-auto max-w-[1180px] px-4">
        <p class="text-[14px] uppercase leading-4 tracking-[1px] text-[#e8b130] lg:text-[16px]">{{ $t('closing_kicker') }}</p>
        <h2 class="mt-5 text-[25px] leading-[30px] !text-[#f7f1de] lg:text-[60px] lg:leading-[60px]">{{ $c['closing_title'] }}</h2>
        @foreach (array_filter(explode("\n\n", $t('closing_text'))) as $p)<p class="mx-auto mt-5 max-w-[850px] text-[15px] font-light leading-6 lg:text-[18px] lg:leading-[27px]">{{ $p }}</p>@endforeach
        <div class="mt-7">{{ $quoteButton('Get Quote Now', 'btn-ref') }}</div>
    </div>
</section>
@endif

{{-- FAQ --}}
<section class="bg-[#f5f5f5] py-[50px] lg:py-[90px]">
    <div class="mx-auto max-w-[1030px] px-4">
        <h2 class="mb-10 text-center text-[25px] capitalize leading-[35px] lg:text-[52px] lg:leading-[52px]">{{ $t('faq_title', 'Frequently Asked Questions') }}</h2>
        <div class="space-y-3.5">
            @foreach ($pageFaqs as $faq)
                <div x-data="{ open: false }" class="bg-white px-6 lg:px-[30px]">
                    <h3><button type="button" @click="open = !open" :aria-expanded="open" class="flex min-h-[92px] w-full items-center justify-between gap-4 py-4 text-left text-[16px] font-extrabold leading-6 text-black lg:min-h-[98px] lg:text-[22px] lg:leading-[30px]"><span>{{ $faq['question'] }}</span><span class="flex h-[35px] w-[35px] shrink-0 items-center justify-center rounded-full border-2 border-brand-primary text-brand-primary" aria-hidden="true"><x-icon name="chevron-down" class="h-5 w-5 -rotate-90 transition" x-bind:class="open ? '!rotate-0' : ''" /></span></button></h3>
                    <div x-show="open" x-cloak class="pb-6 text-[15px] leading-6">{{ $faq['answer'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- TESTIMONIALS --}}
@if ($quotes->isNotEmpty())
@php $total = $quotes->count(); @endphp
<section class="relative isolate overflow-hidden bg-[#2a416f] py-[50px] text-center text-white lg:py-[90px]">
    @if ($bg = \App\Support\Reference::background('panels'))<x-ref-image :path="$bg" class="absolute inset-0 -z-20 h-full w-full" aria-hidden="true" /><div class="absolute inset-0 -z-10 bg-gradient-to-b from-[#2a416f]/[0.96] to-[#08142b]/[0.96]"></div>@endif
    <p class="text-[14px] uppercase leading-4 tracking-[1px] text-[#e8b130] lg:text-[16px]">Testimonials</p>
    <h2 class="mx-auto mt-5 max-w-xl text-[25px] leading-[30px] !text-[#f7f1de] lg:text-[52px] lg:leading-[52px]">What Our Travellers Are Saying</h2>
    @if ($t('quotes_rating'))
        <p class="mt-[30px] flex items-center justify-center gap-2.5 text-[16px] leading-5 lg:text-[18px]">
            <span class="flex gap-0.5 text-[#f0ad4e]" role="img" aria-label="5 out of 5 stars">@for ($i = 0; $i < 5; $i++)<x-icon name="star" class="h-4 w-4 lg:h-5 lg:w-5" />@endfor</span>{{ \App\Support\GoogleReviews::label() }}
        </p>
    @endif
    {{-- As on the reference: a looping carousel (three in view with the next one peeking in, two on tablets, one on phones). --}}
    <div class="mx-auto mt-[30px] max-w-site px-4 text-left lg:px-[60px]" x-data="carousel({{ $total }})" @mouseenter="hover = true" @mouseleave="hover = false" @focusin="hover = true" @focusout="hover = false" @touchstart.passive="stop()">
        <div x-ref="track" @scroll.passive="sync()" class="no-scrollbar flex snap-x snap-mandatory gap-2.5 overflow-x-auto pb-[25px]" tabindex="0" role="group" aria-label="Traveller testimonials">
            @foreach ($quotes->concat($quotes)->concat($quotes)->take($total + 4) as $q)
                <div class="flex w-[88%] shrink-0 snap-start md:w-[calc((100%-90px)/2)] md:p-2.5 lg:w-[calc((100%-100px)/3)]" @if ($loop->index >= $total) aria-hidden="true" inert @endif>
                    <figure class="flex min-h-[500px] w-full flex-col justify-between gap-5 rounded-[10px] border border-[#d99726]/10 bg-[#f7f1de]/5 p-[30px]">
                        <div class="mb-[15px] h-14" aria-hidden="true">
                            <svg viewBox="0 0 50 50" class="h-[50px] w-[50px] fill-brand-cta/30"><path d="M0 5h22v22c0 10-7 17-18 18v-9c5-1 8-4 8-9H0zM28 5h22v22c0 10-7 17-18 18v-9c5-1 8-4 8-9H28z"/></svg>
                        </div>
                        <blockquote class="pb-[14px] font-quote text-[16px] font-light italic leading-6 text-[#f7f1de]">{{ trim($q['quote'], '“”"') }}</blockquote>
                        <div class="py-[15px]" aria-hidden="true"><span class="block h-px bg-[#b29366]/40"></span></div>
                        <figcaption>
                            <span class="flex h-14 items-center gap-2.5 px-[5px]">
                                <img src="{{ asset('images/ref/home/google-g.svg') }}" alt="Google" width="25" height="25" class="h-[25px] w-[25px]">
                                <span class="flex gap-[3px] text-[#d99726]" role="img" aria-label="5 out of 5 stars">@for ($i = 0; $i < 5; $i++)<x-icon name="star" class="h-4 w-4" />@endfor</span>
                            </span>
                            <span class="flex h-[69px] items-start px-[5px] pt-[7px]">
                                @if (! empty($q['avatar']))<span class="flex w-[61px] shrink-0 pl-[3px]"><img src="{{ asset($q['avatar']) }}" alt="" width="55" height="55" loading="lazy" class="h-[55px] w-[55px] rounded-full border-[3px] border-[#333] object-cover"></span>@endif
                                <span class="px-[15px] pt-[3px]"><strong class="block font-panel text-[16px] font-semibold leading-4 text-[#f7f1de]">{{ $q['name'] }}</strong><span class="mt-[5px] block text-[14px] font-light leading-[14px] text-[#d99726]">{{ $q['when'] }}</span></span>
                            </span>
                        </figcaption>
                    </figure>
                </div>
            @endforeach
        </div>
        <div class="flex justify-center gap-2 md:hidden">
            @for ($n = 0; $n < $total; $n++)
                <button type="button" @click="stop(); go({{ $n }})" class="w-9 py-2.5" aria-label="Show testimonial {{ $n + 1 }}" :aria-current="page === {{ $n }}"><span class="block h-1" :class="page === {{ $n }} ? 'bg-white' : 'bg-white/25'"></span></button>
            @endfor
        </div>
    </div>
</section>
@endif

@push('head')
@include('partials.breadcrumbs', ['crumbs' => [['Home', route('home')], [$tourType->name, url()->current()]]])
@endpush
@endsection
