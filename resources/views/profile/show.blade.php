@extends('layouts.dashboard', ['title' => $title])

@section('content')
    <x-dashboard.card title="Profil" subtitle="Informasi akun dan role aktif di LevelUp.">
        <div class="grid gap-4 md:grid-cols-3">
            <div class="rounded-xl bg-slate-50 p-5">
                <p class="text-sm font-semibold text-slate-500">Nama</p>
                <p class="mt-2 text-lg font-black text-slate-950">{{ auth()->user()->name }}</p>
            </div>
            <div class="rounded-xl bg-slate-50 p-5">
                <p class="text-sm font-semibold text-slate-500">Email</p>
                <p class="mt-2 break-all text-lg font-black text-slate-950">{{ auth()->user()->email }}</p>
            </div>
            <div class="rounded-xl bg-slate-50 p-5">
                <p class="text-sm font-semibold text-slate-500">Role</p>
                <div class="mt-2 flex flex-wrap items-center gap-2">
                    <p class="text-lg font-black text-slate-950">{{ ucfirst(auth()->user()->role) }}</p>
                    @if (auth()->user()->role === 'masyarakat' && auth()->user()->status_verification === 'verified')
                        <span class="rounded-xl bg-emerald-50 px-3 py-1 text-xs font-black text-emerald-700 ring-1 ring-emerald-100">UMKM Terverifikasi</span>
                    @endif
                </div>
            </div>
        </div>

        @if (auth()->user()->role === 'masyarakat')
            <div class="mt-5 grid gap-4 md:grid-cols-4">
                <div class="rounded-xl bg-cyan-50 p-5 ring-1 ring-cyan-100">
                    <p class="text-sm font-semibold text-cyan-700">Status UMKM</p>
                    <p class="mt-2 text-lg font-black text-slate-950">{{ ucfirst(auth()->user()->status_verification ?? 'pending') }}</p>
                </div>
                <div class="rounded-xl bg-slate-50 p-5">
                    <p class="text-sm font-semibold text-slate-500">NIB</p>
                    <p class="mt-2 break-all text-lg font-black text-slate-950">{{ auth()->user()->nib ?? '-' }}</p>
                </div>
                <div class="rounded-xl bg-slate-50 p-5">
                    <p class="text-sm font-semibold text-slate-500">Kota/Kabupaten</p>
                    <p class="mt-2 text-lg font-black text-slate-950">{{ auth()->user()->city ?? '-' }}</p>
                </div>
                <div class="rounded-xl bg-slate-50 p-5">
                    <p class="text-sm font-semibold text-slate-500">Kecamatan</p>
                    <p class="mt-2 text-lg font-black text-slate-950">{{ auth()->user()->district ?? '-' }}</p>
                </div>
            </div>
        @endif
    </x-dashboard.card>
@endsection
