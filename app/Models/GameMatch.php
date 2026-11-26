<?php

namespace App\Models;

use App\Enums\MatchStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $tournament_id
 * @property int $round
 * @property int $match_number
 * @property int|null $bracket_position
 * @property int|null $team1_id
 * @property int|null $team2_id
 * @property int|null $team1_score
 * @property int|null $team2_score
 * @property int|null $winner_team_id
 * @property MatchStatus $status
 * @property Carbon|null $scheduled_at
 * @property int $best_of
 * @property int|null $next_match_id
 * @property string|null $notes
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable([
    'tournament_id', 'round', 'match_number', 'bracket_position', 'team1_id',
    'team2_id', 'team1_score', 'team2_score', 'winner_team_id', 'status',
    'scheduled_at', 'best_of', 'next_match_id', 'notes',
])]
class GameMatch extends FirestoreModel
{
    use HasFactory;

    protected $table = 'matches';

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => MatchStatus::Scheduled->value,
        'best_of' => 3,
    ];

    /**
     * @var array<int, string>
     */
    protected $appends = ['status_label', 'status_badge'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => MatchStatus::class,
            'scheduled_at' => 'datetime',
            'round' => 'integer',
            'match_number' => 'integer',
            'team1_score' => 'integer',
            'team2_score' => 'integer',
            'best_of' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Tournament, $this>
     */
    public function tournament(): BelongsTo
    {
        return $this->belongsTo(Tournament::class);
    }

    protected function statusLabel(): Attribute
    {
        return Attribute::get(fn (): string => $this->status?->label() ?? '');
    }

    protected function statusBadge(): Attribute
    {
        return Attribute::get(fn (): string => $this->status?->badgeClass() ?? '');
    }

    /**
     * @return BelongsTo<Team, $this>
     */
    public function team1(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'team1_id');
    }

    /**
     * @return BelongsTo<Team, $this>
     */
    public function team2(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'team2_id');
    }

    /**
     * @return BelongsTo<Team, $this>
     */
    public function winner(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'winner_team_id');
    }

    /**
     * @return BelongsTo<GameMatch, $this>
     */
    public function nextMatch(): BelongsTo
    {
        return $this->belongsTo(GameMatch::class, 'next_match_id');
    }

    /**
     * @param  Builder<GameMatch>  $query
     */
    public function scopeUpcoming(Builder $query): void
    {
        $query->where('status', MatchStatus::Scheduled->value)
            ->whereNotNull('scheduled_at')
            ->where('scheduled_at', '>=', now())
            ->orderBy('scheduled_at');
    }

    /**
     * @param  Builder<GameMatch>  $query
     */
    public function scopeCompleted(Builder $query): void
    {
        $query->where('status', MatchStatus::Completed->value);
    }

    public function roundLabel(): string
    {
        $maxRound = $this->tournament->matches()->max('round');

        if (! $maxRound) {
            return 'Babak '.$this->round;
        }

        if ($this->round === $maxRound) {
            return 'Final';
        }

        if ($this->round === $maxRound - 1) {
            return 'Semifinal';
        }

        return 'Babak '.$this->round;
    }
}
