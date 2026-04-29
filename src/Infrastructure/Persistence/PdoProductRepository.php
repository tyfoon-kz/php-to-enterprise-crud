<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Domain\ProductRepository;
use PDO;
use Throwable;

final readonly class PdoProductRepository implements ProductRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function all(): array
    {
        return $this->pdo->query(
            'SELECT id, sku, name, description, category_id, unit_id, price_cents, quantity, is_active
             FROM products
             WHERE is_active = TRUE
             ORDER BY id ASC'
        )->fetchAll();
    }

    public function find(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, sku, name, description, category_id, unit_id, price_cents, quantity, is_active
             FROM products
             WHERE id = :id'
        );
        $statement->bindValue('id', $id, PDO::PARAM_INT);
        $statement->execute();
        $row = $statement->fetch();

        return $row === false ? null : $row;
    }

    public function create(array $data): int
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO products (sku, name, description, category_id, unit_id, price_cents, quantity, is_active)
             VALUES (:sku, :name, :description, :category_id, :unit_id, :price_cents, :quantity, :is_active)
             RETURNING id'
        );
        $this->bindProductData($statement, $data);
        $statement->execute();

        return (int) $statement->fetchColumn();
    }

    public function update(int $id, array $data): bool
    {
        $statement = $this->pdo->prepare(
            'UPDATE products
             SET sku = :sku,
                 name = :name,
                 description = :description,
                 category_id = :category_id,
                 unit_id = :unit_id,
                 price_cents = :price_cents,
                 quantity = :quantity,
                 is_active = :is_active,
                 updated_at = CURRENT_TIMESTAMP
             WHERE id = :id'
        );
        $statement->bindValue('id', $id, PDO::PARAM_INT);
        $this->bindProductData($statement, $data);
        $statement->execute();

        return $statement->rowCount() > 0;
    }

    public function delete(int $id): bool
    {
        $statement = $this->pdo->prepare(
            'UPDATE products
             SET is_active = FALSE,
                 updated_at = CURRENT_TIMESTAMP
             WHERE id = :id'
        );
        $statement->bindValue('id', $id, PDO::PARAM_INT);
        $statement->execute();

        return $statement->rowCount() > 0;
    }

    public function deactivateProduct(int $id): bool
    {
        return $this->delete($id);
    }

    public function receive(int $productId, int $amount, string $reason): void
    {
        if ($amount <= 0) {
            throw new \InvalidArgumentException('Receive amount must be positive.');
        }

        $this->changeStock($productId, $amount, $reason);
    }

    public function writeOff(int $productId, int $amount, string $reason): void
    {
        if ($amount <= 0) {
            throw new \InvalidArgumentException('Write-off amount must be positive.');
        }

        $this->changeStock($productId, -$amount, $reason);
    }

    private function changeStock(int $productId, int $delta, string $reason): void
    {
        $usesSavepoint = $this->pdo->inTransaction();

        try {
            if ($usesSavepoint) {
                $this->pdo->exec('SAVEPOINT stock_movement');
            } else {
                $this->pdo->beginTransaction();
            }

            if ($delta > 0) {
                $update = $this->pdo->prepare(
                    'UPDATE products
                     SET quantity = quantity + :amount,
                         updated_at = CURRENT_TIMESTAMP
                     WHERE id = :id'
                );
                $update->bindValue('amount', $delta, PDO::PARAM_INT);
            } else {
                $update = $this->pdo->prepare(
                    'UPDATE products
                     SET quantity = quantity - :amount,
                         updated_at = CURRENT_TIMESTAMP
                     WHERE id = :id
                       AND quantity >= :amount'
                );
                $update->bindValue('amount', abs($delta), PDO::PARAM_INT);
            }

            $update->bindValue('id', $productId, PDO::PARAM_INT);
            $update->execute();

            if ($update->rowCount() !== 1) {
                throw new \RuntimeException('Product was not found or stock is not enough.');
            }

            $movement = $this->pdo->prepare(
                'INSERT INTO stock_movements (product_id, quantity_delta, reason)
                 VALUES (:product_id, :quantity_delta, :reason)'
            );
            $movement->bindValue('product_id', $productId, PDO::PARAM_INT);
            $movement->bindValue('quantity_delta', $delta, PDO::PARAM_INT);
            $movement->bindValue('reason', $reason, PDO::PARAM_STR);
            $movement->execute();

            if ($usesSavepoint) {
                $this->pdo->exec('RELEASE SAVEPOINT stock_movement');
            } else {
                $this->pdo->commit();
            }
        } catch (Throwable $exception) {
            if ($usesSavepoint && $this->pdo->inTransaction()) {
                $this->pdo->exec('ROLLBACK TO SAVEPOINT stock_movement');
            } elseif ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            error_log('Stock movement failed: ' . $exception->getMessage());

            throw new \RuntimeException('Stock movement failed. Please try again later.', 0, $exception);
        }
    }

    /**
     * @param array<string, mixed> $data
     */
    private function bindProductData(\PDOStatement $statement, array $data): void
    {
        $statement->bindValue('sku', (string) $data['sku'], PDO::PARAM_STR);
        $statement->bindValue('name', (string) $data['name'], PDO::PARAM_STR);
        $statement->bindValue('description', $data['description'] ?? null, PDO::PARAM_STR);
        $statement->bindValue('category_id', (int) $data['category_id'], PDO::PARAM_INT);
        $statement->bindValue('unit_id', (int) $data['unit_id'], PDO::PARAM_INT);
        $statement->bindValue('price_cents', (int) $data['price_cents'], PDO::PARAM_INT);
        $statement->bindValue('quantity', (int) $data['quantity'], PDO::PARAM_INT);
        $statement->bindValue('is_active', (bool) ($data['is_active'] ?? true), PDO::PARAM_BOOL);
    }
}
