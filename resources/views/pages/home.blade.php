@extends('layouts.app', [
    'title' => 'Karaman Lastik | Baştuğ Oto Lastik — Yaz, Kış, 4 Mevsim Lastik',
    'description' => "Karaman Tekmarsan Sanayi'de Baştuğ Oto Lastik: 30 markada yaz, kış ve 4 mevsim lastik. Stoktaki ebatlarda satış, montaj ve balans aynı gün.",
    'bodyClass' => 'is-home',
    'navLight' => true,
])

@php
    $wa = config('site.whatsapp');
    $camp = config('site.campaign');
    $g = config('site.geo');
@endphp

@section('content')

{{-- 1. GİRİŞ + 3D --}}
@include('partials.showcase-3d')

{{-- 2. Kampanya bandı --}}
@if ($camp['active'] ?? false)
<section class="camp" aria-label="Kampanya">
    <div class="camp__ticker" aria-hidden="true">
        <div class="camp__track">
            @for ($k = 0; $k < 3; $k++)
                @foreach ($camp['marquee'] as $t)<span>{{ $t }}</span><i>✱</i>@endforeach
            @endfor
        </div>
    </div>
    <div class="wrap">
        <div class="camp__card" data-reveal data-tilt="4">
            <div class="camp__snow" aria-hidden="true">@for ($i = 0; $i < 18; $i++)<i style="--x: {{ ($i * 37) % 100 }}%; --d: {{ 6 + ($i * 7) % 9 }}s; --s: {{ 0.4 + (($i * 13) % 10) / 10 }}"></i>@endfor</div>
            <div class="camp__text">
                <p class="camp__kicker">{{ $camp['kicker'] }}</p>
                <h2 class="camp__title" data-split>{{ $camp['title'] }}</h2>
                <p>{{ $camp['text'] }}</p>
            </div>
            <div class="camp__count" data-countdown="{{ $camp['until'] }}">
                <strong data-count-days>—</strong>
                <span data-count-label>gün kaldı</span>
            </div>
            <div class="camp__btns">
                <a class="btn btn--light" href="{{ route('contact') }}?tur={{ urlencode('Kış Lastiği') }}#teklif" data-magnetic>Kış lastiği fiyatı al @include('partials.icon', ['n' => 'arrow'])</a>
                <a class="btn btn--ghost-light" href="tel:{{ config('site.phone_e164') }}" data-magnetic>@include('partials.icon', ['n' => 'phone']) Sıra için arayın</a>
            </div>
        </div>
    </div>
</section>
@endif

{{-- 3. Lastik bulucu --}}
@include('partials.finder')

{{-- 4. Hakkımızda: gerçek dükkân fotoğrafları --}}
<section class="about2" id="hakkimizda" data-about>
    <div class="about2__bg" aria-hidden="true"><span data-about-year>2002</span></div>
    <div class="wrap about2__grid">
        <div class="about2__media">
            <figure class="about2__ph about2__ph--a" data-clip data-parallax data-cursor="Dükkânımız">
                @include('partials.photo', ['name' => 'dukkan-on', 'alt' => 'Baştuğ Oto Lastik dükkânının Tekmarsan Sanayi Sitesi\'ndeki ön cephesi', 'sizes' => '(max-width: 900px) 90vw, 34vw'])
            </figure>
            <figure class="about2__ph about2__ph--b" data-clip style="--cd: .15s" data-parallax="-0.08">
                @include('partials.photo', ['name' => 'usta-lastik', 'alt' => 'Ustamız lastik söküp takma makinesinin başında', 'sizes' => '(max-width: 900px) 60vw, 22vw'])
            </figure>
            <figure class="about2__ph about2__ph--c" data-clip style="--cd: .3s" data-parallax="0.06">
                @include('partials.photo', ['name' => 'lastik-cesit', 'alt' => 'Raflarda yeni lastikler', 'sizes' => '(max-width: 900px) 50vw, 18vw'])
            </figure>
            <span class="about__badge about2__badge" data-spin aria-hidden="true">
                <svg viewBox="0 0 200 200"><defs><path id="ab-c" d="M100,100 m-74,0 a74,74 0 1,1 148,0 a74,74 0 1,1 -148,0"/></defs><text><textPath href="#ab-c">2002'DEN BERİ · TEKMARSAN SANAYİ · KARAMAN ·</textPath></text></svg>
                <i>@include('partials.icon', ['n' => 'logo'])</i>
            </span>
            <div class="about2__float" data-reveal style="--d: 3">
                <span class="stars">@for ($s = 0; $s < 5; $s++)@include('partials.icon', ['n' => 'star'])@endfor</span>
                <strong>{{ config('site.google.rating') }}</strong><small>{{ config('site.google.reviews') }} Google yorumu</small>
            </div>
        </div>
        <div class="about2__text">
            <p class="eyebrow">Hakkımızda</p>
            <h2 class="h2" data-split><strong>2002'den beri</strong> <span class="lite">Karaman'ın lastikçisi</span></h2>
            <p class="about2__lead" data-reveal>Baştuğ Oto Lastik, <strong>Tekmarsan Sanayi Sitesi'nde</strong> lastik satışı, montaj, balans ve tamir yapan bir esnaf dükkânı. Dükkânın başında <strong>Hasan ve Süleyman Baştuğ</strong> ustalar var; <strong>Starmaxx yetkili bayisiyiz</strong>.</p>
            <div class="about2__stats">
                <div data-reveal style="--d: 0"><strong><span data-countup="24">24</span><em>+</em></strong><span>yıllık esnaflık</span></div>
                <div data-reveal style="--d: 1"><strong><span data-countup="30">30</span></strong><span>marka seçeneği</span></div>
                <div data-reveal style="--d: 2"><strong><span data-countup="4,7">4,7</span><em>★</em></strong><span>Google puanı</span></div>
            </div>
            <ul class="about__promises">
                @foreach (config('site.about.promises') as $i => $p)
                    <li data-reveal style="--d: {{ $i }}"><span>@include('partials.icon', ['n' => 'check'])</span><div><strong>{{ $p['t'] }}</strong><p>{{ $p['d'] }}</p></div></li>
                @endforeach
            </ul>
            <div class="about__btns">
                <a class="btn btn--dark" href="{{ route('services') }}" data-magnetic>Hizmetlerimiz @include('partials.icon', ['n' => 'arrow'])</a>
                <a class="btn btn--line" href="#konum">Nerede olduğumuz</a>
            </div>
        </div>
    </div>
</section>

{{-- 5. Neden Baştuğ? --}}
<section class="why dark why--fx" data-why>
    <div class="why__glow" aria-hidden="true"></div>
    <div class="why__grid-bg" aria-hidden="true"></div>
    <div class="wrap">
        <div class="section-head section-head--split">
            <div>
                <p class="eyebrow eyebrow--light">Neden Baştuğ?</p>
                <h2 class="h2" data-split><strong>Dört sebep,</strong><br><span class="lite">tek adres</span></h2>
            </div>
            <p class="muted-light">Karaman'da lastik alacak çok yer var. Müşterilerimizin bizi seçme sebeplerini kendi yorumlarından derledik.</p>
        </div>
        <div class="why__grid">
            @foreach (config('site.why') as $i => $w)
                <article class="why__card" data-reveal data-tilt data-spot style="--d: {{ $i }}">
                    <span class="why__ring" aria-hidden="true"></span>
                    <span class="why__no">0{{ $i + 1 }}</span>
                    <p class="why__n"><strong data-countup="{{ $w['n'] }}">{{ $w['n'] }}</strong><small>{{ $w['u'] }}</small></p>
                    <h3>{{ $w['t'] }}</h3>
                    <p>{{ $w['d'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- 6. Süreç: kaydırdıkça yatay ilerleyen sabit sahne --}}
<section class="process" data-hscroll>
    <div class="process__sticky">
        <div class="wrap process__head">
            <p class="eyebrow">Nasıl çalışıyoruz</p>
            <h2 class="h2" data-split><strong>Dört adımda</strong> <span class="lite">yola</span></h2>
            <div class="process__bar" aria-hidden="true"><span data-hscroll-bar></span></div>
        </div>
        <div class="process__track" data-hscroll-track>
            @foreach (config('site.process') as $i => $p)
                <article class="pstep" data-cursor="0{{ $i + 1 }}">
                    <div class="pstep__media">@include('partials.photo', ['name' => $p['img'], 'alt' => $p['t'], 'sizes' => '(max-width: 900px) 85vw, 40vw'])</div>
                    <div class="pstep__body">
                        <span class="pstep__no">0{{ $i + 1 }}</span>
                        <h3>{{ $p['t'] }}</h3>
                        <p>{{ $p['d'] }}</p>
                    </div>
                </article>
            @endforeach
            <article class="pstep pstep--end" data-quick>
                <div class="pstep__wheel" aria-hidden="true"><img src="{{ asset('img/lastik/continental.webp') }}" alt="" width="220" height="220" loading="lazy"></div>
                <p class="pstep__kicker">Sıra sizde · 30 saniye</p>
                <h3>Ebadınızı yazın, <strong>fiyatı hemen söyleyelim</strong></h3>
                <label class="quick">
                    <span>Lastik ebadı</span>
                    <input type="text" inputmode="text" placeholder="205/55 R16" maxlength="14" data-quick-size>
                </label>
                <div class="quick__chips">@foreach (['195/65 R15', '205/55 R16', '215/60 R17', '225/45 R17'] as $z)<button type="button" data-quick-chip>{{ $z }}</button>@endforeach</div>
                <div class="quick__btns">
                    <a class="btn btn--red" href="https://wa.me/{{ config('site.whatsapp') }}" target="_blank" rel="noopener" data-quick-wa>@include('partials.icon', ['n' => 'whatsapp']) WhatsApp'tan sor</a>
                    <a class="btn btn--ghost-light" href="{{ route('contact') }}#teklif" data-quick-form data-base="{{ route('contact') }}">Form @include('partials.icon', ['n' => 'arrow'])</a>
                </div>
            </article>
        </div>
    </div>
</section>

{{-- 7. Öne çıkan lastikler --}}
@include('partials.products', ['title' => 'Öne çıkan lastikler', 'items' => $featured])

{{-- 9. Marka şeridi --}}
<section class="brands-band">
    <div class="wrap">
        <p class="blur-text blur-text--mix" data-blur><b>Michelin</b>'den <b>Lassa</b>'ya, <b>Pirelli</b>'den <b>Petlas</b>'a: <em>dünya markaları</em> ve <em>yerli üretim</em>, bütçenize ve yolunuza göre <b class="red">tek çatı altında.</b></p>
    </div>
    @php $half = (int) ceil(count($brands) / 2); @endphp
    @foreach ([array_slice($brands, 0, $half), array_slice($brands, $half)] as $row => $list)
        <div class="marquee {{ $row ? 'marquee--rev' : '' }}">
            <div class="marquee__track">
                @for ($k = 0; $k < 2; $k++)
                    @foreach ($list as $b)<a href="{{ route('brand', $b['slug']) }}" @if ($k) tabindex="-1" aria-hidden="true" @endif>{{ $b['name'] }}</a><i class="mdot" aria-hidden="true"></i>@endforeach
                @endfor
            </div>
        </div>
    @endforeach
    <div class="wrap brands-band__foot">
        <a class="btn btn--line btn--sm" href="{{ route('brands') }}" data-magnetic>Bütün markalar @include('partials.icon', ['n' => 'arrow'])</a>
    </div>
</section>

{{-- 10. Lastik türleri --}}
<section class="picker" id="lastik-sec" data-picker>
    <div class="wrap">
        <div class="picker__head">
            <h2 class="h2" data-split><strong>Yolunuza göre</strong> <span class="lite">lastik</span></h2>
            <div class="picker__tabs" role="tablist" aria-label="Lastik türleri">
                @foreach ($categories as $i => $c)
                    <button type="button" role="tab" aria-selected="{{ $i === 0 ? 'true' : 'false' }}" data-picker-tab="{{ $i }}">{{ $c['name'] }}</button>
                @endforeach
            </div>
        </div>
        <div class="picker__stage">
            @foreach ($categories as $i => $c)
                <figure class="picker__slide {{ $i === 0 ? 'is-on' : '' }}" data-picker-slide="{{ $i }}">
                    @include('partials.photo', ['name' => $c['image'], 'alt' => $c['name'], 'sizes' => '(max-width: 1280px) 100vw, 1200px'])
                    <figcaption>{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }} / {{ str_pad(count($categories), 2, '0', STR_PAD_LEFT) }}</figcaption>
                </figure>
            @endforeach
        </div>
        <div class="picker__bar">
            <button class="picker__arrow" type="button" data-picker-prev aria-label="Önceki tür">@include('partials.icon', ['n' => 'left'])</button>
            @foreach ($categories as $i => $c)
                <div class="picker__info" data-picker-info="{{ $i }}" @if ($i) hidden @endif>
                    <div class="pcard pcard--main">
                        <img class="pcard__tire" src="{{ asset('img/lastik/' . $c['tire'] . '.webp') }}" alt="" width="120" height="120" loading="lazy">
                        <h3>{{ $c['name'] }}</h3>
                        <p>{{ $c['short'] }}</p>
                        <a class="chip" href="{{ route('tires') }}#{{ $c['slug'] }}">Özellikler</a>
                    </div>
                    <div class="pcard pcard--meta">
                        <span class="chip">@include('partials.icon', ['n' => 'clock']) {{ $c['temp'] }}</span>
                        <ul>@foreach ($c['points'] as $p)<li>{{ $p }}</li>@endforeach</ul>
                    </div>
                    <div class="pcard pcard--price">
                        <small>Fiyat</small>
                        <strong>Ebada göre</strong>
                        <a class="btn btn--dark btn--sm" href="{{ route('contact') }}?tur={{ urlencode($c['name']) }}#teklif">Teklif al</a>
                    </div>
                </div>
            @endforeach
            <button class="picker__arrow" type="button" data-picker-next aria-label="Sonraki tür">@include('partials.icon', ['n' => 'right'])</button>
        </div>
    </div>
</section>

{{-- 11. Hizmetler --}}
<section class="services dark">
    <div class="wrap">
        <div class="section-head section-head--split">
            <h2 class="h2" data-split><strong>Söküp takmaktan</strong> <span class="lite">fazlası</span></h2>
            <a class="btn btn--ghost-light btn--sm" href="{{ route('services') }}" data-magnetic>Bütün hizmetler @include('partials.icon', ['n' => 'arrow'])</a>
        </div>
        <div class="services__grid">
            @foreach ($services as $i => $s)
                <a class="service service--img" href="{{ route('services') }}#{{ $s['slug'] }}" data-reveal style="--d: {{ $i % 4 }}">
                    <span class="service__bg" aria-hidden="true">@include('partials.photo', ['name' => $s['img'], 'alt' => '', 'sizes' => '(max-width: 900px) 50vw, 25vw'])</span>
                    <span class="service__no">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <span class="service__icon">@include('partials.icon', ['n' => $s['icon']])</span>
                    <h3>{{ $s['name'] }}</h3>
                    <p>{{ $s['text'] }}</p>
                    <span class="service__more">Detay @include('partials.icon', ['n' => 'arrow'])</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- 12. Google yorumları --}}
@include('partials.reviews')

{{-- 12b. SSS + teklif formu yan yana --}}
@include('partials.faq-quote', ['categories' => $categories, 'brands' => $brands])

@include('partials.location')

@endsection

@push('scripts')
<script src="{{ asset('js/vendor/three.min.js') }}" defer></script>
<script src="{{ asset('js/tire3d.js') }}?v=7.0.0" defer></script>
@endpush
