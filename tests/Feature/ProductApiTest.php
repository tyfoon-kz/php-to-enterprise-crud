<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Unit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_products_index_returns_json_structure(): void
    {
        Product::factory()->count(2)->create();

        $this->getJson('/api/products')
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'sku', 'name', 'price_cents', 'category', 'unit', 'supplier'],
                ],
                'links',
                'meta',
            ]);
    }

    public function test_show_returns_product_by_route_model_binding(): void
    {
        $product = Product::factory()->create();

        $this->getJson("/api/products/{$product->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $product->id)
            ->assertJsonPath('data.sku', $product->sku);
    }

    public function test_post_creates_product_and_persists_it(): void
    {
        $category = Category::factory()->create();
        $unit = Unit::factory()->create();
        $supplier = Supplier::factory()->create();

        $payload = [
            'category_id' => $category->id,
            'unit_id' => $unit->id,
            'supplier_id' => $supplier->id,
            'sku' => 'PRD-TEST-001',
            'name' => 'Test Product',
            'description' => 'Created from feature test.',
            'price_cents' => 1999,
            'is_active' => true,
        ];

        $this->postJson('/api/products', $payload)
            ->assertCreated()
            ->assertJsonPath('data.sku', 'PRD-TEST-001');

        $this->assertDatabaseHas('products', [
            'sku' => 'PRD-TEST-001',
            'price_cents' => 1999,
        ]);
    }

    public function test_invalid_payload_returns_validation_errors(): void
    {
        $this->postJson('/api/products', [
            'sku' => 'PRD-BAD',
            'price_cents' => -1,
            'category_id' => 99999,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'unit_id', 'price_cents', 'category_id']);
    }
}
