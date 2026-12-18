@php
    $widths = [135, 145, 155, 165, 175, 185, 195, 205, 215, 225, 235, 245, 255, 265, 275, 285, 295, 305, 315, 325];
    $ratios = [25, 30, 35, 40, 45, 50, 55, 60, 65, 70, 75, 80, 85];
    $rims = range(13, 22);
    // URL'den ön doldurma: ?ebat=205/55 R16&tur=…&marka=…&model=…
    preg_match('#(\d{3})\s*/\s*(\d{2})\s*R?\s*(\d{2})#i', (string) request('ebat'), $em);
    $w0 = old('width', $em[1] ?? '205');
    $r0 = old('ratio', $em[2] ?? '55');
    $j0 = old('rim', $em[3] ?? '16');
    $selType = old('season', request('tur'));
    $selBrand = old('brand', request('marka'));
    $selModel = old('model', request('model'));
    $note0 = old('note', request('not') ? request('not') . ' için bilgi almak istiyorum.' : '');
    $prefs = $selType || $selBrand || $selModel || $note0;
    $wa = config('site.whatsapp');
@endphp
<form class="qform" id="teklif" method="POST" action="{{ route('quote') }}" data-quote data-wa="{{ $wa }}" novalidate>
    @csrf

    @if (session('quote_ok'))
        <div class="qform__ok" role="status">Talebiniz bize ulaştı. Çalışma saatlerinde en kısa sürede sizi arıyoruz.</div>
    @elseif (session('quote_error'))
        <div class="qform__err" role="alert">Şu an gönderilemedi. Lütfen bizi <a href="tel:{{ config('site.phone_e164') }}">{{ config('site.phone') }}</a> numarasından arayın.</div>
    @endif
    @if ($errors->any())
        <div class="qform__err" role="alert">{{ $errors->first() }}</div>
    @endif

    <div class="qform__steps" aria-hidden="true"><span class="is-on">1 Ebat</span><span>2 İletişim</span><span>3 Gönder</span></div>

    <div class="qform__size" role="group" aria-labelledby="ebat-baslik" data-size-block @if (old('unknown')) hidden @endif>
        <p class="qform__legend" id="ebat-baslik">Lastik ebadı</p>
        <label><span>Genişlik</span>
            <select name="width">@foreach ($widths as $w)<option @selected($w0 == $w)>{{ $w }}</option>@endforeach</select>
        </label>
        <i>/</i>
        <label><span>Oran</span>
            <select name="ratio">@foreach ($ratios as $r)<option @selected($r0 == $r)>{{ $r }}</option>@endforeach</select>
        </label>
        <i>R</i>
        <label><span>Jant</span>
            <select name="rim">@foreach ($rims as $r)<option @selected($j0 == $r)>{{ $r }}</option>@endforeach</select>
        </label>
    </div>

    <label class="qform__check">
        <input type="checkbox" name="unknown" value="1" data-unknown @checked(old('unknown'))>
        <span>Ebadımı bilmiyorum</span>
    </label>
    <label class="qform__car" data-car-block @unless (old('unknown')) hidden @endunless>
        <span>Araç marka, model ve yılı</span>
        <input name="car" value="{{ old('car') }}" maxlength="80" placeholder="Ör. Fiat Egea 2021">
        <small>Aracınıza uygun ebadı biz buluruz. İsterseniz lastiğin yanağının fotoğrafını çekip gelin.</small>
    </label>

    <div class="qform__row">
        <label><span>Ad soyad</span><input name="name" value="{{ old('name') }}" required maxlength="80" autocomplete="name"></label>
        <label><span>Telefon</span><input name="phone" value="{{ old('phone') }}" required maxlength="25" inputmode="tel" autocomplete="tel" placeholder="05xx xxx xx xx"></label>
    </div>

    <details class="qform__more" @if ($prefs) open @endif>
        <summary>Tercih ekle <em>(isteğe bağlı: tür, marka, adet, not)</em></summary>
        <div class="qform__row qform__row--3">
            <label><span>Lastik türü</span>
                <select name="season">
                    <option value="">Fark etmez</option>
                    @foreach ($categories as $c)<option @selected($selType === $c['name'])>{{ $c['name'] }}</option>@endforeach
                </select>
            </label>
            <label><span>Marka</span>
                <select name="brand">
                    <option value="">Fark etmez</option>
                    @foreach ($brands as $b)<option @selected($selBrand === $b['name'])>{{ $b['name'] }}</option>@endforeach
                </select>
            </label>
            <label class="qform__qty"><span>Adet</span>
                <select name="qty">@foreach ([4, 2, 1, 3, 5, 6] as $q)<option @selected(old('qty', 4) == $q)>{{ $q }}</option>@endforeach</select>
            </label>
        </div>
        <label><span>Model</span><input name="model" value="{{ $selModel }}" maxlength="60" placeholder="Ör. Primacy 4+"></label>
        <label><span>Not</span><textarea name="note" rows="2" maxlength="600" placeholder="Montaj saati, eski lastiğin durumu…">{{ $note0 }}</textarea></label>
    </details>

    <label class="hp" aria-hidden="true">Web sitesi<input name="website" tabindex="-1" autocomplete="off"></label>

    <label class="qform__check qform__kvkk">
        <input type="checkbox" name="kvkk" value="1" required @checked(old('kvkk'))>
        <span><a href="{{ route('privacy') }}" target="_blank">KVKK aydınlatma metnini</a> okudum; bilgilerimin bana dönüş yapılması için kullanılmasını kabul ediyorum.</span>
    </label>

    <div class="qform__foot">
        <button class="btn btn--red" type="submit" data-magnetic>Teklif iste @include('partials.icon', ['n' => 'arrow'])</button>
        @if ($wa)<button class="btn btn--line" type="button" data-wa-send>@include('partials.icon', ['n' => 'whatsapp']) WhatsApp ile gönder</button>@endif
        <small>Ya da hemen arayın: <a href="tel:{{ config('site.phone_e164') }}">{{ config('site.phone') }}</a></small>
    </div>
</form>
