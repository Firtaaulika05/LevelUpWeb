@extends('layouts.dashboard', ['title' => $title])

@php
    $submissionLabel = match ($submission?->status) {
        'submitted' => 'Mission sudah diambil',
        'reviewed' => 'Submission sedang direview',
        'approved' => 'Mission selesai',
        'rejected' => 'Submission ditolak',
        default => 'Belum diambil',
    };
@endphp

@section('content')
    <section class="grid gap-6 xl:grid-cols-[1fr_360px]">
        <x-dashboard.card>
            <x-dashboard.category-badge :category="$mission->category" />
            <h2 class="mt-3 text-3xl font-black text-slate-950">{{ $mission->title }}</h2>
            <p class="mt-4 text-sm leading-7 text-slate-600">{{ $mission->description }}</p>

            <div class="mt-6">
                <x-dashboard.step-indicator :status="$submission?->status ?? $mission->status" />
            </div>

            <div class="mt-6 grid gap-4 sm:grid-cols-2">
                <div class="rounded-xl bg-indigo-50 p-4">
                    <p class="text-sm font-bold text-indigo-800">UMKM</p>
                    <p class="mt-2 font-bold text-slate-950">{{ $mission->umkm_name ?? 'UMKM LevelUp' }}</p>
                </div>
                <div class="rounded-xl bg-cyan-50 p-4">
                    <p class="text-sm font-bold text-cyan-800">Deadline</p>
                    <p class="mt-2 font-bold text-slate-950">{{ $mission->ends_at?->format('d M Y') ?? 'Fleksibel' }}</p>
                </div>
                <div class="rounded-xl bg-yellow-50 p-4">
                    <p class="text-sm font-bold text-yellow-800">Level</p>
                    <p class="mt-2 font-bold text-slate-950">{{ ucfirst($mission->difficulty) }}</p>
                </div>
                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-sm font-bold text-slate-600">Status</p>
                    <p class="mt-2 font-bold text-slate-950"><x-dashboard.status-badge :status="$submission?->status ?? $mission->status" /></p>
                </div>
            </div>
        </x-dashboard.card>

        <x-dashboard.card title="Aksi Mission" subtitle="Ambil mission untuk mulai mencatat kontribusi.">
            <div class="rounded-xl bg-slate-50 p-4">
                <p class="text-sm font-semibold text-slate-500">Status Anda</p>
                <p class="mt-2 text-xl font-black text-slate-950">{{ $submissionLabel }}</p>
            </div>
            @if ($submission)
                <div class="mt-4 rounded-xl bg-cyan-50 p-4">
                    <div class="flex items-center justify-between gap-3">
                        <p class="text-sm font-semibold text-cyan-700">Progress</p>
                        <p class="text-sm font-black text-cyan-900">{{ $submission->progress_percent ?? 0 }}%</p>
                    </div>
                    <div class="mt-3 h-3 rounded-full bg-white">
                        <div class="h-3 rounded-full bg-gradient-to-r from-indigo-600 to-cyan-500" style="width: {{ $submission->progress_percent ?? 0 }}%"></div>
                    </div>
                    @if ($submission->progress_note)
                        <p class="mt-3 text-sm leading-6 text-slate-600">{{ $submission->progress_note }}</p>
                    @endif
                </div>
            @endif
            <div class="mt-4 rounded-xl bg-indigo-50 p-4">
                <p class="text-sm font-semibold text-indigo-700">Reward</p>
                <p class="mt-2 text-3xl font-black text-indigo-900">{{ $mission->points }} XP</p>
            </div>

            @if ($isTakenByOther)
                <div class="mt-5 rounded-xl bg-yellow-50 p-4 text-sm font-bold leading-6 text-yellow-800">Mission ini sudah diambil mahasiswa lain dan sedang On Progress.</div>
                <button type="button" class="btn mt-3 w-full bg-slate-100 text-slate-500" disabled>Sudah Diambil</button>
            @elseif (! $submission)
                <form method="POST" action="{{ route('missions.take', $mission) }}" class="mt-5">
                    @csrf
                    <button type="submit" class="btn btn-primary w-full">Ambil Mission</button>
                </form>
            @else
                @if (in_array($submission->status, ['submitted', 'rejected'], true))
                    <form method="POST" action="{{ route('missions.progress.update', $mission) }}" class="mt-5 grid gap-3">
                        @csrf
                        <div>
                            <label for="progress_percent" class="form-label">Update progress</label>
                            <select id="progress_percent" name="progress_percent" class="form-input">
                                @foreach ([0, 25, 50, 75, 100] as $progress)
                                    <option value="{{ $progress }}" @selected((int) old('progress_percent', $submission->progress_percent ?? 0) === $progress)>{{ $progress }}%</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="progress_note" class="form-label">Catatan progress</label>
                            <textarea id="progress_note" name="progress_note" rows="3" class="form-input" placeholder="Contoh: Logo draft pertama sudah dibuat, menunggu masukan warna.">{{ old('progress_note', $submission->progress_note) }}</textarea>
                        </div>
                        <button class="btn btn-secondary w-full">Simpan Progress</button>
                    </form>
                    <a href="{{ route('missions.submit', $mission) }}" class="btn btn-primary mt-3 w-full">Submit Hasil</a>
                @endif
                @if ($submission->status === 'reviewed')
                    <div class="mt-5 rounded-xl bg-yellow-50 p-4 text-sm font-bold leading-6 text-yellow-800">Hasil sudah dikirim dan menunggu review UMKM.</div>
                @endif
                @if ($submission->status === 'approved')
                    <div class="mt-5 rounded-xl bg-emerald-50 p-4 text-sm font-bold leading-6 text-emerald-800">Mission selesai. Hasil sudah masuk portfolio Anda.</div>
                @endif
                <a href="{{ route('missions.index') }}" class="btn btn-secondary mt-3 w-full">Kembali Explore</a>
            @endif
        </x-dashboard.card>
    </section>
@endsection
