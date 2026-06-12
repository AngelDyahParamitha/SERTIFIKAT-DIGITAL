<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\SertifikatController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\PushController;

Route::get('/', function () {
    return redirect()->route('login');
});

// Route login/logout
Route::get('/login', [AdminController::class, 'showLogin'])->name('login');
Route::post('/login', [AdminController::class, 'login'])->name('login.post');
Route::get('/logout', [AdminController::class, 'logout'])->name('logout');

// Route Push Notification (tidak butuh login, cukup CSRF)
Route::post('/push/subscribe', [PushController::class, 'subscribe'])->name('push.subscribe');
Route::delete('/push/unsubscribe', [PushController::class, 'unsubscribe'])->name('push.unsubscribe');

// Route dashboard & resource (hanya untuk admin login)
Route::middleware(['isAdmin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::resource('pengguna', PenggunaController::class);
    Route::get('sertifikat/export-excel', [SertifikatController::class, 'exportExcel'])->name('sertifikat.export_excel');
    Route::resource('sertifikat', SertifikatController::class);
    Route::resource('notifikasi', NotifikasiController::class)->only(['index', 'destroy']);
});
