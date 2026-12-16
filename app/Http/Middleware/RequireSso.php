<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

// Halaman aplikasi hanya untuk yang sudah masuk lewat SSO.
class RequireSso
{
    public function handle(Request $request, Closure $next)
    {
        return $request->session()->has('user') ? $next($request) : redirect()->route('sso.login');
    }
}
