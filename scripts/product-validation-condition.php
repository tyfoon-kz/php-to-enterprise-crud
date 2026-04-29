<?php

function validateProduct(string $name, int $price, int $stock, bool $isActive): void
{
    echo "Checking product: {$name}" . PHP_EOL;
    $hasErrors = false;

    if (trim($name) === '') {
        echo 'Error: product name must not be empty.' . PHP_EOL;
        $hasErrors = true;
    }

    if ($price <= 0) {
        echo 'Error: product price must be greater than zero.' . PHP_EOL;
        $hasErrors = true;
    }

    if ($stock < 0) {
        echo 'Error: product stock must not be negative.' . PHP_EOL;
        $hasErrors = true;
    }

    if ($isActive === true && $stock > 0) {
        echo 'Product can be shown to customers.' . PHP_EOL;
    } else {
        echo 'Product is hidden from customers.' . PHP_EOL;
    }

    if ($hasErrors === false) {
        echo 'Product data is valid.' . PHP_EOL;
    }

    echo PHP_EOL;
}

validateProduct('Keyboard', 12000, 5, true);
validateProduct('', 12000, 5, true);
validateProduct('Mouse', 0, 5, true);
validateProduct('Monitor', 45000, -1, true);
validateProduct('Cable', 1500, 3, false);
