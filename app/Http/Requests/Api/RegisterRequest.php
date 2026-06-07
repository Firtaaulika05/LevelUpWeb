<?php

namespace App\Http\Requests\Api;

use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Rule;

class RegisterRequest extends ApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'role' => ['required', Rule::in(['mahasiswa', 'masyarakat'])],
            'nib' => ['required_if:role,masyarakat', 'nullable', 'digits_between:13,20', 'unique:users,nib'],
            'province' => ['required_if:role,masyarakat', 'nullable', 'string', 'max:255'],
            'city' => ['required_if:role,masyarakat', 'nullable', 'string', 'max:255'],
            'district' => ['required_if:role,masyarakat', 'nullable', 'string', 'max:255'],
        ];
    }
}
