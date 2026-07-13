<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\PoliAnakController;
use App\Http\Controllers\PoliGigiController;
use App\Http\Controllers\PoliKiaController;
use App\Http\Controllers\AuditTrailController;
use App\Http\Controllers\BackupController;

// =========================
// HALAMAN PUBLIK
// =========================

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/layanan', [HomeController::class, 'layanan'])->name('layanan');
Route::get('/tentang-kami', [HomeController::class, 'tentangKami'])->name('tentangkami');

Route::get('/layanan/konsultasi-gizi', [HomeController::class, 'konsultasiGizi'])->name('layanan.konsultasi_gizi');
Route::get('/layanan/pemantauan-pertumbuhan', [HomeController::class, 'pemantauanPertumbuhan'])->name('layanan.pemantauan_pertumbuhan');
Route::get('/layanan/edukasi-gizi', [HomeController::class, 'edukasiGizi'])->name('layanan.edukasi_gizi');
Route::get('/layanan/diet-terapi', [HomeController::class, 'dietTerapi'])->name('layanan.diet_terapi');

// =========================
// AUTHENTICATION
// =========================

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// =========================
// HALAMAN SETELAH LOGIN
// =========================

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/backup-database', [BackupController::class, 'backup'])
    ->name('backup.database');
    Route::get('/recovery-database', [BackupController::class, 'showRecoveryForm'])
    ->name('recovery.form');

    Route::post('/recovery-database', [BackupController::class, 'restore'])
    ->name('recovery.database');

    // =========================
    // PASIEN
    // =========================

    Route::get('/pasien', [PasienController::class, 'index'])->name('pasien.index');
    Route::get('/pasien/create', [PasienController::class, 'create'])->name('pasien.create');
    Route::post('/pasien', [PasienController::class, 'store'])->name('pasien.store');
    Route::get('/pasien/{pasien}', [PasienController::class, 'show'])->name('pasien.show');
    Route::get('/pasien/{pasien}/edit', [PasienController::class, 'edit'])->name('pasien.edit');
    Route::put('/pasien/{pasien}', [PasienController::class, 'update'])->name('pasien.update');
    Route::delete('/pasien/{pasien}', [PasienController::class, 'destroy'])->name('pasien.destroy');

    // Arsip pasien (soft deleted)
    Route::get('/pasien-arsip', [PasienController::class, 'arsip'])->name('pasien.arsip');
    Route::post('/pasien-arsip/{id}/restore', [PasienController::class, 'restore'])->name('pasien.restore');

    // =========================
    // POLI ANAK
    // =========================

    Route::resource('poli_anak', PoliAnakController::class);
    Route::get('/poli_anak/export/pdf', [PoliAnakController::class, 'exportPdf'])->name('poli_anak.export.pdf');
    Route::post('/poli_anak/{poli_anak}/dokumen', [PoliAnakController::class, 'uploadDokumen'])->name('poli_anak.dokumen.upload');
    Route::delete('/dokumen-anak/{dokumen}', [PoliAnakController::class, 'hapusDokumen'])->name('poli_anak.dokumen.hapus');

            // =========================
        // POLI GIGI
        // =========================

        Route::resource('poli_gigi', PoliGigiController::class)
            ->names('poligigi')
            ->parameters([
                'poli_gigi' => 'poligigi'
            ]);

        Route::get('/poli_gigi/export/pdf', [PoliGigiController::class, 'exportPdf'])
            ->name('poligigi.export.pdf');

        Route::post('/poli_gigi/{poligigi}/dokumen',
            [PoliGigiController::class, 'uploadDokumen'])
            ->name('poligigi.dokumen.upload');

        Route::delete('/dokumen-gigi/{dokumen}',
            [PoliGigiController::class, 'hapusDokumen'])
            ->name('poligigi.dokumen.hapus');

    // =========================
    // POLI KIA
    // =========================

    Route::resource('poli-kia', PoliKiaController::class)->parameters(['poli-kia' => 'poliKia']);
    Route::get('/poli-kia/export/pdf', [PoliKiaController::class, 'exportPdf'])->name('poli-kia.export.pdf');
    Route::post('/poli-kia/{poliKia}/dokumen', [PoliKiaController::class, 'uploadDokumen'])->name('poli-kia.dokumen.upload');
    Route::delete('/dokumen-kia/{dokumen}', [PoliKiaController::class, 'hapusDokumen'])->name('poli-kia.dokumen.hapus');

    // =========================
    // AUDIT TRAIL
    // =========================

    Route::get('/audit-trail', [AuditTrailController::class, 'index'])->name('audit-trail.index');
    Route::get('/audit-trail/{activity}', [AuditTrailController::class, 'show'])->name('audit-trail.show');
});