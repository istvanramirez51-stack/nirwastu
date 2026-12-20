<?php

namespace Database\Seeders;

use App\Models\KategoriKegiatan;
use Illuminate\Database\Seeder;

class KategoriKegiatanSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Ibadah Rutin', 'Ibadah Khusus', 'Rapat', 'Program Pelayanan', 'Kegiatan Sosial', 'Kegiatan Yayasan'] as $nama) {
            KategoriKegiatan::firstOrCreate(['nama' => $nama]);
        }
    }
}