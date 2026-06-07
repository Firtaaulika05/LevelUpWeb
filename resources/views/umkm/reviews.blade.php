@extends('layouts.dashboard', ['title' => $title])

@section('content')
    <x-dashboard.card title="Review Hasil" subtitle="Cek hasil, beri bintang, lalu pilih setujui atau minta perbaikan.">
        <div class="space-y-4">
            @forelse ($submissions as $submission)
                @php
                    $fileName = $submission->attachment_name ?: ($submission->attachment_url ? basename($submission->attachment_url) : null);
                    $extension = $submission->attachment_url ? strtolower(pathinfo($submission->attachment_url, PATHINFO_EXTENSION)) : null;
                    $isImage = in_array($extension, ['png', 'jpg', 'jpeg'], true);
                    $lastReview = $submission->reviews->last();
                @endphp
                <article class="rounded-xl border border-slate-200 p-5">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <x-dashboard.status-badge :status="$submission->status" />
                            <h3 class="mt-3 text-lg font-black text-slate-950">{{ $submission->mission?->title }}</h3>
                            <p class="mt-1 text-sm text-slate-500">{{ $submission->user?->name }} - {{ $submission->completed_at?->format('d M Y') ?? $submission->submitted_at?->format('d M Y') ?? 'baru' }}</p>
                        </div>
                        <span class="w-fit rounded-xl bg-cyan-100 px-3 py-1 text-xs font-bold text-cyan-800">{{ $submission->progress_percent ?? 0 }}% progress</span>
                    </div>

                    <details class="mt-4 rounded-xl bg-slate-50 p-4 text-sm text-slate-700" open>
                        <summary class="cursor-pointer font-bold text-slate-950">Catatan mahasiswa</summary>
                        <p class="mt-1">{{ $submission->notes ?: $submission->content ?: 'Mahasiswa belum menulis catatan hasil.' }}</p>
                    </details>

                    <div class="mt-4 grid gap-4 lg:grid-cols-[1fr_0.9fr]">
                        <div class="rounded-xl border border-slate-200 bg-white p-4">
                            <p class="text-sm font-black text-slate-950">File hasil</p>
                            @if ($submission->attachment_url)
                                <p class="mt-2 break-all text-sm text-slate-600">{{ $fileName }}</p>
                                @if ($isImage)
                                    <img src="{{ asset('storage/'.$submission->attachment_url) }}" alt="Preview hasil {{ $submission->mission?->title }}" class="mt-4 max-h-72 w-full rounded-xl object-contain ring-1 ring-slate-200">
                                @else
                                    <div class="mt-4 rounded-xl bg-slate-50 p-5 text-sm text-slate-500">Preview tidak tersedia untuk format {{ strtoupper($extension) }}. Gunakan tombol download untuk melihat file.</div>
                                @endif
                                <a href="{{ route('submissions.download', $submission) }}" class="btn btn-primary mt-4 w-full">Download Hasil</a>
                            @else
                                <p class="mt-2 text-sm text-slate-500">Belum ada file.</p>
                            @endif
                        </div>

                        <div class="rounded-xl border border-slate-200 bg-white p-4">
                            <p class="text-sm font-black text-slate-950">Project link</p>
                            @if ($submission->project_url)
                                <p class="mt-2 break-all text-sm text-slate-600">{{ $submission->project_url }}</p>
                                <a href="{{ $submission->project_url }}" target="_blank" class="btn btn-secondary mt-4 w-full">Buka Project</a>
                            @else
                                <p class="mt-2 text-sm text-slate-500">Tidak ada link.</p>
                            @endif

                            @if ($lastReview)
                                <div class="mt-4 rounded-xl bg-slate-50 p-4">
                                    <p class="text-sm font-bold text-slate-950">Review terakhir</p>
                                    <p class="mt-1 text-sm leading-6 text-slate-600">{{ $lastReview->feedback ?: 'Belum ada catatan tambahan.' }}</p>
                                    @if ($lastReview->rating)
                                        <div class="mt-2 flex items-center gap-1 text-xl text-yellow-500" aria-label="{{ $lastReview->rating }} dari 5 bintang">
                                            @for ($star = 1; $star <= 5; $star++)
                                                <span class="{{ $star <= $lastReview->rating ? 'text-yellow-500' : 'text-slate-300' }}">&#9733;</span>
                                            @endfor
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>

                    @if (in_array($submission->status, ['approved', 'rejected'], true))
                        <div class="mt-4 rounded-xl bg-slate-50 p-4">
                            <x-dashboard.status-badge :status="$submission->status" />
                            <p class="mt-2 text-sm font-semibold text-slate-600">Review sudah selesai.</p>
                        </div>
                    @else
                        <form method="POST" action="{{ route('umkm.reviews.update', $submission) }}" class="mt-4 grid gap-4">
                            @csrf
                            <div>
                                <label class="form-label">Rating hasil</label>
                                <div class="star-rating mt-2 flex flex-wrap gap-2" data-star-rating>
                                    @for ($rating = 1; $rating <= 5; $rating++)
                                        <label class="cursor-pointer" title="{{ $rating }} bintang">
                                            <input type="radio" name="rating" value="{{ $rating }}" class="peer sr-only" @checked((int) old('rating', $lastReview?->rating ?? 5) === $rating)>
                                            <span class="star-rating__star grid h-14 w-14 place-items-center rounded-xl border border-slate-200 bg-white text-4xl font-black text-slate-300 transition hover:-translate-y-0.5 hover:border-yellow-300 hover:bg-yellow-50" data-star-value="{{ $rating }}">&#9733;</span>
                                        </label>
                                    @endfor
                                </div>
                                <p class="form-help">Pilih bintang yang paling sesuai.</p>
                            </div>
                            <div>
                                <label for="feedback-{{ $submission->id }}" class="form-label">Catatan singkat</label>
                                <textarea id="feedback-{{ $submission->id }}" name="feedback" rows="3" placeholder="Contoh: Sudah cocok. Terima kasih." class="form-input">{{ old('feedback', $lastReview?->feedback) }}</textarea>
                            </div>
                            <div class="flex flex-col gap-2 sm:flex-row sm:justify-end">
                                <button name="status" value="rejected" class="btn btn-danger">Minta Perbaikan</button>
                                <button name="status" value="approved" class="btn btn-primary">Setujui Hasil</button>
                            </div>
                        </form>
                    @endif
                </article>
            @empty
                <div class="rounded-xl bg-slate-50 p-5 text-sm text-slate-500">Belum ada hasil yang perlu dicek.</div>
            @endforelse
        </div>
        <div class="mt-5">{{ $submissions->links() }}</div>
    </x-dashboard.card>
@endsection
