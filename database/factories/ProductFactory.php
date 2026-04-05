<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Category;

class ProductFactory extends Factory
{
    public function definition()
    {
        return [
            'category_id' => Category::inRandomOrder()->first()->id,
            'nama_barang' => $this->faker->words(3, true),
            'harga'       => $this->faker->numberBetween(10000, 500000),
            'jumlah'      => $this->faker->numberBetween(1, 100),
            'foto'        => null,
        ];
    }
}