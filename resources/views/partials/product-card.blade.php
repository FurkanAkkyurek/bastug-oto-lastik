@php
    $se = config('site.seasons.' . $p['season']);
    $wa = config('site.whatsapp');
    $q = http_build_query(['marka' => $p['brand'], 'model' => $p['model'], 'tur' => $se['cat']]);
    $waText = rawurlencode("Merhaba, {$p['brand']} {$p['model']} ({$se['label']}) lastik fiyatı sormak istiyorum. Ebadım: ");
    $photo = config('site.photos.' . $p['slug'] . '|' . $p['model']);
@endphp
<article @class(['prod', 'prod--photo' => $photo]) data-season="{{ $p['season'] }}" data-tilt="6">
    <div class="prod__media">
        <span class="prod__season prod__season--{{ $p['season'] }}">{{ $se['label'] }}</span>
        @if ($photo)
            <img class="prod__photo" src="{{ asset('img/lastik/' . $photo . '.webp') }}" alt="{{ $p['brand'] }} {{ $p['model'] }} lastik" loading="lazy" width="700" height="700">
        @else
        <img src="{{ asset('img/' . $se['img'] . '-500.webp') }}" srcset="{{ asset('img/' . $se['img'] . '-500.webp') }} 500w, {{ asset('img/' . $se['img'] . '.webp') }} 1000w" sizes="(max-width: 700px) 70vw, 300px" alt="{{ $se['label'] }} lastik deseni çizimi" loading="lazy" width="500" height="500">
        @endif
    </div>
    <div class="prod__body">
        <a class="prod__brand" href="{{ route('brand', $p['slug']) }}">{{ $p['brand'] }}</a>
        <h3 class="prod__name">{{ $p['model'] }}</h3>
        <p class="prod__meta">{{ $se['cat'] }} · Ebada göre fiyat</p>
        <div class="prod__btns">
            <a class="btn btn--dark btn--sm" href="{{ route('contact') }}?{{ $q }}#teklif">Fiyat sor</a>
            @if ($wa)<a class="btn btn--line btn--sm btn--icon" href="https://wa.me/{{ $wa }}?text={{ $waText }}" target="_blank" rel="noopener" aria-label="{{ $p['brand'] }} {{ $p['model'] }} için WhatsApp'tan sor">@include('partials.icon', ['n' => 'whatsapp'])</a>@endif
        </div>
    </div>
</article>
