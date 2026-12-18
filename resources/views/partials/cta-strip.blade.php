{{-- Sayfa sonu kısa çağrı şeridi --}}
<section class="cstrip">
    <div class="wrap cstrip__inner" data-reveal>
        <div class="cstrip__wheel" aria-hidden="true"><img src="{{ asset('img/lastik/' . ($tire ?? 'continental') . '.webp') }}" alt="" width="140" height="140" loading="lazy"></div>
        <div class="cstrip__text">
            <h2>{{ $title ?? 'Ebadınızı söyleyin, fiyatı hemen verelim.' }}</h2>
            <p>{{ $text ?? 'Telefonla, WhatsApp\'tan ya da formla. Stoktaysa aynı gün takarız.' }}</p>
        </div>
        <div class="cstrip__btns">
            <a class="btn btn--red" href="{{ route('contact') }}#teklif" data-magnetic>Teklif al @include('partials.icon', ['n' => 'arrow'])</a>
            <a class="btn btn--ghost-light" href="https://wa.me/{{ config('site.whatsapp') }}" target="_blank" rel="noopener">@include('partials.icon', ['n' => 'whatsapp']) WhatsApp</a>
            <a class="btn btn--ghost-light" href="tel:{{ config('site.phone_e164') }}">@include('partials.icon', ['n' => 'phone']) Ara</a>
        </div>
    </div>
</section>
