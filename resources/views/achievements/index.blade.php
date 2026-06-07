@extends('layouts.dashboard', ['title' => $title])

@section('content')
    <x-dashboard.card title="XP Contributor" subtitle="XP dihitung dari mission yang sudah disetujui UMKM.">
        <div class="grid gap-5 lg:grid-cols-[0.8fr_1.2fr] lg:items-center">
            <div>
                <p class="text-sm font-semibold text-slate-500">Total XP</p>
                <p class="mt-2 text-5xl font-black text-indigo-800">{{ number_format($xpSummary['total_xp']) }}</p>
                <p class="mt-3 text-sm font-bold text-cyan-700">{{ $xpSummary['current_level'] }}</p>
            </div>
            <div>
                <div class="flex items-center justify-between gap-3 text-sm font-bold text-slate-600">
                    <span>{{ $xpSummary['progress_text'] }}</span>
                    <span>{{ $xpSummary['progress_percent'] }}%</span>
                </div>
                <div class="mt-3 h-4 rounded-full bg-slate-100">
                    <div class="h-4 rounded-full bg-gradient-to-r from-indigo-600 to-cyan-500" style="width: {{ $xpSummary['progress_percent'] }}%"></div>
                </div>
            </div>
        </div>
    </x-dashboard.card>

    <section class="grid gap-6 xl:grid-cols-[1fr_0.9fr]">
        <x-dashboard.card class="mt-6" title="Badge XP" subtitle="Badge terbuka otomatis berdasarkan total XP.">
            <div class="grid gap-3 sm:grid-cols-2">
                @foreach ($badgeProgress as $badge)
                    <article class="rounded-xl border {{ $badge['completed'] ? 'border-cyan-100 bg-cyan-50/50' : 'border-slate-200 bg-white' }} p-4">
                        <div class="flex items-center justify-between gap-3">
                            <p class="font-black text-slate-950">{{ $badge['name'] }}</p>
                            <span class="rounded-xl {{ $badge['completed'] ? 'bg-emerald-100 text-emerald-800' : 'bg-yellow-100 text-yellow-800' }} px-3 py-1 text-xs font-bold">{{ $badge['completed'] ? 'Unlocked' : 'Locked' }}</span>
                        </div>
                        <div class="mt-3 h-3 rounded-full bg-slate-100">
                            <div class="h-3 rounded-full bg-gradient-to-r from-indigo-600 to-cyan-500" style="width: {{ $badge['progress'] }}%"></div>
                        </div>
                        <p class="mt-2 text-xs font-semibold text-slate-500">{{ number_format($badge['current_xp']) }} / {{ number_format($badge['required']) }} XP</p>
                    </article>
                @endforeach
            </div>
        </x-dashboard.card>

        <x-dashboard.card class="mt-6" title="Badge Diraih" subtitle="Badge aktif di profil kontribusi Anda.">
            <div class="space-y-3">
                @forelse ($badges as $badge)
                    <article class="rounded-xl bg-gradient-to-br from-yellow-50 to-cyan-50 p-4 ring-1 ring-slate-100">
                        <div class="grid h-10 w-10 place-items-center rounded-xl bg-indigo-600 text-xs font-black text-white">{{ strtoupper(substr($badge->name, 0, 2)) }}</div>
                        <h3 class="mt-3 font-black text-slate-950">{{ $badge->name }}</h3>
                        <p class="mt-1 text-xs leading-5 text-slate-500">{{ $badge->awarded_at?->format('d M Y') ?? 'Badge aktif' }}</p>
                    </article>
                @empty
                    <div class="rounded-xl bg-slate-50 p-5 text-sm text-slate-500">Belum ada badge.</div>
                @endforelse
            </div>
        </x-dashboard.card>
    </section>

    <x-dashboard.card class="mt-6" title="Sertifikat" subtitle="Sertifikat kontribusi yang sudah diterbitkan.">
        <div class="space-y-3">
            @forelse ($certificates as $certificate)
                <article class="flex flex-col gap-3 rounded-xl border border-slate-200 p-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="font-black text-slate-950">{{ $certificate->title }}</h3>
                        <p class="mt-1 text-sm text-slate-500">{{ $certificate->mission?->title ?? 'Mission LevelUp' }} - {{ $certificate->issued_at?->format('d M Y') ?? $certificate->created_at->format('d M Y') }}</p>
                    </div>
                    <a href="{{ route('certificate.download') }}" class="btn btn-primary min-h-10 px-4 py-2">Download</a>
                </article>
            @empty
                <div class="rounded-xl bg-slate-50 p-5 text-sm text-slate-500">Belum ada sertifikat.</div>
            @endforelse
        </div>
    </x-dashboard.card>
@endsection
