<div class="gulir">
    <table>
        <tr><th>Tanggal</th><th>No. bukti</th><th>Keterangan</th><th>Akun</th><th class="angka">Masuk</th><th class="angka">Keluar</th></tr>
        @foreach ($baris as [$tanggal, $nomor, $keterangan, $kode, $masuk, $keluar])
            <tr>
                <td>{{ \Illuminate\Support\Carbon::parse($tanggal)->format('d/m/Y') }}</td>
                <td>{{ $nomor }}</td>
                <td>{{ $keterangan }}</td>
                <td>{{ $kode }}</td>
                <td class="angka masuk">{{ $masuk ? \App\Support\DummyKeuangan::rupiah($masuk) : '' }}</td>
                <td class="angka keluar">{{ $keluar ? \App\Support\DummyKeuangan::rupiah($keluar) : '' }}</td>
            </tr>
        @endforeach
    </table>
</div>
