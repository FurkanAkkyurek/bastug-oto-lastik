{{-- Roadster 3D uyarlaması: kaydırdıkça üç poz değiştiren 3D lastik (public/js/tire3d.js) --}}
<section class="r3d" data-r3d aria-label="Baştuğ Oto Lastik">
    <div class="r3d__sticky">
        <div class="r3d__spot" aria-hidden="true"></div>
        <div class="r3d__outline" aria-hidden="true">BAŞTUĞ</div>
        <canvas class="r3d__canvas" data-r3d-canvas aria-hidden="true"></canvas>
        <img class="r3d__fallback" src="{{ asset('img/lastik-teker.webp') }}" alt="" fetchpriority="high">

        <p class="r3d__brand" data-r3d-intro>Baştuğ</p>
        <div class="r3d__hero" aria-hidden="true">
            <span class="r3d__giant">@foreach (mb_str_split('LASTİK') as $i => $ch)<span style="--i: {{ $i }}">{{ $ch }}</span>@endforeach</span>
        </div>

        <div class="r3d__stage r3d__stage--a" data-r3d-stage="0">
            <div class="r3d__info">
                <p class="r3d__label"><span class="status status--inline" data-status='@json(collect(config('site.hours'))->map(fn ($h) => ['d' => $h['dayset'], 'f' => $h['from'], 't' => $h['to']])->values())'><i></i><span data-status-text>Pzt–Cmt 07:00–19:30</span></span> Tekmarsan Sanayi · Karaman</p>
                <h1 class="r3d__h1">Karaman'da doğru lastik, <em>aynı gün</em> takılır.</h1>
                <p>Stoktaki ebatlarda satış, montaj ve balans tek ziyarette. {{ count(config('site.brands')) }} marka, fiyatı işe başlamadan söyleriz.</p>
            </div>
            <div class="r3d__btns">
                <a class="btn btn--red btn--xl" href="{{ route('contact') }}#teklif" data-magnetic>Fiyat teklifi al @include('partials.icon', ['n' => 'arrow'])</a>
                <a class="btn btn--dark btn--xl" href="https://www.google.com/maps/dir/?api=1&destination={{ config('site.geo.lat') }},{{ config('site.geo.lng') }}" target="_blank" rel="noopener" data-magnetic>@include('partials.icon', ['n' => 'pin']) Yol tarifi</a>
                @if (config('site.whatsapp'))
                    <a class="btn btn--line btn--xl" href="https://wa.me/{{ config('site.whatsapp') }}?text={{ rawurlencode('Merhaba, lastik fiyatı sormak istiyorum.') }}" target="_blank" rel="noopener" data-magnetic>@include('partials.icon', ['n' => 'whatsapp']) WhatsApp</a>
                @else
                    <a class="btn btn--line btn--xl" href="tel:{{ config('site.phone_e164') }}" data-magnetic>@include('partials.icon', ['n' => 'phone']) Ara</a>
                @endif
            </div>
        </div>

        <div class="r3d__stage r3d__stage--b" data-r3d-stage="1">
            <p class="r3d__kicker">205/55 R16 · 91V</p>
            <h2 class="r3d__title"><span>Yaz, kış</span><span>4 mevsim</span></h2>
            <p class="r3d__sub">Islakta kısa fren, kuruda keskin tutuş, karda güven. Hangi lastiğin size uygun olduğunu birlikte seçelim.</p>
            <dl class="r3d__stats">
                <div><dt>{{ count(config('site.brands')) }}</dt><dd>marka</dd></div>
                <div><dt>+7 °C</dt><dd>mevsim eşiği</dd></div>
                <div><dt>1,6 mm</dt><dd>yasal diş sınırı</dd></div>
            </dl>
        </div>

        <div class="r3d__stage r3d__stage--c" data-r3d-stage="2">
            <div class="r3d__head">
                <p class="r3d__kicker">Diş deseninden yanağa</p>
                <h2 class="r3d__title r3d__title--center">Her açıdan kontrol</h2>
            </div>
            @php
                $checks = [
                    ['tire', 'Diş derinliği', 'Yasal sınır 1,6 mm. Kış lastiğinde 4 mm altı tutuşu belirgin düşürür.'],
                    ['patch', 'Yanak', 'Çatlak, şişlik ya da kesik varsa lastik güvenli değildir.'],
                    ['clock', 'Üretim tarihi', 'DOT kodunun son dört hanesi hafta ve yılı gösterir.'],
                    ['balance', 'Balans', 'Direksiyonda titreme, balansın bozulduğunu gösterir.'],
                    ['align', 'Rot', 'Tek taraftan yiyen lastik rot ayarı ister.'],
                    ['box', 'Basınç', 'Doğru değer kapı direğindeki etikette yazar.'],
                ];
            @endphp
            <ul class="r3d__cards">
                @foreach ($checks as $i => [$icon, $t, $d])
                    <li class="r3d__card" style="--i: {{ $i }}">
                        <span class="r3d__icon">@include('partials.icon', ['n' => $icon])</span>
                        <strong>{{ $t }}</strong>
                        <span>{{ $d }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        <ol class="r3d__steps" aria-hidden="true">
            <li data-r3d-dot="0"><span>01</span> Lastik</li>
            <li data-r3d-dot="1"><span>02</span> Mevsim</li>
            <li data-r3d-dot="2"><span>03</span> Kontrol</li>
        </ol>
    </div>
</section>
