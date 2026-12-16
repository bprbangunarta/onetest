<?php

namespace App\Support;

// Data contoh untuk tampilan panel. Tidak disimpan ke database.
class DummyKeuangan
{
    // [tanggal, nomor bukti, keterangan, kode akun lawan, masuk, keluar]
    public static function transaksi(): array
    {
        return [
            ['2026-12-15', 'BKM-012', 'Pelunasan piutang PT Sinar Abadi', '1-1200', 18_500_000, 0],
            ['2026-12-14', 'BKK-021', 'Pembayaran listrik dan air', '5-1200', 0, 3_250_000],
            ['2026-12-12', 'BKM-011', 'Pendapatan jasa konsultasi', '4-1100', 42_000_000, 0],
            ['2026-12-10', 'BKK-020', 'Pembelian perlengkapan kantor', '5-1300', 0, 1_875_000],
            ['2026-12-08', 'BKM-010', 'Pendapatan bunga', '4-1200', 2_150_000, 0],
            ['2026-12-05', 'BKK-019', 'Sewa gedung bulan Desember', '5-1400', 0, 12_000_000],
            ['2026-12-02', 'BKM-009', 'Pendapatan jasa pelatihan', '4-1100', 15_750_000, 0],
            ['2026-12-01', 'BKK-018', 'Gaji karyawan', '5-1100', 0, 36_400_000],
        ];
    }

    public static function akun(): array
    {
        return [
            '1-1100' => ['Kas dan bank', 'Aset'],
            '1-1200' => ['Piutang usaha', 'Aset'],
            '2-1100' => ['Utang usaha', 'Kewajiban'],
            '3-1100' => ['Modal', 'Ekuitas'],
            '4-1100' => ['Pendapatan jasa', 'Pendapatan'],
            '4-1200' => ['Pendapatan bunga', 'Pendapatan'],
            '5-1100' => ['Beban gaji', 'Beban'],
            '5-1200' => ['Beban listrik dan air', 'Beban'],
            '5-1300' => ['Beban perlengkapan', 'Beban'],
            '5-1400' => ['Beban sewa', 'Beban'],
        ];
    }

    // Jumlah per akun untuk satu jenis, dihitung dari transaksi agar semua halaman cocok.
    public static function perJenis(string $jenis): array
    {
        $hasil = [];
        foreach (self::akun() as $kode => [$nama, $j]) {
            if ($j !== $jenis) {
                continue;
            }
            $hasil[$nama] = 0;
            foreach (self::transaksi() as $t) {
                if ($t[3] === $kode) {
                    $hasil[$nama] += $t[4] + $t[5];
                }
            }
        }

        return $hasil;
    }

    public static function ringkasan(): array
    {
        $pendapatan = array_sum(self::perJenis('Pendapatan'));
        $beban = array_sum(self::perJenis('Beban'));
        $masuk = array_sum(array_column(self::transaksi(), 4));
        $keluar = array_sum(array_column(self::transaksi(), 5));

        return [
            'Saldo kas dan bank' => 125_000_000 + $masuk - $keluar,
            'Pendapatan' => $pendapatan,
            'Beban' => $beban,
            'Laba bersih' => $pendapatan - $beban,
        ];
    }

    public static function rupiah(int $nilai): string
    {
        return ($nilai < 0 ? '-' : '').'Rp '.number_format(abs($nilai), 0, ',', '.');
    }
}
