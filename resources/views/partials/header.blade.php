@php
    $nav = [
        ['home', 'Ana Sayfa'],
        ['tires', 'Lastikler'],
        ['brands', 'Markalar'],
        ['services', 'Hizmetler'],
        ['contact', 'İletişim'],
    ];
    $g = config('site.geo');
    $dir = 'https://www.google.com/maps/dir/?api=1&destination=' . $g['lat'] . ',' . $g['lng'];
    $wa = config('site.whatsapp');
    $hoursJson = collect(config('site.hours'))->map(fn ($h) => ['d' => $h['dayset'], 'f' => $h['from'], 't' => $h['to']])->values();
@endphp
<div class="progress" aria-hidden="true"><span data-progress></span></div>

<header @class(["nav", "nav--light" => $navLight ?? false]) data-nav>
    <div class="nav__inner">
        <a class="logo" href="{{ route('home') }}" aria-label="{{ config('site.name') }} ana sayfa" data-magnetic>
            <span class="logo__mark">@include('partials.icon', ['n' => 'logo'])</span>
            <span class="logo__text"><strong>Baştuğ</strong><small>Oto Lastik</small></span>
        </a>

        <nav class="nav__pill" aria-label="Ana menü" data-navpill>
            <span class="nav__blob" aria-hidden="true" data-navblob></span>
            @foreach ($nav as [$r, $label])
                @php $on = request()->routeIs($r) || ($r === 'brands' && request()->routeIs('brand')); @endphp
                <a href="{{ route($r) }}" @class(['roll', 'is-active' => $on]) @if ($on) aria-current="page" @endif>
                    <span class="roll__in"><span data-text="{{ $label }}">{{ $label }}</span></span>
                </a>
            @endforeach
        </nav>

        <div class="nav__cta">
            <span class="status" data-status='@json($hoursJson)' title="{{ collect(config('site.hours'))->map(fn ($h) => $h['days'] . ': ' . $h['time'])->implode(' · ') }}">
                <i></i><span data-status-text>Pzt–Cmt 07:00–19:30</span>
            </span>
            <a class="nav__icon" href="{{ $dir }}" target="_blank" rel="noopener" aria-label="Yol tarifi al" data-magnetic>@include('partials.icon', ['n' => 'pin'])</a>
            <a class="nav__icon" href="tel:{{ config('site.phone_e164') }}" aria-label="Ara: {{ config('site.phone') }}" data-magnetic>@include('partials.icon', ['n' => 'phone'])</a>
            <a class="btn btn--red btn--sm nav__quote" href="{{ route('contact') }}#teklif" data-magnetic>
                <span class="roll__in"><span data-text="Teklif al">Teklif al</span></span>
            </a>
            <button class="burger" type="button" aria-label="Menüyü aç" aria-expanded="false" aria-controls="mobil-menu" data-burger><span></span><span></span></button>
        </div>
    </div>
</header>

<div class="menu" id="mobil-menu" data-menu hidden>
    <div class="menu__bg" aria-hidden="true"></div>
    <nav aria-label="Mobil menü">
        @foreach ($nav as $i => [$r, $label])
            <a href="{{ route($r) }}" style="--i: {{ $i }}" @class(['is-active' => request()->routeIs($r)])><small>0{{ $i + 1 }}</small>{{ $label }}</a>
        @endforeach
    </nav>
    <div class="menu__foot" style="--i: 6">
        <div class="menu__btns">
            <a class="btn btn--red" href="{{ route('contact') }}#teklif">Teklif al @include('partials.icon', ['n' => 'arrow'])</a>
            <a class="btn btn--ghost-light" href="{{ $dir }}" target="_blank" rel="noopener">@include('partials.icon', ['n' => 'pin']) Yol tarifi</a>
            @if ($wa)<a class="btn btn--ghost-light" href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener">@include('partials.icon', ['n' => 'whatsapp']) WhatsApp</a>@endif
        </div>
        <a class="menu__phone" href="tel:{{ config('site.phone_e164') }}">{{ config('site.phone') }}</a>
        <span>{{ config('site.address.line') }}, {{ config('site.address.city') }}</span>
    </div>
</div>
