@extends('layouts.app', [
    'title' => 'Karaman Lastik | Baştuğ Oto Lastik — Yaz, Kış, 4 Mevsim Lastik',
    'description' => "Karaman Tekmarsan Sanayi'de Baştuğ Oto Lastik: Michelin, Bridgestone, Continental, Pirelli, Lassa, Petlas ve daha fazlası. Lastik satışı, montaj, balans ve tamir.",
    'bodyClass' => 'is-home',
    'navLight' => true,
])

@section('content')

{{-- 1. GİRİŞ — Silent Velocity: açık zemin, dev siyah başlık, lastik yandan dönerek yüzünü gösterir --}}
<section class="hero" data-hero>
    <p class="hero__kicker" data-hero-fade>Baştuğ</p>

    <h1 class="hero__title">
        <span class="sr-only">Karaman lastik — {{ config('site.name') }}</span>
        <span class="hero__giant" aria-hidden="true" data-hero-title>
            @foreach (mb_str_split('LASTİK') as $i => $ch)<span style="--i: {{ $i }}">{{ $ch }}</span>@endforeach
        </span>
    </h1>

    <div class="hero__stage" data-hero-wheel>
        <div class="hero__floor" aria-hidden="true"></div>
        <div class="hero__turn">
            @include('partials.wheel', ['class' => 'wheel--hero', 'eager' => true])
        </div>
    </div>

    <div class="hero__bottom">
        <div class="hero__info" data-hero-fade>
            <p class="hero__label">Baştuğ Oto Lastik · Karaman</p>
            <p>Yaz, kış ve 4 mevsim lastikte {{ count($brands) }} marka, her ebat. Montaj, balans ve tamir aynı gün, Tekmarsan Sanayi Sitesi'nde.</p>
        </div>
        <div class="hero__btns" data-hero-fade>
            <a class="btn btn--line btn--sm" href="{{ route('brands') }}">Markalar</a>
            <a class="btn btn--line btn--sm" href="{{ route('tires') }}">Lastik seç</a>
            <a class="btn btn--dark btn--sm" href="{{ route('contact') }}#teklif">Teklif al</a>
        </div>
    </div>
</section>

@include('partials.showcase-3d')

{{-- 2. Avelon girişi: koyu, tam ekran fotoğraf, sağ altta iki tonlu dev yazı --}}
<section class="drive" data-drive>
    <div class="drive__media">
        @include('partials.photo', ['name' => 'kaliper-kirmizi', 'alt' => 'Kırmızı fren kaliperli siyah jant ve lastik', 'class' => 'drive__img', 'loading' => 'eager'])
    </div>
    <div class="drive__shade" aria-hidden="true"></div>
    <div class="drive__inner wrap">
        <div class="drive__note" data-reveal>
            <span class="hero__rating">
                <span class="stars">@for ($s = 0; $s < 5; $s++)@include('partials.icon', ['n' => 'star'])@endfor</span>
                <span><strong>{{ config('site.google.rating') }}</strong> · {{ config('site.google.reviews') }} Google yorumu</span>
            </span>
            <p>Montaj · Balans · Rot · Tamir</p>
        </div>
        <p class="drive__claim" data-split><span>Her mevsim</span><br>doğru lastik</p>
    </div>
</section>

{{-- 3. Görsel + kaydırdıkça dolan metin --}}
<section class="story" id="hikaye">
    <div class="wrap story__grid">
        <figure class="story__media" data-reveal data-parallax>
            @include('partials.photo', ['name' => 'usta-lastik', 'alt' => 'Usta lastiği jantına takıyor', 'sizes' => '(max-width: 900px) 100vw, 45vw'])
        </figure>
        <div class="story__text">
            <p class="fill-text" data-fill>Mesele sadece yola çıkmak değil. Önemli olan nasıl vardığınız. Aracınızı yola bağlayan tek parça lastiktir: doğru ebat, doğru basınç, doğru balans.</p>
            <a class="btn btn--line btn--sm" href="{{ route('services') }}">Hizmetlerimiz</a>
        </div>
    </div>
</section>

{{-- 4. Bulanıktan netleşen metin + marka şeridi (aralarda dönen lastikler) --}}
<section class="brands-band">
    <div class="wrap">
        <p class="blur-text" data-blur>Michelin'den Lassa'ya, Pirelli'den Petlas'a: dünya markaları ve yerli üretim, bütçenize ve yolunuza göre tek çatı altında.</p>
    </div>
    @php $half = (int) ceil(count($brands) / 2); @endphp
    @foreach ([array_slice($brands, 0, $half), array_slice($brands, $half)] as $row => $list)
        <div class="marquee {{ $row ? 'marquee--rev' : '' }}" aria-hidden="true">
            <div class="marquee__track">
                @for ($k = 0; $k < 2; $k++)
                    @foreach ($list as $b)<span>{{ $b['name'] }}</span>@include('partials.wheel', ['class' => 'wheel--dot'])@endforeach
                @endfor
            </div>
        </div>
    @endforeach
    <div class="wrap brands-band__foot">
        <a class="btn btn--line btn--sm" href="{{ route('brands') }}">Bütün markalar @include('partials.icon', ['n' => 'arrow'])</a>
    </div>
</section>

{{-- 5. Lastik seçici — Avelon "fleet" --}}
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

{{-- 6. Hizmetler --}}
<section class="services dark">
    <div class="wrap">
        <div class="section-head section-head--split">
            <h2 class="h2" data-split>Söküp takmaktan fazlası</h2>
            <a class="btn btn--ghost-light btn--sm" href="{{ route('services') }}">Bütün hizmetler @include('partials.icon', ['n' => 'arrow'])</a>
        </div>
        <div class="services__grid">
            @foreach ($services as $i => $s)
                <article class="service" data-reveal style="--d: {{ $i % 3 }}">
                    <span class="service__no">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <span class="service__icon">@include('partials.icon', ['n' => $s['icon']])</span>
                    <h3>{{ $s['name'] }}</h3>
                    <p>{{ $s['text'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- 7. Teklif --}}
<section class="quote" id="teklif-al">
    <div class="wrap quote__grid">
        <div class="quote__intro">
            <h2 class="h2" data-split>Ebadı yazın,<br>fiyatı biz arayalım</h2>
            <p class="muted">Lastiğin yanağında yazan ölçüyü (ör. 205/55 R16) girin. Stoktaki seçenekleri fiyatlarıyla birlikte size dönelim.</p>
            <a class="size-hint" href="{{ route('tires') }}#ebat">Ebat nasıl okunur? @include('partials.icon', ['n' => 'arrow'])</a>
        </div>
        @include('partials.quote-form', ['categories' => $categories, 'brands' => $brands])
    </div>
</section>

@include('partials.location')

@endsection

@push('scripts')
<script src="{{ asset('js/vendor/three.min.js') }}" defer></script>
<script src="{{ asset('js/tire3d.js') }}?v=3.0.0" defer></script>
@endpush
