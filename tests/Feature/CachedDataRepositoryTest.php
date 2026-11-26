<?php

use App\Services\CachedDataRepository;
use App\Services\InMemoryRepository;
use Illuminate\Support\Facades\Cache;

beforeEach(fn () => Cache::flush());

function sourceRepository(): InMemoryRepository
{
    $repository = new class extends InMemoryRepository
    {
        public int $allCalls = 0;

        public function all(string $collection): array
        {
            $this->allCalls++;

            return parent::all($collection);
        }
    };

    $repository->insert('users', ['name' => 'Ada']);
    $repository->allCalls = 0;

    return $repository;
}

it('reads an underlying collection only once across repeated reads', function () {
    $source = sourceRepository();
    $repository = new CachedDataRepository($source);

    $firstRead = $repository->all('users');
    $secondRead = $repository->all('users');

    expect($secondRead)->toBe($firstRead);
    expect($source->allCalls)->toBe(1);
});

it('shares cached data with another repository instance before the cache expires', function () {
    $firstSource = sourceRepository();
    $secondSource = sourceRepository();

    $expected = (new CachedDataRepository($firstSource))->all('users');
    $actual = (new CachedDataRepository($secondSource))->all('users');

    expect($actual)->toBe($expected);
    expect($secondSource->allCalls)->toBe(0);
});

it('refetches a collection after an update invalidates the cached copy', function () {
    $source = sourceRepository();
    $repository = new CachedDataRepository($source);
    $repository->all('users');

    $repository->update('users', 1, ['name' => 'Grace']);

    expect($repository->all('users'))->toEqual([['id' => 1, 'name' => 'Grace']]);
    expect($source->allCalls)->toBe(2);
});

it('refetches collections after the repository is flushed', function () {
    $source = sourceRepository();
    $source->insert('teams', ['name' => 'Arena']);
    $source->allCalls = 0;

    $repository = new CachedDataRepository($source);
    $repository->all('users');
    $repository->all('teams');

    $repository->flush();

    expect($repository->all('users'))->toBe([]);
    expect($repository->all('teams'))->toBe([]);
    expect($source->allCalls)->toBe(4);
});
