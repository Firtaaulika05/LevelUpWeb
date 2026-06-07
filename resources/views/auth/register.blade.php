@extends('layouts.guest', ['title' => 'Register LevelUp'])

@section('content')
    <div class="mb-6">
        <p class="text-sm font-semibold text-cyan-700">Buat akun baru</p>
        <h1 class="mt-2 text-3xl font-black text-slate-950">Register LevelUp</h1>
        <p class="mt-2 text-sm leading-6 text-slate-500">Pilih peran sesuai kebutuhan: mahasiswa mencari pengalaman nyata, UMKM membuat mission bantuan usaha.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf
        <div>
            <label for="name" class="form-label">Nama</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Nama lengkap" class="form-input">
            @error('name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="form-label">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username" placeholder="nama@email.com" class="form-input">
            @error('email') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="role" class="form-label">Tipe akun</label>
            <select id="role" name="role" required class="form-input">
                <option value="mahasiswa" @selected(old('role') === 'mahasiswa')>Mahasiswa</option>
                <option value="masyarakat" @selected(old('role') === 'masyarakat')>UMKM - Saya butuh bantuan usaha</option>
            </select>
            <p class="form-help">Punya ide usaha tapi butuh bantuan desain, media sosial, atau digitalisasi? Pilih UMKM.</p>
            @error('role') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div id="umkm-fields" class="space-y-5 rounded-xl border border-cyan-100 bg-cyan-50/50 p-4">
            <div>
                <p class="text-sm font-black text-slate-950">Data legalitas dan lokasi usaha</p>
                <p class="mt-1 text-xs leading-5 text-slate-500">Data ini membantu admin memvalidasi UMKM dan membuat mission lebih realistis.</p>
            </div>

            <div>
                <label for="nib" class="form-label">NIB / Nomor UMKM</label>
                <input id="nib" name="nib" type="text" inputmode="numeric" pattern="[0-9]{13,20}" value="{{ old('nib') }}" placeholder="Contoh: 1234567890123" class="form-input">
                <p class="form-help">
                    <a href="{{ route('home') }}#edukasi-umkm" class="font-bold text-cyan-700 hover:text-cyan-900">Belum punya NIB? Pelajari cara membuat NIB online.</a>
                </p>
                @error('nib') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-4 md:grid-cols-3">
                <div>
                    <label for="province" class="form-label">Provinsi</label>
                    <select id="province" name="province" class="form-input">
                        <option value="">Memuat provinsi...</option>
                    </select>
                    <p id="province-help" class="form-help">Pilih provinsi lokasi usaha.</p>
                    @error('province') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="city" class="form-label">Kota/Kabupaten</label>
                    <select id="city" name="city" class="form-input" disabled>
                        <option value="">Pilih provinsi dulu</option>
                    </select>
                    <p id="city-help" class="form-help">Data kota otomatis mengikuti provinsi.</p>
                    @error('city') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="district" class="form-label">Kecamatan</label>
                    <select id="district" name="district" class="form-input" disabled>
                        <option value="">Pilih kota dulu</option>
                    </select>
                    <p id="district-help" class="form-help">Data kecamatan otomatis mengikuti kota.</p>
                    @error('district') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div>
            <label for="password" class="form-label">Password</label>
            <input id="password" name="password" type="password" required autocomplete="new-password" placeholder="Minimal 8 karakter" class="form-input">
            @error('password') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password_confirmation" class="form-label">Konfirmasi password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" placeholder="Ulangi password" class="form-input">
        </div>

        <button type="submit" class="btn btn-primary w-full">
            Daftar
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-600">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-cyan-700 hover:text-cyan-900">Login</a>
    </p>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const apiBase = 'https://www.emsifa.com/api-wilayah-indonesia/api';
            const oldValues = {
                province: @json(old('province')),
                city: @json(old('city')),
                district: @json(old('district')),
            };

            const role = document.getElementById('role');
            const fields = document.getElementById('umkm-fields');
            const nib = document.getElementById('nib');
            const province = document.getElementById('province');
            const city = document.getElementById('city');
            const district = document.getElementById('district');

            const setRequired = () => {
                const isUmkm = role.value === 'masyarakat';
                fields.classList.toggle('hidden', ! isUmkm);
                [nib, province, city, district].forEach((input) => {
                    input.required = isUmkm;
                    input.disabled = ! isUmkm || (input !== nib && input.options.length <= 1);
                });

                if (isUmkm) {
                    province.disabled = false;
                    city.disabled = ! province.value;
                    district.disabled = ! city.value;
                }
            };

            const setOptions = (select, items, placeholder, selectedName = null) => {
                select.innerHTML = `<option value="">${placeholder}</option>`;
                items.forEach((item) => {
                    const option = document.createElement('option');
                    option.value = item.name;
                    option.textContent = item.name;
                    option.dataset.id = item.id;
                    option.selected = selectedName === item.name;
                    select.appendChild(option);
                });
            };

            const fetchRegions = async (path, select, loadingText, placeholder, selectedName = null) => {
                select.disabled = true;
                select.innerHTML = `<option value="">${loadingText}</option>`;

                try {
                    const response = await fetch(`${apiBase}/${path}`);
                    if (! response.ok) {
                        throw new Error('Gagal memuat data wilayah.');
                    }

                    const data = await response.json();
                    setOptions(select, data, placeholder, selectedName);
                    select.disabled = role.value !== 'masyarakat';
                    return data;
                } catch (error) {
                    select.innerHTML = '<option value="">Data wilayah gagal dimuat</option>';
                    return [];
                } finally {
                    setRequired();
                }
            };

            const selectedId = (select) => select.selectedOptions[0]?.dataset.id;

            const loadCities = async (selectedName = null) => {
                const id = selectedId(province);
                setOptions(city, [], id ? 'Pilih kota/kabupaten' : 'Pilih provinsi dulu');
                setOptions(district, [], 'Pilih kota dulu');

                if (id) {
                    await fetchRegions(`regencies/${id}.json`, city, 'Memuat kota...', 'Pilih kota/kabupaten', selectedName);
                }
            };

            const loadDistricts = async (selectedName = null) => {
                const id = selectedId(city);
                setOptions(district, [], id ? 'Pilih kecamatan' : 'Pilih kota dulu');

                if (id) {
                    await fetchRegions(`districts/${id}.json`, district, 'Memuat kecamatan...', 'Pilih kecamatan', selectedName);
                }
            };

            role.addEventListener('change', setRequired);
            province.addEventListener('change', () => loadCities());
            city.addEventListener('change', () => loadDistricts());

            fetchRegions('provinces.json', province, 'Memuat provinsi...', 'Pilih provinsi', oldValues.province)
                .then(() => loadCities(oldValues.city))
                .then(() => loadDistricts(oldValues.district));

            setRequired();
        });
    </script>
@endpush
