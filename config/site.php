<?php

/*
|--------------------------------------------------------------------------
| Baştuğ Oto Lastik — site içeriği
|--------------------------------------------------------------------------
| Sitedeki bütün işletme bilgileri, markalar, lastik türleri ve hizmetler
| buradan gelir. Veritabanı gerekmez: bir bilgiyi değiştirmek için bu dosyayı
| düzenleyip `php artisan config:clear` çalıştırmanız yeterli.
*/

return [

    'name' => 'Baştuğ Oto Lastik',
    'short' => 'Baştuğ',
    'domain' => 'karamanlastik.com',
    'tagline' => "Karaman'da yaz, kış ve 4 mevsim lastik; montaj, balans ve tamir",

    'phone' => '0338 213 09 75',
    'phone_e164' => '+903382130975',

    // WhatsApp numarası (ör. '905xxxxxxxxx'). Boşken teklif formu e-posta ile gönderilir.
    'whatsapp' => env('SITE_WHATSAPP', ''),

    // Teklif formlarının gideceği adres. Boşsa talepler storage/logs/laravel.log'a yazılır.
    'email' => env('SITE_EMAIL', ''),

    'address' => [
        'line' => 'Tekmarsan Sanayi Sitesi, Hamidiye Mah.',
        'district' => 'Karaman Merkez',
        'city' => 'Karaman',
        'postal' => '70100',
        'country' => 'TR',
    ],

    'maps_query' => 'Baştuğ Oto Lastik, Tekmarsan Sanayi Sitesi, Hamidiye, 70100 Karaman Merkez/Karaman',

    // DOĞRULANACAK: Google'da yalnızca "07:00'de açılır" görünüyor. Kapanış saatlerini işletmeyle teyit edin.
    'hours' => [
        ['days' => 'Pazartesi – Cumartesi', 'time' => '07:00 – 19:00', 'schema' => 'Mo-Sa 07:00-19:00'],
        ['days' => 'Pazar', 'time' => 'Kapalı', 'schema' => null],
    ],

    'google' => [
        'rating' => '4,7',
        'reviews' => 154,
    ],

    'instagram' => env('SITE_INSTAGRAM', ''),

    'credit' => ['label' => 'Fuli Creative', 'url' => 'https://fulicreative.com/'],

    /*
    | Lastik türleri — ana sayfadaki karusel ve /lastikler sayfası.
    */
    'categories' => [
        [
            'slug' => 'yaz-lastigi',
            'image' => 'yaz-yol',
            'name' => 'Yaz Lastiği',
            'temp' => '+7 °C üstü',
            'short' => 'Sıcak asfaltta kısa fren mesafesi, keskin direksiyon tepkisi.',
            'text' => 'Yaz lastikleri daha sert hamuru ve geniş omuz bloklarıyla sıcak ve kuru yolda en kısa fren mesafesini verir. Yağmurda suyu tahliye eden boyuna kanallar kızaklamayı önler. Hava sıcaklığı 7 °C\'nin üstündeyken en doğru tercihtir.',
            'points' => ['Kuru yolda yüksek tutuş', 'Düşük yuvarlanma direnci, daha az yakıt', 'Sessiz ve konforlu sürüş'],
        ],
        [
            'slug' => 'kis-lastigi',
            'image' => 'kis-kar',
            'name' => 'Kış Lastiği',
            'temp' => '+7 °C altı',
            'short' => 'Karda, buzda ve soğuk asfaltta yumuşak kalan hamur.',
            'text' => 'Kış lastiklerinin silika oranı yüksek hamuru soğukta sertleşmez; binlerce ince lamel karı ve buzu tırnak gibi kavrar. Karaman\'ın soğuk kış sabahlarında ve Toroslar yolunda güvenli sürüş için 3PMSF (dağ ve kar tanesi) işaretli lastik öneririz.',
            'points' => ['3PMSF kar sertifikalı seçenekler', 'Buzda kısa fren mesafesi', 'Zorunlu kış lastiği dönemine uygun'],
        ],
        [
            'slug' => '4-mevsim-lastik',
            'image' => 'dort-mevsim-stok',
            'name' => '4 Mevsim Lastik',
            'temp' => 'Yıl boyu',
            'short' => 'Tek takımla bütün yıl: değiştirme ve saklama derdi yok.',
            'text' => 'Dört mevsim lastikleri yaz ve kış özelliklerini tek desende birleştirir. V şeklindeki diş yapısı suyu ve karı dışarı atar. Şehir içinde ve yılda orta mesafe yol yapan sürücüler için pratik ve ekonomik bir çözümdür.',
            'points' => ['Yılda iki kez değişim gerekmez', 'Kar sertifikalı modeller', 'Şehir içi kullanım için ideal'],
        ],
        [
            'slug' => 'suv-4x4-lastik',
            'image' => 'suv-arazi',
            'name' => 'SUV & 4x4',
            'temp' => 'Asfalt & arazi',
            'short' => 'Ağır gövdeye uygun taşıma kapasitesi, toprak yolda tutuş.',
            'text' => 'SUV ve arazi araçları için güçlendirilmiş yanaklı, yüksek yük endeksli lastikler. Asfalt ağırlıklı (H/T), karma kullanım (A/T) ve arazi (M/T) seçenekleriyle tarla yolunda da şehirde de güvenle ilerlersiniz.',
            'points' => ['H/T, A/T ve M/T seçenekleri', 'Güçlendirilmiş yanak', 'Yüksek yük endeksi'],
        ],
        [
            'slug' => 'hafif-ticari-lastik',
            'image' => 'ticari-van',
            'name' => 'Hafif Ticari',
            'temp' => 'Yük & dayanıklılık',
            'short' => 'Panelvan ve kamyonet için uzun ömürlü, C tipi lastikler.',
            'text' => 'Hafif ticari lastikler (C tipi) yüksek iç basınca ve sürekli yüke dayanacak şekilde üretilir. Kalın sırtı uzun kilometre ömrü verir; işini yolda yapan esnaf için düşük maliyet demektir.',
            'points' => ['C tipi yüksek yük taşıma', 'Uzun kilometre ömrü', 'Yaz, kış ve 4 mevsim desenler'],
        ],
    ],

    /*
    | Hizmetler
    | DOĞRULANACAK: Rot ayarı ve lastik oteli hizmetlerinin verildiğini işletmeyle teyit edin.
    */
    'services' => [
        ['icon' => 'tire', 'name' => 'Lastik Satışı', 'text' => 'Yerli ve dünya markalarında yaz, kış, 4 mevsim, SUV ve hafif ticari lastik. Ebadınızı söyleyin, seçenekleri fiyatıyla çıkaralım.'],
        ['icon' => 'swap', 'name' => 'Lastik Değişimi & Montaj', 'text' => 'Jantı çizmeyen makinelerle sökme-takma, sibop kontrolü ve doğru basınçla montaj. Mevsim geçişlerinde hızlı sıra.'],
        ['icon' => 'balance', 'name' => 'Balans Ayarı', 'text' => 'Bilgisayarlı balansla direksiyondaki titreşimi ve düzensiz aşınmayı önleriz. Her yeni lastik takımında ücretsiz kontrol.'],
        ['icon' => 'align', 'name' => 'Rot Ayarı', 'text' => 'Araç bir yana çekiyorsa ya da lastik tek taraftan yiyorsa rot ayarı gerekir. Ayar sonrası değerleri size gösteririz.'],
        ['icon' => 'patch', 'name' => 'Lastik Tamiri', 'text' => 'Çivi, vida ve küçük delinmelerde içten mantar yama ile kalıcı onarım. Onarılamayacak hasarı açıkça söyleriz.'],
        ['icon' => 'box', 'name' => 'Lastik Saklama', 'text' => 'Mevsimi biten lastiklerinizi temiz ve kuru ortamda saklarız; değişim zamanı geldiğinde hazır bekler.'],
    ],

    /*
    | Markalar — /markalar ve /markalar/{slug} sayfaları.
    | Stok durumu markaya ve ebada göre değişir; site yetkili bayilik iddia etmez.
    */
    'brands' => [
        ['slug' => 'michelin', 'name' => 'Michelin', 'country' => 'Fransa', 'tier' => 'premium', 'series' => ['Primacy', 'Pilot Sport', 'CrossClimate', 'Alpin'], 'text' => 'Uzun ömrü ve ıslak zemindeki dengesiyle bilinen Fransız marka. Binek, SUV ve hafif ticari araçlar için geniş ürün yelpazesi sunar.'],
        ['slug' => 'bridgestone', 'name' => 'Bridgestone', 'country' => 'Japonya', 'tier' => 'premium', 'series' => ['Turanza', 'Potenza', 'Blizzak', 'Dueler'], 'text' => 'Dünyanın en büyük lastik üreticilerinden. Konfor odaklı Turanza ve kış serisi Blizzak ile öne çıkar.'],
        ['slug' => 'continental', 'name' => 'Continental', 'country' => 'Almanya', 'tier' => 'premium', 'series' => ['PremiumContact', 'EcoContact', 'WinterContact', 'AllSeasonContact'], 'text' => 'Fren performansı ve güvenlik testlerinde sık sık üst sıralarda yer alan Alman marka.'],
        ['slug' => 'pirelli', 'name' => 'Pirelli', 'country' => 'İtalya', 'tier' => 'premium', 'series' => ['P Zero', 'Cinturato', 'Scorpion', 'Winter Sottozero'], 'text' => 'Performans otomobillerinin tercihi İtalyan marka; SUV için Scorpion serisi de çok tercih edilir.'],
        ['slug' => 'goodyear', 'name' => 'Goodyear', 'country' => 'ABD', 'tier' => 'premium', 'series' => ['EfficientGrip', 'Eagle F1', 'UltraGrip', 'Vector 4Seasons'], 'text' => 'Köklü Amerikan marka. Vector 4Seasons serisiyle dört mevsim lastikte akla ilk gelenlerdendir.'],
        ['slug' => 'dunlop', 'name' => 'Dunlop', 'country' => 'İngiltere', 'tier' => 'premium', 'series' => ['Sport Maxx', 'Winter Sport', 'Grandtrek'], 'text' => 'Sportif sürüş karakteriyle bilinen, motor sporlarında uzun geçmişi olan marka.'],
        ['slug' => 'hankook', 'name' => 'Hankook', 'country' => 'Güney Kore', 'tier' => 'premium', 'series' => ['Ventus', 'Kinergy', 'Winter i*cept', 'Dynapro'], 'text' => 'Fiyat-performans dengesiyle Türkiye\'de çok tercih edilen, orijinal ekipman olarak da kullanılan Koreli marka.'],
        ['slug' => 'yokohama', 'name' => 'Yokohama', 'country' => 'Japonya', 'tier' => 'premium', 'series' => ['Advan', 'BluEarth', 'Geolandar'], 'text' => 'Japon mühendisliği; sessiz BluEarth ve SUV için Geolandar serileri öne çıkar.'],
        ['slug' => 'lassa', 'name' => 'Lassa', 'country' => 'Türkiye', 'tier' => 'yerli', 'series' => ['Driveways', 'Competus', 'Snoways', 'Multiways'], 'text' => 'Türkiye\'de üretilen, yaygın servis ağı ve uygun fiyatıyla en çok tercih edilen yerli markalardan.'],
        ['slug' => 'petlas', 'name' => 'Petlas', 'country' => 'Türkiye', 'tier' => 'yerli', 'series' => ['Velox', 'Imperium', 'Explero', 'SnowMaster'], 'text' => 'Kırşehir\'de üretilen yerli marka; binek, SUV ve tarım lastiklerinde geniş seçenek sunar.'],
        ['slug' => 'starmaxx', 'name' => 'Starmaxx', 'country' => 'Türkiye', 'tier' => 'yerli', 'series' => [], 'text' => 'Ekonomik fiyatlı binek ve hafif ticari lastik arayanlar için yerli bir seçenek.'],
        ['slug' => 'kumho', 'name' => 'Kumho', 'country' => 'Güney Kore', 'tier' => 'orta', 'series' => ['Ecsta', 'Solus', 'WinterCraft', 'Crugen'], 'text' => 'Spor sürüş için Ecsta, konfor için Solus serisiyle uygun fiyatlı Koreli marka.'],
        ['slug' => 'falken', 'name' => 'Falken', 'country' => 'Japonya', 'tier' => 'orta', 'series' => ['Azenis', 'Ziex', 'Eurowinter', 'Wildpeak'], 'text' => 'Sumitomo grubuna ait Japon marka; performans ve fiyat dengesi iyidir.'],
        ['slug' => 'toyo', 'name' => 'Toyo', 'country' => 'Japonya', 'tier' => 'orta', 'series' => ['Proxes', 'Open Country', 'Observe'], 'text' => 'Özellikle SUV ve arazi lastiği Open Country serisiyle tanınan Japon marka.'],
        ['slug' => 'nokian', 'name' => 'Nokian', 'country' => 'Finlandiya', 'tier' => 'premium', 'series' => ['Hakkapeliitta', 'WR', 'Seasonproof'], 'text' => 'Kış lastiğinin anavatanı Finlandiya\'dan; soğuk ve karlı koşullarda uzman.'],
        ['slug' => 'bfgoodrich', 'name' => 'BFGoodrich', 'country' => 'ABD', 'tier' => 'premium', 'series' => ['All-Terrain T/A', 'Mud-Terrain T/A', 'g-Grip'], 'text' => 'Arazi lastiği dendiğinde akla ilk gelen marka; 4x4 tutkunlarının favorisi.'],
        ['slug' => 'firestone', 'name' => 'Firestone', 'country' => 'ABD', 'tier' => 'orta', 'series' => ['Roadhawk', 'Winterhawk', 'Multiseason'], 'text' => 'Bridgestone grubunun Amerikan markası; dengeli ve uzun ömürlü lastikler.'],
        ['slug' => 'vredestein', 'name' => 'Vredestein', 'country' => 'Hollanda', 'tier' => 'orta', 'series' => ['Ultrac', 'Quatrac', 'Wintrac'], 'text' => 'İtalyan tasarım dokunuşlu Hollanda markası; Quatrac dört mevsim serisi çok beğenilir.'],
        ['slug' => 'nexen', 'name' => 'Nexen', 'country' => 'Güney Kore', 'tier' => 'orta', 'series' => ["N'Fera", "N'blue", 'Winguard'], 'text' => 'Uygun fiyatlı, orijinal ekipman tecrübesi olan Koreli marka.'],
        ['slug' => 'laufenn', 'name' => 'Laufenn', 'country' => 'Güney Kore', 'tier' => 'ekonomik', 'series' => ['S Fit', 'G Fit', 'I Fit', 'X Fit'], 'text' => 'Hankook güvencesiyle üretilen ekonomik marka; bütçe dostu ve güvenilir.'],
        ['slug' => 'kleber', 'name' => 'Kleber', 'country' => 'Fransa', 'tier' => 'ekonomik', 'series' => ['Dynaxer', 'Krisalp', 'Quadraxer'], 'text' => 'Michelin grubunun Fransız markası; uygun fiyata dengeli performans.'],
        ['slug' => 'kormoran', 'name' => 'Kormoran', 'country' => 'Polonya', 'tier' => 'ekonomik', 'series' => [], 'text' => 'Michelin grubu bünyesinde üretilen, günlük kullanım için ekonomik lastikler.'],
        ['slug' => 'riken', 'name' => 'Riken', 'country' => 'Sırbistan', 'tier' => 'ekonomik', 'series' => [], 'text' => 'Michelin grubunun Avrupa\'da ürettiği bütçe dostu marka.'],
        ['slug' => 'debica', 'name' => 'Debica', 'country' => 'Polonya', 'tier' => 'ekonomik', 'series' => ['Presto', 'Frigo', 'Navigator'], 'text' => 'Goodyear grubunun Polonya markası; şehir içi kullanıma uygun fiyatlı seçenekler.'],
        ['slug' => 'sava', 'name' => 'Sava', 'country' => 'Slovenya', 'tier' => 'ekonomik', 'series' => ['Intensa', 'Eskimo', 'All Weather'], 'text' => 'Goodyear grubuna ait, ekonomik ve dayanıklı Slovenya markası.'],
        ['slug' => 'fulda', 'name' => 'Fulda', 'country' => 'Almanya', 'tier' => 'orta', 'series' => ['EcoControl', 'Kristall', 'MultiControl'], 'text' => 'Goodyear grubunun Alman markası; kış lastiği Kristall serisiyle bilinir.'],
        ['slug' => 'barum', 'name' => 'Barum', 'country' => 'Çekya', 'tier' => 'ekonomik', 'series' => ['Bravuris', 'Polaris', 'Quartaris'], 'text' => 'Continental grubunun Çek markası; uygun fiyatlı ve dayanıklı.'],
        ['slug' => 'semperit', 'name' => 'Semperit', 'country' => 'Avusturya', 'tier' => 'orta', 'series' => ['Speed-Life', 'Master-Grip', 'AllSeason-Grip'], 'text' => 'Continental grubuna ait Avusturya markası; özellikle kış lastiklerinde güçlü.'],
        ['slug' => 'general-tire', 'name' => 'General Tire', 'country' => 'ABD', 'tier' => 'orta', 'series' => ['Grabber', 'Altimax'], 'text' => 'Continental grubunun Amerikan markası; Grabber serisi SUV ve 4x4 için tercih edilir.'],
        ['slug' => 'gt-radial', 'name' => 'GT Radial', 'country' => 'Singapur', 'tier' => 'ekonomik', 'series' => ['Champiro', 'Maxmiler', 'Savero'], 'text' => 'Giti grubunun markası; özellikle hafif ticari lastiklerde yaygın.'],
    ],

    'tiers' => [
        'premium' => 'Premium',
        'orta' => 'Orta segment',
        'yerli' => 'Yerli üretim',
        'ekonomik' => 'Ekonomik',
    ],
];
