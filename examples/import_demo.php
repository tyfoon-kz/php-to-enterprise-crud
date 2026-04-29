<?php
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) { return; }
    $path = __DIR__ . '/../src/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (is_file($path)) { require $path; }
});
use App\Import\CsvProductImport; use App\Import\JsonProductImport; print_r((new CsvProductImport())->import("name,sku,price\nDesk lamp,lamp-001,12900")); print_r((new JsonProductImport())->import('[{"name":"Chair","sku":"chair-001","price":45900}]'));