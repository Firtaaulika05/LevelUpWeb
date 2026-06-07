@extends('layouts.dashboard', ['title' => $title])

@section('content')
    <x-dashboard.card title="Monitoring Mission" subtitle="Pantau progress dan status submission terbaru.">
        <div class="space-y-3">
            @forelse ($submissions as $submission)
                <article class="rounded-xl border border-slate-200 p-4">
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h3 class="font-black text-slate-950">{{ $submission->mission?->title }}</h3>
                            <p class="mt-1 text-sm text-slate-500">{{ $submission->user?->name }} - {{ $submission->created_at->diffForHumans() }}</p>
                        </div>
                        <x-dashboard.status-badge :status="$submission->status" />
                    </div>
                </article>
            @empty
                <x-dashboard.empty-state title="Belum ada aktivitas" message="Submission mahasiswa akan muncul di sini." />
            @endforelse
        </div>
        <div class="mt-5">{{ $submissions->links() }}</div>
    </x-dashboard.card>
@endsection
