<?php

$timezone = new DateTimeZone('Asia/Almaty');
$createdAt = new DateTimeImmutable('2026-04-29 10:00:00', $timezone);
$publishedAt = $createdAt->modify('+7 days');

echo 'Created at: ' . $createdAt->format(DateTimeInterface::ATOM) . PHP_EOL;
echo 'Published at: ' . $publishedAt->format(DateTimeInterface::ATOM) . PHP_EOL;

$names = ['Keyboard', 'Чайник', 'Қалам'];

foreach ($names as $name) {
    echo $name . ': strlen=' . strlen($name) . ', mb_strlen=' . mb_strlen($name, 'UTF-8') . PHP_EOL;

    $length = mb_strlen($name, 'UTF-8');
    if ($length < 3 || $length > 80) {
        echo "Invalid name length for {$name}" . PHP_EOL;
    }
}

$email = 'buyer@example.org';
$url = 'https://example.org/products/keyboard';
$price = '12000';

if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    echo 'Email is invalid.' . PHP_EOL;
}

if (filter_var($url, FILTER_VALIDATE_URL) === false) {
    echo 'URL is invalid.' . PHP_EOL;
}

$validatedPrice = filter_var($price, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($validatedPrice === false) {
    echo 'Price must be a positive integer.' . PHP_EOL;
}

$badEmail = 'buyer at example';
$badUrl = 'not a url';
$badPrice = '0';

if (filter_var($badEmail, FILTER_VALIDATE_EMAIL) === false) {
    echo 'Invalid sample email was rejected.' . PHP_EOL;
}

if (filter_var($badUrl, FILTER_VALIDATE_URL) === false) {
    echo 'Invalid sample URL was rejected.' . PHP_EOL;
}

if (filter_var($badPrice, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false) {
    echo 'Invalid sample price was rejected.' . PHP_EOL;
}
