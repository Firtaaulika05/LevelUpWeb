<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LevelUp - Kolaborasi UMKM dan Mahasiswa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 font-sans text-slate-900 antialiased">
    <header class="sticky top-0 z-50 border-b border-white/70 bg-white/90 backdrop-blur">
        <nav class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-5 py-4 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-indigo-600 font-black text-white shadow-lg shadow-indigo-200">LU</span>
                <span>
                    <span class="block text-lg font-black text-slate-950">LevelUp</span>
                    <span class="block text-xs font-semibold text-cyan-700">Kolaborasi UMKM dan mahasiswa</span>
                </span>
            </a>

            <div class="hidden items-center gap-7 text-sm font-bold text-slate-600 lg:flex">
                <a href="#tentang" class="transition hover:text-indigo-700">Tentang</a>
                <a href="#benefit" class="transition hover:text-indigo-700">Benefit Platform</a>
                <a href="#edukasi-umkm" class="transition hover:text-indigo-700">Edukasi UMKM</a>
                <a href="#kontak" class="transition hover:text-indigo-700">Kontak</a>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('login') }}" class="btn btn-secondary min-h-10 px-4 py-2">Login</a>
                <a href="{{ route('register') }}" class="btn btn-primary min-h-10 px-4 py-2">Register</a>
            </div>
        </nav>
        <div class="border-t border-slate-100 px-5 py-3 lg:hidden">
            <div class="mx-auto flex max-w-7xl gap-2 overflow-x-auto text-sm font-bold text-slate-600">
                <a href="#tentang" class="whitespace-nowrap rounded-xl bg-indigo-50 px-3 py-2 text-indigo-700">Tentang</a>
                <a href="#benefit" class="whitespace-nowrap rounded-xl px-3 py-2 hover:bg-slate-100">Benefit</a>
                <a href="#edukasi-umkm" class="whitespace-nowrap rounded-xl px-3 py-2 hover:bg-slate-100">Edukasi UMKM</a>
                <a href="#kontak" class="whitespace-nowrap rounded-xl px-3 py-2 hover:bg-slate-100">Kontak</a>
            </div>
        </div>
    </header>

    <main>
        <section class="bg-white">
            <div class="mx-auto grid min-h-[calc(100vh-76px)] max-w-7xl items-center gap-10 px-5 py-14 lg:grid-cols-[1.02fr_0.98fr] lg:px-8">
                <div class="animate-float-up">
                    <p class="inline-flex rounded-full bg-yellow-100 px-4 py-2 text-sm font-bold text-indigo-900">Platform mission untuk tumbuh bersama</p>
                    <h1 class="mt-6 max-w-3xl text-4xl font-black leading-tight text-slate-950 sm:text-5xl lg:text-6xl">Kolaborasi Mahasiswa dan UMKM untuk Tumbuh Bersama di Era Digital</h1>
                    <p class="mt-6 max-w-2xl text-base leading-8 text-slate-600 sm:text-lg">LevelUp mempertemukan UMKM yang butuh bantuan desain, media sosial, website sederhana, dan ide branding dengan mahasiswa yang ingin membangun pengalaman nyata.</p>
                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                        <a href="{{ route('register') }}" class="btn btn-primary">Mulai Kolaborasi</a>
                        <a href="{{ route('login') }}" class="btn btn-secondary">Masuk ke Akun</a>
                    </div>
                </div>

                <div class="animate-float-up rounded-xl border border-slate-200 bg-slate-50 p-4 shadow-2xl shadow-cyan-100/70 [animation-delay:120ms]">
                    <div class="rounded-xl bg-white p-5 shadow-sm">
                        <div class="flex flex-col gap-3 border-b border-slate-100 pb-4 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="text-sm font-black text-slate-950">Mission UMKM</p>
                                <p class="text-xs text-slate-500">Contoh alur kolaborasi</p>
                            </div>
                            <span class="category-badge bg-indigo-50 text-indigo-700 ring-1 ring-indigo-100">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                                Design
                            </span>
                        </div>
                        <div class="mt-5 space-y-4">
                            <div>
                                <h2 class="text-xl font-black text-slate-950">Logo dan feed Instagram untuk usaha minuman</h2>
                                <p class="mt-2 text-sm leading-6 text-slate-600">UMKM menjelaskan kebutuhan dengan bahasa sederhana. Mahasiswa memilih mission, mengerjakan, lalu mengirim hasil untuk direview.</p>
                            </div>
                            <div class="grid gap-3 sm:grid-cols-3">
                                <div class="soft-panel">
                                    <p class="text-xs font-bold text-slate-500">Untuk UMKM</p>
                                    <p class="mt-1 font-black text-indigo-700">Bantuan kreatif</p>
                                </div>
                                <div class="soft-panel">
                                    <p class="text-xs font-bold text-slate-500">Untuk Mahasiswa</p>
                                    <p class="mt-1 font-black text-cyan-700">Portfolio nyata</p>
                                </div>
                                <div class="soft-panel">
                                    <p class="text-xs font-bold text-slate-500">Reward</p>
                                    <p class="mt-1 font-black text-emerald-700">XP & badge</p>
                                </div>
                            </div>
                            <div class="rounded-xl bg-gradient-to-r from-indigo-600 to-cyan-500 p-5 text-white">
                                <div class="flex items-center justify-between gap-4">
                                    <p class="text-sm font-bold text-cyan-50">Progress mission</p>
                                    <p class="text-sm font-black">70%</p>
                                </div>
                                <div class="mt-4 h-3 rounded-full bg-white/20">
                                    <div class="h-3 w-[70%] rounded-full bg-yellow-300"></div>
                                </div>
                                <p class="mt-3 text-xs font-semibold text-cyan-50">UMKM bisa memantau perkembangan tanpa istilah teknis yang membingungkan.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="tentang" class="mx-auto max-w-7xl px-5 py-16 lg:px-8">
            <div class="grid gap-8 lg:grid-cols-[0.85fr_1.15fr]">
                <div>
                    <p class="text-sm font-black uppercase tracking-wide text-cyan-700">Tentang LevelUp</p>
                    <h2 class="mt-3 text-3xl font-black text-slate-950 sm:text-4xl">Satu tempat untuk mempertemukan kebutuhan UMKM dan skill mahasiswa.</h2>
                </div>
                <div class="surface-card text-sm leading-7 text-slate-600 sm:text-base">
                    LevelUp adalah platform kolaborasi yang membantu UMKM memulai digitalisasi usaha melalui mission yang mudah ditulis dan dipantau. Di sisi lain, mahasiswa mendapatkan pengalaman nyata, portfolio, XP, badge, dan sertifikat kontribusi dari pekerjaan yang mereka selesaikan.
                </div>
            </div>
        </section>

        <section id="benefit" class="bg-gradient-to-b from-indigo-50 via-white to-cyan-50 py-24">
            <div class="mx-auto max-w-7xl px-5 lg:px-8">
                <div class="mx-auto max-w-3xl text-center">
                    <p class="text-sm font-black uppercase tracking-wide text-cyan-700">Benefit Platform</p>
                    <h2 class="mt-3 text-3xl font-black text-slate-950 sm:text-4xl">Nilai kolaborasi yang jelas untuk UMKM dan mahasiswa.</h2>
                    <p class="mt-5 text-sm leading-7 text-slate-600 sm:text-base">LevelUp dibuat agar UMKM awam bisa mulai digitalisasi dengan bahasa sederhana, sementara mahasiswa mendapat pengalaman proyek yang nyata dan terukur.</p>
                </div>

                @php
                    $umkmBenefits = [
                        ['Bantuan desain', 'Logo, poster, banner, kemasan, dan materi promosi dibuat lebih rapi.'],
                        ['Branding usaha', 'Pesan, tampilan, dan arah komunikasi brand dibantu agar lebih konsisten.'],
                        ['Digitalisasi usaha', 'UMKM bisa mulai dari kebutuhan sederhana tanpa istilah teknis yang rumit.'],
                        ['Media sosial', 'Ide konten, caption, dan visual lebih siap untuk Instagram atau kanal usaha lain.'],
                        ['Legalitas & edukasi', 'UMKM diarahkan memahami NIB, lokasi usaha, dan kesiapan data usaha.'],
                    ];

                    $studentBenefits = [
                        ['Portofolio nyata', 'Hasil mission menjadi bukti kemampuan yang konkret dan relevan.'],
                        ['XP & badge', 'Kontribusi tercatat sebagai progres skill di dalam LevelUp.'],
                        ['Pengalaman proyek', 'Mahasiswa belajar brief, deadline, revisi, dan komunikasi dengan pemilik usaha.'],
                        ['Kontribusi sosial', 'Skill digital mahasiswa membantu UMKM lokal bergerak lebih maju.'],
                        ['Sertifikat kontribusi', 'Mission yang selesai dapat mendukung rekam jejak pembelajaran.'],
                    ];
                @endphp

                <div class="mt-14 grid gap-8 lg:grid-cols-2">
                    <div class="rounded-xl border border-white/70 bg-white/70 p-5 shadow-xl shadow-indigo-100/60 backdrop-blur sm:p-7">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <p class="text-xs font-black uppercase tracking-wide text-indigo-700">Untuk pemilik usaha</p>
                                <h3 class="mt-2 text-2xl font-black text-slate-950">Benefit untuk UMKM</h3>
                            </div>
                            <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-indigo-600 font-black text-white shadow-lg shadow-indigo-200">UM</span>
                        </div>
                        <div class="mt-7 grid gap-5">
                            @foreach ($umkmBenefits as $benefit)
                                <article class="group rounded-xl border border-indigo-100 bg-white p-5 shadow-sm shadow-indigo-100/60 transition hover:-translate-y-1 hover:border-indigo-200 hover:shadow-xl hover:shadow-indigo-100">
                                    <div class="flex gap-4">
                                        <div class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-indigo-50 text-indigo-700 transition group-hover:bg-indigo-600 group-hover:text-white">
                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 3v18"/><path d="m17 8-5-5-5 5"/><path d="M5 21h14"/></svg>
                                        </div>
                                        <div>
                                            <h4 class="text-base font-black text-slate-950">{{ $benefit[0] }}</h4>
                                            <p class="mt-2 text-sm leading-7 text-slate-600">{{ $benefit[1] }}</p>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>

                    <div class="rounded-xl border border-white/70 bg-white/70 p-5 shadow-xl shadow-cyan-100/60 backdrop-blur sm:p-7">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <p class="text-xs font-black uppercase tracking-wide text-cyan-700">Untuk kontributor muda</p>
                                <h3 class="mt-2 text-2xl font-black text-slate-950">Benefit untuk Mahasiswa</h3>
                            </div>
                            <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-cyan-600 font-black text-white shadow-lg shadow-cyan-200">MH</span>
                        </div>
                        <div class="mt-7 grid gap-5">
                            @foreach ($studentBenefits as $benefit)
                                <article class="group rounded-xl border border-cyan-100 bg-white p-5 shadow-sm shadow-cyan-100/60 transition hover:-translate-y-1 hover:border-cyan-200 hover:shadow-xl hover:shadow-cyan-100">
                                    <div class="flex gap-4">
                                        <div class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-cyan-50 text-cyan-700 transition group-hover:bg-cyan-600 group-hover:text-white">
                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 2 15 8l6 .9-4.5 4.4 1.1 6.2L12 16.5 6.4 19.5l1.1-6.2L3 8.9 9 8z"/></svg>
                                        </div>
                                        <div>
                                            <h4 class="text-base font-black text-slate-950">{{ $benefit[0] }}</h4>
                                            <p class="mt-2 text-sm leading-7 text-slate-600">{{ $benefit[1] }}</p>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="edukasi-umkm" class="mx-auto max-w-7xl scroll-mt-24 px-5 py-24 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-[0.82fr_1.18fr] lg:items-center">
                <div>
                    <p class="text-sm font-black uppercase tracking-wide text-cyan-700">Edukasi UMKM</p>
                    <h2 class="mt-3 text-3xl font-black text-slate-950 sm:text-4xl">Belum memiliki NIB? LevelUp membantu UMKM memahami proses legalitas usaha secara digital.</h2>
                    <p class="mt-5 text-sm leading-7 text-slate-600 sm:text-base">Panduan resmi dan mudah dipahami untuk membantu UMKM membuat NIB dan legalitas usaha secara online.</p>
                    <div class="mt-5 flex flex-wrap gap-2">
                        <span class="inline-flex rounded-xl bg-indigo-50 px-3 py-1.5 text-xs font-black text-indigo-700 ring-1 ring-indigo-100">Tutorial UMKM</span>
                        <span class="inline-flex rounded-xl bg-cyan-50 px-3 py-1.5 text-xs font-black text-cyan-700 ring-1 ring-cyan-100">Edukasi Digital</span>
                        @if ($tutorialVideo['is_live'] ?? false)
                            <span class="inline-flex rounded-xl bg-emerald-50 px-3 py-1.5 text-xs font-black text-emerald-700 ring-1 ring-emerald-100">YouTube Data API</span>
                        @endif
                    </div>
                </div>

                <article class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-2xl shadow-cyan-100/70 transition hover:-translate-y-1 hover:shadow-cyan-200/80">
                    <div class="relative aspect-video overflow-hidden bg-slate-100">
                        <img src="{{ $tutorialVideo['thumbnail'] }}" alt="Thumbnail tutorial {{ $tutorialVideo['title'] }}" class="h-full w-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/55 via-transparent to-transparent"></div>
                        <div class="absolute bottom-4 left-4 right-4 flex items-end justify-between gap-4">
                            <div>
                                <p class="text-xs font-black uppercase tracking-wide text-cyan-100">Video tutorial</p>
                                <p class="mt-1 text-lg font-black text-white">{{ $tutorialVideo['title'] }}</p>
                            </div>
                            <span class="grid h-12 w-12 shrink-0 place-items-center rounded-full bg-white text-indigo-700 shadow-lg">
                                <svg class="ml-0.5 h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
                            </span>
                        </div>
                    </div>

                    <div class="p-6 sm:p-7">
                        <div class="flex flex-wrap gap-2">
                            <span class="inline-flex rounded-xl bg-indigo-50 px-3 py-1.5 text-xs font-black text-indigo-700 ring-1 ring-indigo-100">Tutorial UMKM</span>
                            <span class="inline-flex rounded-xl bg-cyan-50 px-3 py-1.5 text-xs font-black text-cyan-700 ring-1 ring-cyan-100">Edukasi Digital</span>
                        </div>
                        <h3 class="mt-5 text-2xl font-black text-slate-950">{{ $tutorialVideo['title'] }}</h3>
                        <p class="mt-2 text-sm font-black text-cyan-700">{{ $tutorialVideo['channel'] }}</p>
                        <p class="mt-4 text-sm leading-7 text-slate-600">Panduan resmi dan mudah dipahami untuk membantu UMKM membuat NIB dan legalitas usaha secara online.</p>
                        <a href="{{ $tutorialVideo['url'] }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary mt-6 w-full sm:w-auto">Tonton Tutorial</a>
                    </div>
                </article>
            </div>
        </section>

        <section class="px-5 pb-16 lg:px-8">
            <div class="mx-auto max-w-7xl rounded-xl bg-gradient-to-r from-indigo-600 to-cyan-500 p-8 text-white shadow-xl shadow-indigo-200 lg:p-10">
                <h2 class="text-3xl font-black">Mulai mission pertama Anda.</h2>
                <p class="mt-3 max-w-2xl text-sm leading-7 text-cyan-50">UMKM bisa menulis kebutuhan dengan bahasa sederhana. Mahasiswa bisa memilih mission yang cocok untuk skill dan portfolio.</p>
                <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('register') }}" class="btn btn-accent">Register</a>
                    <a href="{{ route('login') }}" class="btn border border-white/25 bg-white/10 text-white hover:bg-white/20">Login</a>
                </div>
            </div>
        </section>
    </main>

    <footer id="kontak" class="border-t border-slate-200 bg-white px-5 py-10 lg:px-8">
        <div class="mx-auto grid max-w-7xl gap-8 md:grid-cols-[1.2fr_0.8fr_0.8fr]">
            <div>
                <div class="flex items-center gap-3">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-indigo-600 font-black text-white">LU</span>
                    <span class="font-black text-slate-950">LevelUp</span>
                </div>
                <p class="mt-4 max-w-md text-sm leading-7 text-slate-600">Platform kolaborasi UMKM dan mahasiswa untuk mission digital yang jelas, terukur, dan mudah dikelola.</p>
                <p class="mt-4 text-sm text-slate-500">&copy; {{ date('Y') }} LevelUp. Semua hak dilindungi.</p>
            </div>
            <div>
                <p class="font-black text-slate-950">Navigasi</p>
                <div class="mt-4 grid gap-3 text-sm font-semibold text-slate-600">
                    <a href="#tentang" class="hover:text-indigo-700">Tentang</a>
                    <a href="#benefit" class="hover:text-indigo-700">Benefit Platform</a>
                    <a href="#edukasi-umkm" class="hover:text-indigo-700">Edukasi UMKM</a>
                </div>
            </div>
            <div>
                <p class="font-black text-slate-950">Kontak</p>
                <div class="mt-4 grid gap-3 text-sm font-semibold text-slate-600">
                    <a href="mailto:hello@levelup.id" class="hover:text-indigo-700">hello@levelup.id</a>
                    <a href="#" class="hover:text-indigo-700">Instagram</a>
                    <a href="#" class="hover:text-indigo-700">LinkedIn</a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
