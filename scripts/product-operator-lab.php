<?php

function calculateLineTotal(int $price, int $quantity): int
{
    return $price * $quantity;
}

function normalizeOptionalName(?string $name): ?string
{
    if ($name === null) {
        return null;
    }

    $trimmed = trim($name);

    return $trimmed === '' ? null : $trimmed;
}

function formatProductId(int|string $id): string
{
    return 'product-' . $id;
}

function debugValue(mixed $value): void
{
    var_dump($value);
}

function failValidation(string $message): never
{
    throw new RuntimeException($message);
}

$payload = [
    'id' => 15,
    'name' => ' Keyboard ',
    'price' => 12000,
    'quantity' => 2,
    'status' => 'active',
];

$id = $payload['id'] ?? 'draft';
$name = normalizeOptionalName($payload['name'] ?? null) ?: 'Unnamed product';
$price = (int) ($payload['price'] ?? 0);
$quantity = (int) ($payload['quantity'] ?? 1);
$status = (string) ($payload['status'] ?? 'draft');

if ($price <= 0) {
    failValidation('Price must be positive.');
}

$lineTotal = calculateLineTotal($price, $quantity);
$discount = $quantity >= 2 ? intdiv($lineTotal, 10) : 0;
$payableTotal = $lineTotal - $discount;
$averageUnitPrice = intdiv($payableTotal, $quantity);
$total = 0;
$total += $payableTotal;

$action = '';
switch ($status) {
    case 'active':
        $action = 'show in catalog';
        break;
    case 'draft':
        $action = 'keep hidden';
        break;
    default:
        $action = 'manual review';
}

$statusLabel = match ($status) {
    'active' => 'Active',
    'draft' => 'Draft',
    'archived' => 'Archived',
    default => 'Unknown',
};

$report = '';
$report .= 'ID: ' . formatProductId($id) . PHP_EOL;
$report .= 'Name: ' . $name . PHP_EOL;
$report .= 'Status: ' . $statusLabel . PHP_EOL;
$report .= 'Action: ' . $action . PHP_EOL;
$report .= 'Line total: ' . $lineTotal . PHP_EOL;
$report .= 'Discount: ' . $discount . PHP_EOL;
$report .= 'Average unit price: ' . $averageUnitPrice . PHP_EOL;
$report .= 'Total: ' . $total . PHP_EOL;

echo $report;
debugValue(['status' => $status, 'total' => $total]);
