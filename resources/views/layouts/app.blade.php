<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $seoTitle = $seo['title'] ?? $site['brand'];
        $seoDesc = $seo['description'] ?? '';
    @endphp
    <title>{{ $seoTitle }}</title>
    @if ($seoDesc)<meta name="description" content="{{ $seoDesc }}">@endif
    <link rel="canonical" href="{{ url()->current() }}">
    @if (! empty($seo['noindex']))<meta name="robots" content="noindex, follow">@endif

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $site['brand'] }}">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDesc }}">
    <meta property="og:url" content="{{ url()->current() }}">
    @if (! empty($seo['image']))<meta property="og:image" content="{{ asset('storage/'.$seo['image']) }}">@endif
    <meta name="twitter:card" content="summary_large_image">

    <script>document.documentElement.classList.add("js")</script>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/brand/favicon-32.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/brand/apple-touch-icon.png') }}">
    @stack('head')
    <link rel="preload" as="font" type="font/woff2" crossorigin href="{{ Vite::asset('node_modules/@fontsource-variable/inter/files/inter-latin-wght-normal.woff2') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @if ($site['gtm_id'])
        <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','{{ $site['gtm_id'] }}');</script>
    @endif
</head>
@php
    // As on the reference: the bottom "Consult with our Travel Specialists" bar is not on the home or landing pages.
    $consultBar = ! request()->routeIs('home') && ! array_key_exists(request()->path(), \App\Support\Reference::LANDING);
@endphp
<body class="flex min-h-screen flex-col bg-white {{ $consultBar ? 'pb-[60px] lg:pb-[72px]' : '' }}">
    @if ($site['gtm_id'])
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $site['gtm_id'] }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    @endif

    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:z-50 focus:bg-white focus:p-3">Skip to content</a>

    @include('partials.header')
    @if (trim($__env->yieldContent('plain-top')) === '1')<div class="h-16 shrink-0 bg-brand-navy md:h-24"></div>@endif

    <main id="main" class="flex-1">
        @yield('content')
    </main>

    @include('partials.footer')
    @if ($consultBar)<x-consult-bar />@endif
    <x-enquiry-modal />
    @stack('scripts')
    @include('partials.chat-widget')
</body>
</html>
