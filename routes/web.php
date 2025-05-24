<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\KuesionerController;
use App\Http\Controllers\LowonganController;
use App\Http\Controllers\PengaduanController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\RedirectIfRoleMismatch;

// Public routes
Route::get('/', [WelcomeController::class, 'index'])->name('home');
Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{id}', [BeritaController::class, 'show'])->name('berita.show');
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('authenticate');
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'store'])->name('store');

// Public lowongan routes
Route::get('/lowongan/public', [LowonganController::class, 'index'])->name('lowongan.public');
Route::get('/lowongan/public/{id}', [LowonganController::class, 'show'])->name('lowongan.public.show');

// Forgot Password Routes
Route::get('/forgot-password', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'showForgotPasswordForm'])->name('forgot-password');
Route::post('/forgot-password', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'store'])->name('forgot-password.store');

// API untuk modal lowongan (public)
Route::get('/api/lowongan/{id}', [LowonganController::class, 'show']);

// Authenticated routes

// Route dashboard yang akan mengarahkan berdasarkan role
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function() {
        if (auth()->user()->hasRole('admin') || auth()->user()->hasRole('super_admin')) {
            return redirect('/admin');
        } elseif (auth()->user()->hasRole('kadis')) {
            return redirect()->route('kadis.dashboard');
        } elseif (auth()->user()->hasRole('kabid')) {
            return redirect()->route('kabid.dashboard');
        } else {
            return app()->make(DashboardController::class)->index();
        }
    })->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Kadis (Kepala Dinas) routes
Route::middleware(['auth', 'role:kadis'])->group(function () {
    Route::get('/kadis/dashboard', [DashboardController::class, 'kadis'])->name('kadis.dashboard');
});

// Kabid (Kepala Bidang) routes
Route::middleware(['auth', 'role:kabid'])->group(function () {
    Route::get('/kabid/dashboard', [DashboardController::class, 'kabid'])->name('kabid.dashboard');
});

// User routes (AKB, AKTB, BAK)
Route::middleware(['auth', 'role:user,akb,aktb,bak'])->group(function () {
    // AKB Dashboard
    Route::get('/akb/dashboard', [DashboardController::class, 'akb'])->name('dashboard.akb');

    // Status pekerjaan routes
    Route::get('/status-pekerjaan', [AuthController::class, 'statusPekerjaan'])->name('status-pekerjaan');
    Route::post('/status-pekerjaan', [AuthController::class, 'updateStatusPekerjaan'])->name('update-status-pekerjaan');

    // Profesi lain routes
    Route::get('/profesi-lain', [AuthController::class, 'profesiLain'])->name('profesi-lain');
    Route::post('/profesi-lain', [AuthController::class, 'updateProfesiLain'])->name('update-profesi-lain');
    
    // Profesi utama routes
    Route::get('/profesi-utama', [AuthController::class, 'profesiUtama'])->name('profesi-utama');
    Route::post('/profesi-utama', [AuthController::class, 'updateProfesiUtama'])->name('update-profesi-utama');

    // Kuesioner routes
    Route::post('/kuesioner', [KuesionerController::class, 'store'])->name('kuesioner.store');
    
    // Lowongan pekerjaan routes
    Route::get('/lowongan', [\App\Http\Controllers\AKB\LowonganController::class, 'index'])->name('lowongan.index');
    Route::get('/lowongan/create', [\App\Http\Controllers\AKB\LowonganController::class, 'create'])->name('lowongan.create');
    Route::post('/lowongan', [\App\Http\Controllers\AKB\LowonganController::class, 'store'])->name('lowongan.store');
    Route::get('/lowongan/{id}', [\App\Http\Controllers\AKB\LowonganController::class, 'show'])->name('lowongan.show');
    Route::get('/lowongan/{id}/edit', [\App\Http\Controllers\AKB\LowonganController::class, 'edit'])->name('lowongan.edit');
    Route::put('/lowongan/{id}', [\App\Http\Controllers\AKB\LowonganController::class, 'update'])->name('lowongan.update');
    Route::delete('/lowongan/{id}', [\App\Http\Controllers\AKB\LowonganController::class, 'destroy'])->name('lowongan.destroy');
    
    // Pengaduan routes
    Route::resource('pengaduan', PengaduanController::class)->only(['index', 'create', 'store', 'show']);
    Route::get('pengaduan/{id}/download', [PengaduanController::class, 'downloadLampiran'])->name('pengaduan.download');
});

// Bidang routes
Route::get('/bidang/sekretariat', function () {
    return view('bidang.sekretariat');
})->name('bidang.sekretariat');

Route::get('/bidang/penempatan-pelatihan', function () {
    return view('bidang.penempatan-pelatihan');
})->name('bidang.penempatan-pelatihan');

Route::get('/bidang/hubungan-industrial', function () {
    return view('bidang.hubungan-industrial');
})->name('bidang.hubungan-industrial');

Route::get('/bidang/koperasi-usaha-mikro', function () {
    return view('bidang.koperasi-usaha-mikro');
})->name('bidang.koperasi-usaha-mikro');

Route::get('/bidang/uptd-balai-latihan-kerja', function () {
    return view('bidang.uptd-balai-latihan-kerja');
})->name('bidang.uptd-balai-latihan-kerja');

Route::middleware(['auth', RedirectIfRoleMismatch::class . ':super_admin'])->group(function () {
    // Routes for Super Admin
    Route::get('/super-admin/dashboard', [SuperAdminController::class, 'index'])->name('super-admin.dashboard');
});

Route::middleware(['auth', RedirectIfRoleMismatch::class . ':admin'])->group(function () {
    // Routes for Admin
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
});
