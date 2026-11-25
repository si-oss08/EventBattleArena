<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Kapten = 'kapten';
    case Anggota = 'anggota';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrator',
            self::Kapten => 'Kapten Tim',
            self::Anggota => 'Anggota Tim',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Admin => 'border-arena-violet/40 bg-arena-violet/10 text-arena-violet',
            self::Kapten => 'border-arena-accent/40 bg-arena-accent/10 text-arena-accent',
            self::Anggota => 'border-arena-info/40 bg-arena-info/10 text-arena-info',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $role): array => [$role->value => $role->label()])
            ->all();
    }

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
