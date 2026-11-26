<?php

namespace App\Models;

use App\Enums\TeamMemberRole;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $team_id
 * @property int|null $user_id
 * @property string $name
 * @property string $nickname
 * @property string $mlbb_id
 * @property TeamMemberRole $role
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['team_id', 'user_id', 'name', 'nickname', 'mlbb_id', 'role'])]
class TeamMember extends FirestoreModel
{
    use HasFactory;

    /**
     * @var array<string, string>
     */
    protected $attributes = [
        'role' => TeamMemberRole::Main->value,
    ];

    /**
     * @var array<int, string>
     */
    protected $appends = ['role_label'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'role' => TeamMemberRole::class,
        ];
    }

    /**
     * @return BelongsTo<Team, $this>
     */
    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    protected function roleLabel(): Attribute
    {
        return Attribute::get(fn (): string => $this->role?->label() ?? '');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
