@extends('panel.layout')
@section('judul', 'Profil SSO')
@section('isi')
    <div class="kotak gulir">
        <table>
            <tr><th>sub</th><td>{{ $user['sub'] }}</td></tr>
            <tr><th>Nama</th><td>{{ $user['name'] }}</td></tr>
            <tr><th>Nama pengguna</th><td>{{ $user['username'] }}</td></tr>
            <tr><th>Email</th><td>{{ $user['email'] ?: '(tidak dikirim)' }}</td></tr>
            <tr><th>Peran</th><td>{{ implode(', ', (array) $user['roles']) ?: '(tidak ada)' }}</td></tr>
            <tr><th>sid</th><td>{{ $user['sid'] ?: '(tidak ada)' }}</td></tr>
        </table>
    </div>
@endsection
