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
    'gsc' => env('SITE_GSC'), // Google Search Console doğrulama kodu (yalnızca içerik kısmı)
    'whatsapp' => env('SITE_WHATSAPP', '905352875298'),

    // Teklif formlarının gideceği adres. Boşsa talepler storage/logs/laravel.log'a yazılır.
    'email' => env('SITE_EMAIL', 'bastugoto@hotmail.com'),

    'address' => [
        'line' => 'Tekmarsan Sanayi Sitesi, Hamidiye Mah.',
        'district' => 'Karaman Merkez',
        'city' => 'Karaman',
        'postal' => '70100',
        'country' => 'TR',
    ],

    'maps_query' => 'Baştuğ Oto Lastik, Tekmarsan Sanayi Sitesi, Hamidiye, 70100 Karaman Merkez/Karaman',

    // Google İşletme Profili'nden (18 Ara 2026). day: 1=Pzt … 7=Paz (canlı "açık/kapalı" durumu için)
    'hours' => [
        ['days' => 'Pazartesi – Cumartesi', 'time' => '07:00 – 19:30', 'schema' => 'Mo-Sa 07:00-19:30', 'from' => '07:00', 'to' => '19:30', 'dayset' => [1, 2, 3, 4, 5, 6]],
        ['days' => 'Pazar', 'time' => 'Kapalı', 'schema' => null, 'from' => null, 'to' => null, 'dayset' => [7]],
    ],

    'geo' => ['lat' => 37.1847663, 'lng' => 33.2715408],

    'google' => [
        'rating' => '4,7',
        'reviews' => 154,
        'url' => 'https://maps.google.com/?cid=13136654809921225823',
    ],

    // Google'daki gerçek yorumlardan seçki (18 Ara 2026). İsimler kısaltıldı.
    'reviews' => [
        ['name' => 'Alpay A.', 'when' => '5 ay önce', 'text' => 'Güleryüzlü ve yardımsever personel. Fiyatlar da uygun.'],
        ['name' => 'Adnan G.', 'when' => '6 yıl önce', 'text' => 'Arabamın kışlık lastiklerini taktırmak için gittiğim firmadır. Gerçekten işini profesyonelce, düzgünce yapan insanlar çalışıyor. Fiyat makul.'],
        ['name' => 'Kadir T.', 'when' => '2 yıl önce', 'text' => 'Müşteri odaklı, güvenilir ve güler yüzlü bir işletmedir. Tavsiye ederim.'],
        ['name' => 'Erdi G.', 'when' => '2 yıl önce', 'text' => 'İyi iş yaptıkları için yoğun oluyorlar ama iyi iş önemli ayrıntı.'],
        ['name' => 'Talip A.', 'when' => '4 yıl önce', 'text' => 'Kaliteli hizmet ve güler yüz birlikte arayanlar gelsin.'],
        ['name' => 'Ekrem Ç.', 'when' => '5 yıl önce', 'text' => 'Güler yüzlü hizmeti ile çalışanlarına ve Süleyman ustama çok teşekkür ederim. Hayırlı işler.'],
        ['name' => 'Şahin E.', 'when' => '11 ay önce', 'text' => 'Yıllardır müşterisiyiz, teşekkürler Hasan ustam.'],
        ['name' => 'M. T.', 'when' => '6 yıl önce', 'text' => 'Esnaflık, edep, adap bitmiş diyenler bir uğrasın. İşini takip eden, tatlı dil, güler yüz görmek isteyen gitsin.'],
        ['name' => 'Halil K.', 'when' => '7 yıl önce', 'text' => 'İşinin ehli, güler yüzlü hizmet.'],
    ],

    // Ana sayfadaki kampanya bandı. 'active' => false ile gizlenir.
    'campaign' => [
        'active' => true,
        'kicker' => 'Kış lastiği dönemi',
        'title' => 'Sıra beklemeden değişim',
        'text' => 'Ticari araçlarda kış lastiği dönemi 1 Aralık – 1 Nisan. Gelmeden önce arayın, lastiğiniz ve saatiniz hazır olsun.',
        'marquee' => ['Kış lastiği dönemi', '1 Aralık – 1 Nisan', 'Montaj + balans aynı gün', 'Önceden arayın, sıra beklemeyin'],
        'until' => '04-01', // geri sayım: her yıl bu tarihe (AA-GG)
    ],

    'why' => [
        ['n' => '30', 'u' => 'marka', 't' => 'Premiumdan yerliye', 'd' => 'Michelin, Continental, Pirelli, Lassa, Petlas ve daha fazlası. Stokta yoksa sipariş ederiz.'],
        ['n' => '1', 'u' => 'ziyaret', 't' => 'Aynı gün montaj', 'd' => 'Satış, sökme-takma, balans ve basınç kontrolü aynı ziyarette.'],
        ['n' => '4,7', 'u' => 'Google', 't' => '154 yorum', 'd' => 'Müşterilerimizin en çok söylediği iki şey: güler yüz ve dürüstlük.'],
        ['n' => '6', 'u' => 'gün', 't' => 'Pazartesi – Cumartesi', 'd' => '07:00 – 19:30 arası açığız. Tekmarsan Sanayi Sitesi, Karaman.'],
    ],

    'process' => [
        ['t' => 'Ebadı söyleyin', 'd' => 'Telefonla, formla ya da gelip lastiği gösterin. Yanaktaki ölçü yeterli.', 'img' => 'dis-desen'],
        ['t' => 'Seçenekleri görün', 'd' => 'Bütçenize ve kullanımınıza uygun markaları fiyatlarıyla yan yana koyarız.', 'img' => 'lastik-cesit'],
        ['t' => 'Montaj & balans', 'd' => 'Jantı çizmeden sökme-takma, sibop kontrolü ve bilgisayarlı balans.', 'img' => 'usta-lastik'],
        ['t' => 'Güvenle yola çıkın', 'd' => 'Basıncı ayarlarız; eski lastiğinizi teslim eder ya da saklarız.', 'img' => 'garaj-lastik'],
    ],

    // Lastik bulucu: yaygın araçların fabrika ebatları (yaklaşık; kapı etiketiyle doğrulanmalı)
    // Öne çıkan desenler (üreticilerin güncel serileri). Stok ve ebat durumu değişir.
    // season: yaz | kis | 4m | suv
    'about' => [
        'title' => '2002\'den beri Karaman\'ın lastikçisi',
        'text' => 'Baştuğ Oto Lastik, 2002\'den beri Karaman\'da lastik satışı, montaj, balans ve tamir yapan bir esnaf dükkânıdır; bugün Tekmarsan Sanayi Sitesi\'ndeyiz ve Starmaxx yetkili bayisiyiz. Dükkânın başında Hasan ve Süleyman Baştuğ ustalar var. Google\'daki 154 yorumda müşterilerimizin en çok söylediği şey aynı: güler yüz, dürüstlük ve işini takip eden ustalar.',
        'promises' => [
            ['t' => 'Stoktaki ebatlarda aynı gün', 'd' => 'Lastik stoktaysa satış, montaj ve balans aynı ziyarette biter.'],
            ['t' => 'Stokta yoksa net süre', 'd' => 'Ebadınız rafta yoksa tedarik süresini ve fiyatı baştan söyleriz.'],
            ['t' => 'Fiyat önce, iş sonra', 'd' => 'Lastik, montaj ve balans ücretini işe başlamadan söyleriz.'],
        ],
    ],

    // Sık sorulan sorular: ana sayfa ve Hizmetler sayfasında gösterilir, FAQPage şemasına da girer.
    'faq' => [
        ['q' => 'Lastik değişimi ne kadar sürer?', 'a' => 'Dört lastiğin sökme-takma ve balansı yoğunluğa göre genellikle 30–45 dakika sürer. Mevsim geçişlerinde önceden aramanızı öneririz.'],
        ['q' => 'Lastiklerimi ne zaman değiştirmeliyim?', 'a' => "Diş derinliği 1,6 mm'ye indiğinde yasal olarak, kış lastiğinde 4 mm'nin altında ise performans açısından değişim gerekir. Yanakta çatlak, şişlik varsa ya da lastik 5–6 yaşını geçtiyse de kontrol ettirin."],
        ['q' => 'Delinen lastik tamir edilebilir mi?', 'a' => 'Diş kısmındaki çivi ve vida delikleri çoğu zaman içten mantar yama ile kalıcı onarılır. Yanaktaki hasar ya da büyük kesikler güvenli şekilde onarılamaz; bunu açıkça söyleriz.'],
        ['q' => 'Kış lastiği zorunlu mu?', 'a' => 'Ticari araçlar için kış lastiği dönemi her yıl 1 Aralık – 1 Nisan arasıdır; tarihler valilik kararıyla değişebilir. Binek araçlar için zorunlu olmasa da Karaman kışlarında güvenlik için öneririz.'],
        ['q' => 'Balans ne sıklıkla yapılmalı?', 'a' => "Her lastik değişiminde ve yaklaşık her 10.000 km'de bir. Direksiyonda titreme hissediyorsanız beklemeyin."],
        ['q' => 'Lastik alırken yol yardımı veriliyor mu?', 'a' => 'Lassa ve Bridgestone binek ve hafif ticari lastiklerde 2 lastik alımında 6 ay, 4 lastik alımında 1 yıl yol yardımı hizmeti verilir. Güncel kampanya koşullarını dükkânda sorabilirsiniz.'],
        ['q' => 'Ebadımı bilmiyorum, ne yapmalıyım?', 'a' => 'Lastiğin yanağındaki ölçüyü (ör. 205/55 R16) yazmanız yeterli. Bilmiyorsanız aracınızın marka, model ve yılını söyleyin; uygun ebatları biz buluruz.'],
    ],

    'access' => [
        'Tekmarsan Sanayi Sitesi\'nin içindeyiz; Karaman Star Beton tesisinin hemen kuzeydoğusunda.',
        'Google Haritalar\'da "Baştuğ Oto Lastik" yazmanız yeterli. Plus Code: 57MC+WJ Karaman.',
        'Aracınızı dükkânın önüne park edebilirsiniz.',
    ],

    'models' => [
        'michelin' => [['Primacy 4+', 'yaz'], ['Pilot Sport 5', 'yaz'], ['Alpin 6', 'kis'], ['CrossClimate 2', '4m']],
        'continental' => [['PremiumContact 7', 'yaz'], ['EcoContact 6', 'yaz'], ['WinterContact TS 870', 'kis'], ['AllSeasonContact 2', '4m']],
        'pirelli' => [['Cinturato P7', 'yaz'], ['P Zero', 'yaz'], ['Winter Sottozero 3', 'kis'], ['Cinturato All Season SF 2', '4m']],
        'bridgestone' => [['Turanza 6', 'yaz'], ['Potenza Sport', 'yaz'], ['Blizzak LM005', 'kis'], ['Weather Control A005 Evo', '4m']],
        'goodyear' => [['EfficientGrip Performance 2', 'yaz'], ['Eagle F1 Asymmetric 6', 'yaz'], ['UltraGrip Performance 3', 'kis'], ['Vector 4Seasons Gen-3', '4m']],
        'dunlop' => [['Sport Maxx RT2', 'yaz'], ['Winter Sport 5', 'kis'], ['Sport All Season', '4m']],
        'hankook' => [['Ventus Prime 4', 'yaz'], ['Ventus S1 evo3', 'yaz'], ['Winter i*cept RS3', 'kis'], ['Kinergy 4S 2', '4m']],
        'lassa' => [['Driveways', 'yaz'], ['Revola', 'yaz'], ['Snoways 4', 'kis'], ['Multiways 2', '4m']],
        'petlas' => [['Imperium PT515', 'yaz'], ['Velox Sport PT741', 'yaz'], ['SnowMaster 2', 'kis'], ['Multi Action PT565', '4m']],
        'starmaxx' => [['Novaro ST532', 'yaz'], ['Ultrasport ST760', 'yaz'], ['Icegripper W850', 'kis'], ['Maxx Out ST582', '4m']],
        'falken' => [['Azenis FK520', 'yaz'], ['Ziex ZE310 Ecorun', 'yaz'], ['Eurowinter HS02', 'kis'], ['EuroAll Season AS210', '4m']],
        'yokohama' => [['BluEarth-GT AE51', 'yaz'], ['Advan Sport V107', 'yaz'], ['BluEarth*Winter V906', 'kis'], ['BluEarth-4S AW21', '4m']],
        'toyo' => [['Proxes Sport 2', 'yaz'], ['Proxes Comfort', 'yaz'], ['Observe S944', 'kis'], ['Celsius AS2', '4m']],
        'kumho' => [['Ecsta PS71', 'yaz'], ['Ecowing ES31', 'yaz'], ['WinterCraft WP52', 'kis'], ['Solus 4S HA32', '4m']],
        'nokian' => [['Wetproof 1', 'yaz'], ['Snowproof 2', 'kis'], ['Seasonproof 1', '4m']],
        'vredestein' => [['Ultrac', 'yaz'], ['Wintrac Pro+', 'kis'], ['Quatrac', '4m']],
        'bfgoodrich' => [['All-Terrain T/A KO2', 'suv'], ['Advantage', 'yaz'], ['g-Force Winter2', 'kis']],
        'nexen' => [['N\'Fera Primus', 'yaz'], ['Winguard Sport 2', 'kis'], ['N\'blue 4Season 2', '4m']],
        'firestone' => [['Roadhawk 2', 'yaz'], ['Winterhawk 4', 'kis'], ['Multiseason 2', '4m']],
        'barum' => [['Bravuris 5HM', 'yaz'], ['Polaris 5', 'kis'], ['Quartaris 5', '4m']],
        'fulda' => [['SportControl 2', 'yaz'], ['Kristall Control HP2', 'kis'], ['MultiControl', '4m']],
        'sava' => [['Intensa HP2', 'yaz'], ['Eskimo HP2', 'kis'], ['All Weather', '4m']],
        'debica' => [['Presto HP2', 'yaz'], ['Frigo HP2', 'kis'], ['Navigator 3', '4m']],
        'kleber' => [['Dynaxer HP4', 'yaz'], ['Krisalp HP3', 'kis'], ['Quadraxer 3', '4m']],
        'kormoran' => [['Ultra High Performance', 'yaz'], ['Snowpro b2', 'kis'], ['All Season', '4m']],
        'riken' => [['Road Performance', 'yaz'], ['Snow', 'kis'], ['All Season', '4m']],
        'semperit' => [['Speed-Life 3', 'yaz'], ['Speed-Grip 5', 'kis'], ['AllSeason-Grip', '4m']],
        'general-tire' => [['Grabber AT3', 'suv'], ['Altimax One S', 'yaz'], ['Altimax Winter 3', 'kis']],
        'gt-radial' => [['FE2', 'yaz'], ['WinterPro 2', 'kis'], ['4Seasons', '4m']],
        'laufenn' => [['S Fit EQ+', 'yaz'], ['I Fit+', 'kis'], ['G Fit 4S', '4m']],
    ],

    'seasons' => [
        'yaz' => ['label' => 'Yaz', 'cat' => 'Yaz Lastiği', 'img' => 'urun-yaz'],
        'kis' => ['label' => 'Kış', 'cat' => 'Kış Lastiği', 'img' => 'urun-kis'],
        '4m' => ['label' => '4 Mevsim', 'cat' => '4 Mevsim Lastik', 'img' => 'urun-4m'],
        'suv' => ['label' => 'SUV / Arazi', 'cat' => 'SUV & 4x4', 'img' => 'urun-4m'],
    ],

    'cars' => [
        'Fiat' => ['Egea' => ['195/55 R16', '205/55 R16'], 'Doblo' => ['195/60 R16C'], 'Fiorino' => ['175/70 R14C']],
        'Renault' => ['Clio' => ['185/65 R15', '205/45 R17'], 'Megane' => ['205/55 R16', '225/45 R17'], 'Taliant' => ['185/65 R15']],
        'Dacia' => ['Duster' => ['215/65 R16', '215/60 R17'], 'Sandero' => ['185/65 R15']],
        'Toyota' => ['Corolla' => ['205/55 R16', '225/45 R17'], 'C-HR' => ['215/60 R17', '225/50 R18']],
        'Volkswagen' => ['Passat' => ['215/55 R17', '235/45 R18'], 'Golf' => ['205/55 R16', '225/45 R17'], 'Caddy' => ['205/55 R16']],
        'Ford' => ['Focus' => ['205/55 R16', '215/50 R17'], 'Transit Custom' => ['215/65 R16C'], 'Courier' => ['195/60 R15']],
        'Hyundai' => ['i20' => ['185/65 R15', '195/55 R16'], 'Tucson' => ['225/60 R17', '235/55 R18']],
        'Honda' => ['Civic' => ['215/55 R16', '235/40 R18']],
        'Peugeot' => ['2008' => ['205/60 R16', '215/55 R18'], '3008' => ['225/55 R18']],
        'Opel' => ['Astra' => ['205/55 R16', '225/45 R17'], 'Corsa' => ['195/55 R16']],
    ],


    'instagram' => env('SITE_INSTAGRAM', ''),

    // Ürün fotoğrafı olan modeller (public/img/lastik/{dosya}.webp). Diğer modellerde desen çizimi gösterilir.
    'photos' => [
        'michelin|Primacy 4+' => 'michelin', 'continental|PremiumContact 7' => 'continental', 'bridgestone|Blizzak LM005' => 'bridgestone',
        'goodyear|Vector 4Seasons Gen-3' => 'goodyear', 'pirelli|Cinturato P7' => 'pirelli', 'hankook|Kinergy 4S 2' => 'hankook',
        'lassa|Snoways 4' => 'lassa', 'petlas|Velox Sport PT741' => 'petlas', 'starmaxx|Novaro ST532' => 'starmaxx', 'bfgoodrich|All-Terrain T/A KO2' => 'bfgoodrich',
    ],

    // Güven şeridi (sayfa başlıklarının altında)
    'trust' => [
        ['n' => '2002', 'u' => '', 't' => 'den beri Karaman\'da'],
        ['n' => '4,7', 'u' => '★', 't' => '154 Google yorumu'],
        ['n' => '30', 'u' => '', 't' => 'marka, yerliden premiuma'],
        ['n' => '1', 'u' => '', 't' => 'ziyarette montaj + balans'],
    ],

    'credit' => ['label' => 'Fuli Creative', 'url' => 'https://fulicreative.com/'],

    /*
    | Lastik türleri — ana sayfadaki karusel ve /lastikler sayfası.
    */
    'categories' => [
        [
            'slug' => 'yaz-lastigi', 'tire' => 'continental',
            'image' => 'yaz-yol',
            'name' => 'Yaz Lastiği',
            'temp' => '+7 °C üstü',
            'short' => 'Sıcak asfaltta kısa fren mesafesi, keskin direksiyon tepkisi.',
            'text' => 'Yaz lastikleri daha sert hamuru ve geniş omuz bloklarıyla sıcak ve kuru yolda en kısa fren mesafesini verir. Yağmurda suyu tahliye eden boyuna kanallar kızaklamayı önler. Hava sıcaklığı 7 °C\'nin üstündeyken en doğru tercihtir.',
            'points' => ['Kuru yolda yüksek tutuş', 'Düşük yuvarlanma direnci, daha az yakıt', 'Sessiz ve konforlu sürüş'],
        ],
        [
            'slug' => 'kis-lastigi', 'tire' => 'bridgestone',
            'image' => 'kis-kar',
            'name' => 'Kış Lastiği',
            'temp' => '+7 °C altı',
            'short' => 'Karda, buzda ve soğuk asfaltta yumuşak kalan hamur.',
            'text' => 'Kış lastiklerinin silika oranı yüksek hamuru soğukta sertleşmez; binlerce ince lamel karı ve buzu tırnak gibi kavrar. Karaman\'ın soğuk kış sabahlarında ve Toroslar yolunda güvenli sürüş için 3PMSF (dağ ve kar tanesi) işaretli lastik öneririz.',
            'points' => ['3PMSF kar sertifikalı seçenekler', 'Buzda kısa fren mesafesi', 'Zorunlu kış lastiği dönemine uygun'],
        ],
        [
            'slug' => '4-mevsim-lastik', 'tire' => 'goodyear',
            'image' => 'dort-mevsim-stok',
            'name' => '4 Mevsim Lastik',
            'temp' => 'Yıl boyu',
            'short' => 'Tek takımla bütün yıl: değiştirme ve saklama derdi yok.',
            'text' => 'Dört mevsim lastikleri yaz ve kış özelliklerini tek desende birleştirir. V şeklindeki diş yapısı suyu ve karı dışarı atar. Şehir içinde ve yılda orta mesafe yol yapan sürücüler için pratik ve ekonomik bir çözümdür.',
            'points' => ['Yılda iki kez değişim gerekmez', 'Kar sertifikalı modeller', 'Şehir içi kullanım için ideal'],
        ],
        [
            'slug' => 'suv-4x4-lastik', 'tire' => 'bfgoodrich',
            'image' => 'suv-arazi',
            'name' => 'SUV & 4x4',
            'temp' => 'Asfalt & arazi',
            'short' => 'Ağır gövdeye uygun taşıma kapasitesi, toprak yolda tutuş.',
            'text' => 'SUV ve arazi araçları için güçlendirilmiş yanaklı, yüksek yük endeksli lastikler. Asfalt ağırlıklı (H/T), karma kullanım (A/T) ve arazi (M/T) seçenekleriyle tarla yolunda da şehirde de güvenle ilerlersiniz.',
            'points' => ['H/T, A/T ve M/T seçenekleri', 'Güçlendirilmiş yanak', 'Yüksek yük endeksi'],
        ],
        [
            'slug' => 'hafif-ticari-lastik', 'tire' => 'petlas',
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
        ['slug' => 'satis', 'icon' => 'tire', 'img' => 'dukkan-ic', 'name' => 'Lastik Satışı', 'text' => 'Yerli ve dünya markalarında yaz, kış, 4 mevsim, SUV ve hafif ticari lastik. Ebadınızı söyleyin, seçenekleri fiyatıyla çıkaralım.',
            'steps' => ['Ebadınızı ve aracınızı öğreniriz', 'Stoktaki seçenekleri fiyatlarıyla yan yana koyarız', 'Stokta yoksa tedarik süresini baştan söyleriz'], 'time' => 'Telefonda ya da dükkânda'],
        ['slug' => 'montaj', 'icon' => 'swap', 'img' => 'usta-lastik', 'name' => 'Lastik Değişimi & Montaj', 'text' => 'Jantı çizmeyen makinelerle sökme-takma, sibop kontrolü ve doğru basınçla montaj. Mevsim geçişlerinde önceden arayın, sıra beklemeyin.',
            'steps' => ['Eski lastiği jantı çizmeden sökeriz', 'Jant kenarını ve sibobu kontrol ederiz', 'Yeni lastiği takıp üretici basıncına şişiririz'], 'time' => '4 lastik için yaklaşık 30–45 dk'],
        ['slug' => 'balans', 'icon' => 'balance', 'img' => 'garaj-lastik', 'name' => 'Balans Ayarı', 'text' => 'Bilgisayarlı balansla direksiyondaki titreşimi ve düzensiz aşınmayı önleriz. Yeni lastik montajında balans yapılır.',
            'steps' => ['Tekerlek balans makinesinde döndürülür', 'Sapma gramı ve yeri ölçülür', 'Doğru noktaya balans ağırlığı takılır'], 'time' => 'Teker başına birkaç dakika'],
        ['slug' => 'rot', 'icon' => 'align', 'img' => 'atolye', 'name' => 'Rot Ayarı', 'text' => 'Araç bir yana çekiyorsa ya da lastik tek taraftan yiyorsa rot ayarı gerekir. Ayar sonrası değerleri size gösteririz.',
            'steps' => ['Aracın mevcut açıları ölçülür', 'Toe ve kamber değerleri üretici aralığına getirilir', 'Ölçüm sonucunu sizinle paylaşırız'], 'time' => 'Yaklaşık 30 dk'],
        ['slug' => 'tamir', 'icon' => 'patch', 'img' => 'dis-desen', 'name' => 'Lastik Tamiri', 'text' => 'Çivi, vida ve küçük delinmelerde içten mantar yama ile kalıcı onarım. Onarılamayacak hasarı açıkça söyleriz.',
            'steps' => ['Delik yeri bulunur, lastik içten kontrol edilir', 'Uygunsa içten mantar yama yapılır', 'Yanak hasarı gibi onarılamayan durumu açıkça söyleriz'], 'time' => 'Genelde 20–30 dk'],
        ['slug' => 'saklama', 'icon' => 'box', 'img' => 'dukkan-raf-ic', 'name' => 'Lastik Saklama', 'text' => 'Mevsimi biten lastiklerinizi temiz ve kuru ortamda saklarız; değişim zamanı geldiğinde hazır bekler.',
            'steps' => ['Lastikler etiketlenir', 'Kuru, güneş görmeyen rafta saklanır', 'Değişim zamanı arayın, hazırlayalım'], 'time' => 'Sezon boyunca'],
        ['slug' => 'aku', 'icon' => 'bolt', 'img' => 'atolye2', 'name' => 'Akü Satışı & Şarj', 'text' => 'Akünüz zayıfladıysa ölçer, gerekiyorsa şarj eder ya da aracınıza uygun yeni aküyü takarız.',
            'steps' => ['Akü voltajı ve şarj durumu ölçülür', 'Kurtarılabilecek akü şarj edilir', 'Gerekirse aracınıza uygun akü takılır'], 'time' => 'Genelde 15–30 dk'],
        ['slug' => 'zincir', 'icon' => 'shield', 'img' => 'kis-kar', 'name' => 'Kar Zinciri', 'text' => 'Kışın yolda kalmayın: lastik ebadınıza uygun kar zincirini bulur, nasıl takılacağını gösteririz.',
            'steps' => ['Lastik ebadınıza uygun zincir seçilir', 'Takma ve çıkarma gösterilir', 'Gerekirse dükkânda deneme yapılır'], 'time' => 'Birkaç dakika'],
    ],

    /*
    | Markalar — /markalar ve /markalar/{slug} sayfaları.
    | Stok durumu markaya ve ebada göre değişir. Yetkili bayilik: yalnızca Starmaxx (işletme teyit etti, 18 Ara 2026).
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
        ['slug' => 'starmaxx', 'name' => 'Starmaxx', 'country' => 'Türkiye', 'tier' => 'yerli', 'series' => [], 'text' => 'Ekonomik fiyatlı binek ve hafif ticari lastik arayanlar için yerli bir seçenek. Baştuğ Oto Lastik, Karaman\'da Starmaxx yetkili bayisidir.'],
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
