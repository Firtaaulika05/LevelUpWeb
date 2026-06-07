@extends('layouts.dashboard', ['title' => $title])

@section('content')
    <x-dashboard.card title="Kelola User" subtitle="Ubah nama atau role pengguna jika diperlukan.">
        <div class="space-y-3">
            @foreach ($users as $user)
                <form method="POST" action="{{ route('admin.users.update', $user) }}" class="grid gap-3 rounded-xl border border-slate-200 p-4 md:grid-cols-[1fr_180px_190px_auto] md:items-center">
                    @csrf
                    @method('PUT')
                    <div class="min-w-0">
                        <input name="name" value="{{ $user->name }}" class="form-input mt-0">
                        <div class="mt-2 flex flex-wrap gap-2 text-xs font-bold">
                            <span class="rounded-xl bg-slate-100 px-3 py-1 text-slate-600">{{ $user->email }}</span>
                            @if ($user->role === 'masyarakat' && $user->status_verification === 'verified')
                                <span class="rounded-xl bg-emerald-50 px-3 py-1 text-emerald-700 ring-1 ring-emerald-100">UMKM Terverifikasi</span>
                            @elseif ($user->role === 'masyarakat')
                                <span class="rounded-xl bg-yellow-50 px-3 py-1 text-yellow-700 ring-1 ring-yellow-100">Verifikasi {{ ucfirst($user->status_verification ?? 'pending') }}</span>
                            @endif
                        </div>
                    </div>
                    <select name="role" class="form-input mt-0">
                        @foreach (['mahasiswa', 'masyarakat', 'admin'] as $role)
                            <option value="{{ $role }}" @selected($user->role === $role)>{{ ucfirst($role) }}</option>
                        @endforeach
                    </select>
                    <select name="status_verification" class="form-input mt-0" @disabled($user->role !== 'masyarakat')>
                        @foreach (['pending' => 'Pending', 'verified' => 'Verified', 'rejected' => 'Rejected'] as $value => $label)
                            <option value="{{ $value }}" @selected(($user->status_verification ?? 'pending') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <button class="btn btn-primary">Simpan</button>
                </form>
            @endforeach
        </div>
        <div class="mt-5">{{ $users->links() }}</div>
    </x-dashboard.card>
@endsection
