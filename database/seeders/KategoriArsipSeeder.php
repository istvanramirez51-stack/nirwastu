<?php

namespace Database\Seeders;

use App\Models\KategoriArsip;
use Illuminate\Database\Seeder;

class KategoriArsipSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'Surat Masuk', 'Surat Keluar', 'Dokumen Administrasi',
            'Dokumen Keuangan', 'Laporan Kegiatan', 'Dokumentasi Foto', 'Dokumen Yayasan',
        ] as $nama) {
            KategoriArsip::firstOrCreate(['nama' => $nama]);
        }
    }
}