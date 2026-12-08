<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Route khusus tamu (belum login)
Route::middleware('guest')->group(function () {

    // Menampilkan halaman login
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');

    // Memproses login
    Route::post('/login', [AuthController::class, 'login'])->name('proses_login');

});

        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ROUTE HALAMAN UTAMA
Route::get('/', function () {
    return redirect('/dashboard');
});

// ROUTE HALAMAN DASHBOARD
Route::get('/dashboard', function () {
    return view('portofolio.dashboard');
});

// ROUTE HALAMAN DATA GURU
Route::get('/data-guru', function () {
    return view('portofolio.data-guru');
});

// ROUTE HALAMAN ABOUT
Route::get('/about', function () {
    return view('portofolio.about');
});
