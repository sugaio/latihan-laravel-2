<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Produk>
 */
class ProdukFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama' => $this->faker->words(3, true),
            'deskripsi' => $this->faker->paragraph,
            'harga' => $this->faker->randomFloat(2, 10, 500),
            'Jumlah' => $this->faker->numberBetween(1, 100),
            'kategori_id' => 1,
            'status' => $this->faker->randomElement(['aktif', 'tidak aktif']),
            'gambar' => null,
        ];
    }
}
