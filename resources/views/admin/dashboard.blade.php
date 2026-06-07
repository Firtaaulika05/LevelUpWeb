@extends('layouts.dashboard', ['title' => $title])

@section('content')
    <section class="hero-panel">
        <p class="inline-flex rounded-xl bg-yellow-200 px-4 py-2 text-sm font-bold text-indigo-950">Admin Panel</p>
        <h2 class="mt-5 text-3xl font-black sm:text-4xl">Analytics Dashboard</h2>
        <p class="mt-3 max-w-2xl text-sm leading-7 text-cyan-50 sm:text-base">Fokus pada validasi mission, statistik platform, monitoring mission, dan pengelolaan user.</p>
        <div class="mt-6 flex flex-col gap-3 sm:flex-row">
            <a href="{{ route('admin.missions.validation') }}" class="btn btn-accent">Validasi Mission</a>
            <a href="{{ route('admin.monitoring') }}" class="btn border border-white/25 bg-white/10 text-white hover:bg-white/20">Monitoring</a>
        </div>
    </section>

    <section class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-dashboard.stats-card label="Mission Pending" :value="$stats['mission_pending']" hint="Menunggu validasi admin" />
        <x-dashboard.stats-card label="Mission Open" :value="$stats['mission_open']" hint="Tampil di Explore Mission" />
        <x-dashboard.stats-card label="UMKM Terbantu" :value="$stats['umkm_terbantu']" hint="Pembuat mission aktif" />
        <x-dashboard.stats-card label="Mahasiswa Aktif" :value="$stats['mahasiswa_aktif']" hint="Pernah mengambil mission" />
    </section>

    <section class="mt-6 grid gap-6 xl:grid-cols-[1fr_0.8fr]">
        <x-dashboard.card title="Statistik Platform" subtitle="Ringkasan operasional LevelUp saat ini.">
            <div class="grid gap-4 sm:grid-cols-3">
                @foreach ([
                    ['Total Mission', $stats['total_mission'], 'bg-indigo-50 text-indigo-800'],
                    ['Mission Selesai', $stats['mission_selesai'], 'bg-emerald-50 text-emerald-800'],
                    ['Total Kontribusi', $stats['total_kontribusi'], 'bg-cyan-50 text-cyan-800'],
                ] as $item)
                    <div class="rounded-xl {{ $item[2] }} p-5">
                        <p class="text-sm font-bold">{{ $item[0] }}</p>
                        <p class="mt-3 text-3xl font-black">{{ $item[1] }}</p>
                    </div>
                @endforeach
            </div>
        </x-dashboard.card>

        <x-dashboard.card title="Akses Cepat" subtitle="Menu utama admin.">
            <div class="grid gap-3">
                <a href="{{ route('admin.missions.validation') }}" class="btn btn-primary w-full">Validasi Mission</a>
                <a href="{{ route('admin.categories') }}" class="btn btn-secondary w-full">Kelola Kategori</a>
                <a href="{{ route('admin.monitoring') }}" class="btn btn-secondary w-full">Monitoring Mission</a>
                <a href="{{ route('admin.users') }}" class="btn btn-secondary w-full">Kelola User</a>
            </div>
        </x-dashboard.card>
    </section>
@endsection
