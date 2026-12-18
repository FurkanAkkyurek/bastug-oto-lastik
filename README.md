# karamanlastik.com — Baştuğ Oto Lastik

Laravel 13 ile yazılmış kurumsal lastikçi sitesi. Veritabanı gerektirmez; bütün içerik `config/site.php` dosyasındadır.

## Sayfalar

| Adres | İçerik |
|---|---|
| `/` | Giriş animasyonu (lastik yuvarlanarak gelir, dev "LASTİK" başlığı arkadan yükselir), kaydırdıkça dolan metin, rakamlar, marka şeridi, lastik seçici karusel, hizmetler, teklif formu, harita |
| `/lastikler` | Yaz, kış, 4 mevsim, SUV & 4x4, hafif ticari + etkileşimli "ebat nasıl okunur" rehberi |
| `/markalar` | 30 marka, segment filtresi |
| `/markalar/{marka}` | Her marka için ayrı SEO sayfası (ör. `/markalar/michelin`) |
| `/hizmetler` | Hizmetler, süreç, sık sorulan sorular |
| `/iletisim` | İletişim kartları, teklif formu, harita |
| `/sitemap.xml` | Otomatik site haritası |

## Kurulum (paylaşımlı hosting / cPanel)

1. Dosyaları sunucuya yükleyin. Alan adının kök dizini **`public/`** klasörünü göstermeli.
   (cPanel'de: Alan Adları › karamanlastik.com › Belge Kökü → `.../karamanlastik/public`)
2. Sunucuda (Terminal veya SSH):
   ```bash
   composer install --no-dev --optimize-autoloader
   cp .env.example .env
   php artisan key:generate
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
3. `storage/` ve `bootstrap/cache/` klasörleri yazılabilir olmalı (755/775).

Gereken: PHP 8.3+, Composer. Veritabanı gerekmez (oturum ve önbellek dosyada).

## Ayarlar (`.env`)

```
SITE_EMAIL=info@karamanlastik.com   # teklif formları buraya gelir
SITE_WHATSAPP=905xxxxxxxxx          # doluysa sitede WhatsApp düğmeleri görünür
SITE_GSC=                           # Google Search Console doğrulama kodu (meta etiketinin content değeri)
SITE_INSTAGRAM=
MAIL_MAILER=smtp                    # e-posta için hosting SMTP bilgileri
MAIL_HOST=mail.karamanlastik.com
MAIL_PORT=465
MAIL_USERNAME=info@karamanlastik.com
MAIL_PASSWORD=...
MAIL_SCHEME=smtps
```

`SITE_EMAIL` boşsa talepler `storage/logs/laravel.log` dosyasına yazılır.

## Google'a kayıt (Search Console)

1. https://search.google.com/search-console adresinde `karamanlastik.com` için **URL ön eki** mülkü ekleyin.
2. Doğrulama yöntemi olarak **HTML etiketi**ni seçin; `content="…"` içindeki kodu `.env` dosyasında `SITE_GSC=` satırına yazın.
3. Doğrulandıktan sonra **Site haritaları** bölümüne `sitemap.xml` girin.

## İçerik değiştirme

`config/site.php`: telefon, adres, çalışma saatleri, Google puanı, markalar, lastik türleri, hizmetler.
Değişiklikten sonra: `php artisan config:cache`

## Dosya yapısı

- `public/img/foto/` — Unsplash lisanslı fotoğraflar (1600 px + 800 px WebP); kaynaklar `KAYNAKLAR.txt`
- `public/img/lastik-teker.webp` — giriş animasyonundaki dekupe lastik (perspektifi düzeltildi)
- `app/Http/Controllers/PageController.php` — sayfalar ve site haritası
- `app/Http/Controllers/QuoteController.php` — teklif formu (e-posta / log)
- `resources/views/` — Blade şablonları (`layouts`, `partials`, `pages`, `errors`)
- `public/css/site.css`, `public/js/site.js` — derleme gerektirmeyen stil ve animasyonlar (Vite/npm gerekmez)
- `public/fonts/` — Anton ve Inter (yerel, OFL lisanslı; Google Fonts'a bağlantı yok)

## Yeni bölümler (v6)

- Ürün kartları: `config/site.php` → `models` (marka başına desenler). Görseller `public/img/urun-*.webp` (desen tipini temsil eden çizimler).
- Google yorumları: `reviews` (Google profilinden alınmış gerçek yorumlar; yenileri elle eklenir).
- Kampanya bandı: `campaign` (`active => false` ile kapatılır).
- Lastik bulucu araç listesi: `cars` (yaklaşık fabrika ebatları).
- KVKK metni: `resources/views/pages/privacy.blade.php` (yayından önce işletmeyle gözden geçirin).

## Animasyonlar

- Giriş (Silent Velocity): açık zeminde lastik önce yandan görünür, kendi ekseninde dönerek yüzünü gösterir; arkasından dev "LASTİK" harfleri yükselir, sonra alt bilgi ve düğmeler belirir. Sayfa kaydırılınca lastik sağa yuvarlanarak çıkar.
- Avelon bölümleri: koyu tam ekran fotoğraf kaydırdıkça yakınlaşarak oturur, sağ altta iki tonlu dev yazı; griden siyaha dolan metin; bulanıktan netleşen paragraf; aralarında dönen lastikler olan marka şeridi; alt kartlı "fleet" karuseli (fotoğraf perde gibi açılır).
- 3D lastik sahnesi (Roadster 3D): `public/js/tire3d.js` + Three.js r128 (`public/js/vendor/three.min.js`, yerel). Koyu spot ışıklı sahnede gerçek zamanlı 3D lastik; bölüm sabitlenir, kaydırdıkça lastik yandan → çapraz → diş deseni görünümüne döner, arkada içi boş dev "BAŞTUĞ" yazısı kayar, zeminde parıltılar süzülür, son pozda iki yanda kontrol kartları belirir. WebGL yoksa ya da hareket azaltılmışsa sabit görsel ve alt alta metin gösterilir.
- İç sayfalar: koyu fotoğraflı giriş, yavaş yakınlaşma ve paralaks; maskeden yükselen başlıklar.
- `prefers-reduced-motion` açık kullanıcılarda animasyonlar kapanır.
