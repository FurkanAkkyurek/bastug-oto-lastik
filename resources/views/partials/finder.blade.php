@php
    $widths = [155, 165, 175, 185, 195, 205, 215, 225, 235, 245, 255, 265, 275];
    $ratios = [35, 40, 45, 50, 55, 60, 65, 70, 75, 80];
    $rims = range(13, 21);
    $wa = config('site.whatsapp');
@endphp
{{-- Lastik bulucu: ebatla ya da araçla --}}
<section class="finder" id="lastik-bul" data-finder data-cars='@json(config('site.cars'))' data-wa="{{ $wa }}" data-contact="{{ route('contact') }}">
    <div class="wrap finder__grid">
        <div class="finder__visual" aria-hidden="true">
            <div class="finder__tire" data-finder-tire>
                <img src="{{ asset('img/lastik/continental.webp') }}" alt="" width="700" height="700" loading="lazy" data-finder-img>
            </div>
            <p class="finder__model" data-finder-model>Örnek: Continental PremiumContact 7</p>
            <p class="finder__code" data-finder-code><span>205</span>/<span>55</span> R<span>16</span></p>
        </div>

        <div class="finder__panel">
            <p class="eyebrow">Lastik bulucu</p>
            <h2 class="h2" data-split>Lastiğinizi<br>30 saniyede bulun</h2>

            <div class="finder__tabs" role="tablist" aria-label="Arama yöntemi">
                <button type="button" role="tab" aria-selected="true" aria-controls="fb-ebat" data-finder-tab="ebat">@include('partials.icon', ['n' => 'search']) Ebatla</button>
                <button type="button" role="tab" aria-selected="false" aria-controls="fb-arac" data-finder-tab="arac">@include('partials.icon', ['n' => 'car']) Araçla</button>
            </div>

            <div class="finder__pane" id="fb-ebat" role="tabpanel" data-finder-pane="ebat">
                <div class="finder__size">
                    <label><span>Genişlik</span><select data-f="w">@foreach ($widths as $w)<option @selected($w == 205)>{{ $w }}</option>@endforeach</select></label>
                    <i>/</i>
                    <label><span>Oran</span><select data-f="r">@foreach ($ratios as $r)<option @selected($r == 55)>{{ $r }}</option>@endforeach</select></label>
                    <i>R</i>
                    <label><span>Jant</span><select data-f="j">@foreach ($rims as $r)<option @selected($r == 16)>{{ $r }}</option>@endforeach</select></label>
                </div>
                <button type="button" class="finder__unknown" data-finder-tab="arac">Ebadımı bilmiyorum → araçla bul</button>
            </div>

            <div class="finder__pane" id="fb-arac" role="tabpanel" data-finder-pane="arac" hidden>
                <div class="finder__car">
                    <label><span>Marka</span><select data-f="make"><option value="">Seçin</option>@foreach (array_keys(config('site.cars')) as $m)<option>{{ $m }}</option>@endforeach</select></label>
                    <label><span>Model</span><select data-f="model" disabled><option value="">Önce marka</option></select></label>
                </div>
                <div class="finder__chips" data-finder-chips></div>
                <p class="finder__hint">Ebatlar aracın fabrika çıkışı seçenekleridir; kesin ölçü kapı kenarındaki etikette ya da lastiğin yanağında yazar. Aracınız listede yoksa <a href="tel:{{ config('site.phone_e164') }}">bizi arayın</a>.</p>
            </div>

            <div class="finder__season" role="group" aria-label="Mevsim">
                @foreach (['yaz' => ['Yaz', 'continental', 'Continental PremiumContact 7', 'sun'], 'kis' => ['Kış', 'bridgestone', 'Bridgestone Blizzak LM005', 'snow'], '4m' => ['4 Mevsim', 'goodyear', 'Goodyear Vector 4Seasons Gen-3', 'leaf']] as $k => [$l, $img, $mdl, $ic])
                    <button type="button" data-f-season="{{ $k }}" data-img="{{ asset('img/lastik/' . $img . '.webp') }}" data-model="Örnek: {{ $mdl }}" @class(['is-on' => $k === 'yaz'])><i class="finder__sico finder__sico--{{ $k }}" aria-hidden="true"></i>{{ $l }}</button>
                @endforeach
            </div>

            <div class="finder__result" aria-live="polite">
                <p><strong data-finder-size>205/55 R16</strong> <span data-finder-season>yaz lastiği</span> için stok ve fiyatı hemen söyleyelim.</p>
                <div class="finder__btns">
                    <a class="btn btn--red" href="{{ route('contact') }}#teklif" data-finder-go data-magnetic>Bu ebat için fiyat al @include('partials.icon', ['n' => 'arrow'])</a>
                    @if ($wa)<a class="btn btn--line" href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener" data-finder-wa>@include('partials.icon', ['n' => 'whatsapp']) WhatsApp'tan sor</a>@else<a class="btn btn--line" href="tel:{{ config('site.phone_e164') }}">@include('partials.icon', ['n' => 'phone']) Ara, soralım</a>@endif
                </div>
            </div>
        </div>
    </div>
</section>
