<?php

namespace App\Services;

use Kreait\Firebase\Contract\Firestore;

class FirestoreRepository implements DataRepository
{
    use NormalizesFirestoreValues;

    /** @var array<int, string> */
    private const COLLECTIONS = [
        'users',
        'teams',
        'team_members',
        'tournaments',
        'registrations',
        'matches',
        'announcements',
        'counters',
    ];

    public function __construct(private readonly Firestore $firestore) {}

    public function all(string $collection): array
    {
        $documents = [];

        foreach ($this->firestore->database()->collection($collection)->documents() as $document) {
            $data = $document->data() ?? [];
            $data['id'] = (int) $document->id();
            $documents[] = $data;
        }

        return $documents;
    }

    public function find(string $collection, int|string $id): ?array
    {
        $snapshot = $this->firestore->database()
            ->collection($collection)
            ->document((string) $id)
            ->snapshot();

        if (! $snapshot->exists()) {
            return null;
        }

        $data = $snapshot->data() ?? [];
        $data['id'] = (int) $snapshot->id();

        return $data;
    }

    public function insert(string $collection, array $attributes): array
    {
        $id = $this->nextId($collection);
        $attributes = $this->normalize($attributes);
        $attributes['id'] = $id;

        $this->firestore->database()
            ->collection($collection)
            ->document((string) $id)
            ->set($attributes);

        return $attributes;
    }

    public function update(string $collection, int|string $id, array $attributes): array
    {
        $attributes = $this->normalize($attributes);
        $attributes['id'] = (int) $id;

        $this->firestore->database()
            ->collection($collection)
            ->document((string) $id)
            ->set($attributes, ['merge' => true]);

        return $attributes;
    }

    public function delete(string $collection, int|string $id): bool
    {
        $this->firestore->database()
            ->collection($collection)
            ->document((string) $id)
            ->delete();

        return true;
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
        foreach ($this->firestore->database()->collection($collection)->documents() as $document) {
            $document->reference()->delete();
        }
    }

    public function flush(): void
    {
        foreach (self::COLLECTIONS as $collection) {
            $this->truncate($collection);
        }
    }
}
