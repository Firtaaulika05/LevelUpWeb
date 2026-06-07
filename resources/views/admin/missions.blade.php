@extends('layouts.dashboard', ['title' => $title])

@section('content')
    <x-dashboard.card title="Validasi Mission" subtitle="Mission yang disetujui akan otomatis tampil di Explore Mission mahasiswa.">
        <div class="space-y-4">
            @forelse ($missions as $mission)
                <article class="rounded-xl border border-slate-200 p-5">
                    <div class="flex flex-col gap-3 lg:flex-row lg:items-start lg:justify-between">
                        <div>
                            <div class="flex flex-wrap gap-2">
                                <x-dashboard.status-badge :status="$mission->status" />
                                <span class="rounded-xl bg-yellow-100 px-3 py-1 text-xs font-black text-yellow-800">{{ ucfirst($mission->complexity_level ?? 'basic') }}</span>
                            </div>
                            <h3 class="mt-3 text-xl font-black text-slate-950">{{ $mission->title }}</h3>
                            <p class="mt-2 text-sm leading-7 text-slate-600">{{ $mission->description }}</p>
                            @if (($mission->complexity_level ?? 'basic') === 'advanced')
                                <p class="mt-3 rounded-xl bg-red-50 px-4 py-3 text-sm font-bold text-red-700">Warning: mission kompleks. Pastikan scope dan deadline masih realistis untuk mahasiswa.</p>
                            @endif
                        </div>
                        <div class="grid gap-2 sm:grid-cols-2 lg:w-72">
                            <form method="POST" action="{{ route('admin.missions.approve', $mission) }}">
                                @csrf
                                <button class="btn btn-primary w-full">Approve</button>
                            </form>
                            <form method="POST" action="{{ route('admin.missions.reject', $mission) }}" class="grid gap-2">
                                @csrf
                                <input name="rejection_reason" placeholder="Alasan ditolak" class="form-input mt-0">
                                <button class="btn btn-danger">Tolak</button>
                            </form>
                            <a href="{{ route('missions.edit', $mission) }}" class="btn btn-secondary sm:col-span-2">Edit Mission</a>
                        </div>
                    </div>
                </article>
            @empty
                <x-dashboard.empty-state title="Tidak ada mission" message="Mission akan muncul di sini setelah UMKM membuat mission." />
            @endforelse
        </div>
        <div class="mt-5">{{ $missions->links() }}</div>
    </x-dashboard.card>

    <x-dashboard.card class="mt-6" title="Mission Ditolak" subtitle="Daftar singkat mission yang tidak lolos validasi.">
        <div class="space-y-3">
            @forelse ($rejectedMissions as $mission)
                <article class="rounded-xl border border-red-100 bg-red-50/40 p-4">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <x-dashboard.status-badge status="archived" />
                            <h3 class="mt-2 font-black text-slate-950">{{ $mission->title }}</h3>
                            <p class="mt-1 text-sm leading-6 text-slate-600">{{ $mission->rejection_reason ?? 'Tidak ada catatan penolakan.' }}</p>
                        </div>
                        <a href="{{ route('missions.edit', $mission) }}" class="btn btn-secondary min-h-10 px-4 py-2">Edit</a>
                    </div>
                </article>
            @empty
                <div class="rounded-xl bg-slate-50 p-5 text-sm text-slate-500">Belum ada mission yang ditolak.</div>
            @endforelse
        </div>
    </x-dashboard.card>
@endsection
