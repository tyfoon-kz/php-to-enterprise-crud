<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Unit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categoryNames = ['Electronics', 'Office Supplies', 'Cleaning', 'Furniture', 'Food'];
        $unitRows = [
            ['name' => 'piece', 'short_name' => 'pcs'],
            ['name' => 'kilogram', 'short_name' => 'kg'],
            ['name' => 'liter', 'short_name' => 'l'],
        ];

        $categories = collect($categoryNames)
            ->map(fn (string $name) => Category::query()->firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'is_active' => true],
            ));

        $units = collect($unitRows)
            ->map(fn (array $row) => Unit::query()->firstOrCreate(
                ['short_name' => $row['short_name']],
                ['name' => $row['name']],
            ));

        $suppliers = Supplier::factory()->count(5)->create();

        Product::factory()
            ->count(50)
            ->recycle($categories)
            ->recycle($units)
            ->recycle($suppliers)
            ->create();
    }
}
