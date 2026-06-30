<?php
// database/seeders/ReviewSeeder.php
namespace Database\Seeders;

use App\Models\Review;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        if (Product::count() === 0 || User::count() === 0) {
            $this->command->warn('Tidak ada produk/user! Jalankan ProductSeeder & UserSeeder dulu.');
            return;
        }

        Review::factory()->count(300)->create();

        $this->command->info('✅ 300 review berhasil dibuat.');
    }
}