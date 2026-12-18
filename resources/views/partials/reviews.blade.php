@php $reviews = config('site.reviews'); $half = (int) ceil(count($reviews) / 2); @endphp
<section class="reviews" id="yorumlar">
    <div class="wrap reviews__head">
        <div>
            <p class="eyebrow">Google yorumları</p>
            <h2 class="h2" data-split>Müşterilerimiz<br>ne diyor?</h2>
        </div>
        <a class="reviews__score" href="{{ config('site.google.url') }}" target="_blank" rel="noopener" data-reveal data-tilt="6">
            <span class="reviews__g">@include('partials.icon', ['n' => 'google'])</span>
            <strong data-countup="{{ config('site.google.rating') }}">{{ config('site.google.rating') }}</strong>
            <span class="stars">@for ($s = 0; $s < 5; $s++)@include('partials.icon', ['n' => 'star'])@endfor</span>
            <small>{{ config('site.google.reviews') }} yorum · Google'da gör ↗</small>
        </a>
    </div>
    @foreach ([array_slice($reviews, 0, $half), array_slice($reviews, $half)] as $row => $list)
        <div class="rmarquee {{ $row ? 'rmarquee--rev' : '' }}">
            <div class="rmarquee__track">
                @for ($k = 0; $k < 2; $k++)
                    @foreach ($list as $r)
                        <figure class="rcard" @if ($k) aria-hidden="true" @endif>
                            <span class="stars">@for ($s = 0; $s < 5; $s++)@include('partials.icon', ['n' => 'star'])@endfor</span>
                            <blockquote>{{ $r['text'] }}</blockquote>
                            <figcaption><span class="rcard__av">{{ mb_substr($r['name'], 0, 1) }}</span><strong>{{ $r['name'] }}</strong><small>{{ $r['when'] }} · Google</small></figcaption>
                        </figure>
                    @endforeach
                @endfor
            </div>
        </div>
    @endforeach
    <div class="wrap reviews__foot">
        <p>Yorumlar Google Haritalar'daki işletme profilimizden alınmıştır; isimler kısaltılmıştır.</p>
        <a class="btn btn--line btn--sm" href="{{ config('site.google.url') }}" target="_blank" rel="noopener" data-magnetic>Tüm yorumlar @include('partials.icon', ['n' => 'arrow'])</a>
    </div>
</section>
