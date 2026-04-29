<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Domain\ProductRepository;

final class JsonProductRepository implements ProductRepository
{
    public function __construct(private readonly string $path)
    {
    }

    public function all(): array
    {
        return array_values(array_filter($this->read(), static fn (array $row): bool => (bool) ($row['is_active'] ?? true)));
    }

    public function find(int $id): ?array
    {
        foreach ($this->read() as $row) {
            if ((int) $row['id'] === $id) {
                return $row;
            }
        }

        return null;
    }

    public function create(array $data): int
    {
        $rows = $this->read();
        $id = $rows === [] ? 1 : max(array_map(static fn (array $row): int => (int) $row['id'], $rows)) + 1;
        $data['id'] = $id;
        $rows[] = $data;
        $this->write($rows);

        return $id;
    }

    public function update(int $id, array $data): bool
    {
        $rows = $this->read();
        foreach ($rows as $index => $row) {
            if ((int) $row['id'] === $id) {
                $rows[$index] = array_merge($row, $data, ['id' => $id]);
                $this->write($rows);

                return true;
            }
        }

        return false;
    }

    public function delete(int $id): bool
    {
        return $this->update($id, ['is_active' => false]);
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function read(): array
    {
        if (!is_file($this->path)) {
            return [];
        }

        $json = file_get_contents($this->path);
        $data = json_decode($json === false ? '[]' : $json, true, flags: JSON_THROW_ON_ERROR);

        return is_array($data) ? $data : [];
    }

    /**
     * @param list<array<string, mixed>> $rows
     */
    private function write(array $rows): void
    {
        file_put_contents($this->path, json_encode($rows, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
    }
}
