@extends('layouts.dashboard', ['title' => $title])

@section('content')
    <section class="rounded-xl bg-white p-6 shadow-sm shadow-slate-200/70 ring-1 ring-slate-200 sm:p-8">
        <div class="grid gap-6 lg:grid-cols-[1.1fr_0.9fr] lg:items-center">
            <div>
                <p class="text-sm font-black text-cyan-700">Untuk UMKM</p>
                <h2 class="mt-2 text-3xl font-black text-slate-950 sm:text-4xl">Mau dibantu apa hari ini?</h2>
                <p class="mt-3 max-w-xl text-sm leading-6 text-slate-600 sm:text-base">Pilih satu langkah. Tidak perlu paham istilah teknis.</p>
            </div>
            <a href="{{ route('umkm.missions.create') }}" class="btn btn-primary min-h-14 text-base">Buat Bantuan Baru</a>
        </div>
    </section>

    <section class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <a href="{{ route('umkm.missions.create') }}" class="group rounded-xl bg-yellow-200 p-5 text-indigo-950 shadow-lg shadow-yellow-100 transition hover:-translate-y-1 hover:bg-yellow-300">
            <p class="text-xs font-black uppercase tracking-wide">Mulai</p>
            <h3 class="mt-2 text-xl font-black">Buat Bantuan</h3>
            <p class="mt-2 text-sm leading-6">Tulis kebutuhan usaha.</p>
            <span class="mt-4 inline-flex text-sm font-black group-hover:underline">Buka</span>
        </a>
        <a href="{{ route('umkm.progress') }}" class="group rounded-xl bg-white p-5 shadow-sm shadow-slate-200/70 ring-1 ring-slate-200 transition hover:-translate-y-1 hover:shadow-xl">
            <p class="text-xs font-black uppercase tracking-wide text-cyan-700">Pantau</p>
            <h3 class="mt-2 text-xl font-black text-slate-950">Progress</h3>
            <p class="mt-2 text-sm leading-6 text-slate-500">Lihat pekerjaan berjalan.</p>
            <span class="mt-4 inline-flex text-sm font-black text-cyan-700 group-hover:underline">Buka</span>
        </a>
        <a href="{{ route('umkm.reviews') }}" class="group rounded-xl bg-white p-5 shadow-sm shadow-slate-200/70 ring-1 ring-slate-200 transition hover:-translate-y-1 hover:shadow-xl">
            <p class="text-xs font-black uppercase tracking-wide text-cyan-700">Cek</p>
            <h3 class="mt-2 text-xl font-black text-slate-950">Review Hasil</h3>
            <p class="mt-2 text-sm leading-6 text-slate-500">Setujui atau minta revisi.</p>
            <span class="mt-4 inline-flex text-sm font-black text-cyan-700 group-hover:underline">Buka</span>
        </a>
        <a href="{{ route('umkm.missions.rejected') }}" class="group rounded-xl bg-white p-5 shadow-sm shadow-slate-200/70 ring-1 ring-slate-200 transition hover:-translate-y-1 hover:shadow-xl">
            <p class="text-xs font-black uppercase tracking-wide text-red-700">Perbaiki</p>
            <h3 class="mt-2 text-xl font-black text-slate-950">Ditolak</h3>
            <p class="mt-2 text-sm leading-6 text-slate-500">Rapikan pengajuan.</p>
            <span class="mt-4 inline-flex text-sm font-black text-red-700 group-hover:underline">Buka</span>
        </a>
    </section>

    <section class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([['Mission dibuat', $stats['missions']], ['Mission aktif', $stats['active']], ['Mission ditolak', $stats['rejected']], ['Mahasiswa ikut', $stats['submissions']], ['Perlu review', $stats['waiting_reviews']]] as $stat)
            <x-dashboard.card>
                <p class="text-sm font-semibold text-slate-500">{{ $stat[0] }}</p>
                <p class="mt-3 text-3xl font-black text-indigo-800">{{ $stat[1] }}</p>
            </x-dashboard.card>
        @endforeach
    </section>

    <x-dashboard.card class="mt-6" title="Terbaru">
        <div class="space-y-3">
            @forelse ($missions as $mission)
                <article class="rounded-xl border border-slate-200 p-4">
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h3 class="font-bold text-slate-950">{{ $mission->title }}</h3>
                            <p class="mt-1 text-sm text-slate-500">{{ $mission->umkm_name ?? 'UMKM LevelUp' }}</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <x-dashboard.status-badge :status="$mission->status" />
                            <span class="w-fit rounded-xl bg-cyan-100 px-3 py-1 text-xs font-bold text-cyan-800">{{ $mission->submissions_count }} mahasiswa</span>
                        </div>
                    </div>
                </article>
            @empty
                <div class="rounded-xl bg-slate-50 p-5 text-sm text-slate-500">
                    Belum ada bantuan. Klik "Buat Bantuan Baru" untuk mulai.
                </div>
            @endforelse
        </div>
    </x-dashboard.card>
@endsection
