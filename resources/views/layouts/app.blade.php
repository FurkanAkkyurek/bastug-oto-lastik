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
    @if (config('site.gsc'))<meta name="google-site-verification" content="{{ config('site.gsc') }}">@endif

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
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v=6.0.0">

    @include('partials.schema')
</head>
<body class="{{ $bodyClass ?? '' }}">
    <div class="curtain" aria-hidden="true" data-curtain><span class="curtain__logo">@include('partials.icon', ['n' => 'logo'])</span></div>
    <a class="skip" href="#icerik">İçeriğe geç</a>

    @include('partials.header')

    <main id="icerik">
        @yield('content')
    </main>

    @include('partials.footer')

    <nav class="dock" aria-label="Hızlı iletişim">
        <a href="tel:{{ config('site.phone_e164') }}">@include('partials.icon', ['n' => 'phone'])<span>Ara</span></a>
        @if (config('site.whatsapp'))<a href="https://wa.me/{{ config('site.whatsapp') }}" target="_blank" rel="noopener">@include('partials.icon', ['n' => 'whatsapp'])<span>WhatsApp</span></a>@endif
        <a href="https://www.google.com/maps/dir/?api=1&destination={{ config('site.geo.lat') }},{{ config('site.geo.lng') }}" target="_blank" rel="noopener">@include('partials.icon', ['n' => 'pin'])<span>Yol tarifi</span></a>
        <a class="dock__main" href="{{ route('contact') }}#teklif">@include('partials.icon', ['n' => 'tire'])<span>Teklif al</span></a>
    </nav>
    <div class="cursor" aria-hidden="true"><span class="cursor__dot"></span><span class="cursor__ring"><em data-cursor-label></em></span></div>

    <script src="{{ asset('js/site.js') }}?v=6.0.0" defer></script>
    @stack('scripts')
</body>
</html>
