<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,      // 1. Admin
            UserSeeder::class,           // 2. User biasa
            CategorySeeder::class,       // 3. Kategori
            ProductSeeder::class,        // 4. Produk awal
            UpdateProductSeeder::class,  // 5. Update rating produk
            OrderSeeder::class,
            ReviewSeeder::class,         // 6. Review & items
        ]);
    }
}