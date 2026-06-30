<?php
// database/factories/ReviewFactory.php
namespace Database\Factories;

use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReviewFactory extends Factory
{
    public function definition(): array
    {
        // Komentar template sesuai rating, biar lebih realistis
        $comments = [
            5 => ['Sangat puas, kualitas bagus!', 'Mantap, sesuai ekspektasi.', 'Recommended banget!'],
            4 => ['Bagus, cuma pengiriman agak lama.', 'Lumayan oke untuk harganya.'],
            3 => ['Standar saja, tidak ada yang istimewa.', 'Cukup memuaskan.'],
            2 => ['Kurang sesuai deskripsi.', 'Kualitas biasa saja, agak kecewa.'],
            1 => ['Tidak sesuai sama sekali.', 'Sangat mengecewakan.'],
        ];

        // Distribusi: 40% (5), 30% (4), 20% (3), 10% sisanya dibagi rata (1 & 2)
        $weightedRatings = array_merge(
            array_fill(0, 40, 5),
            array_fill(0, 30, 4),
            array_fill(0, 20, 3),
            array_fill(0, 5, 2),
            array_fill(0, 5, 1),
        );

        $rating = $this->faker->randomElement($weightedRatings);

        return [
            'user_id'    => User::inRandomOrder()->value('id'),
            'product_id' => Product::inRandomOrder()->value('id'),
            'rating'     => $rating,
            'comment'    => $this->faker->boolean(80)
                ? $this->faker->randomElement($comments[$rating])
                : null,
            'created_at' => $this->faker->dateTimeBetween('-6 months', 'now'),
        ];
    }
}