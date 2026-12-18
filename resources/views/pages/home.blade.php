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
<section class="about" id="hakkimizda">
    <div class="wrap about__grid">
        <div class="about__media" data-reveal>
            <figure class="about__ph about__ph--a" data-parallax data-cursor="Dükkânımız">
                @include('partials.photo', ['name' => 'dukkan-on', 'alt' => 'Baştuğ Oto Lastik dükkânının Tekmarsan Sanayi Sitesi\'ndeki ön cephesi', 'sizes' => '(max-width: 900px) 70vw, 30vw'])
            </figure>
            <figure class="about__ph about__ph--b" data-parallax>
                @include('partials.photo', ['name' => 'dukkan-ic', 'alt' => 'Dükkân içinde raflarda dizili lastikler ve marka afişleri', 'sizes' => '(max-width: 900px) 50vw, 22vw'])
            </figure>
            <figure class="about__ph about__ph--c" data-parallax>
                @include('partials.photo', ['name' => 'dukkan-raf-ic', 'alt' => 'Lastik ve jant rafları', 'sizes' => '(max-width: 900px) 50vw, 18vw'])
            </figure>
            <span class="about__badge" data-spin aria-hidden="true">
                <svg viewBox="0 0 200 200"><defs><path id="ab-c" d="M100,100 m-74,0 a74,74 0 1,1 148,0 a74,74 0 1,1 -148,0"/></defs><text><textPath href="#ab-c">KARAMAN · TEKMARSAN SANAYİ · BAŞTUĞ OTO LASTİK ·</textPath></text></svg>
                <i>@include('partials.icon', ['n' => 'logo'])</i>
            </span>
        </div>
        <div class="about__text">
            <p class="eyebrow">Hakkımızda</p>
            <h2 class="h2" data-split>{{ config('site.about.title') }}</h2>
            <p class="fill-text fill-text--sm" data-fill>{{ config('site.about.text') }}</p>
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
<section class="why dark">
    <div class="wrap">
        <div class="section-head section-head--split">
            <div>
                <p class="eyebrow eyebrow--light">Neden Baştuğ?</p>
                <h2 class="h2" data-split>Dört sebep,<br>tek adres</h2>
            </div>
            <p class="muted-light">Karaman'da lastik alacak çok yer var. Müşterilerimizin bizi seçme sebeplerini kendi yorumlarından derledik.</p>
        </div>
        <div class="why__grid">
            @foreach (config('site.why') as $i => $w)
                <article class="why__card" data-reveal data-tilt style="--d: {{ $i }}">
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
            <h2 class="h2" data-split>Dört adımda yola</h2>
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
            <article class="pstep pstep--end">
                <h3>Sıra sizde</h3>
                <p>Ebadı yazın, fiyatı biz arayalım.</p>
                <a class="btn btn--red" href="{{ route('contact') }}#teklif" data-magnetic>Teklif al @include('partials.icon', ['n' => 'arrow'])</a>
            </article>
        </div>
    </div>
</section>

{{-- 7. Öne çıkan lastikler --}}
@include('partials.products', ['title' => 'Öne çıkan lastikler', 'items' => $featured])

{{-- 8. Avelon fotoğrafı --}}
<section class="drive" data-drive>
    <div class="wrap">
        <div class="drive__frame" data-reveal>
            <div class="drive__media">
                @include('partials.photo', ['name' => 'kaliper-kirmizi', 'alt' => 'Kırmızı fren kaliperli siyah jant ve lastik', 'class' => 'drive__img'])
            </div>
            <div class="drive__shade" aria-hidden="true"></div>
            <div class="drive__inner">
                <div class="drive__note" data-reveal>
                    <span class="hero__rating">
                        <span class="stars">@for ($s = 0; $s < 5; $s++)@include('partials.icon', ['n' => 'star'])@endfor</span>
                        <span><strong>{{ config('site.google.rating') }}</strong> · {{ config('site.google.reviews') }} Google yorumu</span>
                    </span>
                    <p>Montaj · Balans · Rot · Tamir</p>
                </div>
                <p class="drive__claim" data-split><span>Her mevsim</span><br>doğru lastik</p>
            </div>
        </div>
    </div>
</section>

{{-- 9. Marka şeridi --}}
<section class="brands-band">
    <div class="wrap">
        <p class="blur-text" data-blur>Michelin'den Lassa'ya, Pirelli'den Petlas'a: dünya markaları ve yerli üretim, bütçenize ve yolunuza göre tek çatı altında.</p>
    </div>
    @php $half = (int) ceil(count($brands) / 2); @endphp
    @foreach ([array_slice($brands, 0, $half), array_slice($brands, $half)] as $row => $list)
        <div class="marquee {{ $row ? 'marquee--rev' : '' }}">
            <div class="marquee__track">
                @for ($k = 0; $k < 2; $k++)
                    @foreach ($list as $b)<a href="{{ route('brand', $b['slug']) }}" @if ($k) tabindex="-1" aria-hidden="true" @endif>{{ $b['name'] }}</a>@include('partials.wheel', ['class' => 'wheel--dot'])@endforeach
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
            <h2 class="h2" data-split>Yolunuza göre lastik</h2>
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
            <h2 class="h2" data-split>Söküp takmaktan fazlası</h2>
            <a class="btn btn--ghost-light btn--sm" href="{{ route('services') }}" data-magnetic>Bütün hizmetler @include('partials.icon', ['n' => 'arrow'])</a>
        </div>
        <div class="services__grid">
            @foreach ($services as $i => $s)
                <a class="service" href="{{ route('services') }}#{{ $s['slug'] }}" data-reveal data-tilt="5" style="--d: {{ $i % 3 }}">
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

{{-- 13. Teklif --}}
<section class="quote" id="teklif-al">
    <div class="wrap quote__grid">
        <div class="quote__intro">
            <p class="eyebrow">Fiyat teklifi</p>
            <h2 class="h2" data-split>Ebadı yazın,<br>fiyatı biz arayalım</h2>
            <p class="muted">Lastiğin yanağındaki ölçüyü (ör. 205/55 R16) seçin. Bilmiyorsanız aracınızı yazmanız yeterli; uygun seçenekleri fiyatıyla size dönelim.</p>
            <a class="size-hint" href="{{ route('tires') }}#ebat">Ebat nasıl okunur? @include('partials.icon', ['n' => 'arrow'])</a>
        </div>
        @include('partials.quote-form', ['categories' => $categories, 'brands' => $brands])
    </div>
</section>

@include('partials.location')

@endsection

@push('scripts')
<script src="{{ asset('js/vendor/three.min.js') }}" defer></script>
<script src="{{ asset('js/tire3d.js') }}?v=6.0.0" defer></script>
@endpush
