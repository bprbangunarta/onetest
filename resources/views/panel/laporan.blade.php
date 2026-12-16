@extends('panel.layout')
@section('judul', 'Laba rugi')
@section('isi')
    <div class="kotak gulir">
        <table>
            @foreach (['Pendapatan', 'Beban'] as $jenis)
                <tr><th colspan="2">{{ $jenis }}</th></tr>
                @foreach (\App\Support\DummyKeuangan::perJenis($jenis) as $nama => $nilai)
                    <tr><td>{{ $nama }}</td><td class="angka">{{ \App\Support\DummyKeuangan::rupiah($nilai) }}</td></tr>
                @endforeach
                <tr><th>Total {{ strtolower($jenis) }}</th><th class="angka">{{ \App\Support\DummyKeuangan::rupiah(array_sum(\App\Support\DummyKeuangan::perJenis($jenis))) }}</th></tr>
            @endforeach
            <tr><th>Laba bersih</th><th class="angka">{{ \App\Support\DummyKeuangan::rupiah(\App\Support\DummyKeuangan::ringkasan()['Laba bersih']) }}</th></tr>
        </table>
    </div>
@endsection
