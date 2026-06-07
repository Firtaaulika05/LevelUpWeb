@extends('layouts.dashboard', ['title' => $title])

@section('content')
    <x-dashboard.card title="Riwayat" subtitle="Semua bantuan yang pernah Anda ajukan.">
        <div class="space-y-3">
            @forelse ($missions as $mission)
                <article class="rounded-xl border border-slate-200 p-5">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h3 class="text-lg font-black text-slate-950">{{ $mission->title }}</h3>
                            <p class="mt-1 text-sm text-slate-500">{{ $mission->category?->name }} - {{ $mission->submissions_count }} mahasiswa</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <x-dashboard.status-badge :status="$mission->status" />
                            @if ($mission->status === 'archived')
                                <a href="{{ route('umkm.missions.edit', $mission) }}" class="btn btn-primary min-h-10 px-4 py-2">Perbaiki Mission</a>
                            @elseif ($mission->status === 'draft')
                                <a href="{{ route('umkm.missions.edit', $mission) }}" class="btn btn-secondary min-h-10 px-4 py-2">Edit</a>
                            @endif
                        </div>
                    </div>
                    <details class="mt-3 rounded-xl bg-slate-50 p-4 text-sm text-slate-600">
                        <summary class="cursor-pointer font-bold text-slate-950">Lihat isi bantuan</summary>
                        <p class="mt-2 leading-7">{{ $mission->description }}</p>
                    </details>
                    @if ($mission->status === 'archived')
                        <div class="mt-4 rounded-xl bg-red-50 p-4 text-sm leading-6 text-red-700 ring-1 ring-red-100">
                            <p class="font-black">Yang perlu diperbaiki</p>
                            <p class="mt-1">{{ $mission->rejection_reason ?? 'Tidak ada catatan penolakan.' }}</p>
                        </div>
                    @endif
                </article>
            @empty
                <div class="rounded-xl bg-slate-50 p-5 text-sm text-slate-500">Belum ada riwayat. Klik "Buat Bantuan" untuk mulai.</div>
            @endforelse
        </div>
        <div class="mt-5">{{ $missions->links() }}</div>
    </x-dashboard.card>
@endsection
