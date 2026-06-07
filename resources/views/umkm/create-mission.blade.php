@extends('layouts.dashboard', ['title' => $title])

@section('content')
    <x-dashboard.card :title="$title" subtitle="Isi pelan-pelan. Gunakan bahasa sehari-hari.">
        @if (($mission->status ?? null) === 'archived' && $mission->rejection_reason)
            <div class="mb-5 rounded-xl bg-red-50 p-5 text-sm leading-7 text-red-700 ring-1 ring-red-100">
                <p class="font-black">Catatan admin</p>
                <p class="mt-1">{{ $mission->rejection_reason }}</p>
            </div>
        @endif

        <form method="POST" action="{{ $action }}" class="grid gap-5">
            @csrf
            @if (($method ?? 'POST') !== 'POST')
                @method($method)
            @endif

            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label for="umkm_name" class="form-label">Nama UMKM</label>
                    <input id="umkm_name" name="umkm_name" value="{{ old('umkm_name', $mission->umkm_name ?: auth()->user()->name) }}" placeholder="Contoh: Dapur Rasa Kencana" required class="form-input">
                    <p class="form-help">Nama usaha Anda.</p>
                    @error('umkm_name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="title" class="form-label">Bantuan yang dibutuhkan</label>
                    <input id="title" name="title" value="{{ old('title', $mission->title) }}" placeholder="Contoh: Butuh logo untuk usaha minuman" required class="form-input">
                    <p class="form-help">Tulis singkat.</p>
                    @error('title') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="description" class="form-label">Ceritakan kebutuhan</label>
                <textarea id="description" name="description" rows="6" placeholder="Contoh: Kami butuh logo sederhana untuk usaha minuman. Logo akan dipakai di kemasan, banner kecil, dan Instagram. Warna usaha kami dominan hijau dan putih." required class="form-input">{{ old('description', $mission->description) }}</textarea>
                <p class="form-help">Sebutkan hasil yang diinginkan dan contoh yang disukai.</p>
                @error('description') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
                <div>
                    <label for="category_id" class="form-label">Kategori</label>
                    <select id="category_id" name="category_id" required class="form-input">
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((int) old('category_id', $mission->category_id) === $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    <p class="form-help">Pilih yang paling cocok.</p>
                </div>
                <div>
                    <label for="difficulty" class="form-label">Tingkat kesulitan</label>
                    <select id="difficulty" name="difficulty" required class="form-input" data-difficulty-points>
                        @foreach (['mudah', 'sedang', 'sulit'] as $difficulty)
                            <option value="{{ $difficulty }}" @selected(old('difficulty', $mission->difficulty ?: 'mudah') === $difficulty)>{{ ucfirst($difficulty) }}</option>
                        @endforeach
                    </select>
                    <p class="form-help">Pilih sesuai perkiraan.</p>
                </div>
                <div>
                    <label class="form-label">Reward XP</label>
                    <div class="form-input bg-slate-50 font-black text-indigo-800" data-points-preview>{{ old('points', $mission->points ?: 50) }} XP</div>
                    <p class="form-help">Terisi otomatis.</p>
                </div>
                <div>
                    <label for="ends_at" class="form-label">Batas waktu</label>
                    <input id="ends_at" name="ends_at" type="datetime-local" value="{{ old('ends_at', $mission->ends_at?->format('Y-m-d\\TH:i')) }}" min="{{ now()->format('Y-m-d\\TH:i') }}" placeholder="Pilih tanggal dan jam" class="form-input">
                    <p class="form-help">Boleh dikosongkan.</p>
                </div>
            </div>

            <details class="rounded-xl bg-yellow-50 p-5 text-sm text-slate-700 ring-1 ring-yellow-100">
                <summary class="cursor-pointer font-black text-slate-950">Lihat contoh</summary>
                <p class="mt-2 leading-7">Saya butuh logo untuk usaha minuman. Logo akan dipakai di kemasan cup dan feed Instagram. Saya suka desain sederhana, mudah dibaca, dan cocok untuk target anak muda.</p>
            </details>

            <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">
                <a href="{{ $cancelRoute }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
            </div>
        </form>
    </x-dashboard.card>
@endsection
