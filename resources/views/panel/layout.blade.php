<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul') | Keuangan</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font: 14px/1.5 system-ui, sans-serif; background: #f4f6f9; color: #1c2430; display: flex; min-height: 100vh; }
        aside { width: 230px; flex: none; background: #14213d; color: #fff; padding: 1.25rem .75rem; display: flex; flex-direction: column; gap: .25rem; position: sticky; top: 0; height: 100vh; overflow-y: auto; }
        aside strong { font-size: 1.1rem; padding: 0 .75rem 1rem; }
        aside a { color: #c9d3e6; text-decoration: none; padding: .55rem .75rem; border-radius: 6px; }
        aside a:hover, aside a[aria-current] { background: #24365e; color: #fff; }
        .akun { margin-top: auto; padding: 1rem .75rem 0; border-top: 1px solid #2c3f68; overflow-wrap: anywhere; }
        .akun small { display: block; color: #9fb0d0; margin-bottom: .75rem; }
        button { width: 100%; padding: .55rem; border: 0; border-radius: 6px; background: #c0392b; color: #fff; font: inherit; cursor: pointer; }
        button:hover { background: #a93226; }
        main { flex: 1; min-width: 0; padding: 1.5rem; }
        h1 { margin: 0 0 .25rem; font-size: 1.4rem; }
        h2 { font-size: 1rem; margin: 0 0 .75rem; }
        .sub { color: #5b6677; margin: 0 0 1.25rem; }
        .kartu { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 1rem; margin-bottom: 1rem; }
        .kotak { background: #fff; border: 1px solid #e2e6ee; border-radius: 10px; padding: 1rem 1.25rem; margin-bottom: 1rem; }
        .kartu .kotak { margin: 0; }
        .kartu span { color: #5b6677; }
        .kartu b { display: block; font-size: 1.35rem; font-variant-numeric: tabular-nums; }
        .gulir { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: .55rem .5rem; border-bottom: 1px solid #e8ebf1; }
        th { color: #5b6677; font-weight: 600; }
        .angka { text-align: right; white-space: nowrap; font-variant-numeric: tabular-nums; }
        .masuk { color: #1e7b45; }
        .keluar { color: #b03a2e; }
        .batang { display: grid; grid-template-columns: 170px 1fr auto; gap: .75rem; align-items: center; margin-bottom: .5rem; }
        .batang i { display: block; height: 12px; border-radius: 3px; background: #3b6fd8; }
        @media (max-width: 720px) {
            body { flex-direction: column; }
            aside { width: auto; flex-direction: row; flex-wrap: wrap; position: static; height: auto; }
            aside strong, .akun { width: 100%; }
            .akun { margin-top: .5rem; }
            main { padding: 1rem; }
            .batang { grid-template-columns: 1fr auto; }
            .batang span:nth-child(2) { display: none; }
        }
    </style>
</head>
<body>
    <aside>
        <strong>Keuangan</strong>
        @foreach (['dashboard' => 'Dasbor', 'transaksi' => 'Transaksi kas', 'akun' => 'Daftar akun', 'laporan' => 'Laba rugi', 'profil' => 'Profil SSO'] as $rute => $label)
            <a href="{{ route($rute) }}" @if (request()->routeIs($rute)) aria-current="page" @endif>{{ $label }}</a>
        @endforeach
        <div class="akun">
            {{ $user['name'] ?: $user['username'] }}
            <small>{{ implode(', ', (array) $user['roles']) ?: 'Tanpa peran' }}</small>
            <form method="post" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Keluar</button>
            </form>
        </div>
    </aside>
    <main>
        <h1>@yield('judul')</h1>
        <p class="sub">Data contoh, Desember 2026</p>
        @yield('isi')
    </main>
</body>
</html>
