<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class UpdateProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil semua produk yang rating-nya masih kosong (null atau 0)
        $products = Product::whereNull('rating')
            ->orWhere('rating', 0)
            ->get();

        foreach ($products as $product) {
            // Ambil data acak khusus rating dari factory lalu perbarui ke produk
            $product->update(
                Product::factory()->withRating()->make()->only(['rating', 'review_count'])
            );
        }

        // Tampilkan informasi sukses di terminal setelah selesai looping
        $this->command->info("Product Seeder: {$products->count()} produk berhasil diupdate rating & review count.");
    }
}