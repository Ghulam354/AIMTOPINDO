<?php

use App\Http\Controllers\WebController;
use App\Http\Controllers\KerjaSamaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\App;





Route::get('/',[WebController::class,'HalamanUtama']);
Route::get('/lingkupbisnis/Bioteknologi',[WebController::class,'LingkupBisnisBioteknologi']);
Route::get('/lingkupbisnis/NonChemicalProcessingTechnology',[WebController::class,'LingkupBisnisNonChemicalProcessingTechnology']);
Route::get('/lingkupbisnis/GasOilService',[WebController::class,'LingkupBisnisGasOilService']);
Route::get('/Tentang/ProfilPerusahaan',[WebController::class,'ProfilPerusahaan']);
Route::get('/Tentang/SumberDayaManusia',[WebController::class,'SDM']);
Route::get('/HubungiKami',[WebController::class,'hubungikami']);
Route::post('/HubungiKami', [ContactController::class, 'kirim'])
    ->name('hubungi.kami.kirim');
Route::get('/Galeri',[WebController::class,'Galeri']);
Route::get('/GaleriV2',[WebController::class,'Galeri2'])->name('GaleriV2');

Route::get('/lang/{locale}', function ($locale) {
    if (!in_array($locale, ['id', 'en'])) abort(400);

    session(['locale' => $locale]); 
    app()->setLocale($locale);     

    return redirect()->back();
});

