<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules;
use Illuminate\Validation\Rule;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $attributes = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(['mahasiswa', 'masyarakat'])],
            'nib' => ['required_if:role,masyarakat', 'nullable', 'digits_between:13,20', 'unique:users,nib'],
            'province' => ['required_if:role,masyarakat', 'nullable', 'string', 'max:255'],
            'city' => ['required_if:role,masyarakat', 'nullable', 'string', 'max:255'],
            'district' => ['required_if:role,masyarakat', 'nullable', 'string', 'max:255'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        if ($attributes['role'] !== 'masyarakat') {
            $attributes['nib'] = null;
            $attributes['province'] = null;
            $attributes['city'] = null;
            $attributes['district'] = null;
        } else {
            $attributes['status_verification'] = 'pending';
        }

        $user = User::query()->create($attributes);

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('dashboard');
    }
}
