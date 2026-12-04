<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => mb_ucfirst(fake()->word()),
            'price' => fake()->numberBetween(100, 3000000),
            'stock' => fake()->numberBetween(20, 10000)
        ];
    }
}
