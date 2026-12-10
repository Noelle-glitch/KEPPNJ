<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrganisasiController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\FlowController;
use App\Http\Controllers\HumanSurveyController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\KepshController;




Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/sertifikat-tim-kep', [CertificateController::class, 'index'])->name('sertifikat'); 
Route::get('/struktur-organisasi', [OrganisasiController::class, 'index'])->name('struktur');
Route::get('/alur-permohonan', [FlowController::class, 'index'])->name('alur');
Route::get('/kode-etik-survey-manusia', [HumanSurveyController::class, 'index'])->name('survei-manusia');
Route::get('/lang/{locale}', function (string $locale) {
    if (in_array($locale, ['id', 'en'])) {
        session(['locale' => $locale]);
    }
    return back();
})->name('lang.switch');
Route::get('/berita-dan-informasi', [NewsController::class, 'index'])->name('warta');

Route::get('/dashboard-kep', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/qna', [FaqController::class, 'index'])->name('faq');

Route::get('/komite-etik/kepsh', [KepshController::class, 'index'])->name('kepsh');

Route::get('/php-info-check', function () {
    return response()->json([
        'sapi' => PHP_SAPI,
        'thread_safe' => PHP_ZTS,
        'version' => PHP_VERSION,
    ]);
});
