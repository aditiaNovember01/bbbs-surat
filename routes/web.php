<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\WargaController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

// Auth routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Routes untuk Admin
Route::prefix('admin')->name('admin.')->middleware('admin.auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Surat routes
    Route::resource('surat', \App\Http\Controllers\Admin\SuratController::class);
    Route::get('/surat/{surat}/print', [\App\Http\Controllers\Admin\SuratController::class, 'print'])->name('surat.print');
    Route::get('/surat/{surat}/download', [\App\Http\Controllers\Admin\SuratController::class, 'download'])->name('surat.download');

    // Template Surat routes
    Route::resource('template-surat', \App\Http\Controllers\Admin\TemplateSuratController::class);
    Route::get('/template-surat/{templateSurat}/preview', [\App\Http\Controllers\Admin\TemplateSuratController::class, 'preview'])->name('template-surat.preview');

    // Warga routes
    Route::get('/warga/search', [WargaController::class, 'search'])->name('warga.search');
    Route::resource('warga', WargaController::class);

    // Users routes
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
    Route::post('/users/{user}/reset-password', [\App\Http\Controllers\Admin\UserController::class, 'resetPassword'])->name('users.reset-password');
    Route::post('/users/{user}/toggle-status', [\App\Http\Controllers\Admin\UserController::class, 'toggleStatus'])->name('users.toggle-status');

    // Laporan routes (akan dibuat nanti)
    Route::get('/laporan/surat', function () {
        return view('admin.laporan.surat');
    })->name('laporan.surat');

    Route::get('/laporan/statistik', function () {
        return view('admin.laporan.statistik');
    })->name('laporan.statistik');
});
