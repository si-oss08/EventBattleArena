<?php

namespace App\Services;

interface DataRepository
{
    /** @var array<int, string> */
    public const COLLECTIONS = [
        'users',
        'teams',
        'team_members',
        'tournaments',
        'registrations',
        'matches',
        'announcements',
        'counters',
    ];

    /**
     * @return array<int, array<string, mixed>>
     */
    public function all(string $collection): array;

    /**
     * @return array<string, mixed>|null
     */
    public function find(string $collection, int|string $id): ?array;

    /**
     * @param  array<string, mixed>  $attributes
     * @return array<string, mixed>
     */
    public function insert(string $collection, array $attributes): array;

    /**
     * @param  array<string, mixed>  $attributes
     * @return array<string, mixed>
     */
    public function update(string $collection, int|string $id, array $attributes): array;

    public function delete(string $collection, int|string $id): bool;

    public function nextId(string $collection): int;

    public function truncate(string $collection): void;

    public function flush(): void;
}
