@extends('layouts.app', [
    'title' => 'Karaman Yaz, Kış ve 4 Mevsim Lastik | Baştuğ Oto Lastik',
    'description' => "Karaman'da yaz lastiği, kış lastiği, 4 mevsim, SUV ve hafif ticari lastik. Ebadınıza uygun seçenekler ve aynı gün montaj Baştuğ Oto Lastik'te.",
])

@section('content')
@include('partials.page-hero', [
    'eyebrow' => 'Lastikler',
    'heading' => 'Her yola, her mevsime',
    'lead' => 'Beş lastik türü, otuza yakın marka. Hangisinin size uygun olduğunu birlikte seçelim.',
    'image' => 'lastik-cesit',
    'crumb' => [[null, 'Lastikler']],
])

@include('partials.trust')

<nav class="jump" aria-label="Lastik türleri" data-jump>
    <div class="jump__inner">
        @foreach ($categories as $c)<a href="#{{ $c['slug'] }}">{{ $c['name'] }}</a>@endforeach
        <a href="#ebat">Ebat okuma</a>
    </div>
</nav>

@foreach ($categories as $i => $c)
    <section class="cat {{ $i % 2 ? 'cat--alt' : '' }}" id="{{ $c['slug'] }}">
        <div class="wrap cat__grid">
            <figure class="cat__visual" data-reveal data-parallax>
                @include('partials.photo', ['name' => $c['image'], 'alt' => $c['name'], 'sizes' => '(max-width: 900px) 100vw, 50vw'])
                <span class="cat__temp">{{ $c['temp'] }}</span>
                <img class="cat__tire" src="{{ asset('img/lastik/' . $c['tire'] . '.webp') }}" alt="" width="200" height="200" loading="lazy">
            </figure>
            <div class="cat__text">
                <p class="eyebrow">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }} / {{ str_pad(count($categories), 2, '0', STR_PAD_LEFT) }}</p>
                <h2 class="h2" data-split>{{ $c['name'] }}</h2>
                <p class="cat__lead">{{ $c['text'] }}</p>
                <ul class="ticks">
                    @foreach ($c['points'] as $p)<li>{{ $p }}</li>@endforeach
                </ul>
                <a class="btn btn--dark" href="{{ route('contact') }}?tur={{ urlencode($c['name']) }}#teklif">{{ $c['name'] }} teklifi al @include('partials.icon', ['n' => 'arrow'])</a>
            </div>
        </div>
    </section>
@endforeach

{{-- Karşılaştırma --}}
<section class="cmp" id="karsilastir">
    <div class="wrap">
        <div class="section-head section-head--split">
            <div><p class="eyebrow">Karşılaştırma</p><h2 class="h2" data-split><strong>Hangi lastik</strong> <span class="lite">size uygun?</span></h2></div>
            <p class="muted">Karaman'da kışlar sert, yazlar sıcak. Yılda ne kadar yol yaptığınıza ve nerede sürdüğünüze göre seçin.</p>
        </div>
        @php
            $rows = [['Sıcak ve kuru yol', 3, 1, 2], ['Islak zemin', 3, 2, 2], ['Kar ve buz', 0, 3, 2], ['Soğukta tutuş (+7 °C altı)', 1, 3, 2], ['Yakıt ve gürültü', 3, 2, 2], ['Yılda 2 kez değişim gerekir mi?', 'Evet', 'Evet', 'Hayır']];
            $cols = [['Yaz', 'continental'], ['Kış', 'bridgestone'], ['4 Mevsim', 'goodyear']];
        @endphp
        <div class="cmp__table" data-reveal>
            <div class="cmp__row cmp__row--head"><span></span>@foreach ($cols as [$l, $t])<span><img src="{{ asset('img/lastik/' . $t . '.webp') }}" alt="" width="90" height="90" loading="lazy"><b>{{ $l }}</b></span>@endforeach</div>
            @foreach ($rows as $r)
                <div class="cmp__row" data-reveal style="--d: {{ $loop->index }}"><span>{{ $r[0] }}</span>
                    @foreach (array_slice($r, 1) as $v)
                        <span>@if (is_int($v))<i class="cmp__dots" style="--v: {{ $v }}"><b></b><b></b><b></b></i>@else<em>{{ $v }}</em>@endif</span>
                    @endforeach
                </div>
            @endforeach
        </div>
        <p class="cmp__note">Kısa öneri: Şehir içinde yılda 15.000 km'nin altında sürüyorsanız 4 mevsim; yayla ve dağ yollarına çıkıyorsanız kış + yaz takımı.</p>
    </div>
</section>

{{-- Ebat okuma — etkileşimli --}}
<section class="sizes dark" id="ebat" data-sizes>
    <div class="wrap">
        <div class="section-head">
            <p class="eyebrow eyebrow--light">Rehber</p>
            <h2 class="h2" data-split><strong>Lastik ebadı</strong> <span class="lite">nasıl okunur?</span></h2>
            <p class="muted-light">Lastiğin yanağındaki koda dokunun; her bölümün ne anlattığını görün.</p>
        </div>
        @php
            $parts = [
                ['205', 'Genişlik', 'Lastiğin yanaktan yanağa genişliği, milimetre cinsinden.'],
                ['55', 'Yanak oranı', 'Yanak yüksekliğinin genişliğe oranı (%). 205 mm\'nin %55\'i ≈ 113 mm.'],
                ['R', 'Yapı', 'Radyal yapı. Günümüz binek lastiklerinin neredeyse tamamı radyaldir.'],
                ['16', 'Jant çapı', 'Lastiğin oturduğu jantın çapı, inç cinsinden.'],
                ['91', 'Yük endeksi', 'Lastik başına taşıma kapasitesi. 91 = 615 kg.'],
                ['V', 'Hız endeksi', 'İzin verilen en yüksek hız. V = 240 km/s, H = 210 km/s, W = 270 km/s.'],
            ];
        @endphp
        <div class="sizes__code" role="tablist" aria-label="Ebat kodu">
            @foreach ($parts as $i => $p)
                <button type="button" role="tab" data-size-part="{{ $i }}" aria-selected="{{ $i === 0 ? 'true' : 'false' }}">{{ $p[0] }}</button>@if ($i === 0)<i>/</i>@endif @if ($i === 1)<i> </i>@endif @if ($i === 3)<i> </i>@endif
            @endforeach
        </div>
        <div class="sizes__explain">
            @foreach ($parts as $i => $p)
                <div data-size-info="{{ $i }}" @if ($i) hidden @endif>
                    <strong>{{ $p[1] }}</strong>
                    <p>{{ $p[2] }}</p>
                </div>
            @endforeach
        </div>
        <div class="sizes__tips">
            <div><h3>Diş derinliği</h3><p>Yasal sınır 1,6 mm; kış lastiğinde 4 mm'nin altı performansı belirgin düşürür.</p></div>
            <div><h3>Üretim tarihi</h3><p>Yanaktaki DOT kodunun son dört hanesi hafta ve yılı gösterir: 2425 = 2025'in 24. haftası.</p></div>
            <div><h3>Basınç</h3><p>Doğru değer araç kapı direğindeki etikette yazar; ayda bir, lastikler soğukken ölçün.</p></div>
        </div>
    </div>
</section>

@include('partials.products', ['title' => 'Öne çıkan lastikler', 'items' => $featured])

@include('partials.reviews')

@include('partials.faq-quote', ['categories' => $categories])
@endsection
