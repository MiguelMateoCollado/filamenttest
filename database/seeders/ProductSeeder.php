<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    // use WithoutModelEvents;
    public function run(): void
    {
        $categories = Category::factory(15)->create();
        $categories->each(function ($category) {
            Product::factory(250)->create([
                'category_id' => $category->id,
            ]);
        });
    }
}
