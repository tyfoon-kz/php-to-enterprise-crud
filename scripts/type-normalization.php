<?php

$rawName = ' Monitor ';
$rawPrice = '45000';
$rawIsActive = '1';

$name = trim((string) $rawName);
$price = (int) $rawPrice;
$isActive = $rawIsActive === '1';

var_dump($name);
var_dump($price);
var_dump($isActive);

if ($name === '') {
    echo 'Name must not be empty.' . PHP_EOL;
}

if ($price <= 0) {
    echo 'Price must be greater than zero.' . PHP_EOL;
}
