{{-- Ürün kartı rafı: sürüklenebilir yatay liste + mevsim filtresi --}}
<section class="prods" data-prods>
    <div class="wrap">
        <div class="section-head section-head--split">
            <div>
                <p class="eyebrow">{{ $eyebrow ?? 'Popüler desenler' }}</p>
                <h2 class="h2" data-split>{{ $title }}</h2>
            </div>
            <div class="prods__filter" role="group" aria-label="Mevsime göre süz">
                <button type="button" class="is-on" data-prods-filter="all">Tümü</button>
                @foreach (collect($items)->pluck('season')->unique() as $k)
                    <button type="button" data-prods-filter="{{ $k }}">{{ config('site.seasons.' . $k . '.label') }}</button>
                @endforeach
            </div>
        </div>
    </div>
    <div class="prods__rail" data-rail data-cursor="Sürükle">
        @foreach ($items as $p)
            @include('partials.product-card', ['p' => $p])
        @endforeach
    </div>
    <div class="wrap prods__foot">
        <p class="prods__note">Fotoğraflar üreticilerin ürün görselleridir; fotoğrafı olmayan modellerde desen çizimi gösterilir. Her model her ebatta üretilmez; aracınıza uygun seçenekleri ve stok durumunu telefonda netleştiririz.</p>
        <div class="prods__nav">
            <button type="button" data-rail-prev aria-label="Geri">@include('partials.icon', ['n' => 'left'])</button>
            <button type="button" data-rail-next aria-label="İleri">@include('partials.icon', ['n' => 'right'])</button>
        </div>
    </div>
</section>
