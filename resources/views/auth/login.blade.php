@extends('layouts.guest', ['title' => 'Login LevelUp'])

@section('content')
    <div class="mb-6">
        <p class="text-sm font-semibold text-cyan-700">Selamat datang kembali</p>
        <h1 class="mt-2 text-3xl font-black text-slate-950">Login LevelUp</h1>
        <p class="mt-2 text-sm leading-6 text-slate-500">Masuk untuk membuka dashboard dan melanjutkan mission Anda.</p>
    </div>

    @if (session('status'))
        <div class="mb-5 rounded-xl bg-cyan-50 px-4 py-4 text-sm font-semibold leading-6 text-cyan-800 ring-1 ring-cyan-100">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf
        <div>
            <label for="email" class="form-label">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="nama@email.com" class="form-input">
            @error('email') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="form-label">Password</label>
            <input id="password" name="password" type="password" required autocomplete="current-password" placeholder="Masukkan password" class="form-input">
            @error('password') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <label class="inline-flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300 text-indigo-700 focus:ring-cyan-500">
                Ingat saya
            </label>
            <a href="{{ route('password.request') }}" class="text-sm font-semibold text-indigo-700 hover:text-indigo-900">Lupa password?</a>
        </div>

        <button type="submit" class="btn btn-primary w-full">
            Login
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-600">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-semibold text-cyan-700 hover:text-cyan-900">Daftar sekarang</a>
    </p>
@endsection
