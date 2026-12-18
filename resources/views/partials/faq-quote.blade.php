{{-- Sık sorulanlar + teklif formu: yan yana --}}
@php $categories = $categories ?? config('site.categories'); $brands = $brands ?? config('site.brands'); @endphp
<section class="fq" id="sss">
    <div class="wrap fq__grid">
        <div class="fq__faq">
            <p class="eyebrow">Sık sorulanlar</p>
            <h2 class="h2" data-split>Merak <span class="lite">edilenler</span></h2>
            <div class="faq__list">
                @foreach (config('site.faq') as $i => $f)
                    <details @if ($i === 0) open @endif><summary>{{ $f['q'] }}</summary><p>{{ $f['a'] }}</p></details>
                @endforeach
            </div>
            <p class="fq__more">Sorunuz burada yok mu? <a class="ulink" href="https://wa.me/{{ config('site.whatsapp') }}" target="_blank" rel="noopener">WhatsApp'tan yazın</a> ya da <a class="ulink" href="tel:{{ config('site.phone_e164') }}">{{ config('site.phone') }}</a></p>
        </div>
        <div class="fq__form" id="teklif-al">
            <div class="fq__head">
                <p class="eyebrow">Fiyat teklifi</p>
                <h2 class="h3">Ebadı yazın, <strong>fiyatı biz arayalım</strong></h2>
                <p class="muted">Lastiğin yanağındaki ölçüyü (ör. 205/55 R16) seçin; bilmiyorsanız aracınızı yazın.</p>
            </div>
            @include('partials.quote-form', ['categories' => $categories, 'brands' => $brands])
        </div>
    </div>
</section>
