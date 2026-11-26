<?php

namespace Tests;

use App\Services\DataRepository;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Inertia\Inertia;
use Laravel\Fortify\Features;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        app(DataRepository::class)->flush();

        Inertia::disableSsr();
    }

    protected function skipUnlessFortifyHas(string $feature, ?string $message = null): void
    {
        if (! Features::enabled($feature)) {
            $this->markTestSkipped($message ?? "Fortify feature [{$feature}] is not enabled.");
        }
    }

    protected function assertDatabaseHas($table, array $data = [], $connection = null): void
    {
        $rows = $this->repositoryRows($table);
        $matches = array_filter($rows, fn (array $row): bool => $this->rowMatches($row, $data));

        $this->assertNotEmpty(
            $matches,
            "Tidak ditemukan data di koleksi [{$table}] yang cocok: ".json_encode($data),
        );
    }

    protected function assertDatabaseMissing($table, array $data = [], $connection = null): void
    {
        $rows = $this->repositoryRows($table);
        $matches = array_filter($rows, fn (array $row): bool => $this->rowMatches($row, $data));

        $this->assertEmpty(
            $matches,
            "Data di koleksi [{$table}] masih ditemukan: ".json_encode($data),
        );
    }

    protected function assertDatabaseCount($table, ?int $count = null, $connection = null): void
    {
        $this->assertCount($count, $this->repositoryRows($table));
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function repositoryRows(string $table): array
    {
        return app(DataRepository::class)->all($table);
    }

    /**
     * @param  array<string, mixed>  $row
     * @param  array<string, mixed>  $expected
     */
    private function rowMatches(array $row, array $expected): bool
    {
        foreach ($expected as $key => $value) {
            if ($value instanceof \BackedEnum) {
                $value = $value->value;
            }

            if ($value instanceof \DateTimeInterface) {
                $value = $value->format('Y-m-d\TH:i:s');
            }

            $actual = $row[$key] ?? null;

            if ($actual instanceof \DateTimeInterface) {
                $actual = $actual->format('Y-m-d\TH:i:s');
            }

            if ((string) $actual !== (string) $value) {
                return false;
            }
        }

        return true;
    }
}
