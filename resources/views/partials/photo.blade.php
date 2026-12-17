{{-- Fotoğraf: public/img/foto/{ad}.webp (1600 px) + {ad}-800.webp --}}
<img
    src="{{ asset('img/foto/' . $name . '.webp') }}"
    srcset="{{ asset('img/foto/' . $name . '-800.webp') }} 800w, {{ asset('img/foto/' . $name . '.webp') }} 1600w"
    sizes="{{ $sizes ?? '100vw' }}"
    alt="{{ $alt ?? '' }}"
    width="1600" height="1067"
    @if (! empty($class)) class="{{ $class }}" @endif
    loading="{{ $loading ?? 'lazy' }}" decoding="async">
