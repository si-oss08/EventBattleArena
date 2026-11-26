<?php

namespace App\Models;

use App\Services\DataRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Expression;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection as BaseCollection;
use Illuminate\Support\Str;

/**
 * Eloquent builder yang mengeksekusi query di atas repository Firestore.
 *
 * @template TModel of FirestoreModel
 *
 * @extends Builder<TModel>
 */
class FirestoreQueryBuilder extends Builder
{
    /** @var array<int, string> */
    protected array $firestoreCounts = [];

    /**
     * @param  array<int, string>|string  $relations
     */
    public function withCount($relations): static
    {
        $relations = is_array($relations) ? $relations : [$relations];

        foreach ($relations as $relation) {
            $this->firestoreCounts[] = $relation;
        }

        return $this;
    }

    /**
     * @param  array<int, string>  $columns
     * @return array<int, FirestoreModel>
     */
    public function getModels($columns = ['*']): array
    {
        $models = $this->model->hydrate($this->fetchRows($columns))->all();

        foreach ($models as $model) {
            foreach ($this->firestoreCounts as $relation) {
                if (str_contains($relation, ' as ')) {
                    [$relationName, $alias] = array_map('trim', explode(' as ', $relation, 2));
                } else {
                    $relationName = $relation;
                    $alias = Str::snake($relation).'_count';
                }

                if (! method_exists($model, $relationName)) {
                    continue;
                }

                $model->setRawAttributes([
                    ...$model->getAttributes(),
                    $alias => $model->{$relationName}()->count(),
                ], true);
            }
        }

        return $models;
    }

    /**
     * @param  array<int, string>|string  $relation
     * @param  string  $operator
     * @param  int  $count
     * @param  string  $boolean
     */
    public function has($relation, $operator = '>=', $count = 1, $boolean = 'and', ?\Closure $callback = null): static
    {
        $this->query->wheres[] = [
            'type' => 'FirestoreHas',
            'relation' => $relation,
            'operator' => $operator,
            'count' => (int) $count,
            'callback' => $callback,
            'boolean' => $boolean,
        ];

        return $this;
    }

    /**
     * Parse the CASE expression used for featured tournament ordering.
     */
    public function orderByRaw($sql, $bindings = []): static
    {
        if (preg_match('/^\s*(\w+)\s+IS\s+NULL\s*$/i', (string) $sql, $nullField)) {
            $this->query->orders[] = [
                'type' => 'NullLast',
                'column' => $nullField[1],
                'direction' => 'asc',
            ];

            return $this;
        }

        if (preg_match('/CASE\s+(\w+)/i', (string) $sql, $field)
            && preg_match_all('/WHEN\s+\'?([^\']+?)\'?\s+THEN\s+(\d+)/i', (string) $sql, $matches, PREG_SET_ORDER) > 0) {
            $map = [];

            foreach ($matches as $match) {
                $map[trim($match[1], " '")] = (int) $match[2];
            }

            $this->query->orders[] = [
                'type' => 'Case',
                'column' => $field[1],
                'map' => $map,
            ];

            return $this;
        }

        return parent::orderByRaw($sql, $bindings);
    }

    public function count(): int
    {
        return count($this->applyScopes()->fetchRows(['id']));
    }

    public function exists(): bool
    {
        return $this->count() > 0;
    }

    public function min($column): mixed
    {
        return $this->fetchValues($column)->filter(fn ($value): bool => $value !== null)->min();
    }

    public function max($column): mixed
    {
        return $this->fetchValues($column)->filter(fn ($value): bool => $value !== null)->max();
    }

    public function sum($column): int|float
    {
        return $this->fetchValues($column)->filter(fn ($value): bool => $value !== null)->sum();
    }

    public function avg($column): int|float
    {
        return $this->fetchValues($column)->filter(fn ($value): bool => $value !== null)->avg();
    }

    /**
     * @return BaseCollection<array-key, mixed>
     */
    public function pluck($column, $key = null): BaseCollection
    {
        $rows = $this->applyScopes()->fetchRows();
        $groupBy = $this->query->groups[0] ?? null;
        $countAlias = $this->countAlias();

        if ($countAlias !== null && $groupBy !== null) {
            $counts = [];

            foreach ($rows as $row) {
                $group = $this->plain($row[$this->shortColumn($groupBy)] ?? null);
                $counts[$group] = ($counts[$group] ?? 0) + 1;
            }

            return new BaseCollection($counts);
        }

        return (new BaseCollection($rows))->pluck($this->shortColumn($column), $key === null ? null : $this->shortColumn($key));
    }

    public function paginate($perPage = null, $columns = ['*'], $pageName = 'page', $page = null, $total = null): LengthAwarePaginator
    {
        $page = $page ?: Paginator::resolveCurrentPage($pageName);
        $perPage = $perPage ?: $this->model->getPerPage();
        $total = $total ?? $this->count();

        $results = $total > 0
            ? (clone $this)->forPage($page, $perPage)->get($columns)
            : $this->model->newCollection();

        return $this->paginator($results, $total, $perPage, $page, [
            'path' => Paginator::resolveCurrentPath(),
            'pageName' => $pageName,
        ]);
    }

    public function insert($values): bool
    {
        if ($values === []) {
            return true;
        }

        foreach (array_is_list($values) ? $values : [$values] as $attributes) {
            $this->repository()->insert($this->model->getTable(), $attributes);
        }

        return true;
    }

    public function insertGetId($values, $sequence = null): int
    {
        $row = $this->repository()->insert($this->model->getTable(), $values);

        return (int) $row['id'];
    }

    public function update($values): int
    {
        $builder = $this->applyScopes();
        $rows = $builder->fetchRows(['id']);
        $values = $builder->addUpdatedAtColumn($values);

        foreach ($rows as $row) {
            $this->repository()->update($builder->model->getTable(), $row['id'], $values);
        }

        return count($rows);
    }

    public function increment($column, $amount = 1, array $extra = []): int
    {
        $builder = $this->applyScopes();
        $rows = $builder->fetchRows();

        foreach ($rows as $row) {
            $builder->repository()->update($builder->model->getTable(), $row['id'], [
                ...$extra,
                $this->shortColumn($column) => ($row[$this->shortColumn($column)] ?? 0) + $amount,
            ]);
        }

        return count($rows);
    }

    public function decrement($column, $amount = 1, array $extra = []): int
    {
        return $this->increment($column, -$amount, $extra);
    }

    public function delete(): int
    {
        if (isset($this->onDelete)) {
            return call_user_func($this->onDelete, $this);
        }

        $builder = $this->applyScopes();
        $rows = $builder->fetchRows(['id']);

        foreach ($rows as $row) {
            $builder->repository()->delete($builder->model->getTable(), $row['id']);
        }

        return count($rows);
    }

    protected function repository(): DataRepository
    {
        return app(DataRepository::class);
    }

    /**
     * @param  array<int, string>  $columns
     * @return array<int, array<string, mixed>>
     */
    protected function fetchRows(array $columns = ['*']): array
    {
        $rows = array_values(array_filter(
            $this->repository()->all($this->model->getTable()),
            fn (array $row): bool => $this->matchesRow($row),
        ));

        $rows = $this->sortRows($rows);

        if ($this->query->offset !== null && $this->query->offset > 0) {
            $rows = array_slice($rows, (int) $this->query->offset);
        }

        if ($this->query->limit !== null) {
            $rows = array_slice($rows, 0, (int) $this->query->limit);
        }

        return $this->selectColumns($rows, $columns);
    }

    /**
     * @param  array<int, array<string, mixed>>  $rows
     * @return array<int, array<string, mixed>>
     */
    protected function selectColumns(array $rows, array $columns): array
    {
        if ($columns === [] || $columns === ['*']) {
            return $rows;
        }

        $wanted = [];

        foreach ($columns as $column) {
            if ($column instanceof Expression) {
                continue;
            }

            $name = $this->shortColumn((string) $column);

            if ($name !== '*') {
                $wanted[$name] = true;
            }
        }

        if ($wanted === []) {
            return $rows;
        }

        $wanted['id'] = true;

        return array_map(
            fn (array $row): array => array_intersect_key($row, $wanted),
            $rows,
        );
    }

    /**
     * @param  array<int, array<string, mixed>>  $rows
     * @return array<int, array<string, mixed>>
     */
    protected function sortRows(array $rows): array
    {
        foreach (array_reverse($this->query->orders ?? []) as $order) {
            $direction = strtolower((string) ($order['direction'] ?? 'asc'));

            if (($order['type'] ?? null) === 'Case' || $direction === 'case') {
                $map = $order['map'] ?? [];
                $column = $this->shortColumn((string) ($order['column'] ?? ''));

                usort($rows, function (array $left, array $right) use ($map, $column): int {
                    $leftRank = $map[$this->plain($left[$column] ?? null)] ?? 999;
                    $rightRank = $map[$this->plain($right[$column] ?? null)] ?? 999;

                    return $leftRank <=> $rightRank;
                });

                continue;
            }

            if (($order['type'] ?? null) === 'NullLast') {
                $column = $this->shortColumn((string) ($order['column'] ?? ''));

                usort($rows, function (array $left, array $right) use ($column): int {
                    $leftMissing = $this->isMissing($left[$column] ?? null);
                    $rightMissing = $this->isMissing($right[$column] ?? null);

                    return $leftMissing <=> $rightMissing;
                });

                continue;
            }

            $column = $this->shortColumn((string) ($order['column'] ?? ''));

            usort($rows, function (array $left, array $right) use ($column, $direction): int {
                $result = $this->plain($left[$column] ?? null) <=> $this->plain($right[$column] ?? null);

                return $direction === 'desc' ? -$result : $result;
            });
        }

        return $rows;
    }

    protected function matchesRow(array $row): bool
    {
        return $this->matchesWheres($this->query->wheres ?? [], $row);
    }

    /**
     * @param  array<int, array<string, mixed>>  $wheres
     */
    protected function matchesWheres(array $wheres, array $row): bool
    {
        $result = null;

        foreach ($wheres as $where) {
            $test = $this->testWhere($where, $row);
            $boolean = strtolower((string) ($where['boolean'] ?? 'and'));

            $result = match ($boolean) {
                'or' => $result === null ? $test : ($result || $test),
                default => $result === null ? $test : ($result && $test),
            };
        }

        return $result ?? true;
    }

    /**
     * @param  array<string, mixed>  $where
     */
    protected function testWhere(array $where, array $row): bool
    {
        $type = $where['type'] ?? 'Basic';
        $column = $this->shortColumn((string) ($where['column'] ?? ''));

        return match ($type) {
            'Basic' => $this->compare(
                $row[$column] ?? null,
                (string) ($where['operator'] ?? '='),
                $where['value'] ?? null,
            ),
            'In', 'NotIn' => $this->testIn(
                $row[$column] ?? null,
                $where['values'] ?? [],
                $type === 'NotIn',
            ),
            'Null', 'NotNull' => $this->testNull($row[$column] ?? null, $type === 'NotNull'),
            'Between', 'NotBetween' => $this->testBetween(
                $row[$column] ?? null,
                $where['values'] ?? [],
                $type === 'NotBetween',
            ),
            'Date' => $this->compare(
                substr((string) ($row[$column] ?? ''), 0, 10),
                (string) ($where['operator'] ?? '='),
                substr((string) $this->plain($where['value'] ?? null), 0, 10),
            ),
            'Nested' => $this->matchesWheres($where['query']->wheres ?? [], $row),
            'FirestoreHas' => $this->testHas($where, $row),
            default => true,
        };
    }

    /**
     * @param  array<string, mixed>  $where
     */
    protected function testHas(array $where, array $row): bool
    {
        $relationName = (string) $where['relation'];
        $model = $this->model->newFromBuilder($row);

        if (! method_exists($model, $relationName)) {
            return false;
        }

        $relation = $model->{$relationName}();

        if ($where['callback'] instanceof \Closure) {
            $where['callback']($relation);
        }

        $total = $relation->count();
        $count = (int) $where['count'];

        return match ($where['operator']) {
            '=' => $total === $count,
            '<' => $total < $count,
            '>' => $total > $count,
            '<=' => $total <= $count,
            default => $total >= $count,
        };
    }

    protected function testIn(mixed $actual, mixed $values, bool $not): bool
    {
        $actual = $this->plain($actual);
        $result = false;

        foreach ((array) $values as $value) {
            if ($actual == $this->plain($value)) {
                $result = true;
                break;
            }
        }

        return $not ? ! $result : $result;
    }

    protected function testNull(mixed $actual, bool $not): bool
    {
        $result = $this->isMissing($actual);

        return $not ? ! $result : $result;
    }

    protected function isMissing(mixed $value): bool
    {
        return $value === null || $value === '';
    }

    protected function testBetween(mixed $actual, mixed $values, bool $not): bool
    {
        [$min, $max] = (array) $values;
        $actual = (string) $this->plain($actual);
        $result = $actual >= (string) $this->plain($min) && $actual <= (string) $this->plain($max);

        return $not ? ! $result : $result;
    }

    protected function compare(mixed $actual, string $operator, mixed $expected): bool
    {
        $actual = $this->plain($actual);
        $expected = $this->plain($expected);

        return match (strtolower($operator)) {
            '=', '==' => $actual == $expected,
            '!=', '<>' => $actual != $expected,
            '>' => $actual > $expected,
            '>=' => $actual >= $expected,
            '<' => $actual < $expected,
            '<=' => $actual <= $expected,
            'like' => str_contains(mb_strtolower((string) $actual), mb_strtolower(trim((string) $expected, '%'))),
            default => $actual == $expected,
        };
    }

    protected function fetchValues(string $column): BaseCollection
    {
        $column = $this->shortColumn($column);

        return (new BaseCollection($this->applyScopes()->fetchRows()))->pluck($column);
    }

    protected function countAlias(): ?string
    {
        foreach ($this->query->columns ?? [] as $column) {
            if (! $column instanceof Expression) {
                continue;
            }

            $sql = $column->getValue($this->query->getGrammar());

            if (preg_match('/count\s*\(\s*\*\s*\)\s+as\s+(\w+)/i', (string) $sql, $matches)) {
                return $matches[1];
            }
        }

        return null;
    }

    protected function shortColumn(string $column): string
    {
        return str_contains($column, '.') ? Str::afterLast($column, '.') : $column;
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

        if ($value instanceof Expression) {
            return $value->getValue($this->query->getGrammar());
        }

        return $value;
    }
}
