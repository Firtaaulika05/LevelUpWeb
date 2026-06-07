<?php

namespace App\Http\Requests\Api;

class SubmitMissionRequest extends ApiFormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'mahasiswa';
    }

    public function rules(): array
    {
        return [
            'result_file' => ['nullable', 'file', 'mimes:pdf,png,jpg,jpeg,zip', 'max:10240'],
            'project_url' => ['nullable', 'url', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
