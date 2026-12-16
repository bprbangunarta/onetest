# onetest: aplikasi uji SSO portal

Laravel 13 dengan integrasi OIDC mengikuti `examples/laravel-sso` dari panduan integrasi.

## Daftarkan di portal (Katalog, lalu SSO)

| Isian | Nilai |
| --- | --- |
| Slug (Client ID) | `onetest` |
| URL aplikasi | `http://localhost:8000/` |
| Redirect URI | `http://localhost:8000/sso/callback` |
| URL back-channel logout | `http://localhost:8000/sso/backchannel-logout` |

Centang peran yang berhak, lalu salin Client Secret ke `PORTAL_CLIENT_SECRET` di `.env`.
Sesuaikan `PORTAL_ISSUER` dan `PORTAL_ORIGIN` bila portal tidak di `http://localhost:5173`.

## Jalankan

```bash
php artisan serve --host=localhost --port=8000
```

Buka lewat `localhost`, bukan `127.0.0.1`, agar Redirect URI sama persis.

Untuk memasang SSO di proyek lain: [docs/integrasi-sso.md](docs/integrasi-sso.md).
