<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\QRCodeController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\PresensiController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\QRScanController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/about', fn() => view('about'))->name('about');
Route::get('/splash', fn() => view('splash'))->name('splash');

// Login admin & anggota
Route::get('/login/admin', [AuthController::class, 'showLoginForm'])->name('login.admin');
Route::get('/login/anggota', [AuthController::class, 'showLoginForm'])->name('login.anggota');

// Login umum
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman dashboard (proteksi login)
Route::middleware('auth')->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::post('/admin/buat-acara', [EventController::class, 'store'])->name('event.store');
    Route::post('/admin/acara', [EventController::class, 'store'])->name('event.store');
    Route::get('/admin/laporan', [LaporanController::class, 'index'])->name('admin.laporan');
    Route::get('/user/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/riwayat', [PresensiController::class, 'riwayat'])->name('presensi.riwayat');
    Route::get('/presensi/{id}', [PresensiController::class, 'scan'])->name('presensi.qr');
});

// Register
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

//acara
Route::get('/admin/buat-acara', [EventController::class, 'create'])->name('admin.buat-acara');
Route::post('/admin/simpan-acara', [EventController::class, 'store'])->name('admin.simpan-acara');

//qr code
Route::get('/admin/qrcode/{id}', [EventController::class, 'showQRCode'])->name('event.qrcode');

// Ini nanti tujuan QR Code-nya:
Route::get('/absensi/{id}', fn($id) => "Form absensi untuk event $id")->name('absensi.form');

//presensi
Route::get('/presensi/success', [PresensiController::class, 'success'])->name('presensi.success');

//laporan admin
Route::get('/admin/laporan/export-pdf', [LaporanController::class, 'exportPdf'])->name('admin.laporan.export');
Route::get('/admin/laporan/{id}', [LaporanController::class, 'laporanEvent'])->name('admin.laporan.event');

//Scan QR 
Route::post('/user/scan', [QRScanController::class, 'store'])->name('user.scan.store');
Route::post('/admin/qr-scan', [QRScanController::class, 'store'])->name('admin.qr.scan.store');

// QR Code Admin
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/qr', [QRCodeController::class, 'index'])->name('admin.qr_code.index');
    Route::post('/qr', [QRCodeController::class, 'submit'])->name('admin.qr.submit');
});
