@php
    $a = config('site.address');
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'TireShop',
        'name' => config('site.name'),
        'url' => url('/'),
        'telephone' => config('site.phone_e164'),
        'image' => asset('img/og-image.jpg'),
        'logo' => asset('img/apple-touch-icon.png'),
        'priceRange' => '₺₺',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $a['line'],
            'addressLocality' => $a['district'],
            'addressRegion' => $a['city'],
            'postalCode' => $a['postal'],
            'addressCountry' => $a['country'],
        ],
        'openingHours' => collect(config('site.hours'))->pluck('schema')->filter()->values()->all(),
        'hasMap' => config('site.google.url'),
        'geo' => ['@type' => 'GeoCoordinates', 'latitude' => config('site.geo.lat'), 'longitude' => config('site.geo.lng')],
        'aggregateRating' => [
            '@type' => 'AggregateRating',
            'ratingValue' => str_replace(',', '.', config('site.google.rating')),
            'reviewCount' => config('site.google.reviews'),
            'bestRating' => 5,
        ],
        'brand' => collect(config('site.brands'))->map(fn ($b) => ['@type' => 'Brand', 'name' => $b['name']])->all(),
    ];
    $faqSchema = request()->routeIs('home', 'services') ? [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => collect(config('site.faq'))->map(fn ($f) => [
            '@type' => 'Question',
            'name' => $f['q'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
        ])->all(),
    ] : null;
@endphp
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@if ($faqSchema)<script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>@endif
