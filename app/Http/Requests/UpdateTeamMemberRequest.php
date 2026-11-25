<?php

namespace App\Http\Requests;

use App\Enums\TeamMemberRole;
use App\Models\Team;
use App\Models\TeamMember;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTeamMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        /** @var Team $team */
        $team = $this->route('team');
        /** @var TeamMember $member */
        $member = $this->route('member');

        return [
            'name' => ['required', 'string', 'max:100'],
            'nickname' => ['required', 'string', 'max:60'],
            'mlbb_id' => [
                'required',
                'string',
                'max:30',
                Rule::unique('team_members', 'mlbb_id')
                    ->where(fn ($query) => $query->where('team_id', $team->id))
                    ->ignore($member->id),
            ],
            'role' => ['required', Rule::in(TeamMemberRole::values())],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama anggota wajib diisi.',
            'nickname.required' => 'Nama panggilan MLBB wajib diisi.',
            'mlbb_id.required' => 'ID MLBB wajib diisi.',
            'mlbb_id.unique' => 'ID MLBB sudah digunakan anggota lain di tim ini.',
            'role.required' => 'Peran anggota wajib dipilih.',
        ];
    }
}
