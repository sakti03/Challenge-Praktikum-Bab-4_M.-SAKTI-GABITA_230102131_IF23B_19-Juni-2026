<?php

// database/seeders/UserSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Buat 20 user biasa dengan kondisi default dari factory
        User::factory()->count(20)->create(); // [cite: 302, 303]

        // 2. Buat 10 user biasa dalam kondisi email belum diverifikasi (unverified)
        User::factory()->count(10)->unverified()->create(); // [cite: 304, 305]

        // Menampilkan informasi sukses di terminal
        $this->command->info('30 user berhasil dibuat.'); // [cite: 306]
    }
}