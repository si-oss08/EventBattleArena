<?php

namespace App\Services;

use App\Models\Announcement;
use App\Models\FirestoreModel;
use App\Models\FirestoreQueryBuilder;
use App\Models\GameMatch;
use App\Models\Registration;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\Tournament;
use App\Models\User;
use Closure;
use Illuminate\Support\Str;
use Illuminate\Validation\DatabasePresenceVerifierInterface;

/**
 * Presence verifier untuk aturan unique/exists yang membaca Firestore.
 */
class FirestorePresenceVerifier implements DatabasePresenceVerifierInterface
{
    public function getCount($collection, $column, $value, $excludeId = null, $idColumn = null, array $extra = []): int
    {
        $query = $this->queryFor((string) $collection)
            ->where($column, '=', $this->prepareValue($value));

        if ($excludeId !== null && $excludeId !== 'NULL') {
            $query->where($idColumn ?: 'id', '<>', $excludeId);
        }

        return $this->applyExtra($query, $extra)->count();
    }

    public function getMultiCount($collection, $column, array $values, array $extra = []): int
    {
        $query = $this->queryFor((string) $collection)
            ->whereIn($column, array_map($this->prepareValue(...), $values));

        return $this->applyExtra($query, $extra)
            ->pluck($column)
            ->filter(fn (mixed $value): bool => $value !== null)
            ->unique()
            ->count();
    }

    public function setConnection($connection): void
    {
        // Semua koleksi berada di satu database Firestore yang sama.
    }

    /**
     * @param  array<mixed>  $extra
     */
    protected function applyExtra(FirestoreQueryBuilder $query, array $extra): FirestoreQueryBuilder
    {
        foreach ($extra as $key => $value) {
            if ($value instanceof Closure) {
                $value($query);

                continue;
            }

            if ($value === 'NULL') {
                $query->whereNull((string) $key);

                continue;
            }

            if ($value === 'NOT_NULL') {
                $query->whereNotNull((string) $key);

                continue;
            }

            if (str_starts_with((string) $value, '!')) {
                $query->where((string) $key, '!=', mb_substr((string) $value, 1));

                continue;
            }

            $query->where((string) $key, $value);
        }

        return $query;
    }

    protected function prepareValue(mixed $value): mixed
    {
        return match (true) {
            is_bool($value) => (string) (int) $value,
            is_int($value) => (string) $value,
            default => $value,
        };
    }

    protected function queryFor(string $collection): FirestoreQueryBuilder
    {
        $collection = Str::afterLast($collection, '.');

        $modelClass = match ($collection) {
            'users' => User::class,
            'teams' => Team::class,
            'team_members' => TeamMember::class,
            'tournaments' => Tournament::class,
            'registrations' => Registration::class,
            'matches' => GameMatch::class,
            'announcements' => Announcement::class,
            default => throw new \InvalidArgumentException("Koleksi [{$collection}] tidak dikenal."),
        };

        /** @var FirestoreModel $model */
        $model = new $modelClass;

        return $model->newQuery();
    }
}
