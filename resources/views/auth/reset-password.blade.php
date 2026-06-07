@extends('layouts.guest', ['title' => 'Reset Password LevelUp'])

@section('content')
    <div class="mb-6">
        <p class="text-sm font-semibold text-cyan-700">Buat password baru</p>
        <h1 class="mt-2 text-3xl font-bold text-slate-950">Reset password</h1>
        <p class="mt-2 text-sm leading-6 text-slate-500">Masukkan email akun dan password baru. Setelah berhasil, Anda akan diarahkan kembali ke halaman login.</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <label for="email" class="form-label">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username" class="form-input">
            @error('email') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="form-label">Password baru</label>
            <input id="password" name="password" type="password" required autocomplete="new-password" placeholder="Minimal 8 karakter" class="form-input">
            <p class="form-help">Gunakan kombinasi huruf dan angka agar akun lebih aman.</p>
            @error('password') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password_confirmation" class="form-label">Konfirmasi password baru</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" placeholder="Ulangi password" class="form-input">
        </div>

        <button type="submit" class="btn btn-primary w-full">
            Simpan password baru
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-600">
        Link bermasalah?
        <a href="{{ route('password.request') }}" class="font-semibold text-cyan-700 hover:text-cyan-900">Kirim ulang link reset</a>
    </p>
@endsection
