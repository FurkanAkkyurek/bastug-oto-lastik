{{-- Dekupe lastik fotoğrafı (dönen) --}}
<span class="wheel {{ $class ?? '' }}" aria-hidden="true"><img src="{{ asset('img/lastik-teker.webp') }}" alt="" width="1100" height="1100" @if (! empty($eager)) fetchpriority="high" @else loading="lazy" @endif decoding="async"></span>
