@extends('layouts.dashboard', ['title' => $title])

@section('content')
    <section class="hero-panel">
        <div class="max-w-3xl">
            <p class="inline-flex rounded-full bg-yellow-200 px-4 py-2 text-sm font-semibold text-indigo-950">{{ $roleLabel }}</p>
            <h2 class="mt-5 text-3xl font-bold sm:text-4xl">{{ $title }}</h2>
            <p class="mt-3 max-w-2xl text-sm leading-7 text-cyan-50 sm:text-base">{{ $summary }}</p>
        </div>
    </section>

    <section class="mt-6 grid gap-4 md:grid-cols-3">
        <article class="surface-card">
            <p class="text-sm font-semibold text-slate-500">Status akun</p>
            <p class="mt-3 text-2xl font-bold text-indigo-800">Aktif</p>
            <p class="mt-2 text-sm text-slate-500">Akun siap digunakan untuk mengelola aktivitas LevelUp.</p>
        </article>
        <article class="surface-card">
            <p class="text-sm font-semibold text-slate-500">Role</p>
            <p class="mt-3 text-2xl font-bold text-cyan-700">{{ $roleLabel }}</p>
            <p class="mt-2 text-sm text-slate-500">Menu disesuaikan dengan kebutuhan akun Anda.</p>
        </article>
        <article class="surface-card">
            <p class="text-sm font-semibold text-slate-500">Keamanan</p>
            <p class="mt-3 text-2xl font-bold text-indigo-800">Aman</p>
            <p class="mt-2 text-sm text-slate-500">Akses akun dikelola melalui login pribadi.</p>
        </article>
    </section>

    <section class="surface-card mt-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="text-lg font-bold text-slate-950">Ringkasan akun</h3>
                <p class="mt-1 text-sm text-slate-500">Ringkasan terbaru dari aktivitas LevelUp Anda.</p>
            </div>
            <a href="{{ route('dashboard') }}" class="btn btn-accent">
                Segarkan dashboard
            </a>
        </div>
    </section>
@endsection
