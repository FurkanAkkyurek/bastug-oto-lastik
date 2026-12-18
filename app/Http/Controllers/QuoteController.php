<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Lastik teklif formu. Site veritabanı kullanmaz: talep işletmenin
 * e-posta adresine (SITE_EMAIL) gönderilir; adres yoksa log'a yazılır.
 */
class QuoteController extends Controller
{
    public function store(Request $request)
    {
        // Bot tuzağı: gerçek kullanıcı bu alanı görmez.
        if ($request->filled('website')) {
            return back()->with('quote_ok', true);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'phone' => ['required', 'string', 'max:25', 'regex:/^[0-9 +()\-]{10,}$/'],
            'width' => ['nullable', 'string', 'max:5'],
            'ratio' => ['nullable', 'string', 'max:5'],
            'rim' => ['nullable', 'string', 'max:5'],
            'season' => ['nullable', 'string', 'max:40'],
            'brand' => ['nullable', 'string', 'max:40'],
            'model' => ['nullable', 'string', 'max:60'],
            'unknown' => ['nullable', 'boolean'],
            'car' => ['nullable', 'required_if:unknown,1', 'string', 'max:80'],
            'kvkk' => ['accepted'],
            'qty' => ['nullable', 'integer', 'min:1', 'max:8'],
            'note' => ['nullable', 'string', 'max:600'],
        ], [], [
            'name' => 'ad soyad',
            'phone' => 'telefon',
            'note' => 'not',
            'car' => 'araç bilgisi',
            'kvkk' => 'aydınlatma metni onayı',
        ]);

        if (! empty($data['unknown'])) {
            $data['width'] = $data['ratio'] = $data['rim'] = null;
        }

        $size = trim(($data['width'] ?? '') . '/' . ($data['ratio'] ?? '') . ' R' . ($data['rim'] ?? ''), '/ R');

        $body = implode("\n", array_filter([
            'Yeni lastik teklif talebi — karamanlastik.com',
            '',
            'Ad soyad: ' . $data['name'],
            'Telefon: ' . $data['phone'],
            $size ? 'Ebat: ' . ($data['width'] ?? '?') . '/' . ($data['ratio'] ?? '?') . ' R' . ($data['rim'] ?? '?') : null,
            !empty($data['season']) ? 'Tür: ' . $data['season'] : null,
            !empty($data['unknown']) ? 'Ebat: bilmiyor — Araç: ' . ($data['car'] ?? '?') : null,
            !empty($data['brand']) ? 'Marka tercihi: ' . $data['brand'] : null,
            !empty($data['model']) ? 'Model: ' . $data['model'] : null,
            !empty($data['qty']) ? 'Adet: ' . $data['qty'] : null,
            !empty($data['note']) ? "Not: " . $data['note'] : null,
        ], fn ($l) => $l !== null));

        $to = config('site.email');

        try {
            if ($to) {
                Mail::raw($body, function ($m) use ($to, $data) {
                    $m->to($to)->subject('Lastik teklif talebi: ' . $data['name']);
                });
            } else {
                Log::info($body);
            }
        } catch (\Throwable $e) {
            Log::error('Teklif e-postası gönderilemedi: ' . $e->getMessage() . "\n" . $body);

            return back()->withInput()->with('quote_error', true);
        }

        return back()->with('quote_ok', true);
    }
}
