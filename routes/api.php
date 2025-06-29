<?php

use App\Http\Controllers\Api\LowonganController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\V1\Disnaker\LowonganController2;
use App\Http\Controllers\Api\V1\Disnaker\StatistikController;
use App\Http\Controllers\Api\V1\Disnaker\BeritaController;
use App\Http\Controllers\Api\V1\Disnaker\PengaduanController;
use App\Http\Controllers\Api\V1\Disnaker\KuesionerApiController; // Controller baru


// Lowongan API routes
Route::get('/lowongan/{id}', [LowonganController2::class, 'show']);
Route::prefix('v1/disnaker')->middleware('auth.apikey.disnaker')->group(function () {
    // ... (Route Lowongan, Berita, Pengaduan tetap sama) ...
    Route::get('/lowongan', [LowonganController2::class, 'index'])->name('api.disnaker.lowongan.index');
    Route::get('/lowongan/{id}', [LowonganController2::class, 'show'])->name('api.disnaker.lowongan.show');
    Route::get('/berita', [BeritaController::class, 'index'])->name('api.disnaker.berita.index');
    Route::get('/berita/{id}', [BeritaController::class, 'show'])->name('api.disnaker.berita.show');
    Route::post('/pengaduan', [PengaduanController::class, 'store'])->name('api.disnaker.pengaduan.store');

    // Route untuk Statistik
    Route::get('/statistik/persebaran-angkatan-kerja', [StatistikController::class, 'persebaranAngkatanKerja'])->name('api.disnaker.statistik.angkatan_kerja');
    Route::get('/statistik/sebaran-pendidikan', [StatistikController::class, 'sebaranPendidikan'])->name('api.disnaker.statistik.pendidikan');
    Route::get('/statistik/persebaran-domisili', [StatistikController::class, 'persebaranDomisili'])->name('api.disnaker.statistik.domisili');
    Route::get('/statistik/persebaran-umur', [StatistikController::class, 'persebaranUmur'])->name('api.disnaker.statistik.umur');
    Route::get('/statistik/minat-luar-negeri', [StatistikController::class, 'minatLuarNegeri'])->name('api.disnaker.statistik.minat_luar_negeri');
    
    // Rute Statistik Keterampilan yang Dipisah
    Route::get('/statistik/keterampilan-diharapkan', [StatistikController::class, 'keterampilanDiharapkan'])->name('api.disnaker.statistik.keterampilan_diharapkan');
    Route::get('/statistik/keterampilan-saat-ini', [StatistikController::class, 'keterampilanSaatIni'])->name('api.disnaker.statistik.keterampilan_saat_ini');
    Route::post('/kuesioner', [KuesionerApiController::class, 'store'])->name('api.disnaker.kuesioner.store');
});