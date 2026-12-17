@php $a = config('site.address'); @endphp
<footer class="footer">
    <div class="wrap">
        <div class="footer__top">
            <div class="footer__lead">
                <p class="eyebrow eyebrow--light">Tekmarsan Sanayi · Karaman</p>
                <h2 class="footer__title" data-split>Lastiğiniz hazır.<br><span>Sıra sizde.</span></h2>
                <div class="footer__btns">
                    <a class="btn btn--light" href="tel:{{ config('site.phone_e164') }}">@include('partials.icon', ['n' => 'phone']) {{ config('site.phone') }}</a>
                    <a class="btn btn--ghost-light" href="{{ route('contact') }}#teklif">Teklif formu @include('partials.icon', ['n' => 'arrow'])</a>
                </div>
            </div>
            <div class="footer__cols">
                <div>
                    <h3>Sayfalar</h3>
                    <a href="{{ route('tires') }}">Lastikler</a>
                    <a href="{{ route('brands') }}">Markalar</a>
                    <a href="{{ route('services') }}">Hizmetler</a>
                    <a href="{{ route('contact') }}">İletişim</a>
                </div>
                <div>
                    <h3>Lastik türleri</h3>
                    @foreach (config('site.categories') as $c)
                        <a href="{{ route('tires') }}#{{ $c['slug'] }}">{{ $c['name'] }}</a>
                    @endforeach
                </div>
                <div>
                    <h3>Ulaşım</h3>
                    <p>{{ $a['line'] }}<br>{{ $a['postal'] }} {{ $a['district'] }} / {{ $a['city'] }}</p>
                    @foreach (config('site.hours') as $h)
                        <p class="footer__hours"><span>{{ $h['days'] }}</span> {{ $h['time'] }}</p>
                    @endforeach
                    <a href="https://www.google.com/maps/dir/?api=1&destination={{ config('site.geo.lat') }},{{ config('site.geo.lng') }}" target="_blank" rel="noopener">Yol tarifi al ↗</a>
                </div>
            </div>
        </div>

        <div class="footer__brand" aria-hidden="true">BAŞTUĞ</div>

        <div class="footer__bottom">
            <span>© {{ date('Y') }} {{ config('site.name') }}. Tüm hakları saklıdır.</span>
            <span>Marka adları sahiplerine aittir; stok durumu ebada göre değişir.</span>
            <a href="{{ config('site.credit.url') }}" target="_blank" rel="noopener">{{ config('site.credit.label') }} tarafından yapılmıştır</a>
        </div>
    </div>
</footer>
