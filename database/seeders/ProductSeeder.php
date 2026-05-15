<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::factory()->count(8)->create();

        Product::create([
            'name' => 'Wireless Headset',
            'sku' => 'WH-4500',
            'category' => 'Electronics',
            'brand' => 'HP',
            'price' => 129.99,
            'quantity' => 12,
            'low_stock_threshold' => 10,
            'description' => 'Noise-cancelling headset for in-store demos and remote support.',
        ]);

        Product::create([
            'name' => 'Smart Home Speaker',
            'sku' => 'SH-318',
            'category' => 'Electronics',
            'brand' => 'Samsung',
            'price' => 199.00,
            'quantity' => 18,
            'low_stock_threshold' => 6,
            'description' => 'Voice-controlled speaker with smart service integration.',
        ]);

        Product::create([
            'name' => 'Mobile Power Bank',
            'sku' => 'PB-120',
            'category' => 'Accessories',
            'brand' => 'Apple',
            'price' => 49.50,
            'quantity' => 26,
            'low_stock_threshold' => 10,
            'description' => 'Portable charger for smartphones and retail devices.',
        ]);
    }
}
