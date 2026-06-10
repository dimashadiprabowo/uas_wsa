<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Toko Komputer',
            'email' => 'admin@tokokomputer.test',
            'password' => 'password',
        ]);

        $categories = collect([
            ['name' => 'Laptop', 'description' => 'Laptop untuk kerja, kuliah, dan gaming.'],
            ['name' => 'Komponen PC', 'description' => 'Processor, RAM, motherboard, dan komponen inti lainnya.'],
            ['name' => 'Monitor', 'description' => 'Monitor gaming, office, dan desain grafis.'],
            ['name' => 'Aksesoris', 'description' => 'Keyboard, mouse, headset, dan perangkat pendukung.'],
            ['name' => 'Storage', 'description' => 'SSD, HDD, dan media penyimpanan data.'],
        ])->map(fn (array $category) => Category::query()->create($category));

        Product::factory(30)->make()->each(function (Product $product) use ($categories): void {
            $product->category_id = $categories->random()->id;
            $product->save();
        });

        $products = Product::query()->inRandomOrder()->take(5)->get();

        foreach ($products as $product) {
            Transaction::factory()->create([
                'user_id' => $admin->id,
                'product_id' => $product->id,
                'unit_price' => $product->price,
                'total_price' => $product->price * 1,
                'quantity' => 1,
            ]);
        }
    }
}
