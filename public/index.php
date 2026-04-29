<?php

header('Content-Type: application/json; charset=utf-8');

echo json_encode([
    'runtime' => 'php',
    'mode' => 'web',
    'method' => $_SERVER['REQUEST_METHOD'] ?? 'GET',
], JSON_PRETTY_PRINT) . PHP_EOL;
