@php
    $widths = [135, 145, 155, 165, 175, 185, 195, 205, 215, 225, 235, 245, 255, 265, 275, 285, 295, 305, 315, 325];
    $ratios = [25, 30, 35, 40, 45, 50, 55, 60, 65, 70, 75, 80, 85];
    $rims = range(13, 22);
    $selType = old('season', request('tur'));
    $selBrand = old('brand', request('marka'));
@endphp
<form class="qform" id="teklif" method="POST" action="{{ route('quote') }}" data-quote data-wa="{{ config('site.whatsapp') }}" novalidate>
    @csrf

    @if (session('quote_ok'))
        <div class="qform__ok" role="status">Talebiniz bize ulaştı. En kısa sürede sizi arayacağız.</div>
    @elseif (session('quote_error'))
        <div class="qform__err" role="alert">Şu an gönderilemedi. Lütfen bizi <a href="tel:{{ config('site.phone_e164') }}">{{ config('site.phone') }}</a> numarasından arayın.</div>
    @endif
    @if ($errors->any())
        <div class="qform__err" role="alert">{{ $errors->first() }}</div>
    @endif

    <div class="qform__size" role="group" aria-labelledby="ebat-baslik">
        <p class="qform__legend" id="ebat-baslik">Lastik ebadı</p>
        <label><span>Genişlik</span>
            <select name="width">
                <option value="">—</option>
                @foreach ($widths as $w)<option @selected(old('width', '205') == $w)>{{ $w }}</option>@endforeach
            </select>
        </label>
        <i>/</i>
        <label><span>Oran</span>
            <select name="ratio">
                <option value="">—</option>
                @foreach ($ratios as $r)<option @selected(old('ratio', '55') == $r)>{{ $r }}</option>@endforeach
            </select>
        </label>
        <i>R</i>
        <label><span>Jant</span>
            <select name="rim">
                <option value="">—</option>
                @foreach ($rims as $r)<option @selected(old('rim', '16') == $r)>{{ $r }}</option>@endforeach
            </select>
        </label>
    </div>

    <div class="qform__row">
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
            <select name="qty">
                @foreach ([4, 2, 1, 3, 5, 6] as $q)<option @selected(old('qty', 4) == $q)>{{ $q }}</option>@endforeach
            </select>
        </label>
    </div>

    <div class="qform__row">
        <label><span>Ad soyad</span><input name="name" value="{{ old('name') }}" required maxlength="80" autocomplete="name"></label>
        <label><span>Telefon</span><input name="phone" value="{{ old('phone') }}" required maxlength="25" inputmode="tel" autocomplete="tel" placeholder="05xx xxx xx xx"></label>
    </div>

    <label><span>Not <em>(isteğe bağlı)</em></span><textarea name="note" rows="3" maxlength="600" placeholder="Araç modeli, montaj saati, eski lastiğin durumu…">{{ old('note') }}</textarea></label>

    <label class="hp" aria-hidden="true">Web sitesi<input name="website" tabindex="-1" autocomplete="off"></label>

    <div class="qform__foot">
        <button class="btn btn--dark" type="submit">{{ config('site.whatsapp') ? 'WhatsApp ile gönder' : 'Teklif iste' }} @include('partials.icon', ['n' => 'arrow'])</button>
        <small>Bilgileriniz yalnızca size dönüş yapmak için kullanılır.</small>
    </div>
</form>
