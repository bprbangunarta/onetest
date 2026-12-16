<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Keluar | Keuangan</title>
    <style>
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; font: 15px/1.5 system-ui, sans-serif; background: #f4f6f9; color: #1c2430; }
        div { background: #fff; border: 1px solid #e2e6ee; border-radius: 10px; padding: 2rem; text-align: center; margin: 1rem; }
        a { display: inline-block; padding: .55rem 1.25rem; border-radius: 6px; background: #14213d; color: #fff; text-decoration: none; }
    </style>
</head>
<body>
    <div>
        <h1>Anda sudah keluar</h1>
        <p>Sesi di aplikasi ini sudah berakhir. Anda tetap masuk di portal.</p>
        <a href="{{ route('sso.login') }}">Masuk lagi</a>
    </div>
</body>
</html>
