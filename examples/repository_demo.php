<?php
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) { return; }
    $path = __DIR__ . '/../src/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (is_file($path)) { require $path; }
});
use App\Domain\Money; use App\Domain\Product; use App\Repository\InMemoryProductRepository; $repo = new InMemoryProductRepository(); $repo->save(new Product(1,'Desk lamp','LAMP-001',new Money(12900))); $repo->save(new Product(2,'Chair','CHAIR-001',new Money(45900))); echo count($repo->all()) . PHP_EOL; echo $repo->find(1)?->name() . PHP_EOL; $repo->delete(2); echo count($repo->all()) . PHP_EOL;