@php $a = config('site.address'); $g = config('site.geo'); $ll = $g['lat'].','.$g['lng']; $q = rawurlencode(config('site.name').' Karaman'); @endphp
<section class="location" id="konum">
    <div class="wrap location__grid">
        <div class="location__card" data-reveal>
            <p class="eyebrow">Bizi bulun</p>
            <h2 class="h2" data-split>Tekmarsan Sanayi'deyiz</h2>
            <ul class="location__list">
                <li>@include('partials.icon', ['n' => 'pin'])<span>{{ $a['line'] }}<br>{{ $a['postal'] }} {{ $a['district'] }} / {{ $a['city'] }}</span></li>
                <li>@include('partials.icon', ['n' => 'phone'])<a href="tel:{{ config('site.phone_e164') }}">{{ config('site.phone') }}</a></li>
                <li>@include('partials.icon', ['n' => 'clock'])<span>@foreach (config('site.hours') as $h){{ $h['days'] }}: {{ $h['time'] }}@if (! $loop->last)<br>@endif @endforeach</span></li>
            </ul>
            <div class="location__access">
                <p class="location__h">Nasıl gelinir?</p>
                <ol>@foreach (config('site.access') as $t)<li>{{ $t }}</li>@endforeach</ol>
            </div>
            <div class="location__btns">
                <a class="btn btn--red" data-magnetic href="https://www.google.com/maps/dir/?api=1&destination={{ $ll }}" target="_blank" rel="noopener">Yol tarifi @include('partials.icon', ['n' => 'arrow'])</a>
                <a class="btn btn--line" href="tel:{{ config('site.phone_e164') }}">Ara</a>
            </div>
        </div>
        <div class="location__map" data-reveal>
            <iframe title="{{ config('site.name') }} harita konumu" src="https://maps.google.com/maps?q={{ $q }}&ll={{ $ll }}&z=16&hl=tr&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
            <a class="location__open" href="{{ config('site.google.url') }}" target="_blank" rel="noopener">@include('partials.icon', ['n' => 'pin']) Google Haritalar'da aç</a>
        </div>
    </div>
</section>
