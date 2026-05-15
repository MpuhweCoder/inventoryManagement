<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'sku' => strtoupper(fake()->bothify('SKU-####')),
            'description' => fake()->paragraph(),
            'category' => fake()->randomElement(['Office', 'Electronics', 'Warehouse', 'Accessories']),
            'brand' => fake()->company(),
            'price' => fake()->randomFloat(2, 5, 1200),
            'quantity' => fake()->numberBetween(0, 120),
            'low_stock_threshold' => fake()->numberBetween(5, 15),
            'user_id' => null,
        ];
    }
}
