@extends('layouts.dashboard', ['title' => $title])

@section('content')
    <x-dashboard.card title="Mission Saya" subtitle="Mission yang sedang Anda kerjakan, menunggu review, atau sudah selesai.">
        <div class="space-y-3">
            @forelse ($submissions as $submission)
                <article class="rounded-xl border border-slate-200 p-5">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <x-dashboard.status-badge :status="$submission->status" />
                                <x-dashboard.category-badge :category="$submission->mission?->category" />
                            </div>
                            <h3 class="mt-3 text-lg font-black text-slate-950">{{ $submission->mission?->title ?? 'Mission LevelUp' }}</h3>
                            <p class="mt-2 text-sm leading-6 text-slate-500">{{ $submission->mission?->umkm_name ?? 'UMKM LevelUp' }}</p>
                        </div>
                        @if ($submission->mission)
                            <a href="{{ route('missions.show', $submission->mission) }}" class="btn btn-secondary w-full lg:w-fit">Detail</a>
                        @endif
                    </div>
                    <div class="mt-5 flex items-center justify-between text-xs font-bold text-slate-500">
                        <span>Progress</span>
                        <span>{{ $submission->progress_percent ?? 0 }}%</span>
                    </div>
                    <div class="mt-2 h-3 rounded-full bg-slate-100">
                        <div class="h-3 rounded-full bg-gradient-to-r from-indigo-600 to-cyan-500" style="width: {{ $submission->progress_percent ?? 0 }}%"></div>
                    </div>
                    @if ($submission->reviews->last()?->feedback)
                        <p class="mt-4 rounded-xl bg-slate-50 p-4 text-sm leading-6 text-slate-600">{{ $submission->reviews->last()->feedback }}</p>
                    @endif
                </article>
            @empty
                <x-dashboard.empty-state title="Belum ada mission" message="Ambil mission dari Explore Mission untuk mulai." :href="route('missions.index')" action="Explore Mission" />
            @endforelse
        </div>
        <div class="mt-5">{{ $submissions->links() }}</div>
    </x-dashboard.card>
@endsection
