<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        $productNames = [
            'Gaming Laptop RTX',
            'Mechanical Keyboard RGB',
            'Wireless Gaming Mouse',
            '27 Inch Monitor IPS',
            'SSD NVMe 1TB',
            'DDR5 RAM 32GB',
            'Processor Ryzen 7',
            'Motherboard B650',
            'Power Supply 750W',
            'PC Case Tempered Glass',
        ];

        $brands = ['ASUS', 'MSI', 'Logitech', 'Samsung', 'Corsair', 'Razer', 'Acer', 'Gigabyte'];

        return [
            'category_id' => Category::factory(),
            'name' => fake()->randomElement($productNames).' '.fake()->unique()->numberBetween(100, 999),
            'description' => fake()->paragraph(),
            'price' => fake()->numberBetween(350000, 25000000),
            'stock' => fake()->numberBetween(1, 100),
            'brand' => fake()->randomElement($brands),
            'image' => null,
            'is_active' => true,
        ];
    }
}
