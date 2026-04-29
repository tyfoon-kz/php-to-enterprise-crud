<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Supplier;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<\App\Models\Product> */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'unit_id' => Unit::factory(),
            'supplier_id' => Supplier::factory(),
            'sku' => 'PRD-'.fake()->unique()->numerify('######'),
            'name' => fake()->words(3, true),
            'description' => fake()->optional()->sentence(),
            'price_cents' => fake()->numberBetween(100, 250000),
            'is_active' => fake()->boolean(85),
            'published_at' => fake()->optional()->dateTimeBetween('-1 year', '+1 month'),
        ];
    }
}
