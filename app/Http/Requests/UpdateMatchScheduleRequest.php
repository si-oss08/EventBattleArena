<?php

namespace App\Http\Requests;

use App\Models\GameMatch;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Validator;

class UpdateMatchScheduleRequest extends FormRequest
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
            'scheduled_at' => ['nullable', 'date'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'scheduled_at.date' => 'Jadwal pertandingan tidak valid.',
        ];
    }

    /**
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty() || blank($this->input('scheduled_at'))) {
                    return;
                }

                /** @var GameMatch $match */
                $match = $this->route('match');
                $tournament = $match->tournament;
                $scheduled = Carbon::parse($this->input('scheduled_at'));

                if ($scheduled->lt($tournament->start_date->startOfDay()) || $scheduled->gt($tournament->end_date->endOfDay())) {
                    $validator->errors()->add(
                        'scheduled_at',
                        'Jadwal harus berada di dalam rentang tanggal turnamen.'
                    );
                }
            },
        ];
    }
}
