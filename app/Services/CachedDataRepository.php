<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

/**
 * Menjaga hasil baca Firestore tetap segar untuk satu permintaan dan
 * beberapa permintaan berikutnya tanpa mengulang pembacaan koleksi.
 */
class CachedDataRepository implements DataRepository
{
    private const TTL_SECONDS = 60;

    /** @var array<string, array<int, array<string, mixed>>> */
    private array $collections = [];

    public function __construct(private readonly DataRepository $repository) {}

    public function all(string $collection): array
    {
        if (! array_key_exists($collection, $this->collections)) {
            $this->collections[$collection] = Cache::remember(
                $this->collectionKey($collection),
                self::TTL_SECONDS,
                fn (): array => $this->repository->all($collection),
            );
        }

        return $this->collections[$collection];
    }

    public function find(string $collection, int|string $id): ?array
    {
        return $this->repository->find($collection, $id);
    }

    /**
     * @param  array<string, mixed>  $attributes
     * @return array<string, mixed>
     */
    public function insert(string $collection, array $attributes): array
    {
        $attributes = $this->repository->insert($collection, $attributes);
        $this->invalidate($collection);

        return $attributes;
    }

    /**
     * @param  array<string, mixed>  $attributes
     * @return array<string, mixed>
     */
    public function update(string $collection, int|string $id, array $attributes): array
    {
        $attributes = $this->repository->update($collection, $id, $attributes);
        $this->invalidate($collection);

        return $attributes;
    }

    public function delete(string $collection, int|string $id): bool
    {
        $deleted = $this->repository->delete($collection, $id);
        $this->invalidate($collection);

        return $deleted;
    }

    public function nextId(string $collection): int
    {
        $max = 0;

        foreach ($this->all($collection) as $attributes) {
            $max = max($max, (int) ($attributes['id'] ?? 0));
        }

        return $max + 1;
    }

    public function truncate(string $collection): void
    {
        $this->repository->truncate($collection);
        $this->invalidate($collection);
    }

    public function flush(): void
    {
        $this->repository->flush();

        foreach (DataRepository::COLLECTIONS as $collection) {
            $this->invalidate($collection);
        }
    }

    private function invalidate(string $collection): void
    {
        Cache::forget($this->collectionKey($collection));
        unset($this->collections[$collection]);
    }

    private function collectionKey(string $collection): string
    {
        return 'firestore.collection.'.$collection;
    }
}
