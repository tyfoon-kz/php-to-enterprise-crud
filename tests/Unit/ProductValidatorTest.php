<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Application\ProductValidator;
use PHPUnit\Framework\TestCase;

final class ProductValidatorTest extends TestCase
{
    public function testValidProductPasses(): void
    {
        self::assertSame([], $this->validator()->validate($this->validData()));
    }

    public function testSkuIsRequired(): void
    {
        $data = $this->validData(['sku' => '']);

        self::assertArrayHasKey('sku', $this->validator()->validate($data));
    }

    public function testSkuHasMaximumLength(): void
    {
        $data = $this->validData(['sku' => str_repeat('A', 65)]);

        self::assertArrayHasKey('sku', $this->validator()->validate($data));
    }

    public function testNameIsRequired(): void
    {
        $data = $this->validData(['name' => '']);

        self::assertArrayHasKey('name', $this->validator()->validate($data));
    }

    public function testCategoryIsRequired(): void
    {
        $data = $this->validData(['category_id' => null]);

        self::assertArrayHasKey('category_id', $this->validator()->validate($data));
    }

    public function testPriceCannotBeNegative(): void
    {
        $data = $this->validData(['price_cents' => -1]);

        self::assertArrayHasKey('price_cents', $this->validator()->validate($data));
    }

    public function testQuantityCannotBeNegative(): void
    {
        $data = $this->validData(['quantity' => -1]);

        self::assertArrayHasKey('quantity', $this->validator()->validate($data));
    }

    /**
     * @param array<string, mixed> $overrides
     * @return array<string, mixed>
     */
    private function validData(array $overrides = []): array
    {
        return array_replace([
            'sku' => 'SKU-1',
            'name' => 'Reference product',
            'category_id' => 1,
            'unit_id' => 1,
            'price_cents' => 1000,
            'quantity' => 3,
        ], $overrides);
    }

    private function validator(): ProductValidator
    {
        return new ProductValidator();
    }
}
