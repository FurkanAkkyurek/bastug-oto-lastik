@extends('layouts.app', [
    'title' => 'Lastik Markaları Karaman | Michelin, Bridgestone, Continental, Lassa, Petlas | Baştuğ',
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
                        @include('partials.wheel')
                        <span class="bcard__go">@include('partials.icon', ['n' => 'arrow'])</span>
                    </a>
                @endforeach
            @endforeach
        </div>
    </div>
</section>

<section class="cta-band dark">
    <div class="wrap cta-band__inner">
        <h2 class="h2" data-split>Listede yok mu? Sipariş edelim.</h2>
        <a class="btn btn--light" href="{{ route('contact') }}#teklif">Teklif iste @include('partials.icon', ['n' => 'arrow'])</a>
    </div>
</section>
@endsection
