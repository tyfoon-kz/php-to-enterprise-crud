<?php

$prices = [12000, 7500, 45000, 0, -100];
$total = 0;
$invalidCount = 0;

echo 'Valid prices:' . PHP_EOL;

foreach ($prices as $price) {
    if ($price > 100000) {
        echo 'Price limit reached, stopping loop.' . PHP_EOL;
        break;
    }

    if ($price <= 0) {
        $invalidCount++;
        continue;
    }

    echo '- ' . $price . PHP_EOL;
    $total += $price;
}

echo 'Total valid price: ' . $total . PHP_EOL;
echo 'Invalid prices: ' . $invalidCount . PHP_EOL;
