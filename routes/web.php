<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\QueueController;
use App\Http\Controllers\AdminController;

Route::get('/', [AuthController::class, 'showLogin']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/daftar', [QueueController::class, 'index']);
Route::post('/daftar', [QueueController::class, 'store']);

Route::get('/antrian-terkini', [QueueController::class, 'getCurrentQueue']);
Route::middleware('auth:admin')->prefix('admin')->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard']);
    Route::get('/display', [QueueController::class, 'Display']);
    Route::post('/tambah-antrian', [QueueController::class, 'storeFromAdmin'])
        ->name('admin.tambah-antrian');

    // Kontrol Next Prev
    Route::post('/call-next', [AdminController::class, 'callNext']);
    Route::post('/call-prev', [AdminController::class, 'callPrev']);
    Route::post('/call/{id}', [AdminController::class, 'callById']);
    Route::post('/finish/{id}', [AdminController::class, 'finish']);
});

Route::get('/display', function () {
    if (auth('admin')->check()) {
        return app(QueueController::class)->Display();
    }
    return redirect('/login');
});
