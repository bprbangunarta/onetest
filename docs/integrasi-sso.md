# Memasang SSO portal di proyek Laravel lain

Diuji di Laravel 13 dengan `jumbojett/openid-connect-php` 1.0.2 (login, logout dari portal, dan tampil di jendela portal).

Ganti di seluruh panduan:

| Penanda | Arti | Contoh |
| --- | --- | --- |
| `<aplikasi>` | domain aplikasi Anda | `simontok.example.com` |
| `<portal>` | domain portal | `portal.example.com` |
| `<slug>` | slug aplikasi di Katalog (menjadi Client ID) | `simontok` |

Agar bisa tampil di jendela portal, `<aplikasi>` dan `<portal>` harus satu domain induk dan keduanya HTTPS.

## 1. Daftarkan di portal (admin)

Katalog, tambah aplikasi, lalu **SSO**:

| Isian | Nilai |
| --- | --- |
| URL aplikasi | `https://<aplikasi>/` |
| Redirect URI | `https://<aplikasi>/sso/callback` |
| URL back-channel logout | `https://<aplikasi>/sso/backchannel-logout` |

Centang peran yang berhak. Salin Client Secret saat itu juga, karena hanya tampil sekali.

## 2. Pasang di proyek

```bash
composer require jumbojett/openid-connect-php
```

Salin dari proyek `onetest`, dengan jalur yang sama:

- `app/Services/PortalOidcClient.php`
- `app/Http/Controllers/SsoController.php`
- `app/Http/Middleware/AllowPortalFrame.php`
- `app/Http/Middleware/RequireSso.php`
- `tests/Feature/SsoTest.php`
- `resources/views/keluar.blade.php` (halaman setelah keluar)

`config/services.php`:

```php
'portal' => [
    'issuer' => env('PORTAL_ISSUER'),
    'client_id' => env('PORTAL_CLIENT_ID'),
    'client_secret' => env('PORTAL_CLIENT_SECRET'),
    'origin' => env('PORTAL_ORIGIN'),
],
```

`bootstrap/app.php`, di dalam `withMiddleware`:

```php
$middleware->append(\App\Http\Middleware\AllowPortalFrame::class);
$middleware->validateCsrfTokens(except: ['sso/backchannel-logout']);
```

`routes/web.php`:

```php
use App\Http\Controllers\SsoController;
use App\Http\Middleware\RequireSso;

Route::get('/sso/login', [SsoController::class, 'login'])->name('sso.login');
Route::get('/sso/callback', [SsoController::class, 'callback'])->name('sso.callback');
Route::post('/sso/backchannel-logout', [SsoController::class, 'backchannel']);

Route::middleware(RequireSso::class)->group(function () {
    Route::get('/', fn () => view('dashboard', ['user' => session('user')]));
});

Route::post('/logout', function () {
    session()->invalidate();
    session()->regenerateToken();

    return view('keluar');
})->name('logout');
```

`dashboard` adalah view buatan Anda sendiri. `session('user')` berisi `sub`, `name`, `username`, `email`, `roles`, `sid`. Kalau aplikasi punya tabel pengguna, simpan `sub` di sana sebagai kunci. Jangan menautkan lewat email.

## 3. Isi `.env`

```
APP_URL=https://<aplikasi>
APP_DEBUG=false
SESSION_DRIVER=database
SESSION_LIFETIME=720
SESSION_SECURE_COOKIE=true
PORTAL_ISSUER=https://<portal>/api/oidc
PORTAL_CLIENT_ID=<slug>
PORTAL_CLIENT_SECRET=
PORTAL_ORIGIN=https://<portal>
```

Issuer dan origin ditulis tanpa garis miring di akhir. `SESSION_DRIVER` tidak boleh `cookie` atau `array`.

## 4. Di server

```bash
composer install --no-dev
```

```bash
php artisan key:generate
```

```bash
php artisan migrate --force
```

```bash
chown -R www:www database storage bootstrap/cache
```

`www` adalah pengguna PHP di aaPanel. Untuk SQLite, **folder** `database` juga harus bisa ditulis, bukan hanya berkasnya. Ulangi `chown` bila menjalankan `git pull` atau `artisan` sebagai `root`.

Document root web server mengarah ke `public`.

## 5. Uji

- [ ] Pengguna berhak (bukan Super Admin): klik ikon, langsung masuk di jendela portal.
- [ ] Pengguna tanpa hak: ikon bergembok, alamat aplikasi menampilkan "tidak memiliki akses".
- [ ] Keluar dari portal: muat ulang aplikasi, sesinya sudah berakhir.

## Kalau gagal

| Gejala | Periksa |
| --- | --- |
| "sesi login tidak cocok (state)" atau "grant request is invalid" | Sesi tidak tersimpan: izin folder `database` dan `storage`, lalu `SESSION_DRIVER`. Kegagalan simpan sesi SQLite tidak memunculkan error. Coba juga sekali lagi dari portal tanpa memuat ulang. |
| `invalid_redirect_uri` | Redirect URI di portal harus sama persis. |
| `invalid_client` | Client secret salah. |
| "Aplikasi tidak dapat ditampilkan di sini" | `PORTAL_ORIGIN` sama dengan alamat portal. Cek `curl -sI https://<aplikasi>/` berisi `frame-ancestors https://<portal>`. Portal menyimpan hasil cek 5 menit. Kalau header sudah benar, minta admin portal memeriksa pengaturan HTTPS di proxy portal. |
| Portal menerima `419` saat logout | Pengecualian CSRF belum dipasang. |
| `/` menuju halaman masuk portal | Normal bila belum masuk portal. |

## Sebelum dipakai untuk aplikasi penting

Dua hal yang belum dilakukan berkas di atas:

- Tolak ID token yang tidak memuat `nonce` atau `exp`.
- Batasi umur sesi 12 jam sejak login. `SESSION_LIFETIME` hanya menghitung waktu tanpa aktivitas.
