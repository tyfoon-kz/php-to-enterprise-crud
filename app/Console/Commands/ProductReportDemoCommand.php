<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ProductReportDemoCommand extends Command
{
    protected $signature = 'products:report-demo {--inactive : Include inactive products} {--limit=10}';

    protected $description = 'Show a product report built with Query Builder and collection examples.';

    public function handle(): int
    {
        $query = DB::table('products')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->leftJoin('suppliers', 'products.supplier_id', '=', 'suppliers.id')
            ->select([
                'products.sku',
                'products.name as product_name',
                'categories.name as category_name',
                'suppliers.name as supplier_name',
                'products.is_active',
            ])
            ->orderBy('products.sku')
            ->limit((int) $this->option('limit'));

        if (! $this->option('inactive')) {
            $query->where('products.is_active', true);
        }

        $rows = $query->get();

        $this->table(['SKU', 'Product', 'Category', 'Supplier', 'Active'], $rows->map(fn ($row) => [
            $row->sku,
            $row->product_name,
            $row->category_name,
            $row->supplier_name ?? '-',
            $row->is_active ? 'yes' : 'no',
        ]));

        DB::table('products')
            ->where('sku', 'DEMO-QB-001')
            ->updateOrInsert(
                ['sku' => 'DEMO-QB-001'],
                [
                    'name' => 'Query Builder demo product',
                    'category_id' => DB::table('categories')->min('id'),
                    'unit_id' => DB::table('units')->min('id'),
                    'supplier_id' => DB::table('suppliers')->min('id'),
                    'description' => 'Created by products:report-demo.',
                    'price_cents' => 1000,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            );

        return self::SUCCESS;
    }
}
