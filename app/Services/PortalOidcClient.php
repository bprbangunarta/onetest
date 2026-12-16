<?php

namespace App\Services;

use Illuminate\Http\Exceptions\HttpResponseException;
use Jumbojett\OpenIDConnectClient;

/**
 * Klien OIDC portal yang memakai sesi dan respons Laravel (bukan $_SESSION dan exit bawaan pustaka).
 */
class PortalOidcClient extends OpenIDConnectClient
{
    public static function make(): self
    {
        $c = config('services.portal');
        $client = new self($c['issuer'], $c['client_id'], $c['client_secret']);
        $client->setRedirectURL(route('sso.callback'));
        $client->addScope(['openid', 'profile', 'email', 'roles']);
        $client->setCodeChallengeMethod('S256'); // PKCE
        return $client;
    }

    // Pengalihan lewat respons Laravel agar middleware sesi sempat menyimpan state/nonce.
    public function redirect(string $url)
    {
        throw new HttpResponseException(redirect()->away($url));
    }

    protected function startSession() {}

    protected function commitSession() {}

    protected function getSessionKey(string $key)
    {
        return session()->get('oidc.' . $key, false);
    }

    protected function setSessionKey(string $key, $value)
    {
        session()->put('oidc.' . $key, $value);
    }

    protected function unsetSessionKey(string $key)
    {
        session()->forget('oidc.' . $key);
    }
}
