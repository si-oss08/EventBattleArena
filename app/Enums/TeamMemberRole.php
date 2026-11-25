<?php

namespace App\Enums;

enum TeamMemberRole: string
{
    case Captain = 'kapten';
    case Main = 'utama';
    case Substitute = 'cadangan';

    public function label(): string
    {
        return match ($this) {
            self::Captain => 'Kapten',
            self::Main => 'Pemain Utama',
            self::Substitute => 'Cadangan',
        };
    }

    /**
     * @return array<int, array{value: string, label: string}>
     */
    public static function options(): array
    {
        return array_map(
            fn (self $role): array => ['value' => $role->value, 'label' => $role->label()],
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
