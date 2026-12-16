@extends('panel.layout')
@section('judul', 'Transaksi kas')
@section('isi')
    <div class="kotak">@include('panel.tabel-transaksi', ['baris' => \App\Support\DummyKeuangan::transaksi()])</div>
@endsection
