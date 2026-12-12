<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeveloperController;
use App\Http\Controllers\KehadiranController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

// Halaman utama langsung menuju dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Semua halaman membutuhkan login
Route::middleware(['auth'])->group(function () {

    // Dashboard utama
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // CRUD Data Kelas
    Route::resource('kelas', KelasController::class);

    // Kartu QR Pelajar (massal & satuan)
    Route::get('/siswa/kartu-massal', [SiswaController::class, 'kartuMassal'])
        ->name('siswa.kartu-massal');
    Route::get('/siswa/{siswa}/kartu', [SiswaController::class, 'kartu'])
        ->name('siswa.kartu');

    // CRUD Data Siswa
    Route::resource('siswa', SiswaController::class);

    // Fitur Kehadiran & Absensi QR
    Route::get('/absensi', [KehadiranController::class, 'index'])
        ->name('kehadiran.index');
    Route::post('/absensi/batch', [KehadiranController::class, 'storeBatch'])
        ->name('kehadiran.store-batch');

    Route::get('/absensi/scan', [KehadiranController::class, 'scan'])
        ->name('kehadiran.scan');
    Route::post('/absensi/scan', [KehadiranController::class, 'scanStore'])
        ->name('kehadiran.scan-store');

    Route::get('/absensi/rekap', [KehadiranController::class, 'rekap'])
        ->name('kehadiran.rekap');
    Route::patch('/absensi/{kehadiran}', [KehadiranController::class, 'updateSingle'])
        ->name('kehadiran.update');
    Route::delete('/absensi/{kehadiran}', [KehadiranController::class, 'destroy'])
        ->name('kehadiran.destroy');

    Route::get('/absensi/export-csv', [KehadiranController::class, 'exportCsv'])
        ->name('kehadiran.export-csv');
    Route::get('/absensi/laporan', [KehadiranController::class, 'laporan'])
        ->name('kehadiran.laporan');

    // Pengaturan Sekolah
    Route::get('/pengaturan', [PengaturanController::class, 'edit'])
        ->name('pengaturan.edit');
    Route::put('/pengaturan', [PengaturanController::class, 'update'])
        ->name('pengaturan.update');

    // Studio Tema & Warna + Opsi Pengembang
    Route::get('/tema', [DeveloperController::class, 'themesPage'])
        ->name('developer.tema');
    Route::get('/pengembang', [DeveloperController::class, 'index'])
        ->name('developer.index');
    Route::put('/pengembang/config', [DeveloperController::class, 'updateConfig'])
        ->name('developer.update-config');
    Route::post('/pengembang/tema', [DeveloperController::class, 'switchTheme'])
        ->name('developer.switch-theme');
    Route::post('/pengembang/mode-gelap', [DeveloperController::class, 'toggleMode'])
        ->name('developer.toggle-mode');
    Route::post('/pengembang/cache', [DeveloperController::class, 'clearCache'])
        ->name('developer.clear-cache');
    Route::post('/pengembang/seed-absensi', [DeveloperController::class, 'seedDemoAttendance'])
        ->name('developer.seed-attendance');
    Route::delete('/pengembang/reset-absensi', [DeveloperController::class, 'resetDemoAttendance'])
        ->name('developer.reset-attendance');
    Route::delete('/pengembang/clear-log', [DeveloperController::class, 'clearLog'])
        ->name('developer.clear-log');

    // Pengaturan Profil Pengguna
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// Login dan Register Laravel Breeze
require __DIR__.'/auth.php';
