<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Membuat akun administrator awal (aman dijalankan berulang).
     * Data contoh tersedia terpisah: php artisan db:seed --class=DemoDataSeeder
     */
    public function run(): void
    {
        $admin = config('esekolahku.admin');

        User::firstOrCreate(
            ['email' => $admin['email']],
            ['name' => $admin['name'], 'password' => $admin['password']],
        );
    }
}
