<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ArchiveController;
use App\Http\Controllers\ActivityController;
use App\Models\Document;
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

foreach (array_keys(Document::CATEGORIES) as $category) {
    Route::middleware(['auth', EnsureActiveAccount::class])
        ->prefix("panel/$category")->name("archives.$category.")->controller(ArchiveController::class)
        ->where(['id' => '[0-9]+'])->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/add', 'create')->name('create');
            Route::post('/', 'save')->name('store');
            Route::get('/{id}', 'show')->name('show');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/{id}', 'save')->name('update');
            Route::get('/{id}/preview', 'preview')->name('preview');
            Route::get('/{id}/download', 'download')->name('download');
            Route::delete('/{id}', 'destroy')->name('destroy');
            Route::post('/{id}/restore', 'restore')->name('restore');
        });
}

Route::middleware(['auth', EnsureActiveAccount::class, AdminUserMiddleware::class])->group(function () {
    Route::get('panel/activity', ActivityController::class)->name('activity.index');
    Route::get('panel/user', [UserController::class, 'list']);
    Route::get('panel/user/add', [UserController::class, 'add']);
    Route::post('panel/user/add', [UserController::class, 'insert']);
    Route::get('panel/user/edit/{id}', [UserController::class, 'edit']);
    Route::post('panel/user/edit/{id}', [UserController::class, 'update']);
    Route::delete('panel/user/delete/{id}', [UserController::class, 'delete'])->name('user.delete');
});
