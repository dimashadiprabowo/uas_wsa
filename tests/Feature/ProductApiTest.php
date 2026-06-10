<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_products_endpoint_returns_paginated_data_with_category(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $category = Category::factory()->create();
        Product::factory(12)->create(['category_id' => $category->id]);

        $response = $this->getJson('/api/products?search=&per_page=10');

        $response
            ->assertOk()
            ->assertJsonPath('meta.per_page', 10)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'name',
                        'brand',
                        'category' => ['id', 'name'],
                    ],
                ],
                'links',
                'meta',
            ]);
    }
}
