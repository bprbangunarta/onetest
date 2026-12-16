<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

// Syarat tampil di jendela portal: izinkan portal sebagai pembungkus dan jangan kirim X-Frame-Options.
class AllowPortalFrame
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);
        $origin = config('services.portal.origin');
        if (!$origin) {
            // PORTAL_ORIGIN kosong: jangan menulis kebijakan kosong (itu melarang semua pembungkus).
            report(new \RuntimeException('PORTAL_ORIGIN belum diisi; aplikasi tidak bisa tampil di jendela portal.'));
            return $response;
        }
        // Menimpa CSP yang mungkin sudah ada. Bila aplikasi punya CSP sendiri, tambahkan frame-ancestors ke sana saja.
        $response->headers->set('Content-Security-Policy', 'frame-ancestors ' . $origin);
        $response->headers->remove('X-Frame-Options');
        return $response;
    }
}
