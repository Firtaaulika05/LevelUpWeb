@extends('layouts.guest', ['title' => 'Lupa Password LevelUp'])

@section('content')
    <div class="mb-6">
        <p class="text-sm font-semibold text-cyan-700">Reset akses</p>
        <h1 class="mt-2 text-3xl font-bold text-slate-950">Lupa password?</h1>
        <p class="mt-2 text-sm leading-6 text-slate-500">Masukkan email yang terdaftar. Kami akan mengirim link aman untuk membuat password baru.</p>
    </div>

    @if (session('status'))
        <div class="mb-5 rounded-xl bg-cyan-50 px-4 py-4 text-sm font-semibold leading-6 text-cyan-800 ring-1 ring-cyan-100">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf
        <div>
            <label for="email" class="form-label">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="nama@email.com" class="form-input">
            <p class="form-help">Cek inbox atau folder spam setelah mengirim permintaan reset.</p>
            @error('email') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="btn btn-primary w-full">
            Kirim Link Reset Password
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-600">
        Ingat password?
        <a href="{{ route('login') }}" class="font-semibold text-cyan-700 hover:text-cyan-900">Kembali login</a>
    </p>
@endsection
