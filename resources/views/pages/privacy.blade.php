@extends('layouts.app', [
    'title' => 'KVKK Aydınlatma Metni | Baştuğ Oto Lastik',
    'description' => 'Baştuğ Oto Lastik teklif formu ve iletişim kanalları için 6698 sayılı KVKK kapsamında aydınlatma metni.',
])

@section('content')
@include('partials.page-hero', [
    'eyebrow' => 'Yasal',
    'heading' => 'KVKK aydınlatma metni',
    'lead' => 'Teklif formu ve iletişim kanallarında paylaştığınız kişisel veriler hakkında bilgilendirme.',
    'image' => 'dukkan-ic',
    'crumb' => [[null, 'KVKK']],
])

<section class="legal">
    <div class="wrap legal__wrap">
        {{-- Taslak metindir: yayından önce işletme ve hukuk danışmanı tarafından gözden geçirilmelidir. --}}
        <h2>1. Veri sorumlusu</h2>
        <p>6698 sayılı Kişisel Verilerin Korunması Kanunu ("KVKK") uyarınca veri sorumlusu {{ config('site.name') }}'tir. Adres: {{ config('site.address.line') }}, {{ config('site.address.postal') }} {{ config('site.address.district') }} / {{ config('site.address.city') }}. Telefon: {{ config('site.phone') }}@if (config('site.email')) · E-posta: {{ config('site.email') }}@endif.</p>

        <h2>2. İşlenen kişisel veriler</h2>
        <p>Teklif formunda paylaştığınız ad soyad ve telefon numarası; isteğe bağlı olarak araç bilgisi, lastik ebadı, marka-model tercihi ve not alanına yazdığınız bilgiler. Bize telefonla ya da WhatsApp üzerinden ulaştığınızda paylaştığınız bilgiler de aynı amaçla işlenir.</p>

        <h2>3. İşleme amacı ve hukuki sebep</h2>
        <p>Verileriniz yalnızca talebinize dönüş yapmak, size fiyat ve stok bilgisi vermek ve randevu planlamak amacıyla işlenir. Hukuki sebep, KVKK m. 5/2-c (bir sözleşmenin kurulmasıyla doğrudan ilgili olması) ve m. 5/2-f (ilgili kişinin temel hak ve özgürlüklerine zarar vermemek kaydıyla meşru menfaat) hükümleridir. Verileriniz pazarlama amacıyla kullanılmaz.</p>

        <h2>4. Toplama yöntemi</h2>
        <p>Veriler, internet sitemizdeki teklif formu, telefon ve mesajlaşma kanalları aracılığıyla elektronik ortamda toplanır. Form, talebi işletmenin e-posta adresine iletir; site bir veritabanında kişisel veri saklamaz.</p>

        <h2>5. Aktarım</h2>
        <p>Verileriniz üçüncü kişilerle paylaşılmaz. E-postanın iletilmesi için kullanılan barındırma ve e-posta hizmet sağlayıcıları yalnızca teknik olarak aracılık eder. Kanunen yetkili kurumların talebi saklıdır.</p>

        <h2>6. Saklama süresi</h2>
        <p>Talep e-postaları, talebiniz sonuçlandıktan sonra makul bir süre (en fazla 1 yıl) saklanır ve ardından silinir.</p>

        <h2>7. Haklarınız</h2>
        <p>KVKK m. 11 uyarınca verilerinizin işlenip işlenmediğini öğrenme, bilgi talep etme, düzeltilmesini veya silinmesini isteme ve itiraz etme haklarına sahipsiniz. Başvurularınızı yukarıdaki adrese yazılı olarak ya da {{ config('site.phone') }} numarasından bize ulaşarak iletebilirsiniz.</p>

        <h2>8. Çerezler</h2>
        <p>Sitemiz reklam ya da takip çerezi kullanmaz. Formun güvenli çalışması için zorunlu oturum çerezi kullanılır. Harita bölümünde Google Haritalar gösterildiğinde Google'ın kendi çerez politikası geçerlidir.</p>

        <p class="legal__date">Son güncelleme: 18.12.2026</p>
    </div>
</section>
@endsection
