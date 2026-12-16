<?php

use App\Http\Controllers\SsoController;
use App\Http\Middleware\RequireSso;
use Illuminate\Support\Facades\Route;

Route::get('/sso/login', [SsoController::class, 'login'])->name('sso.login');
Route::get('/sso/callback', [SsoController::class, 'callback'])->name('sso.callback');
Route::post('/sso/backchannel-logout', [SsoController::class, 'backchannel']);

Route::middleware(RequireSso::class)->group(function () {
    Route::get('/', fn () => view('dashboard', ['user' => session('user')]));
});

// Keluar hanya dari aplikasi ini; sesi portal tetap ada.
Route::post('/logout', function () {
    session()->invalidate();
    session()->regenerateToken();

    return view('keluar');
})->name('logout');
