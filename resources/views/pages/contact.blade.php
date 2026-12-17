@extends('layouts.app', [
    'title' => 'İletişim ve Teklif | Baştuğ Oto Lastik Karaman',
    'description' => 'Baştuğ Oto Lastik iletişim: ' . config('site.phone') . '. Tekmarsan Sanayi Sitesi, Hamidiye, Karaman. Lastik teklif formu ve yol tarifi.',
])

@section('content')
@include('partials.page-hero', [
    'eyebrow' => 'İletişim',
    'heading' => 'Arayın, yazın, uğrayın',
    'lead' => config('site.address.line') . ', ' . config('site.address.city') . ' · ' . config('site.phone'),
    'image' => 'dukkan-raf',
    'crumb' => [[null, 'İletişim']],
])

<section class="contact-cards">
    <div class="wrap contact-cards__grid">
        <a class="ccard" href="tel:{{ config('site.phone_e164') }}" data-reveal>
            @include('partials.icon', ['n' => 'phone'])<small>Telefon</small><strong>{{ config('site.phone') }}</strong>
        </a>
        @if (config('site.whatsapp'))
            <a class="ccard" href="https://wa.me/{{ config('site.whatsapp') }}" target="_blank" rel="noopener" data-reveal>
                @include('partials.icon', ['n' => 'whatsapp'])<small>WhatsApp</small><strong>Mesaj gönderin</strong>
            </a>
        @endif
        <a class="ccard" href="https://www.google.com/maps/dir/?api=1&destination={{ config('site.geo.lat') }},{{ config('site.geo.lng') }}" target="_blank" rel="noopener" data-reveal>
            @include('partials.icon', ['n' => 'pin'])<small>Adres</small><strong>Tekmarsan Sanayi Sitesi</strong>
        </a>
        <div class="ccard" data-reveal>
            @include('partials.icon', ['n' => 'clock'])<small>Çalışma saatleri</small>
            <strong>@foreach (config('site.hours') as $h){{ $h['days'] }}: {{ $h['time'] }}@if (! $loop->last)<br>@endif @endforeach</strong>
        </div>
    </div>
</section>

<section class="quote">
    <div class="wrap quote__grid">
        <div class="quote__intro">
            <p class="eyebrow">Teklif formu</p>
            <h2 class="h2" data-split>Lastik teklifi alın</h2>
            <p class="muted">Ebat, tür ve marka tercihinizi bırakın; stok ve fiyat bilgisiyle sizi arayalım.</p>
        </div>
        @include('partials.quote-form', ['categories' => $categories, 'brands' => $brands])
    </div>
</section>

@include('partials.location')
@endsection
