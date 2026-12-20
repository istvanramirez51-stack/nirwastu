<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            AdminSeeder::class,
            SettingSeeder::class,
            KategoriTransaksiSeeder::class,
            KategoriKegiatanSeeder::class,
            KategoriArsipSeeder::class,
        ]);
    }
}