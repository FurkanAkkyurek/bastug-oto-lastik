<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\QuoteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/lastikler', [PageController::class, 'tires'])->name('tires');
Route::get('/markalar', [PageController::class, 'brands'])->name('brands');
Route::get('/markalar/{slug}', [PageController::class, 'brand'])->name('brand');
Route::get('/hizmetler', [PageController::class, 'services'])->name('services');
Route::get('/iletisim', [PageController::class, 'contact'])->name('contact');

Route::post('/teklif', [QuoteController::class, 'store'])
    ->middleware('throttle:6,1')
    ->name('quote');

Route::get('/kvkk', [PageController::class, 'privacy'])->name('privacy');
Route::get('/sitemap.xml', [PageController::class, 'sitemap'])->name('sitemap');
