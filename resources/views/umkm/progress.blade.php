@extends('layouts.dashboard', ['title' => $title])

@section('content')
    <x-dashboard.card title="Progress" subtitle="Lihat siapa yang sedang membantu dan mana yang perlu dicek.">
        <div class="space-y-5">
            @forelse ($missions as $mission)
                @php
                    $total = max(1, $mission->submissions_count);
                    $approvedPercent = (int) round(($mission->approved_submissions_count / $total) * 100);
                @endphp
                <article class="rounded-xl border border-slate-200 p-5">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <x-dashboard.category-badge :category="$mission->category" />
                            <h3 class="mt-2 text-lg font-black text-slate-950">{{ $mission->title }}</h3>
                            <p class="mt-1 text-sm text-slate-500">{{ $mission->submissions_count }} mahasiswa membantu</p>
                        </div>
                        <a href="{{ route('umkm.reviews') }}" class="btn btn-accent w-full sm:w-fit">Cek Hasil</a>
                    </div>

                    <div class="mt-5 grid gap-3 sm:grid-cols-3">
                        <div class="rounded-xl bg-indigo-50 p-4"><p class="text-sm text-slate-500">Membantu</p><p class="mt-1 text-2xl font-black text-indigo-800">{{ $mission->submissions_count }}</p></div>
                        <div class="rounded-xl bg-cyan-50 p-4"><p class="text-sm text-slate-500">Selesai</p><p class="mt-1 text-2xl font-black text-cyan-800">{{ $mission->approved_submissions_count }}</p></div>
                        <div class="rounded-xl bg-yellow-50 p-4"><p class="text-sm text-slate-500">Perlu dicek</p><p class="mt-1 text-2xl font-black text-yellow-800">{{ $mission->waiting_submissions_count }}</p></div>
                    </div>
                    <div class="mt-5 h-3 rounded-full bg-slate-100">
                        <div class="h-3 rounded-full bg-gradient-to-r from-indigo-600 to-cyan-500" style="width: {{ $approvedPercent }}%"></div>
                    </div>

                    <div class="mt-5 space-y-3">
                        @forelse ($mission->submissions as $submission)
                            <div class="rounded-xl bg-slate-50 p-4">
                                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                                    <div>
                                        <p class="font-black text-slate-950">{{ $submission->user?->name ?? 'Mahasiswa' }}</p>
                                        <p class="mt-1 text-xs font-semibold text-slate-500">{{ $submission->progress_updated_at?->diffForHumans() ?? 'Belum update progress' }}</p>
                                    </div>
                                    <x-dashboard.status-badge :status="$submission->status" />
                                </div>
                                <div class="mt-4 flex items-center justify-between text-xs font-bold text-slate-500">
                                    <span>Progress pengerjaan</span>
                                    <span>{{ $submission->progress_percent ?? 0 }}%</span>
                                </div>
                                <div class="mt-2 h-3 rounded-full bg-white">
                                    <div class="h-3 rounded-full bg-gradient-to-r from-indigo-600 to-cyan-500" style="width: {{ $submission->progress_percent ?? 0 }}%"></div>
                                </div>
                                @if ($submission->progress_note)
                                    <details class="mt-3 rounded-xl bg-white p-3 text-sm text-slate-600">
                                        <summary class="cursor-pointer font-bold text-slate-950">Lihat catatan</summary>
                                        <p class="mt-2 leading-6">{{ $submission->progress_note }}</p>
                                    </details>
                                @endif
                            </div>
                        @empty
                            <div class="rounded-xl bg-slate-50 p-4 text-sm text-slate-500">Belum ada mahasiswa yang mulai.</div>
                        @endforelse
                    </div>
                </article>
            @empty
                <div class="rounded-xl bg-slate-50 p-5 text-sm text-slate-500">Belum ada progress. Buat bantuan dulu agar mahasiswa bisa mulai.</div>
            @endforelse
        </div>
    </x-dashboard.card>
@endsection
