<?php

namespace App\Services;

class InMemoryRepository implements DataRepository
{
    /** @var array<string, array<int, array<string, mixed>>> */
    private array $data = [];

    public function all(string $collection): array
    {
        return array_values($this->data[$collection] ?? []);
    }

    public function find(string $collection, int|string $id): ?array
    {
        return $this->data[$collection][(int) $id] ?? null;
    }

    public function insert(string $collection, array $attributes): array
    {
        $id = $this->nextId($collection);
        $attributes['id'] = $id;
        $this->data[$collection][$id] = $attributes;

        return $attributes;
    }

    public function update(string $collection, int|string $id, array $attributes): array
    {
        $attributes['id'] = (int) $id;
        $this->data[$collection][(int) $id] = [
            ...($this->data[$collection][(int) $id] ?? []),
            ...$attributes,
        ];

        return $this->data[$collection][(int) $id];
    }

    public function delete(string $collection, int|string $id): bool
    {
        unset($this->data[$collection][(int) $id]);

        return true;
    }

    public function nextId(string $collection): int
    {
        return empty($this->data[$collection]) ? 1 : max(array_keys($this->data[$collection])) + 1;
    }

    public function truncate(string $collection): void
    {
        unset($this->data[$collection]);
    }

    public function flush(): void
    {
        $this->data = [];
    }
}
