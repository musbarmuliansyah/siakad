<?php

use App\Http\Controllers\SiakadController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

// LOGIN UMUM (MAHASISWA & DOSEN)
Route::get('/login', [SiakadController::class, 'showLogin'])->name('login');
Route::post('/login', [SiakadController::class, 'processLogin']);
Route::post('/login/face', [SiakadController::class, 'loginWithFace']);
Route::post('/forgot-password-request', [SiakadController::class, 'requestPasswordReset']);

// LOGIN KHUSUS ADMIN (HANYA DARI URL INI)
Route::get('/admin/login', [SiakadController::class, 'showAdminLogin'])->name('admin.login');
Route::post('/admin/login', [SiakadController::class, 'processAdminLogin']);

Route::post('/logout', [SiakadController::class, 'logout'])->middleware('auth');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard/{section?}', [SiakadController::class, 'dashboard'])
        ->where('section', 'mahasiswa|nilai|presensi|biometrik|pengelola|permintaan-reset|audit')
        ->name('dashboard');
    Route::post('/profile/face', [SiakadController::class, 'saveFaceDescriptor']);

    // HAK AKSES KHUSUS ADMIN
    Route::middleware(['role:admin'])->group(function () {
        Route::post('/admin/mahasiswa', [SiakadController::class, 'storeMahasiswa']);
        Route::put('/admin/mahasiswa/{id}', [SiakadController::class, 'updateMahasiswa']);
        Route::delete('/admin/mahasiswa/{id}', [SiakadController::class, 'destroyMahasiswa']);

        Route::post('/admin/user', [SiakadController::class, 'storeUser']);
        Route::put('/admin/user/{id}', [SiakadController::class, 'updateUser']);
        Route::delete('/admin/user/{id}', [SiakadController::class, 'destroyUser']);

        Route::post('/admin/reset-password/{id}', [SiakadController::class, 'resolvePasswordReset']);
    });

    // HAK AKSES KHUSUS DOSEN
    Route::middleware(['role:dosen'])->group(function () {
        Route::get('/dosen/kelola-nilai', function () {
            return "Otorisasi Berhasil: Modul Rahasia Pengelolaan Akademik Dosen.";
        });
        Route::post('/dosen/bobot/{id}', [SiakadController::class, 'updateBobot']);
        Route::post('/dosen/nilai', [SiakadController::class, 'storeNilai']);
        Route::post('/dosen/presensi', [SiakadController::class, 'storePresensi']);
    });
});