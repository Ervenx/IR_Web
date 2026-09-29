<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

/**
 * Membuat atau memperbarui satu akun admin dari ADMIN_EMAIL dan ADMIN_PASSWORD di .env.
 */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('lab.admin.email');
        $password = config('lab.admin.password');

        if (blank($email) || blank($password)) {
            throw new RuntimeException(
                'AdminSeeder: ADMIN_EMAIL dan ADMIN_PASSWORD wajib diisi di .env. '
                .'Isi keduanya, jalankan "php artisan config:clear", lalu ulangi seeder.'
            );
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => config('lab.admin.name'),
                'password' => Hash::make($password),
                'email_verified_at' => now(),
            ],
        );

        $this->command?->info("Admin: {$email}");
    }
}
