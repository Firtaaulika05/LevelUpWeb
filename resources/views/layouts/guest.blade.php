<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'LevelUp' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">
    <main class="grid min-h-screen lg:grid-cols-[1.02fr_0.98fr]">
        <section class="hidden bg-gradient-to-br from-indigo-600 via-indigo-700 to-cyan-500 p-10 text-white lg:flex lg:flex-col lg:justify-between">
            <div class="flex items-center gap-3">
                <div class="grid h-11 w-11 place-items-center rounded-xl bg-white font-black text-indigo-700 shadow-lg shadow-indigo-900/10">LU</div>
                <div>
                    <p class="text-lg font-semibold">LevelUp</p>
                    <p class="text-sm text-cyan-50">Kolaborasi UMKM dan mahasiswa</p>
                </div>
            </div>

            <div class="max-w-xl">
                <p class="mb-4 inline-flex rounded-full bg-white/15 px-4 py-2 text-sm font-semibold text-white ring-1 ring-white/20">LevelUp workspace</p>
                <h1 class="text-5xl font-black leading-tight">Tempat UMKM bertemu mahasiswa yang siap membantu kebutuhan digital.</h1>
                <p class="mt-6 text-lg leading-8 text-cyan-50">Buat mission, temukan kontribusi yang sesuai, dan pantau progress dalam satu aplikasi yang sederhana.</p>
                <div class="mt-8 grid gap-3 sm:grid-cols-3">
                    @foreach (['Mission jelas', 'Progress rapi', 'Review mudah'] as $item)
                        <div class="rounded-xl bg-white/12 p-4 text-sm font-bold text-white ring-1 ring-white/15">{{ $item }}</div>
                    @endforeach
                </div>
            </div>

            <p class="text-sm text-cyan-100">&copy; {{ date('Y') }} LevelUp. Semua hak dilindungi.</p>
        </section>

        <section class="flex min-h-screen items-center justify-center bg-slate-50 px-5 py-10">
            <div class="w-full max-w-xl">
                <div class="mb-8 flex items-center gap-3 lg:hidden">
                    <div class="grid h-11 w-11 place-items-center rounded-xl bg-indigo-600 font-black text-white shadow-lg shadow-indigo-200">LU</div>
                    <div>
                        <p class="text-lg font-semibold text-slate-950">LevelUp</p>
                        <p class="text-sm text-slate-500">Akses aplikasi</p>
                    </div>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-xl shadow-slate-200/70 sm:p-8">
                    @yield('content')
                </div>
            </div>
        </section>
    </main>
    @stack('scripts')
</body>
</html>
