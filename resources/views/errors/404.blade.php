<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Halaman Tidak Ditemukan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="grid min-h-screen place-items-center bg-slate-100 px-5 font-sans">
    <main class="max-w-lg rounded-xl bg-white p-8 text-center shadow-xl shadow-slate-200">
        <p class="text-sm font-black text-cyan-700">404</p>
        <h1 class="mt-3 text-3xl font-black text-slate-950">Halaman tidak ditemukan</h1>
        <p class="mt-3 text-sm leading-7 text-slate-500">Link yang dibuka tidak tersedia atau sudah dipindahkan.</p>
        <a href="{{ route('home') }}" class="btn btn-primary mt-6">Kembali ke Home</a>
    </main>
</body>
</html>
