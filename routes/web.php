<?php

use Illuminate\Support\Facades\Route;

// Sementara: halaman cek setup (tahap 1). Diganti Home di tahap 6.
Route::view('/', 'setup')->name('home');
