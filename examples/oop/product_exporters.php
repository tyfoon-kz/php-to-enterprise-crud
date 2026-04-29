<?php
declare(strict_types=1);

final readonly class Product
{
    public function __construct(private string $name, private string $sku, private int $price) {}
    public function name(): string { return $this->name; }
    public function sku(): string { return $this->sku; }
    public function price(): int { return $this->price; }
}

interface ProductExporter { public function export(Product $product): mixed; }
final class JsonProductExporter implements ProductExporter { public function export(Product $product): string { return json_encode(['name'=>$product->name(),'sku'=>$product->sku(),'price'=>$product->price()], JSON_THROW_ON_ERROR); } }
final class CsvProductExporter implements ProductExporter { public function export(Product $product): string { return implode(',', [$product->sku(), $product->name(), (string) $product->price()]); } }
final class ArrayProductExporter implements ProductExporter { public function export(Product $product): array { return ['name'=>$product->name(),'sku'=>$product->sku(),'price'=>$product->price()]; } }

/** @param list<Product> $products @return list<mixed> */
function exportProducts(array $products, ProductExporter $exporter): array
{
    return array_map(fn(Product $product): mixed => $exporter->export($product), $products);
}

$products = [new Product('Desk lamp', 'LAMP-001', 12900), new Product('Office chair', 'CHAIR-001', 45900)];
print_r(exportProducts($products, new JsonProductExporter()));
print_r(exportProducts($products, new CsvProductExporter()));
