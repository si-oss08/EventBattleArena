<?php

namespace App\Models;

use App\Enums\RegistrationStatus;
use App\Enums\TournamentFormat;
use App\Enums\TournamentStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string $description
 * @property TournamentFormat $format
 * @property TournamentStatus $status
 * @property Carbon $registration_start
 * @property Carbon $registration_end
 * @property Carbon $start_date
 * @property Carbon $end_date
 * @property int $max_teams
 * @property string $prize_pool
 * @property string|null $rules
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable([
    'name', 'slug', 'description', 'format', 'status', 'registration_start',
    'registration_end', 'start_date', 'end_date', 'max_teams', 'prize_pool', 'rules',
])]
class Tournament extends FirestoreModel
{
    use HasFactory;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => TournamentStatus::Draft->value,
        'max_teams' => 8,
        'prize_pool' => '0',
    ];

    /**
     * @var array<int, string>
     */
    protected $appends = ['status_label', 'status_badge', 'format_label'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'format' => TournamentFormat::class,
            'status' => TournamentStatus::class,
            'registration_start' => 'date',
            'registration_end' => 'date',
            'start_date' => 'date',
            'end_date' => 'date',
            'max_teams' => 'integer',
            'prize_pool' => 'decimal:2',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected function statusLabel(): Attribute
    {
        return Attribute::get(fn (): string => $this->status?->label() ?? '');
    }

    protected function statusBadge(): Attribute
    {
        return Attribute::get(fn (): string => $this->status?->badgeClass() ?? '');
    }

    protected function formatLabel(): Attribute
    {
        return Attribute::get(fn (): string => $this->format?->label() ?? '');
    }

    /**
     * @return HasMany<Registration, $this>
     */
    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    /**
     * @return HasMany<Registration, $this>
     */
    public function approvedRegistrations(): HasMany
    {
        return $this->hasMany(Registration::class)->where('status', RegistrationStatus::Approved->value);
    }

    /**
     * @return BelongsToMany<Team, $this>
     */
    public function teams(): BelongsToMany
    {
        return $this->belongsToMany(Team::class, 'registrations')
            ->withPivot(['status'])
            ->withTimestamps();
    }

    /**
     * @return BelongsToMany<Team, $this>
     */
    public function approvedTeams(): BelongsToMany
    {
        return $this->teams()->wherePivot('status', RegistrationStatus::Approved->value);
    }

    /**
     * @return HasMany<GameMatch, $this>
     */
    public function matches(): HasMany
    {
        return $this->hasMany(GameMatch::class)->orderBy('round')->orderBy('match_number');
    }

    /**
     * @return HasMany<Announcement, $this>
     */
    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class);
    }

    /**
     * @param  Builder<Tournament>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('status', '!=', TournamentStatus::Draft->value);
    }

    /**
     * @param  Builder<Tournament>  $query
     */
    public function scopeRegistrationOpen(Builder $query): void
    {
        $query->where('status', TournamentStatus::Registration->value)
            ->whereDate('registration_start', '<=', today())
            ->whereDate('registration_end', '>=', today());
    }

    /**
     * @param  Builder<Tournament>  $query
     */
    public function scopeOngoing(Builder $query): void
    {
        $query->where('status', TournamentStatus::Ongoing->value);
    }

    /**
     * @param  Builder<Tournament>  $query
     */
    public function scopeCompleted(Builder $query): void
    {
        $query->where('status', TournamentStatus::Completed->value);
    }

    public function isRegistrationOpen(): bool
    {
        return $this->status === TournamentStatus::Registration
            && $this->registration_start->lte(today())
            && $this->registration_end->gte(today());
    }

    public function approvedTeamCount(): int
    {
        return $this->approvedRegistrations()->count();
    }

    public function hasMatches(): bool
    {
        return $this->matches()->exists();
    }

    public function champion(): ?Team
    {
        $final = $this->matches()->where('status', 'completed')->orderByDesc('round')->first();

        return $final?->winner;
    }
}
