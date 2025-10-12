<?php

namespace Database\Factories;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Product;
use App\Models\Productos;

class ProductFactory extends Factory
{
    protected $model = Productos::class;

    public function definition(): array
    {
        $name = $this->faker->unique(true)->word();

        return [
            'name' => ucfirst($name),
            'slug' => Str::slug($name) . '-' . $this->faker->numberBetween(1, 9999999999),
            'description' => $this->faker->paragraph(),
            'price' => $this->faker->randomFloat(2, 5, 500), // entre $5 y $500
            'stock' => $this->faker->numberBetween(0, 100),
            'is_active' => $this->faker->boolean(90), // 90% probabilidad de que sea true
            'image' => $this->faker->imageUrl(640, 480, 'products', true),
        ];
    }
}
