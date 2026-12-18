@php $a = config('site.address'); $g = config('site.geo'); $ll = $g['lat'].','.$g['lng']; $q = rawurlencode(config('site.name').' Karaman'); @endphp
<section class="loc" id="konum">
    <div class="wrap">
        <div class="loc__head">
            <div>
                <p class="eyebrow">Bizi bulun</p>
                <h2 class="h2" data-split>Tekmarsan <span class="lite">Sanayi'deyiz</span></h2>
            </div>
            <span class="status status--big" data-status='@json(collect(config('site.hours'))->map(fn ($h) => ['d' => $h['dayset'], 'f' => $h['from'], 't' => $h['to']])->values())'><i></i><span data-status-text>Pzt–Cmt 07:00–19:30</span></span>
        </div>
        <div class="loc__stage" data-reveal>
            <div class="loc__map">
                <iframe title="{{ config('site.name') }} harita konumu" src="https://maps.google.com/maps?q={{ $q }}&ll={{ $ll }}&z=15&hl=tr&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
            </div>
            <div class="loc__card">
                <div class="loc__photo">
                    @include('partials.photo', ['name' => 'dukkan-on', 'alt' => 'Baştuğ Oto Lastik dükkân cephesi', 'sizes' => '360px'])
                    <a class="loc__rating" href="{{ config('site.google.url') }}" target="_blank" rel="noopener">@include('partials.icon', ['n' => 'google'])<strong>{{ config('site.google.rating') }}</strong><span class="stars">@for ($s = 0; $s < 5; $s++)@include('partials.icon', ['n' => 'star'])@endfor</span><small>{{ config('site.google.reviews') }}</small></a>
                </div>
                <ul class="loc__list">
                    <li>@include('partials.icon', ['n' => 'pin'])<span><strong>Adres</strong>{{ $a['line'] }}, {{ $a['postal'] }} {{ $a['district'] }} / {{ $a['city'] }}</span></li>
                    <li>@include('partials.icon', ['n' => 'clock'])<span><strong>Saatler</strong>@foreach (config('site.hours') as $h){{ $h['days'] }}: {{ $h['time'] }}@if (! $loop->last) · @endif @endforeach</span></li>
                    <li>@include('partials.icon', ['n' => 'car'])<span><strong>Nasıl gelinir?</strong>{{ config('site.access')[0] }}</span></li>
                </ul>
                <div class="loc__btns">
                    <a class="btn btn--red" data-magnetic href="https://www.google.com/maps/dir/?api=1&destination={{ $ll }}" target="_blank" rel="noopener">@include('partials.icon', ['n' => 'pin']) Yol tarifi</a>
                    <a class="btn btn--line" href="tel:{{ config('site.phone_e164') }}">@include('partials.icon', ['n' => 'phone']) Ara</a>
                    <a class="btn btn--line" href="https://wa.me/{{ config('site.whatsapp') }}" target="_blank" rel="noopener" aria-label="WhatsApp">@include('partials.icon', ['n' => 'whatsapp'])</a>
                </div>
                <p class="loc__code">Plus Code <b>57MC+WJ</b> Karaman</p>
            </div>
        </div>
    </div>
</section>
