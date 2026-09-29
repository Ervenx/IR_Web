<?php

use App\Http\Controllers\Admin\CreatorController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\WorkController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PencapaianController;
use Illuminate\Support\Facades\Route;

// Sementara: halaman placeholder. Isi tiap halaman dibuat di tahapnya masing-masing.
Route::view('/', 'pages.home')->name('home');
Route::view('/belajar', 'pages.belajar')->name('belajar');
Route::view('/struktur', 'pages.struktur')->name('struktur');

Route::get('/pencapaian', [PencapaianController::class, 'index'])->name('pencapaian.index');
Route::get('/pencapaian/{work}', [PencapaianController::class, 'show'])->name('pencapaian.show');

Route::post('/kontak', [ContactController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('kontak.store');

// Admin: tidak ditautkan dari halaman publik.
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [LoginController::class, 'create'])->name('login');
        Route::post('login', [LoginController::class, 'store'])->name('login.store');
    });

    Route::middleware('auth')->group(function () {
        Route::post('logout', [LoginController::class, 'destroy'])->name('logout');
        Route::redirect('/', '/admin/creators')->name('dashboard');

        Route::resource('creators', CreatorController::class)->except('show');
        // Work publik memakai slug; di admin binding memakai id.
        Route::resource('works', WorkController::class)->except('show')->scoped(['work' => 'id']);
    });
});
