@extends('layouts.dashboard', ['title' => $title])

@section('content')
    <x-dashboard.card title="Kelola Badge" subtitle="Badge otomatis tetap aktif, admin juga bisa menambah badge custom.">
        <form method="POST" action="{{ route('admin.badges.store') }}" class="mb-5 grid gap-3 md:grid-cols-4">
            @csrf
            <input name="name" placeholder="Nama badge" class="form-input mt-0">
            <input name="slug" placeholder="slug-badge" class="form-input mt-0">
            <input name="required_points" type="number" value="1" class="form-input mt-0">
            <button class="btn btn-primary">Tambah Badge</button>
        </form>
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($badges as $badge)
                <article class="rounded-xl border border-slate-200 p-5">
                    <form method="POST" action="{{ route('admin.badges.update', $badge) }}" class="grid gap-3">
                        @csrf
                        @method('PUT')
                        <input name="name" value="{{ $badge->name }}" class="form-input mt-0">
                        <input name="description" value="{{ $badge->description }}" class="form-input mt-0">
                        <input name="required_points" type="number" value="{{ $badge->required_points }}" class="form-input mt-0">
                        <button class="btn bg-cyan-100 text-cyan-800 hover:bg-cyan-200">Update</button>
                    </form>
                    <form method="POST" action="{{ route('admin.badges.destroy', $badge) }}" class="mt-3">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger min-h-10 px-4 py-2">Hapus</button>
                    </form>
                </article>
            @empty
                <x-dashboard.empty-state class="md:col-span-2 xl:col-span-3" title="Belum ada badge" message="Badge otomatis akan muncul setelah mahasiswa menyelesaikan mission." />
            @endforelse
        </div>
        <div class="mt-5">{{ $badges->links() }}</div>
    </x-dashboard.card>
@endsection
