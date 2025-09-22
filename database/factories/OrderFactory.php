<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_number' => fake()->unique()->numberBetween(1, 1000000),
            'user_id' => fake()->numberBetween(1, 2),
            'products' => fake()->numberBetween(1, 100),
            // 'total' => fake()->numberBetween(1, 1000000),
            'status' => fake()->randomElement(['pending', 'shipped', 'delivered']),
        ];
    }
}
