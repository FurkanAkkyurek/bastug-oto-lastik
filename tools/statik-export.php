<?php
// Laravel sitesini statik HTML'e çevirir: php export.php <laravel-dizini> <çıktı-dizini>
[$_, $app_dir, $out] = $argv;
$B='https://karamanlastik.com';
$H = 'http://statik.test';
putenv("APP_URL=$H"); $_ENV['APP_URL'] = $H; $_SERVER['APP_URL'] = $H;
require $app_dir . '/vendor/autoload.php';
$app = require $app_dir . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$app->instance("request", Illuminate\Http\Request::create($H . "/", "GET")); $kernel->bootstrap(); config(["app.url" => $H]);
$brands = array_column(config('site.brands'), 'slug');
$pages = ['/' => 'index.html', '/lastikler' => 'lastikler.html', '/markalar' => 'markalar.html', '/hizmetler' => 'hizmetler.html', '/iletisim' => 'iletisim.html', '/kvkk' => 'kvkk.html'];
foreach ($brands as $b) $pages["/markalar/$b"] = "markalar-$b.html";
$map = function ($path) use ($brands) {
    if (preg_match('#^/markalar/([\w-]+)$#', $path, $m)) return "markalar-{$m[1]}.html";
    if ($path === '' || $path === '/') return 'index.html';
    if (in_array(ltrim($path, '/'), ['lastikler', 'markalar', 'hizmetler', 'iletisim', 'kvkk'])) return ltrim($path, '/') . '.html';
    return ltrim($path, '/');
};
@mkdir($out, 0777, true);
foreach ($pages as $uri => $file) {
    $req = Illuminate\Http\Request::create($H . $uri, 'GET');
    $res = $kernel->handle($req);
    $html = $res->getContent();
    if ($res->getStatusCode() !== 200) { fwrite(STDERR, "HATA $uri {$res->getStatusCode()}\n"); }
    // kanonik ve og:url mutlak kalsın, .html'li adresle
    $abs = $B . '/' . ($file === 'index.html' ? '' : $file);
    $html = preg_replace('#(<link rel="canonical" href=")[^"]*(")#', '${1}' . $abs . '${2}', $html);
    $html = preg_replace('#(<meta property="og:url" content=")[^"]*(")#', '${1}' . $abs . '${2}', $html);
    // öznitelik içindeki site adreslerini göreli yap
    $html = preg_replace_callback('#(href|src|action|data-contact|data-img|data-base)="' . preg_quote($H, '#') . '(/[^"?\#]*)?([?\#][^"]*)?"#', function ($m) use ($map) {
        return $m[1] . '="' . $map($m[2] ?? '') . ($m[3] ?? '') . '"';
    }, $html);
    $html = preg_replace_callback('#(srcset)="([^"]*)"#', function ($m) use ($H) { return $m[1] . '="' . str_replace($H . '/', '', $m[2]) . '"'; }, $html);
    $html = str_replace(' ' . $H . '/img/', ' img/', $html);
    $html = str_replace($H, $B, $html);
    $html = preg_replace('#<input type="hidden" name="_token"[^>]*>\s*#', '', $html);
    $html = str_replace('action="teklif"', 'action="#"', $html);
    file_put_contents("$out/$file", $html);
    $kernel->terminate($req, $res);
}
// site haritası
$req = Illuminate\Http\Request::create($H . '/sitemap.xml', 'GET');
$xml = $kernel->handle($req)->getContent();
$xml = preg_replace_callback('#<loc>' . preg_quote($H, '#') . '(/[^<]*)?</loc>#', fn ($m) => '<loc>' . $B . '/' . ($map($m[1] ?? '') === 'index.html' ? '' : $map($m[1] ?? '')) . '</loc>', $xml);
file_put_contents("$out/sitemap.xml", $xml);
echo count($pages) . " sayfa\n";

// varlıkları kopyala
foreach (['css', 'js', 'img', 'fonts'] as $d) { exec('cp -r ' . escapeshellarg("$app_dir/public/$d") . ' ' . escapeshellarg("$out/")); }
foreach (['favicon.svg', 'favicon.ico', 'site.webmanifest', 'robots.txt'] as $f) { @copy("$app_dir/public/$f", "$out/$f"); }
