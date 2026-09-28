<?php

use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

// Sementara: halaman placeholder. Isi tiap halaman dibuat di tahapnya masing-masing.
Route::view('/', 'pages.home')->name('home');
Route::view('/belajar', 'pages.belajar')->name('belajar');
Route::view('/struktur', 'pages.struktur')->name('struktur');
Route::view('/pencapaian', 'pages.pencapaian')->name('pencapaian.index');

Route::post('/kontak', [ContactController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('kontak.store');
