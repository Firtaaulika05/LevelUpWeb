<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Dashboard LevelUp' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">
    <div class="min-h-screen lg:grid lg:grid-cols-[280px_1fr]">
        <aside class="bg-indigo-950 text-white lg:min-h-screen">
            <div class="flex items-center justify-between px-5 py-5 lg:py-6">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-white font-black text-indigo-700 shadow-lg shadow-indigo-900/20">LU</span>
                    <span>
                        <span class="block font-semibold">LevelUp</span>
                        <span class="block text-xs text-cyan-100">Ruang kerja</span>
                    </span>
                </a>
            </div>

            @php
                $sidebarItems = auth()->user()->role === 'mahasiswa'
                    ? [
                        ['label' => 'Dashboard', 'route' => 'mahasiswa.dashboard', 'active' => request()->routeIs('mahasiswa.dashboard')],
                        ['label' => 'Explore Mission', 'route' => 'missions.index', 'active' => request()->routeIs('missions.index', 'missions.show')],
                        ['label' => 'Mission Saya', 'route' => 'missions.mine', 'active' => request()->routeIs('missions.mine')],
                        ['label' => 'Portfolio', 'route' => 'portfolio.index', 'active' => request()->routeIs('portfolio.index')],
                        ['label' => 'Badge & Sertifikat', 'route' => 'achievements.index', 'active' => request()->routeIs('achievements.index')],
                        ['label' => 'Profil', 'route' => 'profile.show', 'active' => request()->routeIs('profile.show')],
                    ]
                    : (auth()->user()->role === 'masyarakat'
                    ? [
                        ['label' => 'Beranda', 'route' => 'masyarakat.dashboard', 'active' => request()->routeIs('masyarakat.dashboard')],
                        ['label' => 'Buat Bantuan', 'route' => 'umkm.missions.create', 'active' => request()->routeIs('umkm.missions.create')],
                        ['label' => 'Perlu Diperbaiki', 'route' => 'umkm.missions.rejected', 'active' => request()->routeIs('umkm.missions.rejected', 'umkm.missions.edit')],
                        ['label' => 'Progress', 'route' => 'umkm.progress', 'active' => request()->routeIs('umkm.progress')],
                        ['label' => 'Riwayat', 'route' => 'umkm.history', 'active' => request()->routeIs('umkm.history')],
                        ['label' => 'Review Hasil', 'route' => 'umkm.reviews', 'active' => request()->routeIs('umkm.reviews')],
                        ['label' => 'Profil', 'route' => 'profile.show', 'active' => request()->routeIs('profile.show')],
                    ]
                    : [
                        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => request()->routeIs('admin.dashboard')],
                        ['label' => 'Validasi Mission', 'route' => 'admin.missions.validation', 'active' => request()->routeIs('admin.missions.validation', 'missions.edit')],
                        ['label' => 'Kelola Kategori', 'route' => 'admin.categories', 'active' => request()->routeIs('admin.categories')],
                        ['label' => 'Monitoring Mission', 'route' => 'admin.monitoring', 'active' => request()->routeIs('admin.monitoring')],
                        ['label' => 'Kelola User', 'route' => 'admin.users', 'active' => request()->routeIs('admin.users')],
                        ['label' => 'Profil', 'route' => 'profile.show', 'active' => request()->routeIs('profile.show')],
                    ]);
            @endphp

            <nav class="flex gap-2 overflow-x-auto px-5 pb-5 lg:flex lg:flex-col lg:gap-2 lg:overflow-visible">
                @foreach ($sidebarItems as $item)
                    @php
                        $href = is_array($item['route'])
                            ? route($item['route'][0], $item['route'][1])
                            : route($item['route']);
                    @endphp
                    <a href="{{ $href }}" class="inline-flex min-h-12 w-full items-center whitespace-nowrap rounded-xl px-4 py-3 text-sm font-bold transition {{ $item['active'] ? 'bg-cyan-300 text-indigo-950 shadow-lg shadow-cyan-950/10' : 'text-indigo-100 hover:bg-white/10 hover:text-white' }}">
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>
        </aside>

        <div class="flex min-h-screen flex-col">
            <header class="border-b border-slate-200 bg-white/95 backdrop-blur">
                <div class="flex flex-col gap-4 px-5 py-4 sm:flex-row sm:items-center sm:justify-between lg:px-8">
                    <div>
                        <p class="text-sm font-medium text-cyan-700">LevelUp Dashboard</p>
                        <h1 class="text-2xl font-bold text-slate-950">{{ $title ?? 'Dashboard' }}</h1>
                    </div>

                    @php
                        $notifications = auth()->user()->levelUpNotifications()
                            ->latest()
                            ->limit(15)
                            ->get()
                            ->unique(fn ($notification) => $notification->dedupe_key ?: $notification->type.'|'.$notification->title.'|'.$notification->body)
                            ->take(5);
                        $unreadCount = auth()->user()->levelUpNotifications()
                            ->whereNull('read_at')
                            ->get()
                            ->unique(fn ($notification) => $notification->dedupe_key ?: $notification->type.'|'.$notification->title.'|'.$notification->body)
                            ->count();
                    @endphp

                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                        <details class="relative">
                            <summary class="btn btn-secondary cursor-pointer list-none">
                                Notifikasi
                                @if ($unreadCount > 0)
                                    <span class="ml-2 rounded-full bg-yellow-200 px-2 py-0.5 text-xs text-indigo-950">{{ $unreadCount }}</span>
                                @endif
                            </summary>
                            <div class="absolute right-0 z-50 mt-2 w-[min(20rem,calc(100vw-2.5rem))] rounded-xl border border-slate-200 bg-white p-3 shadow-2xl shadow-slate-300/60">
                                <div class="flex items-center justify-between gap-3 border-b border-slate-100 pb-2">
                                    <p class="text-sm font-black text-slate-950">Notifikasi</p>
                                    <form method="POST" action="{{ route('notifications.readAll') }}">
                                        @csrf
                                        <button class="text-xs font-bold text-cyan-700 transition hover:text-cyan-900">Tandai dibaca</button>
                                    </form>
                                </div>
                                <div class="mt-2 space-y-2">
                                    @forelse ($notifications as $notification)
                                        <div class="rounded-xl {{ $notification->read_at ? 'bg-slate-50' : 'bg-cyan-50' }} p-3">
                                            <p class="text-sm font-bold text-slate-950">{{ $notification->title }}</p>
                                            <p class="mt-1 text-xs leading-5 text-slate-500">{{ $notification->body }}</p>
                                        </div>
                                    @empty
                                        <p class="rounded-xl bg-slate-50 p-3 text-sm text-slate-500">Belum ada notifikasi.</p>
                                    @endforelse
                                </div>
                            </div>
                        </details>

                    <div class="flex items-center justify-between gap-4 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-slate-950">{{ auth()->user()->name }}</p>
                            <p class="truncate text-xs text-slate-500">{{ auth()->user()->email }}</p>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-accent min-h-10 px-4 py-2">
                                Logout
                            </button>
                        </form>
                    </div>
                    </div>
                </div>
            </header>

            <main class="mx-auto w-full max-w-[1440px] flex-1 px-5 py-7 sm:py-9 lg:px-10">
                @if (session('status'))
                    <x-dashboard.alert class="mb-5">{{ session('status') }}</x-dashboard.alert>
                @endif
                @if ($errors->any())
                    <x-dashboard.alert type="error" class="mb-5">{{ $errors->first() }}</x-dashboard.alert>
                @endif
                @yield('content')
            </main>

            <footer class="border-t border-slate-200 bg-white px-5 py-6 text-sm text-slate-500 lg:px-8">
                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <div>
                        <p class="font-bold text-slate-900">LevelUp</p>
                        <p class="mt-1 max-w-xl">Platform kolaborasi UMKM dan mahasiswa untuk mission digital yang terarah.</p>
                    </div>
                    <div class="flex flex-wrap gap-4 font-semibold">
                        <a href="{{ route('dashboard') }}" class="hover:text-indigo-700">Dashboard</a>
                        <a href="mailto:hello@levelup.id" class="hover:text-indigo-700">hello@levelup.id</a>
                        <span>&copy; {{ date('Y') }} LevelUp</span>
                    </div>
                </div>
            </footer>
        </div>
    </div>
</body>
</html>
