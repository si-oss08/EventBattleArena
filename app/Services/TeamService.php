<?php

namespace App\Services;

use App\Enums\TeamMemberRole;
use App\Enums\UserRole;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TeamService
{
    /**
     * @param  array{name: string, city: string, description?: string|null}  $data
     */
    public function createForCaptain(User $captain, array $data, ?UploadedFile $logo = null): Team
    {
        return DB::transaction(function () use ($captain, $data, $logo): Team {
            $team = Team::create([
                'captain_id' => $captain->id,
                'name' => $data['name'],
                'slug' => $this->uniqueSlug($data['name']),
                'city' => $data['city'],
                'description' => $data['description'] ?? null,
                'logo_path' => $logo?->store('logos', 'public'),
            ]);

            $captain->forceFill(['role' => UserRole::Kapten->value])->save();

            if (! $team->members()->where('user_id', $captain->id)->exists()) {
                $team->members()->create([
                    'user_id' => $captain->id,
                    'name' => $captain->name,
                    'nickname' => Str::limit(Str::before($captain->email, '@'), 60, ''),
                    'mlbb_id' => 'CAPTAIN-'.$captain->id,
                    'role' => TeamMemberRole::Captain->value,
                ]);
            }

            return $team;
        });
    }

    /**
     * @param  array{name: string, city: string, description?: string|null}  $data
     */
    public function update(Team $team, array $data, ?UploadedFile $logo = null): void
    {
        if ($logo !== null && $team->logo_path !== null) {
            Storage::disk('public')->delete($team->logo_path);
        }

        if ($team->name !== $data['name']) {
            $data['slug'] = $this->uniqueSlug($data['name'], $team->id);
        }

        $team->update([
            'name' => $data['name'],
            'slug' => $data['slug'] ?? $team->slug,
            'city' => $data['city'],
            'description' => $data['description'] ?? null,
            'logo_path' => $logo?->store('logos', 'public') ?? $team->logo_path,
        ]);
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'tim';
        $slug = $base;
        $counter = 1;

        while (
            Team::query()
                ->when($ignoreId !== null, fn ($query) => $query->whereKeyNot($ignoreId))
                ->where('slug', $slug)
                ->exists()
        ) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}
