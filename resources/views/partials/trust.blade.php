{{-- Güven şeridi: sayfa başlıklarının altında kısa kanıtlar --}}
<section class="trust" aria-label="Neden Baştuğ">
    <div class="wrap trust__grid">
        @foreach (config('site.trust') as $i => $t)
            <div class="trust__item" data-reveal style="--d: {{ $i }}">
                <strong><span @if ((float) str_replace(',', '.', $t['n']) < 1000) data-countup="{{ $t['n'] }}" @endif>{{ $t['n'] }}</span>@if ($t['u'])<em>{{ $t['u'] }}</em>@endif</strong>
                <span>{{ $t['t'] }}</span>
            </div>
        @endforeach
        <a class="trust__item trust__item--badge" href="{{ route('brand', 'starmaxx') }}" data-reveal style="--d: 4">
            <img src="{{ asset('img/lastik/starmaxx.webp') }}" alt="" width="64" height="64" loading="lazy">
            <span><b>Starmaxx</b> yetkili bayisi</span>
        </a>
    </div>
</section>
