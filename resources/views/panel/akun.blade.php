@extends('panel.layout')
@section('judul', 'Daftar akun')
@section('isi')
    <div class="kotak gulir">
        <table>
            <tr><th>Kode</th><th>Nama akun</th><th>Jenis</th></tr>
            @foreach (\App\Support\DummyKeuangan::akun() as $kode => [$nama, $jenis])
                <tr><td>{{ $kode }}</td><td>{{ $nama }}</td><td>{{ $jenis }}</td></tr>
            @endforeach
        </table>
    </div>
@endsection
