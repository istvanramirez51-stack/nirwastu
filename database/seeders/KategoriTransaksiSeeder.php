<?php

namespace Database\Seeders;

use App\Models\KategoriTransaksi;
use Illuminate\Database\Seeder;

class KategoriTransaksiSeeder extends Seeder
{
    public function run(): void
    {
        $pemasukan = ['Persembahan', 'Donasi', 'Sumbangan', 'Lainnya'];
        $pengeluaran = ['Operasional', 'Pemeliharaan', 'Kegiatan Ibadah', 'Kegiatan Sosial', 'Administrasi', 'Lainnya'];

        foreach ($pemasukan as $nama) {
            KategoriTransaksi::firstOrCreate(['nama' => $nama, 'tipe' => 'pemasukan']);
        }
        foreach ($pengeluaran as $nama) {
            KategoriTransaksi::firstOrCreate(['nama' => $nama, 'tipe' => 'pengeluaran']);
        }
    }
}