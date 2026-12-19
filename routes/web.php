<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LPAController;
use App\Http\Controllers\DashboardController;
use App\Http\Middleware\AdminUserMiddleware;
use App\Http\Middleware\EnsureActiveAccount;

// Route default
Route::get('/', function () {
    return redirect()->route('login');
});

// Auth routes
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'auth_login'])->name('auth.login');
Route::get('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Dashboard
Route::middleware(['auth', EnsureActiveAccount::class])->group(function () {
    Route::get('panel/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
});

// Middleware untuk Buku Tanah (permission_id = 9)
// Route::middleware(['auth', CheckPermission::class.':9'])->group(function () {
//     Route::get('panel/lpa', [BukuTanahController::class, 'list']);
//     Route::get('panel/lpa/add', [BukuTanahController::class, 'add']);
//     Route::post('panel/lpa/add', [BukuTanahController::class, 'insert']);
//     Route::get('panel/lpa/edit/{id}', [BukuTanahController::class, 'edit']);
//     Route::put('panel/lpa/edit/{id}', [BukuTanahController::class, 'update'])->name('bukutanah.update');
//     Route::delete('panel/lpa/delete/{id}', [BukuTanahController::class, 'delete'])->name('bukutanah.delete');
// });

// Middleware untuk Warkah (permission_id = 12)
// Route::middleware(['auth', CheckPermission::class.':12'])->group(function () {
//     Route::get('panel/warkah', [WarkahController::class, 'list']);
//     Route::get('panel/warkah/add', [WarkahController::class, 'add']);
//     Route::post('panel/warkah/add', [WarkahController::class, 'insert']);
//     Route::get('panel/warkah/edit/{id}', [WarkahController::class, 'edit']);
//     Route::put('panel/warkah/edit/{id}', [WarkahController::class, 'update'])->name('warkah.update');
//     Route::delete('panel/warkah/delete/{id}', [WarkahController::class, 'delete'])->name('warkah.delete');
// });

// Middleware untuk Surat Ukur (permission_id = 15)
// Route::middleware(['auth', CheckPermission::class.':15'])->group(function () {
//     Route::get('panel/suratukur', [SuratUkurController::class, 'list']);
//     Route::get('panel/suratukur/add', [SuratUkurController::class, 'add']);
//     Route::post('panel/suratukur/add', [SuratUkurController::class, 'insert']);
//     Route::get('panel/suratukur/edit/{id}', [SuratUkurController::class, 'edit']);
//     Route::put('panel/suratukur/edit/{id}', [SuratUkurController::class, 'update'])->name('suratukur.update');
//     Route::delete('panel/suratukur/delete/{id}', [SuratUkurController::class, 'delete'])->name('suratukur.delete');
// });

// Middleware untuk Gambar Ukur (permission_id = 18)
// Route::middleware(['auth', CheckPermission::class.':18'])->group(function () {
//     Route::get('panel/gambarukur', [GambarUkurController::class, 'list']);
//     Route::get('panel/gambarukur/add', [GambarUkurController::class, 'add']);
//     Route::post('panel/gambarukur/add', [GambarUkurController::class, 'insert']);
//     Route::get('panel/gambarukur/edit/{id}', [GambarUkurController::class, 'edit']);
//     Route::put('panel/gambarukur/edit/{id}', [GambarUkurController::class, 'update'])->name('gambarukur.update');
//     Route::delete('panel/gambarukur/delete/{id}', [GambarUkurController::class, 'delete'])->name('gambarukur.delete');
// });

Route::middleware(['auth', EnsureActiveAccount::class, AdminUserMiddleware::class])->group(function () {
    Route::get('panel/user', [UserController::class, 'list']);
    Route::get('panel/user/add', [UserController::class, 'add']);
    Route::post('panel/user/add', [UserController::class, 'insert']);
    Route::get('panel/user/edit/{id}', [UserController::class, 'edit']);
    Route::post('panel/user/edit/{id}', [UserController::class, 'update']);
    Route::delete('panel/user/delete/{id}', [UserController::class, 'delete'])->name('user.delete');
});
