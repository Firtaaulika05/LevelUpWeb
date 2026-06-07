@extends('layouts.dashboard', ['title' => $title])

@section('content')
    <x-dashboard.card title="Perlu Diperbaiki" subtitle="Perbaiki bagian yang diminta admin, lalu kirim lagi.">
        <div class="space-y-3">
            @forelse ($missions as $mission)
                <article class="rounded-xl border border-red-100 bg-red-50/40 p-5">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <x-dashboard.status-badge :status="$mission->status" />
                                <x-dashboard.category-badge :category="$mission->category" />
                            </div>
                            <h3 class="mt-3 text-lg font-black text-slate-950">{{ $mission->title }}</h3>
                            <details class="mt-3 rounded-xl bg-white p-4 text-sm text-slate-600 ring-1 ring-slate-100">
                                <summary class="cursor-pointer font-bold text-slate-950">Lihat isi bantuan</summary>
                                <p class="mt-2 leading-7">{{ $mission->description }}</p>
                            </details>
                            <div class="mt-4 rounded-xl bg-white p-4 text-sm leading-6 text-red-700 ring-1 ring-red-100">
                                <p class="font-black">Yang perlu diperbaiki</p>
                                <p class="mt-1">{{ $mission->rejection_reason ?? 'Admin belum menambahkan catatan detail.' }}</p>
                            </div>
                        </div>
                        <a href="{{ route('umkm.missions.edit', $mission) }}" class="btn btn-primary w-full lg:w-fit">Perbaiki Mission</a>
                    </div>
                </article>
            @empty
                <x-dashboard.empty-state title="Tidak ada mission ditolak" message="Mission yang ditolak admin akan muncul di sini." />
            @endforelse
        </div>
        <div class="mt-5">{{ $missions->links() }}</div>
    </x-dashboard.card>
@endsection
