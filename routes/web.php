<?php

use Illuminate\Support\Facades\Route;

// =====================================================
// IMPORT CONTROLLER
// =====================================================

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PetugasDashboardController;
use App\Http\Controllers\MasyarakatDashboardController;

use App\Http\Controllers\PendudukController;
use App\Http\Controllers\JenisBantuanController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\PenerimaBantuanController;
use App\Http\Controllers\PengajuanController;

use App\Http\Controllers\AkunMasyarakatController;
use App\Http\Controllers\AkunPetugasController;
use App\Http\Controllers\LaporanController;

use App\Http\Controllers\MasyarakatPengajuanController;
use App\Http\Controllers\MasyarakatStatusPengajuanController;
use App\Http\Controllers\MasyarakatProfileController;

use App\Http\Controllers\PetugasLaporanController;
use App\Http\Controllers\PetugasVerifikasiKriteriaController;

use App\Http\Controllers\PublikBansosController;

// =====================================================
// HALAMAN UTAMA / BERANDA PUBLIK
// =====================================================

Route::get('/', function () {
    return view('beranda');
})->name('beranda');

// =====================================================
// LAYANAN PUBLIK BANSOS DESA PUNTIK
// BISA DIAKSES TANPA LOGIN
// =====================================================

// 1. Data Masyarakat
Route::get(
    '/data-masyarakat',
    [PublikBansosController::class, 'dataMasyarakat']
)->name('publik.data-masyarakat');

// 2. Informasi Bantuan
Route::get(
    '/informasi-bantuan',
    [PublikBansosController::class, 'informasiBantuan']
)->name('publik.informasi-bantuan');

// 3. Cek Bansos
Route::get(
    '/cek-bansos',
    [PublikBansosController::class, 'cekBansos']
)->name('publik.cek-bansos');

// =====================================================
// AUTHENTICATION
// =====================================================

// Login
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

// Register
Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.process');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// =====================================================
// FORGOT PASSWORD
// =====================================================

Route::get(
    '/forgot-password',
    [AuthController::class, 'showForgotPassword']
)->name('password.request');

Route::post(
    '/forgot-password',
    [AuthController::class, 'sendResetLink']
)->name('password.email');

Route::get(
    '/reset-password/{token}',
    [AuthController::class, 'showResetPassword']
)->name('password.reset');

Route::post(
    '/reset-password',
    [AuthController::class, 'resetPassword']
)->name('password.update');

// =====================================================
// ADMIN
// =====================================================

Route::middleware(['auth', 'role:admin'])->group(function () {

    // Dashboard Admin
    Route::get(
        '/admin/dashboard',
        [DashboardController::class, 'admin']
    )->name('admin.dashboard');

    // Data Penduduk
    Route::resource('penduduk', PendudukController::class);

    // Jenis Bantuan
    Route::resource('jenis-bantuan', JenisBantuanController::class);

    // Data Kriteria
    Route::resource('kriteria', KriteriaController::class);

    // Penerima Bantuan
    Route::resource('penerima-bantuan', PenerimaBantuanController::class);

    // Pengajuan Bantuan Admin
    Route::resource('pengajuan', PengajuanController::class);

    // Laporan Admin
    Route::get(
        '/laporan',
        [LaporanController::class, 'index']
    )->name('laporan.index');

    // Export Laporan Admin
    Route::get(
        '/laporan/export',
        [LaporanController::class, 'export']
    )->name('laporan.export');

    // =============================================
    // AKUN MASYARAKAT
    // =============================================

    Route::get(
        '/akun-masyarakat',
        [AkunMasyarakatController::class, 'index']
    )->name('akun-masyarakat.index');

    Route::get(
        '/akun-masyarakat/create',
        [AkunMasyarakatController::class, 'create']
    )->name('akun-masyarakat.create');

    Route::post(
        '/akun-masyarakat',
        [AkunMasyarakatController::class, 'store']
    )->name('akun-masyarakat.store');

    Route::get(
        '/akun-masyarakat/{user}',
        [AkunMasyarakatController::class, 'show']
    )->name('akun-masyarakat.show');

    Route::delete(
        '/akun-masyarakat/{user}',
        [AkunMasyarakatController::class, 'destroy']
    )->name('akun-masyarakat.destroy');

    // =============================================
    // AKUN PETUGAS
    // =============================================

    Route::get(
        '/akun-petugas',
        [AkunPetugasController::class, 'index']
    )->name('akun-petugas.index');

    Route::get(
        '/akun-petugas/create',
        [AkunPetugasController::class, 'create']
    )->name('akun-petugas.create');

    Route::post(
        '/akun-petugas',
        [AkunPetugasController::class, 'store']
    )->name('akun-petugas.store');

    Route::get(
        '/akun-petugas/{user}',
        [AkunPetugasController::class, 'show']
    )->name('akun-petugas.show');

    Route::delete(
        '/akun-petugas/{user}',
        [AkunPetugasController::class, 'destroy']
    )->name('akun-petugas.destroy');

});

// =====================================================
// PETUGAS
// =====================================================

Route::middleware(['auth', 'role:petugas'])->group(function () {

    // Dashboard Petugas
    Route::get(
        '/petugas/dashboard',
        [PetugasDashboardController::class, 'index']
    )->name('petugas.dashboard');

    // Penerima Bantuan Petugas
    Route::resource(
        'petugas/penerima-bantuan',
        PenerimaBantuanController::class
    )->names('petugas.penerima-bantuan');

    // Pengajuan Bantuan Petugas
    Route::resource(
        'petugas/pengajuan',
        PengajuanController::class
    )->names('petugas.pengajuan');

    // Verifikasi Kriteria
    Route::get(
        '/petugas/verifikasi-kriteria',
        [PetugasVerifikasiKriteriaController::class, 'index']
    )->name('petugas.verifikasi-kriteria.index');

    // Laporan Petugas
    Route::get(
        '/petugas/laporan',
        [PetugasLaporanController::class, 'index']
    )->name('petugas.laporan.index');

    // Export Laporan
    Route::get(
        '/petugas/laporan/export',
        [PetugasLaporanController::class, 'export']
    )->name('petugas.laporan.export');

});

// =====================================================
// MASYARAKAT
// =====================================================

Route::middleware(['auth', 'role:masyarakat'])
    ->prefix('masyarakat')
    ->name('masyarakat.')
    ->group(function () {

        // =============================================
        // DASHBOARD MASYARAKAT
        // =============================================

        Route::get(
            '/dashboard',
            [MasyarakatDashboardController::class, 'index']
        )->name('dashboard');

        // =============================================
        // PENGAJUAN BANTUAN
        // =============================================

        Route::get(
            '/pengajuan',
            [MasyarakatPengajuanController::class, 'index']
        )->name('pengajuan.index');

        Route::get(
            '/pengajuan/create',
            [MasyarakatPengajuanController::class, 'create']
        )->name('pengajuan.create');

        Route::post(
            '/pengajuan',
            [MasyarakatPengajuanController::class, 'store']
        )->name('pengajuan.store');

        Route::get(
            '/pengajuan/{pengajuan}',
            [MasyarakatPengajuanController::class, 'show']
        )->name('pengajuan.show');

        // =============================================
        // STATUS PENGAJUAN
        // =============================================

        Route::get(
            '/status-pengajuan',
            [MasyarakatStatusPengajuanController::class, 'index']
        )->name('status-pengajuan');

        // =============================================
        // PROFIL MASYARAKAT
        // =============================================

        Route::get(
            '/profile',
            [MasyarakatProfileController::class, 'index']
        )->name('profile');

        Route::put(
            '/profile',
            [MasyarakatProfileController::class, 'update']
        )->name('profile.update');

        Route::put(
            '/profile/password',
            [MasyarakatProfileController::class, 'updatePassword']
        )->name('profile.password');

    });

// =====================================================
// SELESAI ROUTES
// =====================================================