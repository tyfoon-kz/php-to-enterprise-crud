<?php
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) { return; }
    $path = __DIR__ . '/../src/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (is_file($path)) { require $path; }
});
use App\Controller\ProductController; use App\Repository\InMemoryProductRepository; use App\Service\ProductService; $repository = new InMemoryProductRepository(); return new ProductController(new ProductService($repository));