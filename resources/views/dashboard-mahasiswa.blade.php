@extends('layouts.dashboard', ['title' => $title])

@section('content')
    <section class="hero-panel">
        <div class="grid gap-6 lg:grid-cols-[1fr_320px] lg:items-center">
            <div>
                <p class="inline-flex rounded-xl bg-yellow-200 px-4 py-2 text-sm font-bold text-indigo-950">Mahasiswa</p>
                <h2 class="mt-5 text-3xl font-black sm:text-4xl">Halo, {{ auth()->user()->name }}</h2>
                <p class="mt-3 max-w-2xl text-sm leading-7 text-cyan-50 sm:text-base">Ambil mission, update progress, submit hasil, lalu bangun portfolio dari pekerjaan nyata untuk UMKM.</p>
            </div>

            <div class="rounded-xl bg-white/10 p-5 backdrop-blur">
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <p class="text-sm font-semibold text-cyan-50">Progress kontribusi</p>
                        <p class="mt-2 text-4xl font-black text-yellow-200">{{ number_format($stats['total_points']) }} XP</p>
                    </div>
                    <p class="text-sm font-semibold text-cyan-50">Level {{ $level }}</p>
                </div>
                <div class="mt-5 h-3 rounded-full bg-white/20">
                    <div class="h-3 rounded-full bg-yellow-200" style="width: {{ $levelProgress }}%"></div>
                </div>
                <p class="mt-3 text-xs text-cyan-50">{{ $levelProgress }}% menuju level berikutnya</p>
                <div class="mt-5 grid gap-2 sm:grid-cols-2 lg:grid-cols-1">
                    <a href="{{ route('portfolio.index') }}" class="btn btn-accent w-full">Portfolio</a>
                    <a href="{{ route('missions.index') }}" class="btn bg-white text-indigo-700 hover:bg-slate-50 w-full">Cari Mission</a>
                </div>
            </div>
        </div>
    </section>

    <section class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            ['Mission Berjalan', $stats['active_missions'], 'Sedang dikerjakan atau menunggu review.'],
            ['Mission Selesai', $stats['completed_missions'], 'Sudah disetujui UMKM.'],
            ['Badge', $badges->count(), 'Badge dari kontribusi selesai.'],
            ['Sertifikat', $stats['certificates'], 'Sertifikat yang sudah diterbitkan.'],
        ] as $stat)
            <x-dashboard.card>
                <p class="text-sm font-semibold text-slate-500">{{ $stat[0] }}</p>
                <p class="mt-3 text-3xl font-black text-indigo-800">{{ $stat[1] }}</p>
                <p class="mt-2 text-sm text-slate-500">{{ $stat[2] }}</p>
            </x-dashboard.card>
        @endforeach
    </section>

    <section class="mt-6 grid gap-6 xl:grid-cols-[1.1fr_0.9fr]">
        <x-dashboard.card title="Mission Berjalan" subtitle="Update progress sampai siap dikirim ke UMKM.">
            <div class="space-y-3">
                @forelse ($inProgressSubmissions as $submission)
                    <article class="rounded-xl border border-slate-200 p-4">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div>
                                <x-dashboard.status-badge :status="$submission->status" />
                                <h3 class="mt-2 font-black text-slate-950">{{ $submission->mission?->title ?? 'Mission LevelUp' }}</h3>
                                <p class="mt-1 text-sm text-slate-500">{{ $submission->mission?->umkm_name ?? 'UMKM LevelUp' }}</p>
                            </div>
                            <a href="{{ route('missions.show', $submission->mission) }}" class="btn btn-secondary min-h-10 px-4 py-2">Detail</a>
                        </div>
                        <div class="mt-4 flex items-center justify-between text-xs font-bold text-slate-500">
                            <span>Progress</span>
                            <span>{{ $submission->progress_percent ?? 0 }}%</span>
                        </div>
                        <div class="mt-2 h-3 rounded-full bg-slate-100">
                            <div class="h-3 rounded-full bg-gradient-to-r from-indigo-600 to-cyan-500" style="width: {{ $submission->progress_percent ?? 0 }}%"></div>
                        </div>
                        @if ($submission->progress_note)
                            <p class="mt-3 text-sm leading-6 text-slate-600">{{ $submission->progress_note }}</p>
                        @endif
                    </article>
                @empty
                    <x-dashboard.empty-state title="Belum ada mission berjalan" message="Ambil mission dari Explore Mission untuk mulai berkontribusi." :href="route('missions.index')" action="Cari Mission" />
                @endforelse
            </div>
        </x-dashboard.card>

        <x-dashboard.card title="Mission Tersedia" subtitle="Beberapa mission open yang bisa Anda ambil.">
            <div class="space-y-3">
                @forelse ($activeMissions as $mission)
                    <article class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <x-dashboard.category-badge :category="$mission->category" />
                                <h3 class="mt-2 font-black text-slate-950">{{ $mission->title }}</h3>
                                <p class="mt-1 line-clamp-2 text-sm leading-6 text-slate-500">{{ $mission->description }}</p>
                            </div>
                            <span class="rounded-xl bg-yellow-200 px-3 py-1 text-xs font-bold text-indigo-950">{{ $mission->points }} XP</span>
                        </div>
                        <a href="{{ route('missions.show', $mission) }}" class="btn btn-primary mt-4 w-full">Lihat Mission</a>
                    </article>
                @empty
                    <div class="rounded-xl bg-slate-50 p-5 text-sm text-slate-500">Belum ada mission baru yang tersedia.</div>
                @endforelse
            </div>
        </x-dashboard.card>
    </section>

    <section class="mt-6 grid gap-6 xl:grid-cols-2">
        <x-dashboard.card title="Mission Selesai" subtitle="Hasil yang sudah disetujui otomatis masuk portfolio.">
            <div class="space-y-3">
                @forelse ($completedSubmissions as $submission)
                    <article class="flex flex-col gap-3 rounded-xl border border-slate-200 p-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h3 class="font-black text-slate-950">{{ $submission->mission?->title ?? 'Mission LevelUp' }}</h3>
                            <p class="mt-1 text-sm text-slate-500">{{ $submission->completed_at?->format('d M Y') ?? $submission->updated_at->format('d M Y') }}</p>
                        </div>
                        <x-dashboard.status-badge status="approved" />
                    </article>
                @empty
                    <div class="rounded-xl bg-slate-50 p-5 text-sm text-slate-500">Belum ada mission selesai.</div>
                @endforelse
            </div>
        </x-dashboard.card>

        <x-dashboard.card title="Badge Terbaru" subtitle="Badge dari kontribusi yang sudah selesai.">
            <div class="grid gap-3 sm:grid-cols-3">
                @forelse ($latestBadges as $badge)
                    <article class="rounded-xl bg-gradient-to-br from-yellow-50 to-cyan-50 p-4 ring-1 ring-slate-100">
                        <div class="grid h-10 w-10 place-items-center rounded-xl bg-indigo-600 text-xs font-black text-white">{{ strtoupper(substr($badge->name, 0, 2)) }}</div>
                        <h3 class="mt-3 text-sm font-black text-slate-950">{{ $badge->name }}</h3>
                        <p class="mt-1 text-xs leading-5 text-slate-500">{{ $badge->awarded_at?->format('d M Y') ?? 'Badge aktif' }}</p>
                    </article>
                @empty
                    <div class="rounded-xl bg-slate-50 p-5 text-sm text-slate-500 sm:col-span-3">Belum ada badge. Selesaikan mission pertama untuk mendapat badge.</div>
                @endforelse
            </div>
        </x-dashboard.card>
    </section>
@endsection
