@php
    $nav = [
        ['home', 'Ana Sayfa'],
        ['tires', 'Lastikler'],
        ['brands', 'Markalar'],
        ['services', 'Hizmetler'],
        ['contact', 'İletişim'],
    ];
@endphp
<header @class(["nav", "nav--light" => $navLight ?? false]) data-nav>
    <div class="nav__inner">
        <a class="logo" href="{{ route('home') }}" aria-label="{{ config('site.name') }} ana sayfa">
            <span class="logo__mark">@include('partials.icon', ['n' => 'logo'])</span>
            <span class="logo__text"><strong>Baştuğ</strong><small>Oto Lastik</small></span>
        </a>

        <nav class="nav__links" aria-label="Ana menü">
            @foreach ($nav as [$r, $label])
                <a href="{{ route($r) }}" @class(['is-active' => request()->routeIs($r) || ($r === 'brands' && request()->routeIs('brand'))])>{{ $label }}</a>
            @endforeach
        </nav>

        <div class="nav__cta">
            <a class="nav__phone" href="tel:{{ config('site.phone_e164') }}">{{ config('site.phone') }}</a>
            <a class="btn btn--dark btn--sm" href="{{ route('contact') }}#teklif">Teklif Al</a>
            <button class="burger" type="button" aria-label="Menüyü aç" aria-expanded="false" data-burger><span></span><span></span></button>
        </div>
    </div>
</header>

<div class="menu" data-menu hidden>
    <nav aria-label="Mobil menü">
        @foreach ($nav as $i => [$r, $label])
            <a href="{{ route($r) }}" style="--i: {{ $i }}">{{ $label }}</a>
        @endforeach
    </nav>
    <div class="menu__foot">
        <a href="tel:{{ config('site.phone_e164') }}">{{ config('site.phone') }}</a>
        <span>{{ config('site.address.line') }}, {{ config('site.address.city') }}</span>
    </div>
</div>
