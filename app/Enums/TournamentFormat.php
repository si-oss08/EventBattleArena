<?php

namespace App\Enums;

enum TournamentFormat: string
{
    case SingleElimination = 'single_elimination';
    case DoubleElimination = 'double_elimination';
    case RoundRobin = 'round_robin';
    case GroupStage = 'group_stage';

    public function label(): string
    {
        return match ($this) {
            self::SingleElimination => 'Gugur Tunggal',
            self::DoubleElimination => 'Gugur Ganda',
            self::RoundRobin => 'Round Robin',
            self::GroupStage => 'Fase Grup',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::SingleElimination => 'Tim yang kalah langsung tereliminasi.',
            self::DoubleElimination => 'Tim yang kalah mendapat kesempatan melalui lower bracket.',
            self::RoundRobin => 'Setiap tim saling bertemu satu kali.',
            self::GroupStage => 'Tim dibagi ke dalam grup sebelum babak gugur.',
        };
    }

    /**
     * @return array<int, array{value: string, label: string}>
     */
    public static function options(): array
    {
        return array_map(
            fn (self $format): array => ['value' => $format->value, 'label' => $format->label()],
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
