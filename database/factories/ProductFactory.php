<?php

namespace Database\Factories;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Product;
use App\Models\Category;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $name = $this->faker->words(3, true); // Ej: "Wireless Bluetooth Speaker"

        return [
            'name' => ucfirst($name),
            'slug' => Str::slug($name) . '-' . $this->faker->unique()->numberBetween(1000, 9999),
            'description' => $this->faker->paragraph(),
            'price' => $this->faker->randomFloat(2, 5, 500), // entre $5 y $500
            'stock' => $this->faker->numberBetween(0, 100),
            'is_active' => $this->faker->boolean(90), // 90% probabilidad de que sea true
            'image' => $this->faker->imageUrl(640, 480, 'products', true),
        ];
    }
}
