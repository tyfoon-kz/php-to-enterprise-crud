<?php

declare(strict_types=1);

function uploadedFilesSummary(array $files): array
{
    $summary = [];

    foreach ($files as $field => $file) {
        if (!is_array($file)) {
            continue;
        }

        $summary[$field] = [
            'name' => $file['name'] ?? null,
            'size' => $file['size'] ?? null,
            'error' => $file['error'] ?? null,
        ];
    }

    return $summary;
}

function debugJsonResponse(array $payload, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
}
