@extends('layouts.dashboard', ['title' => $title])

@section('content')
    <section class="grid gap-6 xl:grid-cols-[1fr_360px]">
        <x-dashboard.card title="Upload Hasil Mission" subtitle="Kirim file, link project, dan catatan untuk UMKM.">
            <form method="POST" action="{{ route('missions.submit.store', $mission) }}" enctype="multipart/form-data" class="grid gap-5" x-data="{ progress: 0, loading: false }" onsubmit="this.querySelector('[data-progress]').style.width='100%'; this.querySelector('[data-loading]').classList.remove('hidden')">
                @csrf

                <div>
                    <label for="result_file" class="block text-base font-bold text-slate-800">Upload file hasil</label>
                    <input id="result_file" name="result_file" type="file" accept=".pdf,.png,.jpg,.jpeg,.zip" class="form-input file:mr-4 file:rounded-xl file:border-0 file:bg-indigo-600 file:px-4 file:py-2 file:text-sm file:font-bold file:text-white">
                    <p class="mt-2 text-sm text-slate-500">Format: PDF, PNG, JPG, JPEG, atau ZIP. Maksimal 10MB.</p>
                </div>

                <div>
                    <label for="project_url" class="block text-base font-bold text-slate-800">Link project</label>
                    <input id="project_url" name="project_url" value="{{ old('project_url', $submission->project_url) }}" placeholder="https://contoh-project.com" class="form-input">
                </div>

                <div>
                    <label for="notes" class="block text-base font-bold text-slate-800">Catatan tambahan</label>
                    <textarea id="notes" name="notes" rows="5" placeholder="Contoh: File berisi desain final dan dokumentasi singkat." class="form-input">{{ old('notes', $submission->notes) }}</textarea>
                </div>

                <div class="rounded-xl bg-slate-100 p-4">
                    <div class="h-3 rounded-full bg-white">
                        <div data-progress class="h-3 w-0 rounded-full bg-gradient-to-r from-indigo-700 to-cyan-500 transition-all duration-700"></div>
                    </div>
                    <p data-loading class="hidden mt-2 text-sm font-bold text-cyan-700">Mengupload hasil mission...</p>
                </div>

                <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">
                    <a href="{{ route('missions.show', $mission) }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary">Kirim Hasil</button>
                </div>
            </form>
        </x-dashboard.card>

        <x-dashboard.card title="Progress Mission" subtitle="Status Anda saat ini.">
            <x-dashboard.status-badge :status="$submission->status" />
            <x-dashboard.step-indicator class="mt-5 sm:grid-cols-1" :status="$submission->status" />
        </x-dashboard.card>
    </section>
@endsection
