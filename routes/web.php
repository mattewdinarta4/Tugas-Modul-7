<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\QueueController;
use App\Http\Controllers\VisitController;
use Illuminate\Support\Facades\Route;


Route::get('/', fn () => redirect()->route('login'));
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/lupa-password', [AuthController::class, 'showforgotpassword'])->name('password.request');
Route::post('/lupa-password', [AuthController::class, 'sendResetLink'])->name('password.email');

Route::middleware('receptionist')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/antrean', [QueueController::class, 'index'])->name('queue.index');

    Route::get('/pasien', [PatientController::class, 'index'])->name('patients.index');
    Route::get('/pasien/baru', [PatientController::class, 'create'])->name('patients.create');
    Route::post('/pasien', [PatientController::class, 'store'])->name('patients.store');
    
    Route::get('/kunjungan/baru', [VisitController::class, 'create'])->name('visits.create');
    Route::post('/kunjungan', [VisitController::class, 'store'])->name('visits.store');
    Route::get('/kunjungan/{visit}', [VisitController::class, 'show'])->name('visits.show');
    Route::post('/kunjungan/{visit}/check-in', [VisitController::class, 'checkIn'])->name('visits.checkin');
    Route::view('/laporan-harian', 'reports.index')->name('reports.index');
    Route::view('/profil-pengaturan', 'settings.index')->name('settings.index');

    // Halaman terpisah untuk Perawat, Dokter, dan Apoteker
    Route::view('/ttv', 'nurse.ttv', ['title' => 'Input Tanda Vital - Klinik Sehat'])->name('ttv.index');
    Route::view('/pemeriksaan', 'clinical.exam', ['title' => 'Pemeriksaan - Klinik Sehat'])->name('exam.index');
    Route::view('/riwayat', 'clinical.history', ['title' => 'Riwayat Medis - Klinik Sehat'])->name('history.index');
    Route::view('/resep', 'pharmacy.rx', ['title' => 'E-Resep - Klinik Sehat'])->name('rx.index');
    Route::view('/stok', 'pharmacy.stock', ['title' => 'Stok Obat - Klinik Sehat'])->name('stock.index');

    // Mengubah data pasien
    Route::put('/patients/{patient}', [PatientController::class, 'update'])->name('patients.update');

});