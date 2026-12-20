<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@narwastu.test');
        $existing = User::where('email', $email)->first();

        if ($existing) {
            // Sudah ada: jangan timpa password atau status ganti-password.
            $existing->syncRoles('Administrator');
            return;
        }

        $password = env('ADMIN_PASSWORD');
        $generated = false;

        if (! $password) {
            $password = Str::password(16);
            $generated = true;
        }

        $admin = User::create([
            'name' => 'Administrator',
            'email' => $email,
            'password' => $password,
            'status' => User::STATUS_AKTIF,
            'must_change_password' => true,
        ]);

        $admin->syncRoles('Administrator');

        if ($generated && $this->command) {
            $this->command->warn("Akun admin: {$email} | password sementara: {$password}");
        }
    }
}