<?php
declare(strict_types=1);

namespace App\Domain;

use InvalidArgumentException;

final readonly class Money
{
    private const ALLOWED = ['KZT', 'USD', 'EUR'];
    public function __construct(private int $amount, private string $currency)
    {
        if ($amount < 0) { throw new InvalidArgumentException('Money amount must not be negative.'); }
        if (!in_array($currency, self::ALLOWED, true)) { throw new InvalidArgumentException('Unsupported currency.'); }
    }
    public function add(Money $other): Money
    {
        if ($this->currency !== $other->currency) { throw new InvalidArgumentException('Cannot add different currencies.'); }
        return new Money($this->amount + $other->amount, $this->currency);
    }
    public function amount(): int { return $this->amount; }
    public function currency(): string { return $this->currency; }
}
