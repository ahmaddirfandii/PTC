@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-12">
    <div class="max-w-5xl mx-auto">
        <div class="mb-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-4xl font-extrabold text-gray-800 tracking-tight">Edit Lowongan Pekerjaan</h1>
                <p class="text-gray-600 mt-3 text-lg">Perbarui informasi lowongan pekerjaan Anda.</p>
            </div>
            <a href="{{ route('lowongan.index') }}" class="flex items-center text-base font-medium text-blue-600 hover:text-blue-800 transition duration-150 ease-in-out bg-blue-50 hover:bg-blue-100 px-4 py-2 rounded-lg self-start">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Daftar Lowongan
            </a>
        </div>

        <div class="bg-white shadow-2xl rounded-2xl overflow-hidden border border-gray-200">
            <form action="{{ route('lowongan.update', $lowongan->id) }}" method="POST" enctype="multipart/form-data" class="space-y-10 p-8 md:p-10">
                @csrf
                @method('PUT')
                
                <!-- Informasi Dasar Lowongan -->
                <div class="space-y-8">
                    <div class="border-b border-gray-200 pb-5">
                        <h2 class="text-2xl font-bold text-gray-900 flex items-center">
                            <div class="bg-blue-100 p-2 rounded-lg mr-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            Informasi Dasar Lowongan
                        </h2>
                        <p class="text-base text-gray-500 mt-2 ml-12">Lengkapi informasi dasar mengenai lowongan pekerjaan</p>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Judul Lowongan -->
                        <div class="col-span-2">
                            <label for="judul" class="block text-base font-medium text-gray-700 mb-1">Judul Lowongan <span class="text-red-500">*</span></label>
                            <input type="text" name="judul" id="judul" value="{{ old('judul', $lowongan->judul) }}" required
                                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-base py-3 px-4 transition duration-150 ease-in-out"
                                placeholder="Contoh: Dibutuhkan Programmer Web Senior">
                            <p class="mt-2 text-sm text-gray-500 flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Judul singkat dan jelas tentang posisi yang ditawarkan
                            </p>
                            @error('judul')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Nama Perusahaan -->
                        <div>
                            <label for="perusahaan" class="block text-base font-medium text-gray-700 mb-1">Nama Perusahaan <span class="text-red-500">*</span></label>
                            @if(auth()->user()->role === 'hrd')
                                <input type="hidden" name="perusahaan" value="{{ old('perusahaan', $lowongan->perusahaan) }}">
                                <input type="text" id="perusahaan" value="{{ old('perusahaan', $lowongan->perusahaan) }}" 
                                    class="mt-1 block w-full rounded-lg border-gray-300 bg-gray-50 text-base py-3 px-4 cursor-not-allowed"
                                    placeholder="Nama perusahaan atau instansi" readonly>
                            @else
                                <input type="text" name="perusahaan" id="perusahaan" value="{{ old('perusahaan', $lowongan->perusahaan) }}" required
                                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-base py-3 px-4 transition duration-150 ease-in-out"
                                    placeholder="Nama perusahaan atau instansi">
                            @endif
                            <p class="mt-2 text-sm text-gray-500 flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                @if(auth()->user()->role === 'hrd')
                                    Nama perusahaan tidak dapat diubah
                                @else
                                    Nama perusahaan atau instansi yang membuka lowongan
                                @endif
                            </p>
                            @error('perusahaan')
                                <p class="mt-1 text-sm text-red-600 flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Posisi -->
                        <div>
                            <label for="posisi" class="block text-base font-medium text-gray-700 mb-1">Posisi <span class="text-red-500">*</span></label>
                            <input type="text" name="posisi" id="posisi" value="{{ old('posisi', $lowongan->posisi) }}" required
                                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-base py-3 px-4 transition duration-150 ease-in-out"
                                placeholder="Contoh: Admin, Programmer, Marketing">
                            <p class="mt-2 text-sm text-gray-500 flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Jabatan yang ditawarkan dalam lowongan
                            </p>
                            @error('posisi')
                                <p class="mt-1 text-sm text-red-600 flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Lokasi -->
                        <div>
                            <label for="lokasi" class="block text-base font-medium text-gray-700 mb-1">Lokasi Penempatan <span class="text-red-500">*</span></label>
                            <input type="text" name="lokasi" id="lokasi" value="{{ old('lokasi', $lowongan->lokasi) }}" required
                                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-base py-3 px-4 transition duration-150 ease-in-out"
                                placeholder="Kota/kabupaten tempat bekerja">
                            <p class="mt-2 text-sm text-gray-500 flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Lokasi tempat kerja/penempatan
                            </p>
                            @error('lokasi')
                                <p class="mt-1 text-sm text-red-600 flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Jenis Lowongan -->
                        <div>
                            <label for="jenis_lowongan" class="block text-base font-medium text-gray-700 mb-1">Wilayah Penempatan <span class="text-red-500">*</span></label>
                            <select name="jenis_lowongan" id="jenis_lowongan" required
                                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-base py-3 px-4 transition duration-150 ease-in-out appearance-none bg-white">
                                <option value="dalam_negeri" {{ old('jenis_lowongan', $lowongan->jenis_lowongan) == 'dalam_negeri' ? 'selected' : '' }}>Dalam Negeri</option>
                                <option value="luar_negeri" {{ old('jenis_lowongan', $lowongan->jenis_lowongan) == 'luar_negeri' ? 'selected' : '' }}>Luar Negeri</option>
                            </select>
                            <p class="mt-2 text-sm text-gray-500 flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Apakah lowongan untuk dalam atau luar negeri
                            </p>
                            @error('jenis_lowongan')
                                <p class="mt-1 text-sm text-red-600 flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Jenis Pekerjaan -->
                        <div>
                            <label for="jenis_pekerjaan" class="block text-base font-medium text-gray-700 mb-1">Jenis Pekerjaan <span class="text-red-500">*</span></label>
                            <select name="jenis_pekerjaan" id="jenis_pekerjaan" required
                                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-base py-3 px-4 transition duration-150 ease-in-out appearance-none bg-white">
                                <option value="penuh_waktu" {{ old('jenis_pekerjaan', $lowongan->jenis_pekerjaan) == 'penuh_waktu' ? 'selected' : '' }}>Penuh Waktu (Full Time)</option>
                                <option value="paruh_waktu" {{ old('jenis_pekerjaan', $lowongan->jenis_pekerjaan) == 'paruh_waktu' ? 'selected' : '' }}>Paruh Waktu (Part Time)</option>
                                <option value="magang" {{ old('jenis_pekerjaan', $lowongan->jenis_pekerjaan) == 'magang' ? 'selected' : '' }}>Magang (Internship)</option>
                                <option value="kontrak" {{ old('jenis_pekerjaan', $lowongan->jenis_pekerjaan) == 'kontrak' ? 'selected' : '' }}>Kontrak</option>
                                <option value="freelance" {{ old('jenis_pekerjaan', $lowongan->jenis_pekerjaan) == 'freelance' ? 'selected' : '' }}>Freelance</option>
                            </select>
                            <p class="mt-2 text-sm text-gray-500 flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Jenis kontrak pekerjaan yang ditawarkan
                            </p>
                            @error('jenis_pekerjaan')
                                <p class="mt-1 text-sm text-red-600 flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                        
                        <!-- Status Lowongan -->
                        <div>
                            <label for="status" class="block text-base font-medium text-gray-700 mb-1">Status Lowongan <span class="text-red-500">*</span></label>
                            <select name="status" id="status" required
                                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-base py-3 px-4 transition duration-150 ease-in-out appearance-none bg-white">
                                <option value="aktif" {{ old('status', $lowongan->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="ditutup" {{ old('status', $lowongan->status) == 'ditutup' ? 'selected' : '' }}>Ditutup</option>
                            </select>
                            <p class="mt-2 text-sm text-gray-500 flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Lowongan akan terlihat publik jika status Aktif dan sudah disetujui admin
                            </p>
                            @error('status')
                                <p class="mt-1 text-sm text-red-600 flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Gaji -->
                        <div>
                            <label for="gaji" class="block text-base font-medium text-gray-700 mb-1">Gaji</label>
                            <div class="mt-1 relative rounded-lg shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <span class="text-gray-500 text-base">Rp</span>
                                </div>
                                <input type="text" name="gaji" id="gaji" value="{{ old('gaji', $lowongan->gaji) }}"
                                    class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-14 pr-16 text-base py-3 border-gray-300 rounded-lg transition duration-150 ease-in-out"
                                    placeholder="0">
                                <div class="absolute inset-y-0 right-0 flex items-center">
                                    <span class="text-gray-500 text-base pr-4">/bulan</span>
                                </div>
                            </div>
                            <p class="mt-2 text-sm text-gray-500 flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Isi dengan angka. Contoh: 5000000
                            </p>
                            @error('gaji')
                                <p class="mt-1 text-sm text-red-600 flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Informasi Tambahan -->
                <div class="space-y-8">
                    <div class="border-b border-gray-200 pb-5">
                        <h2 class="text-2xl font-bold text-gray-900 flex items-center">
                            <div class="bg-blue-100 p-2 rounded-lg mr-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            Informasi Tambahan
                        </h2>
                        <p class="text-base text-gray-500 mt-2 ml-12">Lengkapi informasi tambahan lowongan</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Tanggal Posting -->
                        <div>
                            <label for="tanggal" class="block text-base font-medium text-gray-700 mb-1">Tanggal Posting <span class="text-red-500">*</span></label>
                            <input type="date" name="tanggal" id="tanggal" value="{{ old('tanggal', $lowongan->tanggal ? $lowongan->tanggal->format('Y-m-d') : date('Y-m-d')) }}" required
                                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-base py-3 px-4 transition duration-150 ease-in-out"
                                max="{{ date('Y-m-d') }}">
                            <p class="mt-2 text-sm text-gray-500 flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Tanggal lowongan diposting
                            </p>
                            @error('tanggal')
                                <p class="mt-1 text-sm text-red-600 flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Batas Pendaftaran -->
                        <div>
                            <label for="batas_pendaftaran" class="block text-base font-medium text-gray-700 mb-1">Batas Akhir Pendaftaran <span class="text-red-500">*</span></label>
                            <input type="date" name="batas_pendaftaran" id="batas_pendaftaran" value="{{ old('batas_pendaftaran', $lowongan->batas_pendaftaran ? $lowongan->batas_pendaftaran->format('Y-m-d') : '') }}" required
                                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-base py-3 px-4 transition duration-150 ease-in-out"
                                min="{{ date('Y-m-d') }}">
                            <p class="mt-2 text-sm text-gray-500 flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Tanggal terakhir pengiriman lamaran
                            </p>
                            @error('batas_pendaftaran')
                                <p class="mt-1 text-sm text-red-600 flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Link Pendaftaran -->
                        <div class="col-span-2">
                            <label for="link_pendaftaran" class="block text-base font-medium text-gray-700 mb-1">Link Pendaftaran <span class="text-red-500">*</span></label>
                            <input type="url" name="link_pendaftaran" id="link_pendaftaran" value="{{ old('link_pendaftaran', $lowongan->link_pendaftaran) }}" required
                                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-base py-3 px-4 transition duration-150 ease-in-out"
                                placeholder="https://contoh.com/lamaran atau email@perusahaan.com">
                            <p class="mt-2 text-sm text-gray-500 flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                URL atau email untuk mengirim lamaran
                            </p>
                            @error('link_pendaftaran')
                                <p class="mt-1 text-sm text-red-600 flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Kontak -->
                        <div class="col-span-2">
                            <label for="kontak" class="block text-base font-medium text-gray-700 mb-1">Nomor Kontak / Narahubung</label>
                            <input type="text" name="kontak" id="kontak" value="{{ old('kontak', $lowongan->kontak) }}"
                                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-base py-3 px-4 transition duration-150 ease-in-out"
                                placeholder="Contoh: 081234567890 (Admin HRD)">
                            <p class="mt-2 text-sm text-gray-500 flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Untuk pertanyaan lebih lanjut dari pelamar
                            </p>
                            @error('kontak')
                                <p class="mt-1 text-sm text-red-600 flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Deskripsi & Persyaratan -->
                <div class="space-y-8">
                    <div class="border-b border-gray-200 pb-5">
                        <h2 class="text-2xl font-bold text-gray-900 flex items-center">
                            <div class="bg-blue-100 p-2 rounded-lg mr-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                            </div>
                            Deskripsi & Persyaratan
                        </h2>
                        <p class="text-base text-gray-500 mt-2 ml-12">Tambahkan deskripsi dan persyaratan lowongan</p>
                    </div>

                    <!-- Deskripsi Pekerjaan -->
                    <div class="bg-blue-50 p-6 rounded-xl border border-blue-100 shadow-sm">
                        <label for="deskripsi" class="block text-lg font-medium text-gray-800 mb-3 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Deskripsi Pekerjaan <span class="text-red-500 ml-1">*</span>
                        </label>
                        <textarea name="deskripsi" id="deskripsi" rows="8" required
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-base py-3 px-4 transition duration-150 ease-in-out"
                            placeholder="Jelaskan secara detail tentang pekerjaan yang ditawarkan, seperti:
- Tanggung jawab utama posisi ini
- Tugas-tugas sehari-hari
- Lingkungan kerja
- Prospek pengembangan karir">{{ old('deskripsi', $lowongan->deskripsi) }}</textarea>
                        <p class="mt-3 text-sm text-gray-600 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Deskripsikan tanggung jawab dan lingkup pekerjaan secara detail
                        </p>
                        @error('deskripsi')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Kualifikasi -->
                    <div class="bg-green-50 p-6 rounded-xl border border-green-100 shadow-sm">
                        <label for="kualifikasi" class="block text-lg font-medium text-gray-800 mb-3 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Kualifikasi <span class="text-red-500 ml-1">*</span>
                        </label>
                        <textarea name="kualifikasi" id="kualifikasi" rows="8" required
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 text-base py-3 px-4 transition duration-150 ease-in-out"
                            placeholder="Sebutkan kualifikasi yang dibutuhkan, seperti:
- Pendidikan minimal
- Pengalaman kerja
- Keterampilan teknis
- Keterampilan non-teknis
- Sertifikasi yang dibutuhkan">{{ old('kualifikasi', $lowongan->kualifikasi) }}</textarea>
                        <p class="mt-3 text-sm text-gray-600 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Sertakan persyaratan pendidikan, pengalaman, dan keahlian yang diperlukan
                        </p>
                        @error('kualifikasi')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Poster Lowongan -->
                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-100 shadow-sm">
                        <label for="poster" class="block text-sm font-medium text-gray-700 mb-2">Poster Lowongan (Opsional)</label>
                        
                        @if($lowongan->poster)
                        <div class="mb-4">
                            <div class="flex items-center p-3 rounded-lg border border-blue-200 bg-blue-50">
                                <div class="flex-shrink-0 mr-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-900">Poster saat ini</p>
                                    <p class="text-xs text-gray-500">Unggah poster baru untuk mengganti poster saat ini</p>
                                </div>
                                <div class="flex-shrink-0 ml-3">
                                    <img src="{{ asset('storage/' . $lowongan->poster) }}" alt="Poster Lowongan" class="h-16 w-auto object-cover rounded-md border border-gray-200 shadow-sm">
                                </div>
                            </div>
                        </div>
                        @endif
                        
                        <div class="flex items-center justify-center w-full">
                            <label for="poster" class="flex flex-col items-center justify-center w-full h-40 border-2 border-blue-300 border-dashed rounded-lg cursor-pointer bg-white hover:bg-blue-50 transition duration-150 ease-in-out">
                                <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 mb-3 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                    </svg>
                                    <p class="mb-2 text-sm text-gray-500"><span class="font-semibold">Klik untuk unggah</span> atau drag & drop</p>
                                    <p class="text-xs text-gray-500">Format: JPG, PNG (Maksimal 2MB)</p>
                                </div>
                                <input id="poster" name="poster" type="file" accept="image/*" class="hidden" />
                            </label>
                        </div>
                        <div id="file-preview" class="mt-4 hidden">
                            <div class="flex items-center p-2 rounded-lg border border-gray-200 bg-white">
                                <div class="flex-shrink-0 mr-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900 truncate" id="file-name"></p>
                                    <p class="text-xs text-gray-500" id="file-size"></p>
                                </div>
                                <button type="button" id="remove-file" class="ml-2 flex-shrink-0 text-gray-400 hover:text-gray-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                        @error('poster')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="pt-8 border-t border-gray-200 mt-8">
                    <div class="flex flex-col-reverse sm:flex-row justify-end space-y-4 space-y-reverse sm:space-y-0 sm:space-x-4">
                        <a href="{{ route('lowongan.index') }}" 
                           class="flex items-center justify-center py-3 px-6 border border-gray-300 rounded-xl shadow-sm text-base font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            Batal
                        </a>
                        <button type="submit" 
                                class="flex items-center justify-center py-3 px-6 border border-transparent shadow-sm text-base font-medium rounded-xl text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Simpan Perubahan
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

        // File upload preview
        const fileInput = document.getElementById('poster');
        const filePreview = document.getElementById('file-preview');
        const fileName = document.getElementById('file-name');
        const fileSize = document.getElementById('file-size');
        const removeFile = document.getElementById('remove-file');

        if (fileInput) {
            fileInput.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    const file = this.files[0];
                    fileName.textContent = file.name;
                    
                    // Format file size
                    const size = file.size;
                    const fSExt = ['Bytes', 'KB', 'MB', 'GB'];
                    let i = 0;
                    let formattedSize = size;
                    while (formattedSize > 900) {
                        formattedSize /= 1024;
                        i++;
                    }
                    fileSize.textContent = Math.round(formattedSize * 100) / 100 + ' ' + fSExt[i];
                    
                    filePreview.classList.remove('hidden');
                }
            });

            // Remove file
            if (removeFile) {
                removeFile.addEventListener('click', function() {
                    fileInput.value = '';
                    filePreview.classList.add('hidden');
                });
            }
        }
    });
</script>
@endpush

@endsection
