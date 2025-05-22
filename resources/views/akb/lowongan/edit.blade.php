@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="mb-8">
            <a href="{{ route('akb.lowongan.index') }}" class="inline-flex items-center text-green-600 hover:text-green-800 mb-4">
                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Kembali ke Daftar Lowongan
            </a>
            <h1 class="text-2xl font-bold text-gray-800">Edit Lowongan Pekerjaan</h1>
            <p class="text-gray-600">Perbarui informasi lowongan pekerjaan Anda.</p>
        </div>

        @if($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-red-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800">Terdapat kesalahan dalam pengisian form</h3>
                    </div>
                </div>
            </div>
        @endif

        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <form action="{{ route('akb.lowongan.update', $lowongan->id) }}" method="POST" enctype="multipart/form-data" class="p-6">
                @csrf
                @method('PUT')
                
                <div class="mb-8">
                    <h2 class="text-lg font-medium text-gray-900 border-b pb-2 mb-6">Informasi Lowongan</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Judul Lowongan -->
                        <div class="col-span-2">
                            <label for="judul" class="block text-sm font-medium text-gray-700">Judul Lowongan <span class="text-red-500">*</span></label>
                            <input type="text" name="judul" id="judul" value="{{ old('judul', $lowongan->judul) }}" required
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm">
                            @error('judul')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Nama Perusahaan -->
                        <div>
                            <label for="perusahaan" class="block text-sm font-medium text-gray-700">Nama Perusahaan <span class="text-red-500">*</span></label>
                            <input type="text" name="perusahaan" id="perusahaan" value="{{ old('perusahaan', $lowongan->perusahaan) }}" required
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm">
                            @error('perusahaan')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Posisi -->
                        <div>
                            <label for="posisi" class="block text-sm font-medium text-gray-700">Posisi <span class="text-red-500">*</span></label>
                            <input type="text" name="posisi" id="posisi" value="{{ old('posisi', $lowongan->posisi) }}" required
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm">
                            @error('posisi')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Lokasi -->
                        <div>
                            <label for="lokasi" class="block text-sm font-medium text-gray-700">Lokasi <span class="text-red-500">*</span></label>
                            <input type="text" name="lokasi" id="lokasi" value="{{ old('lokasi', $lowongan->lokasi) }}" required
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm"
                                placeholder="Contoh: Kota Parepare, Sulawesi Selatan">
                            @error('lokasi')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Gaji -->
                        <div>
                            <label for="gaji" class="block text-sm font-medium text-gray-700">Gaji</label>
                            <div class="mt-1 relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-sm">Rp</span>
                                </div>
                                <input type="text" name="gaji" id="gaji" value="{{ old('gaji', $lowongan->gaji) }}"
                                    class="focus:ring-green-500 focus:border-green-500 block w-full pl-12 pr-12 sm:text-sm border-gray-300 rounded-md"
                                    placeholder="Contoh: 3.500.000 - 5.000.000">
                            </div>
                            <p class="mt-1 text-xs text-gray-500">Kosongkan jika gaji tidak disebutkan</p>
                            @error('gaji')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Jenis Pekerjaan -->
                        <div>
                            <label for="jenis_pekerjaan" class="block text-sm font-medium text-gray-700">Jenis Pekerjaan <span class="text-red-500">*</span></label>
                            <select name="jenis_pekerjaan" id="jenis_pekerjaan" required
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm">
                                <option value="" disabled>Pilih Jenis Pekerjaan</option>
                                <option value="penuh_waktu" {{ old('jenis_pekerjaan', $lowongan->jenis_pekerjaan) == 'penuh_waktu' ? 'selected' : '' }}>Full Time</option>
                                <option value="paruh_waktu" {{ old('jenis_pekerjaan', $lowongan->jenis_pekerjaan) == 'paruh_waktu' ? 'selected' : '' }}>Part Time</option>
                                <option value="magang" {{ old('jenis_pekerjaan', $lowongan->jenis_pekerjaan) == 'magang' ? 'selected' : '' }}>Magang</option>
                                <option value="kontrak" {{ old('jenis_pekerjaan', $lowongan->jenis_pekerjaan) == 'kontrak' ? 'selected' : '' }}>Kontrak</option>
                                <option value="freelance" {{ old('jenis_pekerjaan', $lowongan->jenis_pekerjaan) == 'freelance' ? 'selected' : '' }}>Freelance</option>
                            </select>
                            @error('jenis_pekerjaan')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Batas Pendaftaran -->
                        <div>
                            <label for="batas_pendaftaran" class="block text-sm font-medium text-gray-700">Batas Pendaftaran <span class="text-red-500">*</span></label>
                            <input type="date" name="batas_pendaftaran" id="batas_pendaftaran" 
                                value="{{ old('batas_pendaftaran', $lowongan->batas_pendaftaran->format('Y-m-d')) }}" required
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm"
                                min="{{ now()->format('Y-m-d') }}">
                            @error('batas_pendaftaran')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Link Pendaftaran -->
                        <div class="col-span-2">
                            <label for="link_pendaftaran" class="block text-sm font-medium text-gray-700">Link Pendaftaran <span class="text-red-500">*</span></label>
                            <input type="url" name="link_pendaftaran" id="link_pendaftaran" value="{{ old('link_pendaftaran', $lowongan->link_pendaftaran) }}" required
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm"
                                placeholder="https://contoh.com/pendaftaran">
                            @error('link_pendaftaran')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Kontak -->
                        <div class="col-span-2">
                            <label for="kontak" class="block text-sm font-medium text-gray-700">Kontak <span class="text-red-500">*</span></label>
                            <input type="text" name="kontak" id="kontak" value="{{ old('kontak', $lowongan->kontak) }}" required
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm"
                                placeholder="Contoh: 081234567890 (WhatsApp) atau email@perusahaan.com">
                            @error('kontak')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Poster -->
                        <div class="col-span-2">
                            <label for="poster" class="block text-sm font-medium text-gray-700">Poster Lowongan</label>
                            @if($lowongan->poster)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $lowongan->poster) }}" alt="Poster Lowongan" class="h-32 w-auto object-cover rounded">
                                    <p class="mt-1 text-xs text-gray-500">Poster saat ini</p>
                                </div>
                            @endif
                            <input type="file" name="poster" id="poster" accept="image/*"
                                class="mt-2 block w-full text-sm text-gray-500
                                file:mr-4 file:py-2 file:px-4
                                file:rounded-md file:border-0
                                file:text-sm file:font-semibold
                                file:bg-green-50 file:text-green-700
                                hover:file:bg-green-100">
                            <p class="mt-1 text-xs text-gray-500">Format: JPG, PNG (Maks: 2MB)</p>
                            @error('poster')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Kualifikasi -->
                        <div class="col-span-2">
                            <label for="kualifikasi" class="block text-sm font-medium text-gray-700">Kualifikasi <span class="text-red-500">*</span></label>
                            <textarea name="kualifikasi" id="kualifikasi" rows="8" required
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm"
                                placeholder="Deskripsikan kualifikasi yang dibutuhkan...">{{ old('kualifikasi', $lowongan->kualifikasi) }}</textarea>
                            @error('kualifikasi')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="flex justify-end pt-6 border-t border-gray-200">
                    <a href="{{ route('akb.lowongan.index') }}" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 mr-3">
                        Batal
                    </a>
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                        <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                        </svg>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Format input gaji
    document.getElementById('gaji').addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        value = value.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        e.target.value = value;
    });

    // Inisialisasi textarea kualifikasi dengan TinyMCE atau CKEditor
    // Contoh dengan TinyMCE:
    // tinymce.init({
    //     selector: '#kualifikasi',
    //     plugins: 'lists link image table code help wordcount',
    //     toolbar: 'undo redo | formatselect | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help'
    // });
</script>
@endpush
@endsection
