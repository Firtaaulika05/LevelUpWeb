@extends('layouts.dashboard', ['title' => $title])

@section('content')
    <x-dashboard.card title="Kelola Kategori" subtitle="Kategori dipakai untuk filter mission, badge visual, dan portfolio.">
        <form method="POST" action="{{ route('admin.categories.store') }}" class="mb-6 grid gap-3 lg:grid-cols-[1fr_1.2fr_90px_120px_120px_auto] lg:items-end">
            @csrf
            <div>
                <label class="form-label">Nama</label>
                <input name="name" placeholder="Design" class="form-input">
            </div>
            <div>
                <label class="form-label">Deskripsi</label>
                <input name="description" placeholder="Deskripsi singkat" class="form-input">
            </div>
            <div>
                <label class="form-label">Icon</label>
                <input name="icon" placeholder="DS" maxlength="12" class="form-input">
            </div>
            <div>
                <label class="form-label">Badge</label>
                <input name="badge_color" type="color" value="#f1f5f9" class="form-input h-[46px] p-2">
            </div>
            <div>
                <label class="form-label">Text</label>
                <input name="text_color" type="color" value="#334155" class="form-input h-[46px] p-2">
            </div>
            <button class="btn btn-primary">Tambah</button>
        </form>
        <div class="space-y-3">
            @foreach ($categories as $category)
                <div class="rounded-xl border border-slate-200 p-4">
                    <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="grid gap-3 xl:grid-cols-[1fr_1.3fr_90px_120px_120px_auto_auto] xl:items-end">
                        @csrf
                        @method('PUT')
                        <div>
                            <label class="form-label">Nama</label>
                            <input name="name" value="{{ $category->name }}" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Deskripsi</label>
                            <input name="description" value="{{ $category->description }}" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Icon</label>
                            <input name="icon" value="{{ $category->icon }}" maxlength="12" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Badge</label>
                            <input name="badge_color" type="color" value="{{ $category->badge_color ?? '#f1f5f9' }}" class="form-input h-[46px] p-2">
                        </div>
                        <div>
                            <label class="form-label">Text</label>
                            <input name="text_color" type="color" value="{{ $category->text_color ?? '#334155' }}" class="form-input h-[46px] p-2">
                        </div>
                        <div class="flex items-center gap-3">
                            <x-dashboard.category-badge :category="$category" />
                            <span class="text-xs font-semibold text-slate-500">{{ $category->missions_count }} mission</span>
                        </div>
                        <button class="btn bg-cyan-100 text-cyan-800 hover:bg-cyan-200">Update</button>
                    </form>
                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="mt-2">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger min-h-10 px-4 py-2">Hapus</button>
                    </form>
                </div>
            @endforeach
        </div>
        <div class="mt-5">{{ $categories->links() }}</div>
    </x-dashboard.card>
@endsection
