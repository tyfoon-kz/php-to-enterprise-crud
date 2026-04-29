<?php
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) { return; }
    $path = __DIR__ . '/../src/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (is_file($path)) { require $path; }
});
use App\Controller\ProductController; use App\Repository\InMemoryProductRepository; use App\Service\ProductService; $controller = new ProductController(new ProductService(new InMemoryProductRepository())); print_r($controller->create(['id'=>1,'name'=>'Desk lamp','sku'=>'LAMP-001','price'=>12900])); print_r($controller->rename(1, 'Adjustable desk lamp'));