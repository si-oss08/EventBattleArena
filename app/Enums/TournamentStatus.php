<?php

namespace App\Enums;

enum TournamentStatus: string
{
    case Draft = 'draft';
    case Registration = 'registration';
    case Ongoing = 'ongoing';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draf',
            self::Registration => 'Pendaftaran',
            self::Ongoing => 'Berlangsung',
            self::Completed => 'Selesai',
            self::Cancelled => 'Dibatalkan',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Draft => 'border-arena-line-strong bg-arena-surface-2 text-arena-muted',
            self::Registration => 'border-arena-info/40 bg-arena-info/10 text-arena-info',
            self::Ongoing => 'border-arena-accent/40 bg-arena-accent/10 text-arena-accent',
            self::Completed => 'border-arena-violet/40 bg-arena-violet/10 text-arena-violet',
            self::Cancelled => 'border-arena-danger/40 bg-arena-danger/10 text-arena-danger',
        };
    }

    public function isPubliclyVisible(): bool
    {
        return $this !== self::Draft;
    }

    /**
     * @return array<int, array{value: string, label: string}>
     */
    public static function options(): array
    {
        return array_map(
            fn (self $status): array => ['value' => $status->value, 'label' => $status->label()],
            self::cases(),
        );
    }

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
