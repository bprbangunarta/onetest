@extends('panel.layout')
@section('judul', 'Dasbor')
@section('isi')
    <div class="kartu">
        @foreach (\App\Support\DummyKeuangan::ringkasan() as $label => $nilai)
            <div class="kotak"><span>{{ $label }}</span><b>{{ \App\Support\DummyKeuangan::rupiah($nilai) }}</b></div>
        @endforeach
    </div>
    @php($beban = \App\Support\DummyKeuangan::perJenis('Beban'))
    <div class="kotak">
        <h2>Beban per akun</h2>
        @foreach ($beban as $nama => $nilai)
            <div class="batang">
                <span>{{ $nama }}</span>
                <span><i style="width: {{ round($nilai / max($beban) * 100) }}%"></i></span>
                <span class="angka">{{ \App\Support\DummyKeuangan::rupiah($nilai) }}</span>
            </div>
        @endforeach
    </div>
    <div class="kotak">
        <h2>Transaksi terakhir</h2>
        @include('panel.tabel-transaksi', ['baris' => array_slice(\App\Support\DummyKeuangan::transaksi(), 0, 5)])
    </div>
@endsection
