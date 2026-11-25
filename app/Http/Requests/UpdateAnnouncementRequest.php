<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAnnouncementRequest extends FormRequest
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
            'tournament_id' => ['nullable', 'integer', 'exists:tournaments,id'],
            'title' => ['required', 'string', 'max:150'],
            'body' => ['required', 'string', 'max:5000'],
            'published_at' => ['nullable', 'date'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul pengumuman wajib diisi.',
            'title.max' => 'Judul pengumuman maksimal 150 karakter.',
            'body.required' => 'Isi pengumuman wajib diisi.',
            'tournament_id.exists' => 'Turnamen yang dipilih tidak ditemukan.',
            'published_at.date' => 'Tanggal publikasi tidak valid.',
        ];
    }
}
