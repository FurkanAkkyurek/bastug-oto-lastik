<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script>document.documentElement.classList.add('js')</script>
    <title>{{ $title ?? config('site.name') . ' | Karaman Lastik' }}</title>
    <meta name="description" content="{{ $description ?? config('site.tagline') }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta name="theme-color" content="#0a0a0b">

    <meta property="og:type" content="website">
    <meta property="og:locale" content="tr_TR">
    <meta property="og:site_name" content="{{ config('site.name') }}">
    <meta property="og:title" content="{{ $title ?? config('site.name') }}">
    <meta property="og:description" content="{{ $description ?? config('site.tagline') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('img/og-image.jpg') }}">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="32x32">
    <link rel="apple-touch-icon" href="{{ asset('img/apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">

    <link rel="preload" href="{{ asset('fonts/anton-latin-400-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/inter-latin-600-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v=5.0.1">

    @include('partials.schema')
</head>
<body class="{{ $bodyClass ?? '' }}">
    <a class="skip" href="#icerik">İçeriğe geç</a>

    @include('partials.header')

    <main id="icerik">
        @yield('content')
    </main>

    @include('partials.footer')

    <a class="fab" href="tel:{{ config('site.phone_e164') }}" aria-label="Hemen arayın: {{ config('site.phone') }}">
        @include('partials.icon', ['n' => 'phone'])
        <span>Hemen ara</span>
    </a>

    <script src="{{ asset('js/site.js') }}?v=5.0.1" defer></script>
    @stack('scripts')
</body>
</html>
