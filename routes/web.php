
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
// 1. BERANDA PUBLIK
// =====================================================

Route::get('/', function () {
    return view('beranda');
})->name('beranda');


// =====================================================
// 2. LAYANAN PUBLIK BANSOS DESA PUNTIK
// =====================================================

Route::controller(PublikBansosController::class)->group(function () {

    Route::get('/data-masyarakat', 'dataMasyarakat')
        ->name('publik.data-masyarakat');

    Route::get('/informasi-bantuan', 'informasiBantuan')
        ->name('publik.informasi-bantuan');

    Route::get('/cek-bansos', 'cekBansos')
        ->name('publik.cek-bansos');

});


// =====================================================
// 3. AUTHENTICATION
// =====================================================

Route::controller(AuthController::class)->group(function () {

    // Login
    Route::get('/login', 'showLogin')
        ->name('login');

    Route::post('/login', 'login')
        ->name('login.process');

    // Register
    Route::get('/register', 'showRegister')
        ->name('register');

    Route::post('/register', 'register')
        ->name('register.process');

    // Logout
    Route::post('/logout', 'logout')
        ->middleware('auth')
        ->name('logout');

    // Forgot Password
    Route::get('/forgot-password', 'showForgotPassword')
        ->name('password.request');

    Route::post('/forgot-password', 'sendResetLink')
        ->name('password.email');

    // Reset Password
    Route::get('/reset-password/{token}', 'showResetPassword')
        ->name('password.reset');

    Route::post('/reset-password', 'resetPassword')
        ->name('password.update');

});


// =====================================================
// 4. ADMIN
// =====================================================

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard Admin
        Route::get('/dashboard', [DashboardController::class, 'admin'])
            ->name('dashboard');


        // ---------------------------------------------
        // DATA MASTER
        // ---------------------------------------------

        Route::resource('penduduk', PendudukController::class);

        Route::resource('jenis-bantuan', JenisBantuanController::class);

        Route::resource('kriteria', KriteriaController::class);


        // ---------------------------------------------
        // PENERIMA BANTUAN
        // ---------------------------------------------

        Route::resource(
            'penerima-bantuan',
            PenerimaBantuanController::class
        );


        // ---------------------------------------------
        // PENGAJUAN BANTUAN
        // ---------------------------------------------

        Route::resource('pengajuan', PengajuanController::class);


        // ---------------------------------------------
        // LAPORAN
        // ---------------------------------------------

        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan.index');

        Route::get('/laporan/export', [LaporanController::class, 'export'])
            ->name('laporan.export');


        // ---------------------------------------------
        // AKUN MASYARAKAT
        // ---------------------------------------------

        Route::resource(
            'akun-masyarakat',
            AkunMasyarakatController::class
        )->only([
            'index',
            'create',
            'store',
            'show',
            'destroy'
        ]);


        // ---------------------------------------------
        // AKUN PETUGAS
        // ---------------------------------------------

        Route::resource(
            'akun-petugas',
            AkunPetugasController::class
        )->only([
            'index',
            'create',
            'store',
            'show',
            'destroy'
        ]);

});


// =====================================================
// 5. PETUGAS
// =====================================================

Route::middleware(['auth', 'role:petugas'])
    ->prefix('petugas')
    ->name('petugas.')
    ->group(function () {

        // ---------------------------------------------
        // DASHBOARD PETUGAS
        // ---------------------------------------------

        Route::get('/dashboard', [PetugasDashboardController::class, 'index'])
            ->name('dashboard');


        // ---------------------------------------------
        // DATA MASTER PETUGAS
        // ---------------------------------------------

        Route::resource('penduduk', PendudukController::class);

        Route::resource('jenis-bantuan', JenisBantuanController::class);

        Route::resource('kriteria', KriteriaController::class);


        // ---------------------------------------------
        // PENERIMA BANTUAN
        // ---------------------------------------------

        Route::resource(
            'penerima-bantuan',
            PenerimaBantuanController::class
        );


        // ---------------------------------------------
        // PENGAJUAN BANTUAN
        // ---------------------------------------------

        Route::resource(
            'pengajuan',
            PengajuanController::class
        );


        // ---------------------------------------------
        // VERIFIKASI KRITERIA
        // ---------------------------------------------

        Route::get(
            '/verifikasi-kriteria',
            [PetugasVerifikasiKriteriaController::class, 'index']
        )->name('verifikasi-kriteria.index');


        // ---------------------------------------------
        // LAPORAN PETUGAS
        // ---------------------------------------------

        Route::get('/laporan', [PetugasLaporanController::class, 'index'])
            ->name('laporan.index');

        Route::get('/laporan/export', [PetugasLaporanController::class, 'export'])
            ->name('laporan.export');

});


// =====================================================
// 6. MASYARAKAT
// =====================================================

Route::middleware(['auth', 'role:masyarakat'])
    ->prefix('masyarakat')
    ->name('masyarakat.')
    ->group(function () {

        // ---------------------------------------------
        // DASHBOARD MASYARAKAT
        // ---------------------------------------------

        Route::get(
            '/dashboard',
            [MasyarakatDashboardController::class, 'index']
        )->name('dashboard');


        // ---------------------------------------------
        // PENGAJUAN BANTUAN
        // ---------------------------------------------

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


        // ---------------------------------------------
        // STATUS PENGAJUAN
        // ---------------------------------------------

        Route::get(
            '/status-pengajuan',
            [MasyarakatStatusPengajuanController::class, 'index']
        )->name('status-pengajuan');


        // ---------------------------------------------
        // PROFIL MASYARAKAT
        // ---------------------------------------------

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
