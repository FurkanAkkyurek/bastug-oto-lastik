@php
    $a = config('site.address');
    $g = config('site.geo');
    $dir = 'https://www.google.com/maps/dir/?api=1&destination=' . $g['lat'] . ',' . $g['lng'];
    $wa = config('site.whatsapp');
@endphp
<footer class="footer" data-footer>
    <div class="footer__ticker" aria-hidden="true">
        <div class="footer__track">
            @for ($k = 0; $k < 2; $k++)
                @foreach (['Lastik satışı', 'Montaj', 'Balans', 'Rot', 'Tamir', 'Saklama'] as $t)<span>{{ $t }}</span><i>@include('partials.icon', ['n' => 'logo'])</i>@endforeach
            @endfor
        </div>
    </div>

    <div class="wrap">
        <div class="footer__cta">
            <div class="footer__lead">
                <p class="eyebrow eyebrow--light">Tekmarsan Sanayi · Karaman</p>
                <h2 class="footer__title" data-split>Lastiğiniz hazır.<br><span class="dim">Sıra sizde.</span></h2>
                <div class="footer__btns">
                    <a class="btn btn--light" href="tel:{{ config('site.phone_e164') }}" data-magnetic>@include('partials.icon', ['n' => 'phone']) {{ config('site.phone') }}</a>
                    <a class="btn btn--ghost-light" href="{{ $dir }}" target="_blank" rel="noopener" data-magnetic>@include('partials.icon', ['n' => 'pin']) Yol tarifi</a>
                    @if ($wa)<a class="btn btn--ghost-light" href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener" data-magnetic>@include('partials.icon', ['n' => 'whatsapp']) WhatsApp</a>@endif
                </div>
            </div>
            <a class="footer__orb" href="{{ route('contact') }}#teklif" data-magnetic="0.35" aria-label="Teklif al">
                <svg class="footer__ring" viewBox="0 0 200 200" aria-hidden="true">
                    <defs><path id="orb-c" d="M100,100 m-78,0 a78,78 0 1,1 156,0 a78,78 0 1,1 -156,0"/></defs>
                    <text><textPath href="#orb-c">TEKLİF AL · FİYAT SOR · TEKLİF AL · FİYAT SOR ·</textPath></text>
                </svg>
                <img src="{{ asset('img/lastik-teker.webp') }}" alt="" loading="lazy" width="200" height="200" data-footer-wheel>
                <span class="footer__orb-arrow">@include('partials.icon', ['n' => 'arrow'])</span>
            </a>
        </div>

        <div class="footer__grid">
            <div class="footer__col">
                <h3>Sayfalar</h3>
                @foreach ([['home', 'Ana Sayfa'], ['tires', 'Lastikler'], ['brands', 'Markalar'], ['services', 'Hizmetler'], ['contact', 'İletişim']] as [$r, $l])
                    <a class="ulink" href="{{ route($r) }}">{{ $l }}</a>
                @endforeach
            </div>
            <div class="footer__col">
                <h3>Lastik türleri</h3>
                @foreach (config('site.categories') as $c)
                    <a class="ulink" href="{{ route('tires') }}#{{ $c['slug'] }}">{{ $c['name'] }}</a>
                @endforeach
            </div>
            <div class="footer__col">
                <h3>Popüler markalar</h3>
                @foreach (array_slice(config('site.brands'), 0, 6) as $b)
                    <a class="ulink" href="{{ route('brand', $b['slug']) }}">{{ $b['name'] }}</a>
                @endforeach
            </div>
            <div class="footer__col footer__col--card">
                <h3>Ulaşım</h3>
                <p>{{ $a['line'] }}<br>{{ $a['postal'] }} {{ $a['district'] }} / {{ $a['city'] }}</p>
                @foreach (config('site.hours') as $h)
                    <p class="footer__hours"><span>{{ $h['days'] }}</span> {{ $h['time'] }}</p>
                @endforeach
                <span class="status status--dark" data-status='@json(collect(config('site.hours'))->map(fn ($h) => ['d' => $h['dayset'], 'f' => $h['from'], 't' => $h['to']])->values())'><i></i><span data-status-text>Çalışma saatleri</span></span>
                <a class="footer__rating" href="{{ config('site.google.url') }}" target="_blank" rel="noopener">
                    @include('partials.icon', ['n' => 'google'])
                    <strong>{{ config('site.google.rating') }}</strong>
                    <span class="stars">@for ($s = 0; $s < 5; $s++)@include('partials.icon', ['n' => 'star'])@endfor</span>
                    <small>{{ config('site.google.reviews') }} yorum</small>
                </a>
            </div>
        </div>

        <div class="footer__brand" aria-hidden="true" data-footer-brand>@foreach (mb_str_split('BAŞTUĞ') as $i => $ch)<span style="--i: {{ $i }}">{{ $ch }}</span>@endforeach</div>

        <div class="footer__bottom">
            <span>© {{ date('Y') }} {{ config('site.name') }}</span>
            <a class="ulink" href="{{ route('privacy') }}">KVKK aydınlatma metni</a>
            <span>Marka adları sahiplerine aittir. Stok durumu ebada göre değişir.</span>
            <a class="ulink" href="{{ config('site.credit.url') }}" target="_blank" rel="noopener">{{ config('site.credit.label') }} tarafından yapılmıştır</a>
            <button class="footer__up" type="button" data-totop data-magnetic aria-label="Sayfanın başına dön">@include('partials.icon', ['n' => 'up'])</button>
        </div>
    </div>
</footer>
