<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home', [
            'categories' => config('site.categories'),
            'services' => config('site.services'),
            'brands' => config('site.brands'),
            'featured' => $this->featured(),
        ]);
    }

    /** Marka + model listesi (ürün kartları için). */
    public static function models(?string $slug = null): array
    {
        $out = [];
        foreach (config('site.brands') as $b) {
            if ($slug && $b['slug'] !== $slug) {
                continue;
            }
            foreach (config('site.models.' . $b['slug'], []) as [$model, $season]) {
                $out[] = ['brand' => $b['name'], 'slug' => $b['slug'], 'tier' => $b['tier'], 'model' => $model, 'season' => $season];
            }
        }

        return $out;
    }

    private function featured(): array
    {
        $pick = [
            ['michelin', 'Primacy 4+'], ['continental', 'PremiumContact 7'], ['bridgestone', 'Blizzak LM005'],
            ['goodyear', 'Vector 4Seasons Gen-3'], ['pirelli', 'Cinturato P7'], ['hankook', 'Kinergy 4S 2'],
            ['lassa', 'Snoways 4'], ['petlas', 'Velox Sport PT741'], ['starmaxx', 'Novaro ST532'], ['bfgoodrich', 'All-Terrain T/A KO2'],
        ];
        $all = collect(self::models());

        return collect($pick)->map(fn ($p) => $all->first(fn ($m) => $m['slug'] === $p[0] && $m['model'] === $p[1]))->filter()->values()->all();
    }

    public function privacy()
    {
        return view('pages.privacy');
    }

    public function tires()
    {
        return view('pages.tires', ['categories' => config('site.categories'), 'featured' => $this->featured()]);
    }

    public function brands()
    {
        $brands = collect(config('site.brands'));

        return view('pages.brands', [
            'groups' => collect(config('site.tiers'))
                ->map(fn ($label, $key) => ['label' => $label, 'brands' => $brands->where('tier', $key)->values()])
                ->filter(fn ($g) => $g['brands']->isNotEmpty()),
            'total' => $brands->count(),
            'featured' => $this->featured(),
        ]);
    }

    public function brand(string $slug)
    {
        $brands = collect(config('site.brands'));
        $brand = $brands->firstWhere('slug', $slug);
        abort_unless($brand, 404);

        return view('pages.brand', [
            'brand' => $brand,
            'tier' => config('site.tiers.' . $brand['tier']),
            'models' => self::models($slug),
            'others' => $brands->where('slug', '!=', $slug)->where('tier', $brand['tier'])->take(4)->values(),
            'categories' => config('site.categories'),
        ]);
    }

    public function services()
    {
        return view('pages.services', ['services' => config('site.services'), 'categories' => config('site.categories')]);
    }

    public function contact()
    {
        return view('pages.contact', [
            'categories' => config('site.categories'),
            'brands' => config('site.brands'),
        ]);
    }

    public function sitemap(): Response
    {
        $urls = [
            [route('home'), '1.0'],
            [route('tires'), '0.9'],
            [route('brands'), '0.9'],
            [route('services'), '0.8'],
            [route('contact'), '0.8'],
            [route('privacy'), '0.2'],
        ];
        foreach (config('site.brands') as $b) {
            $urls[] = [route('brand', $b['slug']), '0.6'];
        }

        $lastmod = date('Y-m-d', max(filemtime(config_path('site.php')), filemtime(resource_path('views/pages/home.blade.php'))));
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
            . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as [$loc, $priority]) {
            $xml .= "  <url><loc>" . e($loc) . "</loc><lastmod>{$lastmod}</lastmod><changefreq>monthly</changefreq><priority>{$priority}</priority></url>\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
