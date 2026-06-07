@extends('layouts.dashboard', ['title' => $title])

@section('content')
    <section class="hero-panel">
        <p class="inline-flex rounded-xl bg-yellow-200 px-4 py-2 text-sm font-bold text-indigo-950">Portfolio</p>
        <h2 class="mt-5 text-3xl font-black sm:text-4xl">Karya mission yang sudah selesai.</h2>
        <p class="mt-3 max-w-2xl text-sm leading-7 text-cyan-50 sm:text-base">Mission approved otomatis tampil di portfolio dan bisa dipakai untuk bukti kontribusi.</p>
        <a href="{{ route('certificate.download') }}" class="btn btn-accent mt-6">Download Sertifikat</a>
    </section>

    <section class="mt-6 grid gap-4 md:grid-cols-4">
        @foreach ($badgeProgress as $badge)
            <x-dashboard.card>
                <p class="text-sm font-black text-slate-950">{{ $badge['name'] }}</p>
                <div class="mt-3 h-3 rounded-full bg-slate-100">
                    <div class="h-3 rounded-full bg-gradient-to-r from-indigo-700 to-cyan-500" style="width: {{ $badge['progress'] }}%"></div>
                </div>
                <p class="mt-2 text-xs font-semibold text-slate-500">{{ $badge['completed'] ? 'Sudah diraih' : $badge['remaining'].' mission lagi' }}</p>
            </x-dashboard.card>
        @endforeach
    </section>

    <x-dashboard.card class="mt-6">
        <form method="GET" action="{{ route('portfolio.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-end">
            <div class="flex-1">
                <label class="form-label">Filter kategori</label>
                <select name="category" class="form-input">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(($filters['category'] ?? '') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <button class="btn btn-primary">Filter</button>
            <a href="{{ route('portfolio.index') }}" class="btn btn-secondary">Reset</a>
        </form>
    </x-dashboard.card>

    <section class="mt-6 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
        @forelse ($items as $item)
            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70 transition hover:-translate-y-1 hover:shadow-xl">
                <x-dashboard.status-badge :status="$item->status" />
                <h3 class="mt-4 text-xl font-black text-slate-950">{{ $item->mission?->title }}</h3>
                <div class="mt-2"><x-dashboard.category-badge :category="$item->mission?->category" /></div>
                <p class="mt-3 text-sm leading-7 text-slate-600">{{ $item->notes ?: $item->content }}</p>
                <dl class="mt-4 space-y-2 text-sm">
                    <div class="flex justify-between gap-3"><dt class="text-slate-500">Tanggal selesai</dt><dd class="font-bold text-slate-950">{{ $item->completed_at?->format('d M Y') ?? $item->updated_at->format('d M Y') }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-slate-500">Review UMKM</dt><dd class="text-right font-bold text-slate-950">{{ $item->reviews->last()?->feedback ?? 'Belum ada review' }}</dd></div>
                </dl>
                <div class="mt-5 flex flex-col gap-2">
                    @if ($item->attachment_url)
                        <a href="{{ route('submissions.download', $item) }}" class="btn btn-primary w-full">Preview / Download File</a>
                    @endif
                    @if ($item->project_url)
                        <a href="{{ $item->project_url }}" target="_blank" class="btn btn-secondary w-full">Buka Link Project</a>
                    @endif
                </div>
            </article>
        @empty
            <x-dashboard.empty-state class="md:col-span-2 xl:col-span-3" title="Portfolio masih kosong" message="Mission yang disetujui UMKM akan otomatis muncul di sini." :href="route('missions.index')" action="Cari Mission" />
        @endforelse
    </section>

    <div class="mt-6">{{ $items->links() }}</div>
@endsection
