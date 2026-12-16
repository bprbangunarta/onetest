<?php

namespace App\Http\Controllers;

use App\Services\PortalOidcClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;

class SsoController extends Controller
{
    // Memulai login: mengalihkan ke portal. Bila pengguna sudah login di portal, langsung kembali ke callback.
    public function login()
    {
        PortalOidcClient::make()->authenticate();
    }

    // Portal mengembalikan pengguna ke sini dengan kode; pustaka menukar dan memverifikasi token.
    public function callback(Request $request)
    {
        // Pengguna tanpa hak: tampilkan pesan, jangan mengulang login (oidc.md).
        if ($request->query('error') === 'access_denied') {
            return response('Anda tidak memiliki akses ke aplikasi ini.', 403);
        }

        // Periksa state sebelum kode ditukar: pustaka baru memeriksanya sesudah penukaran, sehingga sesi yang
        // hilang atau tab login ganda hanya terlihat sebagai "grant request is invalid" dari portal.
        if ($request->has('code') && $request->query('state') !== $request->session()->get('oidc.openid_connect_state')) {
            // Callback dimuat ulang setelah berhasil masuk: kode sudah terpakai, langsung ke halaman utama.
            if ($request->session()->has('user')) {
                return redirect('/');
            }

            return response('Login gagal: sesi login tidak cocok (state). Buka lagi aplikasi dari portal.', 403);
        }

        $oidc = PortalOidcClient::make();
        try {
            $oidc->authenticate();
        } catch (\Jumbojett\OpenIDConnectClientException $e) {
            report($e);
            return response('Login gagal: ' . e($e->getMessage()), 403);
        }
        $claims = $oidc->getVerifiedClaims();

        $request->session()->regenerate(); // cegah session fixation
        $request->session()->put('user', [
            // `sub` adalah kunci pengguna yang tetap (username dan email bisa berubah). Petakan ke pengguna
            // aplikasi lewat kolom ini, mis. User::where('portal_sub', $claims->sub)->first().
            'sub' => $claims->sub ?? '',
            'name' => $claims->name ?? '',
            'username' => $claims->preferred_username ?? '',
            'email' => $claims->email ?? '',
            'roles' => $claims->roles ?? [],
            'sid' => $claims->sid ?? null,
        ]);
        if (!empty($claims->sid)) {
            // Untuk back-channel logout (tanpa cookie): sid OIDC -> id sesi Laravel.
            Cache::put('oidc-sid:' . $claims->sid, $request->session()->getId(), now()->addHours(12));
        }

        return redirect('/');
    }

    // Dipanggil portal (server ke server) saat pengguna keluar dari portal.
    public function backchannel(Request $request)
    {
        try {
            $oidc = PortalOidcClient::make();
            if (!self::logoutTokenOk((string) $request->input('logout_token')) || !$oidc->verifyLogoutToken()) {
                abort(400);
            }
            if ($sessionId = Cache::pull('oidc-sid:' . $oidc->getSidFromBackChannel())) {
                Session::getHandler()->destroy($sessionId);
            }
            return response()->json([])->header('Cache-Control', 'no-store');
        } catch (\Throwable $e) {
            report($e);
            return response()->json(['error' => 'invalid_request'], 400)->header('Cache-Control', 'no-store');
        }
    }

    /**
     * Pemeriksaan tambahan yang tidak dilakukan pustaka (verifyLogoutToken hanya memeriksa tanda tangan, iss, aud):
     * jenis token logout+jwt, klaim events wajib ada, dan belum kedaluwarsa (portal: 2 menit).
     */
    private static function logoutTokenOk(string $jwt): bool
    {
        $parts = explode('.', $jwt);
        if (count($parts) !== 3) {
            return false;
        }
        $dec = fn (string $p) => json_decode((string) base64_decode(strtr($p, '-_', '+/')), true) ?: [];
        $head = $dec($parts[0]);
        $body = $dec($parts[1]);

        return ($head['typ'] ?? '') === 'logout+jwt'
            && isset($body['events']['http://schemas.openid.net/event/backchannel-logout'])
            && isset($body['exp']) && $body['exp'] > time() - 30;
    }
}
