<?php

namespace App\Http\Requests;

use App\Enums\TournamentFormat;
use App\Enums\TournamentStatus;
use App\Models\Tournament;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StoreTournamentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    protected function prepareForValidation(): void
    {
        if (blank($this->input('slug')) && filled($this->input('name'))) {
            $this->merge(['slug' => $this->uniqueSlug((string) $this->input('name'))]);
        }
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['required', 'string', 'max:140', 'alpha_dash', Rule::unique('tournaments', 'slug')],
            'description' => ['required', 'string', 'max:3000'],
            'format' => ['required', Rule::in(TournamentFormat::values())],
            'status' => ['required', Rule::in(TournamentStatus::values())],
            'registration_start' => ['required', 'date'],
            'registration_end' => ['required', 'date', 'after_or_equal:registration_start'],
            'start_date' => ['required', 'date', 'after_or_equal:registration_end'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'max_teams' => ['required', 'integer', 'min:2', 'max:64'],
            'prize_pool' => ['required', 'numeric', 'min:0'],
            'rules' => ['nullable', 'string', 'max:3000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama turnamen wajib diisi.',
            'slug.unique' => 'Slug turnamen sudah digunakan.',
            'description.required' => 'Deskripsi turnamen wajib diisi.',
            'format.required' => 'Format turnamen wajib dipilih.',
            'status.required' => 'Status turnamen wajib dipilih.',
            'registration_end.after_or_equal' => 'Tanggal tutup pendaftaran tidak boleh sebelum tanggal buka.',
            'start_date.after_or_equal' => 'Tanggal mulai turnamen tidak boleh sebelum pendaftaran ditutup.',
            'end_date.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'max_teams.min' => 'Kuota tim minimal 2.',
            'max_teams.max' => 'Kuota tim maksimal 64.',
            'prize_pool.min' => 'Hadiah tidak boleh negatif.',
        ];
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'turnamen';
        $slug = $base;
        $counter = 1;

        while (Tournament::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}
