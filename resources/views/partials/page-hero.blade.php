<section class="phero" data-phero>
    <div class="phero__media" data-phero-media>
        @include('partials.photo', ['name' => $image, 'alt' => '', 'loading' => 'eager'])
    </div>
    <div class="phero__shade" aria-hidden="true"></div>
    <div class="wrap phero__inner">
        @isset($crumb)
            <nav class="crumbs" aria-label="Sayfa yolu" data-hero-fade><a href="{{ route('home') }}">Ana Sayfa</a>@foreach ($crumb as [$u, $l]) <span>/</span> @if ($u)<a href="{{ $u }}">{{ $l }}</a>@else<span aria-current="page">{{ $l }}</span>@endif @endforeach</nav>
        @endisset
        <div class="phero__row">
            <h1 class="phero__title {{ $titleClass ?? '' }}" data-split>{{ $heading }}</h1>
            <div class="phero__side" data-hero-fade>
                @isset($eyebrow)<p class="phero__eyebrow">{{ $eyebrow }}</p>@endisset
                @isset($lead)<p class="phero__lead">{{ $lead }}</p>@endisset
                @isset($actions)<div class="hero__btns">{!! $actions !!}</div>@endisset
            </div>
        </div>
    </div>
</section>
