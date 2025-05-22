@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-6xl mx-auto">
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-800">Buat Lowongan Pekerjaan Baru</h1>
            <p class="text-gray-600">Isi formulir di bawah untuk mempublikasikan lowongan pekerjaan Anda.</p>
        </div>

        <div class="bg-white shadow-lg rounded-xl overflow-hidden border border-gray-200">
            <form action="{{ route('lowongan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8 p-8">
                @csrf
                
                <!-- Informasi Dasar Lowongan -->
                <div class="space-y-6">
                    <div class="border-b border-gray-200 pb-4">
                        <h2 class="text-lg font-semibold text-gray-900">Informasi Dasar Lowongan</h2>
                        <p class="text-sm text-gray-500 mt-1">Lengkapi informasi dasar mengenai lowongan pekerjaan</p>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Judul Lowongan -->
                        <div class="col-span-2">
                            <label for="judul" class="block text-sm font-medium text-gray-700">Judul Lowongan <span class="text-red-500">*</span></label>
                            <input type="text" name="judul" id="judul" value="{{ old('judul') }}" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm"
                                placeholder="Contoh: Dibutuhkan Programmer Web Senior">
                            <p class="mt-1 text-xs text-gray-500">Judul singkat dan jelas tentang posisi yang ditawarkan</p>
                            @error('judul')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Nama Perusahaan -->
                        <div>
                            <label for="perusahaan" class="block text-sm font-medium text-gray-700">Nama Perusahaan <span class="text-red-500">*</span></label>
                            <input type="text" name="perusahaan" id="perusahaan" value="{{ old('perusahaan') }}" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm"
                                placeholder="Nama perusahaan atau instansi">
                            <p class="mt-1 text-xs text-gray-500">Nama perusahaan atau instansi yang membuka lowongan</p>
                            @error('perusahaan')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Posisi -->
                        <div>
                            <label for="posisi" class="block text-sm font-medium text-gray-700">Posisi <span class="text-red-500">*</span></label>
                            <input type="text" name="posisi" id="posisi" value="{{ old('posisi') }}" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm"
                                placeholder="Contoh: Admin, Programmer, Marketing">
                            <p class="mt-1 text-xs text-gray-500">Jabatan yang ditawarkan dalam lowongan</p>
                            @error('posisi')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Lokasi -->
                        <div>
                            <label for="lokasi" class="block text-sm font-medium text-gray-700">Lokasi Penempatan <span class="text-red-500">*</span></label>
                            <input type="text" name="lokasi" id="lokasi" value="{{ old('lokasi') }}" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm"
                                placeholder="Kota/kabupaten tempat bekerja">
                            <p class="mt-1 text-xs text-gray-500">Lokasi tempat kerja/penempatan</p>
                            @error('lokasi')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Jenis Lowongan -->
                        <div>
                            <label for="jenis_lowongan" class="block text-sm font-medium text-gray-700">Wilayah Penempatan <span class="text-red-500">*</span></label>
                            <select name="jenis_lowongan" id="jenis_lowongan" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm">
                                <option value="dalam_negeri" {{ old('jenis_lowongan') == 'dalam_negeri' ? 'selected' : '' }}>Dalam Negeri</option>
                                <option value="luar_negeri" {{ old('jenis_lowongan') == 'luar_negeri' ? 'selected' : '' }}>Luar Negeri</option>
                            </select>
                            <p class="mt-1 text-xs text-gray-500">Apakah lowongan untuk dalam atau luar negeri</p>
                            @error('jenis_lowongan')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Jenis Pekerjaan -->
                        <div>
                            <label for="jenis_pekerjaan" class="block text-sm font-medium text-gray-700">Jenis Pekerjaan <span class="text-red-500">*</span></label>
                            <select name="jenis_pekerjaan" id="jenis_pekerjaan" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm">
                                <option value="penuh_waktu" {{ old('jenis_pekerjaan') == 'penuh_waktu' ? 'selected' : '' }}>Penuh Waktu (Full Time)</option>
                                <option value="paruh_waktu" {{ old('jenis_pekerjaan') == 'paruh_waktu' ? 'selected' : '' }}>Paruh Waktu (Part Time)</option>
                                <option value="magang" {{ old('jenis_pekerjaan') == 'magang' ? 'selected' : '' }}>Magang (Internship)</option>
                                <option value="kontrak" {{ old('jenis_pekerjaan') == 'kontrak' ? 'selected' : '' }}>Kontrak</option>
                                <option value="freelance" {{ old('jenis_pekerjaan') == 'freelance' ? 'selected' : '' }}>Freelance</option>
                            </select>
                            <p class="mt-1 text-xs text-gray-500">Jenis kontrak pekerjaan yang ditawarkan</p>
                            @error('jenis_pekerjaan')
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
                                <input type="text" name="gaji" id="gaji" value="{{ old('gaji') }}"
                                    class="focus:ring-green-500 focus:border-green-500 block w-full pl-10 pr-12 sm:text-sm border-gray-300 rounded-md"
                                    placeholder="0">
                                <div class="absolute inset-y-0 right-0 flex items-center">
                                    <span class="text-gray-500 sm:text-sm pr-3">/bulan</span>
                                </div>
                            </div>
                            <p class="mt-1 text-xs text-gray-500">Isi dengan angka. Contoh: 5000000</p>
                            @error('gaji')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Informasi Tambahan -->
                <div class="space-y-6">
                    <div class="border-b border-gray-200 pb-4">
                        <h2 class="text-lg font-semibold text-gray-900">Informasi Tambahan</h2>
                        <p class="text-sm text-gray-500 mt-1">Lengkapi informasi tambahan lowongan</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Tanggal Posting -->
                        <div>
                            <label for="tanggal" class="block text-sm font-medium text-gray-700">Tanggal Posting <span class="text-red-500">*</span></label>
                            <input type="date" name="tanggal" id="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm"
                                max="{{ date('Y-m-d') }}">
                            <p class="mt-1 text-xs text-gray-500">Tanggal lowongan diposting</p>
                            @error('tanggal')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Batas Pendaftaran -->
                        <div>
                            <label for="batas_pendaftaran" class="block text-sm font-medium text-gray-700">Batas Akhir Pendaftaran <span class="text-red-500">*</span></label>
                            <input type="date" name="batas_pendaftaran" id="batas_pendaftaran" value="{{ old('batas_pendaftaran') }}" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm"
                                min="{{ date('Y-m-d') }}">
                            <p class="mt-1 text-xs text-gray-500">Tanggal terakhir pengiriman lamaran</p>
                            @error('batas_pendaftaran')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Link Pendaftaran -->
                        <div class="col-span-2">
                            <label for="link_pendaftaran" class="block text-sm font-medium text-gray-700">Link Pendaftaran <span class="text-red-500">*</span></label>
                            <input type="url" name="link_pendaftaran" id="link_pendaftaran" value="{{ old('link_pendaftaran') }}" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm"
                                placeholder="https://contoh.com/lamaran atau email@perusahaan.com">
                            <p class="mt-1 text-xs text-gray-500">URL atau email untuk mengirim lamaran</p>
                            @error('link_pendaftaran')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Kontak -->
                        <div class="col-span-2">
                            <label for="kontak" class="block text-sm font-medium text-gray-700">Nomor Kontak / Narahubung</label>
                            <input type="text" name="kontak" id="kontak" value="{{ old('kontak') }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm"
                                placeholder="Contoh: 081234567890 (Admin HRD)">
                            <p class="mt-1 text-xs text-gray-500">Untuk pertanyaan lebih lanjut dari pelamar</p>
                            @error('kontak')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Deskripsi & Persyaratan -->
                <div class="space-y-6">
                    <div class="border-b border-gray-200 pb-4">
                        <h2 class="text-lg font-semibold text-gray-900">Deskripsi & Persyaratan</h2>
                        <p class="text-sm text-gray-500 mt-1">Tambahkan deskripsi dan persyaratan lowongan</p>
                    </div>

                    <!-- Deskripsi Pekerjaan -->
                    <div>
                        <label for="deskripsi" class="block text-sm font-medium text-gray-700">Deskripsi Pekerjaan <span class="text-red-500">*</span></label>
                        <textarea name="deskripsi" id="deskripsi" rows="5" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm"
                            placeholder="Jelaskan secara detail tentang pekerjaan yang ditawarkan">{{ old('deskripsi') }}</textarea>
                        <p class="mt-1 text-xs text-gray-500">Deskripsikan tanggung jawab dan lingkup pekerjaan</p>
                        @error('deskripsi')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Kualifikasi -->
                    <div>
                        <label for="kualifikasi" class="block text-sm font-medium text-gray-700">Kualifikasi <span class="text-red-500">*</span></label>
                        <textarea name="kualifikasi" id="kualifikasi" rows="5" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm"
                            placeholder="Sebutkan kualifikasi yang dibutuhkan">{{ old('kualifikasi') }}</textarea>
                        <p class="mt-1 text-xs text-gray-500">Sertakan persyaratan pendidikan, pengalaman, dan keahlian</p>
                        @error('kualifikasi')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Poster Lowongan -->
                    <div>
                        <label for="poster" class="block text-sm font-medium text-gray-700">Poster Lowongan (Opsional)</label>
                        <input type="file" name="poster" id="poster" accept="image/*"
                            class="mt-1 block w-full text-sm text-gray-500
                                file:mr-4 file:py-2 file:px-4
                                file:rounded-md file:border-0
                                file:text-sm file:font-semibold
                                file:bg-green-50 file:text-green-700
                                hover:file:bg-green-100">
                        <p class="mt-1 text-xs text-gray-500">Format: JPG, PNG (Maksimal 2MB)</p>
                        @error('poster')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="pt-5">
                    <div class="flex justify-end space-x-3">
                        <a href="{{ route('dashboard.akb') }}" 
                           class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                            Batal
                        </a>
                        <button type="submit" 
                                class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                            Simpan Lowongan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Format Rupiah untuk input gaji
    document.addEventListener('DOMContentLoaded', function() {
        const gajiInput = document.getElementById('gaji');
        
        if (gajiInput) {
            gajiInput.addEventListener('input', function(e) {
                // Hapus semua karakter non-digit
                let value = this.value.replace(/\D/g, '');
                
                // Format ke dalam format mata uang
                if (value) {
                    value = parseInt(value, 10).toLocaleString('id-ID');
                }
                
                this.value = value;
            });
        }
    });
</script>
@endpush

@endsection
