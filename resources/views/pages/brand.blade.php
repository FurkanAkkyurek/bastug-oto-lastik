@extends('layouts.app', [
    'title' => "Karaman {$brand['name']} Lastik | Baştuğ Oto Lastik",
    'description' => "Karaman'da {$brand['name']} lastik: yaz, kış, 4 mevsim ve SUV modelleri. Fiyat, stok ve montaj için Baştuğ Oto Lastik, Tekmarsan Sanayi.",
])

@section('content')
@include('partials.page-hero', [
    'eyebrow' => $tier . ' · ' . $brand['country'],
    'heading' => $brand['name'],
    'titleClass' => 'phero__title--brand',
    'lead' => $brand['name'] . " lastik modelleri Karaman'da, Baştuğ Oto Lastik'te. Montaj ve balans dahil teklif alın.",
    'image' => ['dort-mevsim-stok', 'kaliper-kirmizi', 'dis-desen', 'lastik-cesit', 'yaz-yol', 'garaj-lastik', 'usta-lastik'][crc32($brand['slug']) % 7],
    'crumb' => [[route('brands'), 'Markalar'], [null, $brand['name']]],
    'actions' => '<a class="btn btn--light btn--sm" href="' . e(route('contact') . '?marka=' . urlencode($brand['name'])) . '#teklif">' . e($brand['name']) . ' teklifi al</a><a class="btn btn--ghost-light btn--sm" href="tel:' . e(config('site.phone_e164')) . '">' . e(config('site.phone')) . '</a>',
])

@include('partials.trust')

<section class="story">
    <div class="wrap story__grid story__grid--brand">
        <div class="story__text">
            <p class="eyebrow">Marka hakkında</p>
            <p class="fill-text" data-fill>{{ $brand['text'] }}</p>
        </div>
        <div class="bfacts" data-reveal>
            @php $ph = collect(config('site.photos'))->first(fn ($v, $k) => str_starts_with($k, $brand['slug'] . '|')); @endphp
            @if ($ph)<img class="bfacts__tire" src="{{ asset('img/lastik/' . $ph . '.webp') }}" alt="{{ $brand['name'] }} lastik" width="220" height="220" loading="lazy">@endif
            <div><small>Menşe</small><strong>{{ $brand['country'] }}</strong></div>
            <div><small>Segment</small><strong>{{ $tier }}</strong></div>
            @if ($brand['series'])
                <div class="bfacts__wide"><small>Öne çıkan seriler</small>
                    <span class="chips">@foreach ($brand['series'] as $s)<span class="chip">{{ $s }}</span>@endforeach</span>
                </div>
            @endif
            <p class="bfacts__note">Model ve ebat stoğu döneme göre değişir. Aradığınız {{ $brand['name'] }} modelini sorun; stokta yoksa sipariş ederiz.</p>
        </div>
    </div>
</section>

@if (count($models))
@include('partials.products', ['title' => $brand['name'] . ' lastik modelleri', 'eyebrow' => 'Öne çıkan desenler', 'items' => $models])
@endif

<section class="mini-cats">
    <div class="wrap">
        <div class="section-head"><p class="eyebrow">{{ $brand['name'] }} ile</p><h2 class="h2" data-split>Hangi lastiği arıyorsunuz?</h2></div>
        <div class="mini-cats__grid">
            @foreach ($categories as $c)
                <a class="mcat" href="{{ route('contact') }}?marka={{ urlencode($brand['name']) }}&tur={{ urlencode($c['name']) }}#teklif" data-reveal>
                    <span class="mcat__img">@include('partials.photo', ['name' => $c['image'], 'alt' => '', 'sizes' => '(max-width: 600px) 50vw, 20vw'])</span>
                    <strong>{{ $brand['name'] }} {{ $c['name'] }}</strong>
                    <span>{{ $c['short'] }}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

@include('partials.reviews')

@include('partials.cta-strip', ['title' => $brand['name'] . ' lastik fiyatı için ebadınızı söyleyin.', 'tire' => ($ph ?? null) ?: 'continental'])

@if ($others->isNotEmpty())
<section class="brandlist brandlist--others">
    <div class="wrap">
        <div class="section-head"><p class="eyebrow">Aynı segmentte</p><h2 class="h2" data-split>Diğer markalar</h2></div>
        <div class="bgrid bgrid--4">
            @foreach ($others as $b)
                <a class="bcard" href="{{ route('brand', $b['slug']) }}" data-reveal>
                    <span class="bcard__tier">{{ $tier }}</span>
                    <span class="bcard__name">{{ $b['name'] }}</span>
                    <span class="bcard__country">{{ $b['country'] }}</span>
                    @include('partials.wheel')
                        <span class="bcard__go">@include('partials.icon', ['n' => 'arrow'])</span>
                </a>
            @endforeach
        </div>
        <div class="brands-band__foot"><a class="btn btn--line" href="{{ route('brands') }}">Bütün markalar @include('partials.icon', ['n' => 'arrow'])</a></div>
    </div>
</section>
@endif

@include('partials.location')
@endsection
