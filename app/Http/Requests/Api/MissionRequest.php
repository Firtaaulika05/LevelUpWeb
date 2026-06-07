<?php

namespace App\Http\Requests\Api;

use Illuminate\Validation\Rule;

class MissionRequest extends ApiFormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user();
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'umkm_name' => ['required', 'string', 'max:255'],
            'difficulty' => ['required', Rule::in(['mudah', 'sedang', 'sulit'])],
            'status' => ['sometimes', Rule::in(['draft', 'published', 'archived'])],
            'rejection_reason' => ['nullable', 'string', 'max:1000'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
        ];
    }
}
