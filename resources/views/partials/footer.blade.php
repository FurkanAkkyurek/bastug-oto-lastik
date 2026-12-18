@php
    $a = config('site.address');
    $g = config('site.geo');
    $dir = 'https://www.google.com/maps/dir/?api=1&destination=' . $g['lat'] . ',' . $g['lng'];
    $wa = config('site.whatsapp');
@endphp
<footer class="footer footer--compact">
    <div class="wrap">
        <div class="footer__top">
            <div class="footer__lead">
                <a class="logo logo--light" href="{{ route('home') }}" aria-label="{{ config('site.name') }} ana sayfa">
                    <span class="logo__mark">@include('partials.icon', ['n' => 'logo'])</span>
                    <span class="logo__text"><strong>Baştuğ</strong><small>Oto Lastik</small></span>
                </a>
                <p>2002'den beri Karaman'da lastik satışı, montaj, balans ve tamir. Starmaxx yetkili bayisi.</p>
                <div class="footer__btns">
                    <a class="btn btn--light btn--sm" href="tel:{{ config('site.phone_e164') }}">@include('partials.icon', ['n' => 'phone']) {{ config('site.phone') }}</a>
                    @if ($wa)<a class="btn btn--ghost-light btn--sm" href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener">@include('partials.icon', ['n' => 'whatsapp']) WhatsApp</a>@endif
                    <a class="btn btn--ghost-light btn--sm" href="{{ $dir }}" target="_blank" rel="noopener">@include('partials.icon', ['n' => 'pin']) Yol tarifi</a>
                </div>
            </div>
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
                @foreach (array_slice(config('site.brands'), 0, 5) as $b)
                    <a class="ulink" href="{{ route('brand', $b['slug']) }}">{{ $b['name'] }}</a>
                @endforeach
                <a class="ulink" href="{{ route('brand', 'starmaxx') }}">Starmaxx</a>
            </div>
            <div class="footer__col footer__col--card">
                <h3>Ulaşım</h3>
                <p>{{ $a['line'] }}<br>{{ $a['postal'] }} {{ $a['district'] }} / {{ $a['city'] }}</p>
                <p class="footer__hours">@foreach (config('site.hours') as $h)<span>{{ $h['days'] }}</span> {{ $h['time'] }}@if (! $loop->last)<br>@endif @endforeach</p>
                <a class="footer__rating" href="{{ config('site.google.url') }}" target="_blank" rel="noopener">
                    @include('partials.icon', ['n' => 'google'])
                    <strong>{{ config('site.google.rating') }}</strong>
                    <span class="stars">@for ($s = 0; $s < 5; $s++)@include('partials.icon', ['n' => 'star'])@endfor</span>
                    <small>{{ config('site.google.reviews') }} yorum</small>
                </a>
            </div>
        </div>

        <div class="footer__bottom">
            <span>© {{ date('Y') }} {{ config('site.name') }}</span>
            <a class="ulink" href="{{ route('privacy') }}">KVKK aydınlatma metni</a>
            <span>Marka adları sahiplerine aittir. Stok durumu ebada göre değişir.</span>
            <a class="ulink" href="{{ config('site.credit.url') }}" target="_blank" rel="noopener">{{ config('site.credit.label') }} tarafından yapılmıştır</a>
        </div>
    </div>
</footer>
