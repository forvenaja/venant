<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\QueueController;
use App\Http\Controllers\AdminController;


// Route khusus admin untuk tambah antrian dari dashboard (harus login admin)
Route::post('/admin/tambah-antrian', [QueueController::class, 'storeFromAdmin'])
    ->name('admin.tambah-antrian')
    ->middleware('auth'); // atau middleware admin kamu 
// ==============================
// 1. HALAMAN LOGIN & LOGOUT
// ==============================
Route::get('/', [AuthController::class, 'showLogin']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==============================
// 2. HALAMAN PUBLIK (Pasien & Layar TV)
// ==============================
Route::get('/daftar', [QueueController::class, 'index']);           // Form daftar antrian
Route::post('/daftar', [QueueController::class, 'store']);         // Simpan antrian baru
Route::get('/antrian-terkini', [QueueController::class, 'getCurrentQueue']); // JSON untuk realtime (WAJIB publik!)


// Layar TV (publik, diarahkan ke controller admin)
Route::get('/display', [QueueController::class, 'tvDisplay']);

Route::get('/antrian-terkini', [QueueController::class, 'getLatest']);

// Halaman daftar antrian (admin)
Route::get('/admin/antrian', [QueueController::class, 'index'])->name('antrian.index');


// Update status
Route::post('/admin/antrian/{id}/status', [QueueController::class, 'updateStatus'])->name('antrian.update');

use App\Http\Controllers\AntrianController;

Route::get('/antrian', [QueueController::class, 'index']);
Route::get('/antrian-status', [QueueController::class, 'status']);
Route::post('/antrian/next', [QueueController::class, 'next']);
Route::post('/antrian/prev', [QueueController::class, 'prev']);


// ==============================
// 3. AREA ADMIN — HANYA BISA DIAKSES SETELAH LOGIN
// ==============================
Route::middleware('auth:admin')->prefix('admin')->group(function () {

    // Dashboard & Display
    Route::get('/dashboard', [AdminController::class, 'dashboard']);     // Halaman kontrol admin
    Route::get('/display', [QueueController::class, 'tvDisplay']);        // Layar TV (bisa diakses admin)
    Route::get('/', fn() => redirect('/admin/dashboard'));              // /admin langsung ke dashboard

    // Kontrol Antrian
    Route::post('/call-next', [AdminController::class, 'callNext']);     // Tombol NEXT
    Route::post('/call-prev', [AdminController::class, 'callPrev']);     // Tombol PREV
    Route::post('/call/{id}', [AdminController::class, 'callById']);     // Panggil berdasarkan ID (jika perlu)
    Route::post('/finish/{id}', [AdminController::class, 'finish']);     // Selesaikan antrian
});

// ==============================
// 4. PROTEKSI LAYAR TV (/display) — HANYA ADMIN YANG BISA LIHAT
// ==============================
// Jika orang belum login dan buka /display → redirect ke login
Route::get('/display', function () {
    if (auth('admin')->check()) {
        return app(QueueController::class)->display();
    }
    return redirect('/login');

    Route::post('/logout', function () {
    Auth::logout();
    return redirect('/login');
})->name('logout');

});