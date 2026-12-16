<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    <style>
        body { font-family: system-ui, sans-serif; margin: 1.5rem; }
        th, td { text-align: left; padding: .35rem .75rem; border-bottom: 1px solid #ddd; overflow-wrap: anywhere; }
    </style>
</head>
<body>
    <h1>Berhasil masuk lewat SSO</h1>
    <table>
        <tr><th>sub</th><td>{{ $user['sub'] }}</td></tr>
        <tr><th>Nama</th><td>{{ $user['name'] }}</td></tr>
        <tr><th>Nama pengguna</th><td>{{ $user['username'] }}</td></tr>
        <tr><th>Email</th><td>{{ $user['email'] ?: '(tidak dikirim)' }}</td></tr>
        <tr><th>Peran</th><td>{{ implode(', ', (array) $user['roles']) ?: '(tidak ada)' }}</td></tr>
        <tr><th>sid</th><td>{{ $user['sid'] ?: '(tidak ada; back-channel logout belum didaftarkan)' }}</td></tr>
    </table>
    <form method="post" action="{{ route('logout') }}">
        @csrf
        <p><button type="submit">Keluar dari aplikasi</button></p>
    </form>
</body>
</html>
