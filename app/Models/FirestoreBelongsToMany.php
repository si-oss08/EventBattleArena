<?php

namespace App\Models;

use App\Services\DataRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

/**
 * Relasi many-to-many yang membaca tabel pivot langsung dari Firestore.
 */
class FirestoreBelongsToMany extends BelongsToMany
{
    /** @var array<int, array{column: string, operator: string, value: mixed, boolean: string}> */
    protected array $pivotFilters = [];

    public function addConstraints(): void
    {
        // Filter pivot diterapkan di get(), bukan melalui SQL join.
    }

    public function addEagerConstraints(array $models): void
    {
        // Relasi ini tidak digunakan untuk eager loading di aplikasi ini.
    }

    public function wherePivot($column, $operator = null, $value = null, $boolean = 'and'): static
    {
        if (func_num_args() === 2) {
            $value = $operator;
            $operator = '=';
        }

        $this->pivotFilters[] = [
            'column' => Str::afterLast((string) $column, '.'),
            'operator' => (string) ($operator ?? '='),
            'value' => $value,
            'boolean' => $boolean,
        ];

        return $this;
    }

    public function orWherePivot($column, $operator = null, $value = null): static
    {
        return $this->wherePivot($column, $operator, $value, 'or');
    }

    public function withPivot($columns): static
    {
        return $this;
    }

    public function withTimestamps($createdAt = null, $updatedAt = null): static
    {
        return $this;
    }

    public function get($columns = ['*']): Collection
    {
        $pivotRows = $this->pivotRows();
        $orderByPivot = $this->extractPivotOrders();

        $ids = array_values(array_unique(array_filter(array_map(
            fn (array $row): mixed => $row[$this->relatedPivotKey] ?? null,
            $pivotRows,
        ), fn (mixed $id): bool => $id !== null)));

        if ($ids === []) {
            return $this->related->newCollection();
        }

        $models = $this->query
            ->whereIn($this->related->qualifyColumn($this->relatedKey), $ids)
            ->get($columns);

        $positions = [];

        foreach ($pivotRows as $index => $row) {
            $positions[$this->plain($row[$this->relatedPivotKey] ?? null)] = $index;
        }

        foreach ($models as $model) {
            $pivotRow = null;

            foreach ($pivotRows as $row) {
                if ($this->plain($row[$this->relatedPivotKey] ?? null) == $model->{$this->relatedKey}) {
                    $pivotRow = $row;
                    break;
                }
            }

            $model->setRelation($this->accessor, $this->newExistingPivot($pivotRow ?? []));
        }

        if ($orderByPivot !== []) {
            $models = $models->sort(function (Model $left, Model $right) use ($pivotRows, $orderByPivot): int {
                foreach ($orderByPivot as $order) {
                    $leftValue = $this->pivotValue($pivotRows, $left, $order['column']);
                    $rightValue = $this->pivotValue($pivotRows, $right, $order['column']);
                    $result = $this->plain($leftValue) <=> $this->plain($rightValue);

                    if ($result !== 0) {
                        return strtolower((string) $order['direction']) === 'desc' ? -$result : $result;
                    }
                }

                return 0;
            })->values();
        } elseif ($positions !== []) {
            $models = $models->sortBy(fn (Model $model): int => $positions[$this->plain($model->{$this->relatedKey})] ?? PHP_INT_MAX)->values();
        }

        return $this->related->newCollection($models->all());
    }

    public function count(): int
    {
        return $this->get()->count();
    }

    public function exists(): bool
    {
        return $this->get()->isNotEmpty();
    }

    public function first($columns = ['*']): ?Model
    {
        return $this->get($columns)->first();
    }

    public function pluck($column, $key = null): Collection
    {
        return $this->get()->pluck($column, $key);
    }

    public function initRelation(array $models, $relation): array
    {
        foreach ($models as $model) {
            $model->setRelation($relation, $this->related->newCollection());
        }

        return $models;
    }

    public function match(array $models, Collection $results, $relation): array
    {
        return $models;
    }

    public function getResults(): Collection
    {
        return $this->get();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function pivotRows(): array
    {
        $repository = app(DataRepository::class);
        $parentKey = $this->plain($this->parent->{$this->parentKey});

        return array_values(array_filter(
            $repository->all($this->table),
            function (array $row) use ($parentKey): bool {
                if ($this->plain($row[$this->foreignPivotKey] ?? null) != $parentKey) {
                    return false;
                }

                $result = null;

                foreach ($this->pivotFilters as $filter) {
                    $actual = $this->plain($row[$filter['column']] ?? null);
                    $expected = $this->plain($filter['value']);
                    $test = match (strtolower($filter['operator'])) {
                        '!=' => $actual != $expected,
                        default => $actual == $expected,
                    };
                    $result = strtolower($filter['boolean']) === 'or'
                        ? ($result === null ? $test : ($result || $test))
                        : ($result === null ? $test : ($result && $test));
                }

                return $result ?? true;
            },
        ));
    }

    /**
     * @return array<int, array{column: string, direction: string}>
     */
    protected function extractPivotOrders(): array
    {
        $pivotOrders = [];
        $remaining = [];

        foreach ($this->query->getQuery()->orders ?? [] as $order) {
            $column = (string) ($order['column'] ?? '');

            if (str_starts_with($column, $this->table.'.')) {
                $pivotOrders[] = [
                    'column' => Str::afterLast($column, '.'),
                    'direction' => (string) ($order['direction'] ?? 'asc'),
                ];
            } else {
                $remaining[] = $order;
            }
        }

        $this->query->getQuery()->orders = $remaining;

        return $pivotOrders;
    }

    /**
     * @param  array<int, array<string, mixed>>  $pivotRows
     */
    protected function pivotValue(array $pivotRows, Model $model, string $column): mixed
    {
        foreach ($pivotRows as $row) {
            if ($this->plain($row[$this->relatedPivotKey] ?? null) == $model->{$this->relatedKey}) {
                return $row[$column] ?? null;
            }
        }

        return null;
    }

    protected function plain(mixed $value): mixed
    {
        if ($value instanceof \BackedEnum) {
            return $value->value;
        }

        if ($value instanceof \UnitEnum) {
            return $value->name;
        }

        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d\TH:i:s');
        }

        return $value;
    }
}
