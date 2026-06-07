@extends('layouts.dashboard', ['title' => $title])

@php
    $statusLabels = [
        'submitted' => ['Diambil', 'bg-indigo-100 text-indigo-800'],
        'reviewed' => ['Direview', 'bg-cyan-100 text-cyan-800'],
        'approved' => ['Selesai', 'bg-emerald-100 text-emerald-800'],
        'rejected' => ['Ditolak', 'bg-red-100 text-red-700'],
    ];
@endphp

@section('content')
    <section class="hero-panel">
        <p class="inline-flex rounded-xl bg-yellow-200 px-4 py-2 text-sm font-bold text-indigo-950">Explore Mission</p>
        <h2 class="mt-5 text-3xl font-black sm:text-4xl">Temukan mission untuk kontribusi berikutnya.</h2>
        <p class="mt-3 max-w-2xl text-sm leading-7 text-cyan-50 sm:text-base">Cari mission berdasarkan judul, kategori, tingkat kesulitan, atau UMKM yang sedang membutuhkan bantuan.</p>
    </section>

    <x-dashboard.card class="mt-6">
        <form method="GET" action="{{ route('missions.index') }}" class="grid gap-4 lg:grid-cols-[1fr_220px_220px_auto] lg:items-end">
            <div>
                <label for="search" class="form-label">Cari mission</label>
                <input id="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Cari judul, deskripsi, atau UMKM" class="form-input">
            </div>
            <div>
                <label for="category" class="form-label">Kategori</label>
                <select id="category" name="category" class="form-input">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(($filters['category'] ?? '') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="difficulty" class="form-label">Tingkat kesulitan</label>
                <select id="difficulty" name="difficulty" class="form-input">
                    <option value="">Semua level</option>
                    @foreach (['mudah', 'sedang', 'sulit'] as $difficulty)
                        <option value="{{ $difficulty }}" @selected(($filters['difficulty'] ?? '') === $difficulty)>{{ ucfirst($difficulty) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-col gap-2 sm:flex-row lg:flex-col xl:flex-row">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('missions.index') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>
    </x-dashboard.card>

    <section class="mt-6 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
        @forelse ($missions as $mission)
            @php
                $submission = $userSubmissionByMission->get($mission->id);
                $status = $submission ? ($statusLabels[$submission->status] ?? [ucfirst($submission->status), 'bg-slate-100 text-slate-700']) : ['Belum diambil', 'bg-yellow-100 text-yellow-800'];
            @endphp
            <article class="flex min-h-full flex-col rounded-xl border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70 transition hover:-translate-y-1 hover:shadow-xl">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <x-dashboard.category-badge :category="$mission->category" />
                        <h3 class="mt-2 text-xl font-black text-slate-950">{{ $mission->title }}</h3>
                    </div>
                    <span class="rounded-xl px-3 py-1 text-xs font-bold {{ $status[1] }}">{{ $status[0] }}</span>
                </div>

                <p class="mt-4 line-clamp-3 text-sm leading-7 text-slate-600">{{ $mission->description }}</p>

                <dl class="mt-5 grid gap-3 text-sm">
                    <div class="flex items-center justify-between gap-3 rounded-xl bg-slate-50 px-4 py-3">
                        <dt class="font-semibold text-slate-500">UMKM</dt>
                        <dd class="text-right font-bold text-slate-950">{{ $mission->umkm_name ?? 'UMKM LevelUp' }}</dd>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="rounded-xl bg-indigo-50 px-4 py-3">
                            <dt class="font-semibold text-indigo-700">Level</dt>
                            <dd class="mt-1 font-bold text-slate-950">{{ ucfirst($mission->difficulty) }}</dd>
                        </div>
                        <div class="rounded-xl bg-cyan-50 px-4 py-3">
                            <dt class="font-semibold text-cyan-700">Deadline</dt>
                            <dd class="mt-1 font-bold text-slate-950">{{ $mission->ends_at?->format('d M Y') ?? 'Fleksibel' }}</dd>
                        </div>
                    </div>
                </dl>

                <div class="mt-auto flex flex-col gap-2 pt-5 sm:flex-row">
                    <a href="{{ route('missions.show', $mission) }}" class="btn btn-secondary flex-1">Detail</a>
                    @if (($mission->submissions_count ?? 0) > 0 && ! $submission)
                        <button type="button" class="btn flex-1 bg-slate-100 text-slate-500" disabled>On Progress</button>
                    @elseif (! $submission)
                        <form method="POST" action="{{ route('missions.take', $mission) }}" class="flex-1">
                            @csrf
                            <button type="submit" class="btn btn-primary w-full">Ambil Mission</button>
                        </form>
                    @else
                        <span class="btn flex-1 bg-slate-100 text-slate-500">Sudah diambil</span>
                    @endif
                </div>
            </article>
        @empty
            <x-dashboard.card class="md:col-span-2 xl:col-span-3">
                <div class="text-center">
                    <h3 class="text-lg font-bold text-slate-950">Mission tidak ditemukan</h3>
                    <p class="mt-2 text-sm text-slate-500">Ubah keyword atau filter untuk melihat mission lain.</p>
                    <a href="{{ route('missions.index') }}" class="btn btn-primary mt-5">Lihat semua mission</a>
                </div>
            </x-dashboard.card>
        @endforelse
    </section>

    <div class="mt-6">
        {{ $missions->links() }}
    </div>
@endsection
