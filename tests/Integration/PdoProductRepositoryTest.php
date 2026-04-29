<?php

declare(strict_types=1);

namespace Tests\Integration;

use App\Infrastructure\Persistence\PdoProductRepository;
use PDO;
use PHPUnit\Framework\TestCase;
use Tests\Factories\ProductFactory;

final class PdoProductRepositoryTest extends TestCase
{
    private PDO $pdo;
    private PdoProductRepository $repository;

    protected function setUp(): void
    {
        $dsn = getenv('TEST_DB_DSN');
        if ($dsn === false || $dsn === '') {
            self::markTestSkipped('TEST_DB_DSN is not configured.');
        }

        $this->pdo = new PDO($dsn, (string) getenv('TEST_DB_USER'), (string) getenv('TEST_DB_PASSWORD'), [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        $this->pdo->beginTransaction();
        $this->repository = new PdoProductRepository($this->pdo);
    }

    protected function tearDown(): void
    {
        if (isset($this->pdo) && $this->pdo->inTransaction()) {
            $this->pdo->rollBack();
        }
    }

    public function testAllReturnsActiveProducts(): void
    {
        [$categoryId, $unitId] = $this->seedCategoryAndUnit();
        $this->repository->create(ProductFactory::make([
            'sku' => 'ALL-ACTIVE',
            'category_id' => $categoryId,
            'unit_id' => $unitId,
        ]));
        $inactiveId = $this->repository->create(ProductFactory::make([
            'sku' => 'ALL-INACTIVE',
            'category_id' => $categoryId,
            'unit_id' => $unitId,
        ]));
        $this->repository->delete($inactiveId);

        $skus = array_column($this->repository->all(), 'sku');

        self::assertContains('ALL-ACTIVE', $skus);
        self::assertNotContains('ALL-INACTIVE', $skus);
    }

    public function testCreateAndFindProduct(): void
    {
        [$categoryId, $unitId] = $this->seedCategoryAndUnit();
        $id = $this->repository->create(ProductFactory::make([
            'sku' => 'CREATE-FIND',
            'name' => 'Created product',
            'category_id' => $categoryId,
            'unit_id' => $unitId,
        ]));

        $product = $this->repository->find($id);

        self::assertSame('CREATE-FIND', $product['sku']);
        self::assertSame('Created product', $product['name']);
    }

    public function testUpdateProduct(): void
    {
        [$categoryId, $unitId] = $this->seedCategoryAndUnit();
        $id = $this->repository->create(ProductFactory::make([
            'sku' => 'UPDATE-ME',
            'category_id' => $categoryId,
            'unit_id' => $unitId,
        ]));

        $updated = $this->repository->update($id, ProductFactory::make([
            'sku' => 'UPDATED',
            'name' => 'Updated product',
            'category_id' => $categoryId,
            'unit_id' => $unitId,
            'price_cents' => 9000,
            'quantity' => 2,
        ]));

        self::assertTrue($updated);
        self::assertSame('UPDATED', $this->repository->find($id)['sku']);
    }

    public function testDeleteIsSoftDelete(): void
    {
        [$categoryId, $unitId] = $this->seedCategoryAndUnit();
        $id = $this->repository->create(ProductFactory::make([
            'sku' => 'SOFT-DELETE',
            'category_id' => $categoryId,
            'unit_id' => $unitId,
        ]));

        self::assertTrue($this->repository->delete($id));

        self::assertFalse((bool) $this->repository->find($id)['is_active']);
    }

    public function testFindMissingProductReturnsNull(): void
    {
        self::assertNull($this->repository->find(999999999));
    }

    public function testWriteOffRollsBackWhenStockIsNotEnough(): void
    {
        [$categoryId, $unitId] = $this->seedCategoryAndUnit();
        $id = $this->repository->create(ProductFactory::make([
            'sku' => 'LOW-STOCK',
            'category_id' => $categoryId,
            'unit_id' => $unitId,
            'quantity' => 1,
        ]));

        try {
            $this->repository->writeOff($id, 2, 'Regression test for insufficient stock rollback');
            self::fail('Expected insufficient stock exception.');
        } catch (\RuntimeException) {
            self::assertSame(1, (int) $this->repository->find($id)['quantity']);

            $statement = $this->pdo->prepare('SELECT COUNT(*) FROM stock_movements WHERE product_id = :id');
            $statement->execute(['id' => $id]);

            self::assertSame(0, (int) $statement->fetchColumn());
        }
    }

    /**
     * @return array{0:int,1:int}
     */
    private function seedCategoryAndUnit(): array
    {
        $suffix = bin2hex(random_bytes(4));

        $category = $this->pdo->prepare('INSERT INTO categories (name) VALUES (:name) RETURNING id');
        $category->execute(['name' => 'Test category ' . $suffix]);
        $categoryId = (int) $category->fetchColumn();

        $unit = $this->pdo->prepare('INSERT INTO units (code, name) VALUES (:code, :name) RETURNING id');
        $unit->execute(['code' => 't' . substr($suffix, 0, 8), 'name' => 'Test unit']);
        $unitId = (int) $unit->fetchColumn();

        return [$categoryId, $unitId];
    }
}
