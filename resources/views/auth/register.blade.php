@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100">
    <div class="bg-white p-10 rounded-lg shadow-md w-full max-w-lg">
        <h2 class="text-3xl font-bold mb-8 text-center text-gray-800">Register</h2>
        <form action="{{ route('register') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label for="nik" class="block text-lg font-medium text-gray-700">NIK</label>
                <input type="text" name="nik" id="nik" class="mt-2 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-lg px-4 py-2" value="{{ old('nik') }}">
                @error('nik')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="name" class="block text-lg font-medium text-gray-700">Nama Lengkap</label>
                <input type="text" name="name" id="name" class="mt-2 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-lg px-4 py-2" value="{{ old('name') }}">
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="no_telepon" class="block text-lg font-medium text-gray-700">Nomor Telepon</label>
                <input type="text" name="no_telepon" id="no_telepon" class="mt-2 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-lg px-4 py-2" value="{{ old('no_telepon') }}">
                @error('no_telepon')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="tempat_lahir" class="block text-lg font-medium text-gray-700">Tempat Lahir</label>
                <input type="text" name="tempat_lahir" id="tempat_lahir" class="mt-2 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-lg px-4 py-2" value="{{ old('tempat_lahir') }}">
                @error('tempat_lahir')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="tanggal_lahir" class="block text-lg font-medium text-gray-700">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="mt-2 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-lg px-4 py-2" value="{{ old('tanggal_lahir') }}">
                @error('tanggal_lahir')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="domisili_kecamatan" class="block text-lg font-medium text-gray-700">Kecamatan Domisili</label>
                <select name="domisili_kecamatan" id="domisili_kecamatan" class="mt-2 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-lg px-4 py-2">
                    <option value="">Pilih Kecamatan</option>
                    <option value="Bacukiki">Bacukiki</option>
                    <option value="Bacukiki Barat">Bacukiki Barat</option>
                    <option value="Soreang">Soreang</option>
                    <option value="Ujung">Ujung</option>
                </select>
                @error('domisili_kecamatan')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div id="kelurahan-container" style="display: none;">
                <label for="domisili_kelurahan" class="block text-lg font-medium text-gray-700">Kelurahan Domisili</label>
                <select name="domisili_kelurahan" id="domisili_kelurahan" class="mt-2 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-lg px-4 py-2">
                    <!-- Kelurahan akan dimuat secara dinamis -->
                </select>
                @error('domisili_kelurahan')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="alamat" class="block text-lg font-medium text-gray-700">Alamat</label>
                <textarea name="alamat" id="alamat" rows="3" class="mt-2 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-lg">{{ old('alamat') }}</textarea>
                @error('alamat')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="profesi" class="block text-lg font-medium text-gray-700">Profesi</label>
                <select name="profesi" id="profesi" class="mt-2 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-lg px-4 py-2">
                    <option value="">Pilih Profesi</option>
                    <option value="IRT" {{ old('profesi') === 'Ibu' ? 'selected' : '' }}>Ibu Rumah Tangga</option>
                    <option value="Mahasiswa" {{ old('profesi') === 'Mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                    <option value="Siswa" {{ old('profesi') === 'Siswa' ? 'selected' : '' }}>Siswa</option>
                    <option value="Lainnya" {{ old('profesi') === 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>
                @error('profesi')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="password" class="block text-lg font-medium text-gray-700">Password</label>
                <input type="password" name="password" id="password" class="mt-2 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-lg px-4 py-2">
                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="password_confirmation" class="block text-lg font-medium text-gray-700">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="mt-2 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-lg px-4 py-2">
            </div>
            <div>
                <button type="submit" class="w-full bg-blue-500 text-white py-3 px-4 rounded-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 text-lg">Daftar</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const kelurahanData = {
        'Bacukiki': [
            'Galung Maloang',
            'Lemoe',
            'Lompoe',
            'Watang Bacukiki'
        ],
        'Bacukiki Barat': [
            'Bumi Harapan',
            'Cappa Galung',
            'Kampung Baru',
            'Lumpue',
            'Sumpang Minangae',
            'Tiro Sompe'
        ],
        'Soreang': [
            'Bukit Harapan',
            'Bukit Indah',
            'Kampung Pisang',
            'Lakessi',
            'Ujung Baru',
            'Ujung Lare',
            'Watang Soreang'
        ],
        'Ujung': [
            'Labukkang',
            'Lapadde',
            'Mallusetasi',
            'Ujung Bulu',
            'Ujung Sabbang'
        ]
    };

    document.getElementById('domisili_kecamatan').addEventListener('change', function() {
        const selectedKecamatan = this.value;
        const kelurahanSelect = document.getElementById('domisili_kelurahan');
        const kelurahanContainer = document.getElementById('kelurahan-container');

        // Reset kelurahan select
        kelurahanSelect.innerHTML = '<option value="">Pilih Kelurahan</option>';

        if (selectedKecamatan) {
            // Tampilkan container kelurahan
            kelurahanContainer.style.display = 'block';

            // Isi dropdown kelurahan
            kelurahanData[selectedKecamatan].forEach(kelurahan => {
                const option = document.createElement('option');
                option.value = kelurahan;
                option.textContent = kelurahan;
                kelurahanSelect.appendChild(option);
            });
        } else {
            // Sembunyikan container kelurahan
            kelurahanContainer.style.display = 'none';
        }
    });
</script>
@endpush