<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMatchScoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'team1_score' => ['required', 'integer', 'min:0', 'max:99'],
            'team2_score' => ['required', 'integer', 'min:0', 'max:99'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'team1_score.required' => 'Skor tim pertama wajib diisi.',
            'team2_score.required' => 'Skor tim kedua wajib diisi.',
            'team1_score.integer' => 'Skor harus berupa bilangan bulat.',
            'team2_score.integer' => 'Skor harus berupa bilangan bulat.',
            'team1_score.min' => 'Skor tidak boleh negatif.',
            'team2_score.min' => 'Skor tidak boleh negatif.',
        ];
    }
}
