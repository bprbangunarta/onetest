<?php

use App\Http\Controllers\SsoController;
use App\Http\Middleware\RequireSso;
use Illuminate\Support\Facades\Route;

Route::get('/sso/login', [SsoController::class, 'login'])->name('sso.login');
Route::get('/sso/callback', [SsoController::class, 'callback'])->name('sso.callback');
Route::post('/sso/backchannel-logout', [SsoController::class, 'backchannel']);

Route::middleware(RequireSso::class)->group(function () {
    foreach (['/' => 'dashboard', '/transaksi' => 'transaksi', '/akun' => 'akun', '/laporan' => 'laporan', '/profil' => 'profil'] as $path => $page) {
        Route::get($path, fn () => view("panel.$page", ['user' => session('user')]))->name($page);
    }
});

// Keluar hanya dari aplikasi ini; sesi portal tetap ada.
Route::post('/logout', function () {
    session()->invalidate();
    session()->regenerateToken();

    return view('keluar');
})->name('logout');
