<?php

namespace App\Http\Requests\Api;

use Illuminate\Validation\Rule;

class ProgressRequest extends ApiFormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'mahasiswa';
    }

    public function rules(): array
    {
        return [
            'progress_percent' => ['required', 'integer', Rule::in([0, 25, 50, 75, 100])],
            'progress_note' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
