@extends('layouts.app', [
    'title' => 'Lastik Markaları Karaman | Baştuğ Oto Lastik',
    'description' => "Baştuğ Oto Lastik'te {$total} lastik markası: Michelin, Bridgestone, Continental, Pirelli, Goodyear, Hankook, Lassa, Petlas ve daha fazlası. Karaman Tekmarsan Sanayi.",
])

@section('content')
@include('partials.page-hero', [
    'eyebrow' => $total . ' marka',
    'heading' => 'Bütün markalar tek adreste',
    'lead' => 'Premium dünya markalarından ekonomik seçeneklere ve yerli üretime kadar. Stok ebada göre değişir; aradığınız marka yoksa sipariş ederiz.',
    'image' => 'dis-desen',
    'crumb' => [[null, 'Markalar']],
])

@include('partials.trust')

<section class="bstar">
    <div class="wrap bstar__inner" data-reveal>
        <img class="bstar__tire" src="{{ asset('img/lastik/starmaxx.webp') }}" alt="Starmaxx Novaro ST532 lastik" width="300" height="300" loading="lazy">
        <div class="bstar__text">
            <p class="eyebrow eyebrow--light">Yetkili bayi</p>
            <h2>Karaman <strong>Starmaxx</strong> yetkili bayisi</h2>
            <p>Starmaxx'ın yaz, kış ve 4 mevsim serilerinde yetkili bayi fiyatı ve garanti. Diğer markaları da stoktan ya da siparişle sağlıyoruz.</p>
        </div>
        <a class="btn btn--light" href="{{ route('brand', 'starmaxx') }}">Starmaxx modelleri @include('partials.icon', ['n' => 'arrow'])</a>
    </div>
</section>

<section class="brandlist" data-filter>
    <div class="wrap">
        <div class="filters" role="toolbar" aria-label="Segment filtresi">
            <button type="button" class="is-on" data-filter-btn="all">Hepsi <em>{{ $total }}</em></button>
            @foreach ($groups as $key => $g)
                <button type="button" data-filter-btn="{{ $key }}">{{ $g['label'] }} <em>{{ $g['brands']->count() }}</em></button>
            @endforeach
        </div>

        <div class="bgrid">
            @foreach ($groups as $key => $g)
                @foreach ($g['brands'] as $b)
                    <a class="bcard" href="{{ route('brand', $b['slug']) }}" data-tier="{{ $key }}" data-reveal>
                        <span class="bcard__tier">{{ $g['label'] }}</span>
                        <span class="bcard__name">{{ $b['name'] }}</span>
                        <span class="bcard__country">{{ $b['country'] }}</span>
                        @if ($b['series'])
                            <span class="bcard__series">{{ implode(' · ', array_slice($b['series'], 0, 3)) }}</span>
                        @endif
                        @php $ph = collect(config('site.photos'))->first(fn ($v, $k) => str_starts_with($k, $b['slug'] . '|')); @endphp
                        @if ($ph)<img class="bcard__tire" src="{{ asset('img/lastik/' . $ph . '.webp') }}" alt="" width="160" height="160" loading="lazy">@else @include('partials.wheel') @endif
                        <span class="bcard__go">@include('partials.icon', ['n' => 'arrow'])</span>
                    </a>
                @endforeach
            @endforeach
        </div>
    </div>
</section>

@include('partials.products', ['title' => 'Öne çıkan lastikler', 'items' => $featured])

@include('partials.cta-strip', ['title' => 'Aradığınız marka listede yok mu? Sipariş edelim.', 'tire' => 'pirelli'])
@endsection
