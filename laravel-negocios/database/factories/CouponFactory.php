<?php

namespace Database\Factories;

use App\Models\Coupon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Coupon>
 */
class CouponFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $percentage = $this->faker->numberBetween(0, 50);
        $usage_limit = $this->faker->numberBetween(0, 20);

        return [
            'code' => strtoupper($this->faker->unique()->word() . '-' . $percentage),
            'percentage' => $percentage,
            'max_discount' => ($this->faker->randomDigit() + 6) * 50,
            'usage_limit' => $usage_limit,
            'used_count' => $this->faker->randomDigit(),
            'expires_at' => $this->faker->dateTimeBetween('now', '+1 months'),
        ];
    }
}
