<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use PDO;

final class ProductQueries
{
    /**
     * @return array<string, mixed>|null
     */
    public function findById(PDO $pdo, int $id): ?array
    {
        $statement = $pdo->prepare(
            'SELECT id, sku, name, category_id, unit_id, price_cents, quantity, is_active, description
             FROM products
             WHERE id = :id'
        );
        $statement->execute(['id' => $id]);
        $row = $statement->fetch();

        return $row === false ? null : $row;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function searchByName(PDO $pdo, string $search): array
    {
        $statement = $pdo->prepare(
            'SELECT id, sku, name, price_cents, quantity
             FROM products
             WHERE name ILIKE :search
             ORDER BY name ASC'
        );
        $statement->execute(['search' => '%' . $search . '%']);

        return $statement->fetchAll();
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function findByCategory(PDO $pdo, int $categoryId): array
    {
        $statement = $pdo->prepare(
            'SELECT id, sku, name, price_cents, quantity
             FROM products
             WHERE category_id = :category_id
             ORDER BY name ASC'
        );
        $statement->execute(['category_id' => $categoryId]);

        return $statement->fetchAll();
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function sortedList(PDO $pdo, string $sort, string $direction): array
    {
        $columns = [
            'name' => 'name',
            'price' => 'price_cents',
            'created_at' => 'created_at',
        ];
        $directions = ['asc' => 'ASC', 'desc' => 'DESC'];

        $column = $columns[$sort] ?? $columns['name'];
        $sqlDirection = $directions[strtolower($direction)] ?? $directions['asc'];

        $statement = $pdo->query(
            "SELECT id, sku, name, price_cents, quantity
             FROM products
             ORDER BY {$column} {$sqlDirection}"
        );

        return $statement->fetchAll();
    }
}
