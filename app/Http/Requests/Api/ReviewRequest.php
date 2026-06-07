<?php

namespace App\Http\Requests\Api;

use Illuminate\Validation\Rule;

class ReviewRequest extends ApiFormRequest
{
    public function authorize(): bool
    {
        return in_array($this->user()?->role, ['masyarakat', 'admin'], true);
    }

    public function rules(): array
    {
        return [
            'mission_submission_id' => ['required', 'integer', 'exists:mission_submissions,id'],
            'status' => ['required', Rule::in(['approved', 'rejected'])],
            'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'feedback' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
