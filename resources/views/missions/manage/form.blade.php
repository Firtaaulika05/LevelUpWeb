@extends('layouts.dashboard', ['title' => $title])

@section('content')
    <x-dashboard.card :title="$title" subtitle="Isi data mission dengan lengkap agar tampil baik di Explore Mission.">
        <form method="POST" action="{{ $action }}" class="grid gap-5">
            @csrf
            @if ($method !== 'POST')
                @method($method)
            @endif

            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label for="title" class="form-label">Judul</label>
                    <input id="title" name="title" value="{{ old('title', $mission->title) }}" required class="form-input">
                    @error('title') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="umkm_name" class="form-label">Nama UMKM</label>
                    <input id="umkm_name" name="umkm_name" value="{{ old('umkm_name', $mission->umkm_name) }}" required class="form-input">
                    @error('umkm_name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="description" class="form-label">Deskripsi</label>
                <textarea id="description" name="description" rows="5" required class="form-input">{{ old('description', $mission->description) }}</textarea>
                @error('description') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-5">
                <div>
                    <label for="category_id" class="form-label">Kategori</label>
                    <select id="category_id" name="category_id" required class="form-input">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((int) old('category_id', $mission->category_id) === $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="difficulty" class="form-label">Level</label>
                    <select id="difficulty" name="difficulty" required class="form-input" data-difficulty-points>
                        @foreach (['mudah', 'sedang', 'sulit'] as $difficulty)
                            <option value="{{ $difficulty }}" @selected(old('difficulty', $mission->difficulty ?: 'mudah') === $difficulty)>{{ ucfirst($difficulty) }}</option>
                        @endforeach
                    </select>
                    @error('difficulty') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" required class="form-input">
                        @foreach (['draft' => 'Pending', 'published' => 'Open', 'archived' => 'Rejected'] as $status => $label)
                            <option value="{{ $status }}" @selected(old('status', $mission->status ?: 'published') === $status)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('status') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="complexity_level" class="form-label">Kompleksitas</label>
                    <select id="complexity_level" name="complexity_level" class="form-input">
                        @foreach (['basic', 'medium', 'advanced'] as $level)
                            <option value="{{ $level }}" @selected(old('complexity_level', $mission->complexity_level ?: 'basic') === $level)>{{ ucfirst($level) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="points" class="form-label">Poin</label>
                    <div class="form-input bg-slate-50 font-black text-indigo-800" data-points-preview>{{ old('points', $mission->points ?: 50) }} XP</div>
                    <p class="form-help">XP otomatis mengikuti difficulty.</p>
                </div>
            </div>

            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label for="starts_at" class="form-label">Mulai</label>
                    <input id="starts_at" name="starts_at" type="datetime-local" value="{{ old('starts_at', $mission->starts_at?->format('Y-m-d\\TH:i')) }}" class="form-input">
                    @error('starts_at') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="ends_at" class="form-label">Deadline</label>
                    <input id="ends_at" name="ends_at" type="datetime-local" value="{{ old('ends_at', $mission->ends_at?->format('Y-m-d\\TH:i')) }}" class="form-input">
                    @error('ends_at') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">
                <a href="{{ $cancelRoute ?? route('admin.missions.validation') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Mission</button>
            </div>
        </form>
    </x-dashboard.card>
@endsection
