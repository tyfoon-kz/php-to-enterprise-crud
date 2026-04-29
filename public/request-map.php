<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/request-debug.php';

$rawBody = file_get_contents('php://input');

debugJsonResponse([
    'method' => $_SERVER['REQUEST_METHOD'] ?? null,
    'uri' => $_SERVER['REQUEST_URI'] ?? null,
    'path' => parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH),
    'query' => $_GET,
    'form' => $_POST,
    'raw_body' => $rawBody === false ? null : $rawBody,
    'files' => uploadedFilesSummary($_FILES),
]);
