@extends('layouts.app', [
    'title' => 'Lastik Değişimi, Balans, Rot, Tamir | Baştuğ Oto Lastik',
    'description' => "Karaman Tekmarsan Sanayi'de lastik değişimi, montaj, balans ayarı, rot ayarı, lastik tamiri ve lastik saklama. Baştuğ Oto Lastik: " . config('site.phone'),
])

@section('content')
@include('partials.page-hero', [
    'eyebrow' => 'Hizmetler',
    'heading' => 'Lastiğiniz emin ellerde',
    'lead' => 'Satıştan montaja, balanstan tamire. Aracınız sanayiden çıkmadan her şey tamam.',
    'image' => 'dukkan-raf-ic',
    'crumb' => [[null, 'Hizmetler']],
])

<nav class="jump" data-jump aria-label="Hizmetler">
    <div class="wrap jump__inner">@foreach ($services as $s)<a href="#{{ $s['slug'] }}">{{ $s['name'] }}</a>@endforeach</div>
</nav>

<section class="svc-rows">
    <div class="wrap">
        @foreach ($services as $i => $s)
            <article class="svcrow {{ $i % 2 ? 'svcrow--rev' : '' }}" id="{{ $s['slug'] }}">
                <figure class="svcrow__media" data-reveal data-parallax>
                    @include('partials.photo', ['name' => $s['img'], 'alt' => $s['name'], 'sizes' => '(max-width: 900px) 100vw, 50vw'])
                    <span class="svcrow__no">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                </figure>
                <div class="svcrow__body">
                    <span class="svc__icon">@include('partials.icon', ['n' => $s['icon']])</span>
                    <h2 class="svcrow__title" data-split>{{ $s['name'] }}</h2>
                    <p>{{ $s['text'] }}</p>
                    <ol class="svcrow__steps">
                        @foreach ($s['steps'] as $k => $st)<li data-reveal style="--d: {{ $k }}"><span>{{ $k + 1 }}</span>{{ $st }}</li>@endforeach
                    </ol>
                    <p class="svcrow__time">@include('partials.icon', ['n' => 'clock']) {{ $s['time'] }}</p>
                    <div class="svcrow__btns">
                        <a class="btn btn--dark btn--sm" href="{{ route('contact') }}?{{ http_build_query(['not' => $s['name']]) }}#teklif" data-magnetic>Randevu / fiyat sor</a>
                        <a class="btn btn--line btn--sm" href="tel:{{ config('site.phone_e164') }}">@include('partials.icon', ['n' => 'phone']) Ara</a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>

<section class="steps dark">
    <div class="wrap">
        <div class="section-head"><p class="eyebrow eyebrow--light">Süreç</p><h2 class="h2" data-split>Lastik değişiminde sıra</h2></div>
        <ol class="steps__grid">
            <li data-reveal><span>01</span><h3>Ebadı söyleyin</h3><p>Telefonla, formla ya da gelip lastiği gösterin.</p></li>
            <li data-reveal><span>02</span><h3>Seçenekleri görün</h3><p>Bütçenize ve kullanımınıza uygun markaları fiyatıyla sunarız.</p></li>
            <li data-reveal><span>03</span><h3>Montaj & balans</h3><p>Sökme, takma, sibop ve balans aynı ziyarette yapılır.</p></li>
            <li data-reveal><span>04</span><h3>Güvenle çıkın</h3><p>Basınç kontrol edilir, eski lastiğinizi saklarız ya da teslim ederiz.</p></li>
        </ol>
    </div>
</section>

<section class="faq">
    <div class="wrap faq__grid">
        <div><p class="eyebrow">Sık sorulanlar</p><h2 class="h2" data-split>Merak edilenler</h2></div>
        <div class="faq__list">
            <details><summary>Lastik değişimi ne kadar sürer?</summary><p>Dört lastiğin sökme-takma ve balansı yoğunluğa göre genellikle 30–45 dakika sürer. Mevsim geçişlerinde önceden aramanızı öneririz.</p></details>
            <details><summary>Lastiklerimi ne zaman değiştirmeliyim?</summary><p>Diş derinliği 1,6 mm'ye indiğinde yasal olarak, kış lastiğinde 4 mm'nin altında ise performans açısından değişim gerekir. Yanakta çatlak, şişlik varsa ya da lastik 5–6 yaşını geçtiyse de kontrol ettirin.</p></details>
            <details><summary>Delinen lastik tamir edilebilir mi?</summary><p>Diş kısmındaki çivi ve vida delikleri çoğu zaman içten mantar yama ile kalıcı onarılır. Yanaktaki hasar ya da büyük kesikler güvenli şekilde onarılamaz; bunu açıkça söyleriz.</p></details>
            <details><summary>Kış lastiği zorunlu mu?</summary><p>Ticari araçlar için kış lastiği dönemi her yıl 1 Aralık – 1 Nisan arasıdır; tarihler valilik kararıyla değişebilir. Binek araçlar için zorunlu olmasa da Karaman kışlarında güvenlik için öneririz.</p></details>
            <details><summary>Balans ne sıklıkla yapılmalı?</summary><p>Her lastik değişiminde ve yaklaşık her 10.000 km'de bir. Direksiyonda titreme hissediyorsanız beklemeyin.</p></details>
        </div>
    </div>
</section>
@endsection
