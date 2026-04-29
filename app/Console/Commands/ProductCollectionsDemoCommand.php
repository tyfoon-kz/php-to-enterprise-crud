<?php

namespace App\Console\Commands;

use App\Models\Product;
use Illuminate\Console\Command;

class ProductCollectionsDemoCommand extends Command
{
    protected $signature = 'products:collections-demo';

    protected $description = 'Show product formatting through Laravel Collections.';

    public function handle(): int
    {
        $cards = Product::query()
            ->with('category')
            ->where('is_active', true)
            ->orderBy('sku')
            ->limit(10)
            ->get()
            ->map(fn (Product $product) => [
                'sku' => $product->sku,
                'name' => $product->name,
                'category' => $product->category?->name,
                'price' => number_format($product->price_cents / 100, 2, '.', ''),
            ]);

        $this->line($cards->toJson(JSON_PRETTY_PRINT));

        $summary = collect([
            ['type' => 'hardware', 'name' => 'Mouse', 'active' => true],
            ['type' => 'hardware', 'name' => 'Keyboard', 'active' => true],
            ['type' => 'service', 'name' => 'Delivery', 'active' => false],
        ])
            ->filter(fn (array $item) => $item['active'])
            ->map(fn (array $item) => [...$item, 'label' => strtoupper($item['name'])])
            ->groupBy('type');

        $summary->each(fn ($items, string $type) => $this->line($type.': '.$items->pluck('label')->implode(', ')));

        return self::SUCCESS;
    }
}
