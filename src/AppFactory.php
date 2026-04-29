<?php

declare(strict_types=1);

namespace App;

use App\Domain\ProductRepository;
use App\Infrastructure\Database\ConnectionFactory;
use App\Infrastructure\Persistence\JsonProductRepository;
use App\Infrastructure\Persistence\PdoProductRepository;

final class AppFactory
{
    public static function productRepository(): ProductRepository
    {
        if (getenv('PRODUCT_STORAGE') === 'json') {
            return new JsonProductRepository(__DIR__ . '/../storage/products.json');
        }

        return new PdoProductRepository(ConnectionFactory::fromEnvironment()->connect());
    }
}
