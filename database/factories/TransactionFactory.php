<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Transaction>
 */
class TransactionFactory extends Factory
{
    public function definition(): array
    {
        $price = fake()->numberBetween(350000, 25000000);
        $quantity = fake()->numberBetween(1, 3);

        return [
            'user_id' => User::factory(),
            'product_id' => Product::factory(),
            'invoice_number' => 'INV-'.Str::upper(Str::random(10)),
            'quantity' => $quantity,
            'unit_price' => $price,
            'total_price' => $price * $quantity,
            'customer_name' => fake()->name(),
            'customer_phone' => fake()->phoneNumber(),
            'shipping_address' => fake()->address(),
            'status' => fake()->randomElement(['pending', 'paid', 'shipped']),
        ];
    }
}
