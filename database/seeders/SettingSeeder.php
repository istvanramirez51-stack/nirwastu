<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        Setting::firstOrCreate(['key' => 'max_upload_kb'], ['value' => '5120']);
        Setting::firstOrCreate(['key' => 'nama_yayasan'], ['value' => 'Yayasan Minyak Narwastu']);
    }
}