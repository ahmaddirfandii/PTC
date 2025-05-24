@extends('layouts.app')

@section('content')
<div class="flex flex-col min-h-screen bg-gray-100" data-theme-color="green">
    <x-dashboard.mobile-menu-button themeColor="green" />
    
    <!-- Main Content with Sidebar -->
    <div class="flex flex-1">
        <x-dashboard.sidebar title="AKB Dashboard" subtitle="Angkatan Kerja Bekerja" themeColor="green">
            <x-slot name="navItems">
                <x-dashboard.sidebar-item target="informasi-pribadi" text="Informasi Pribadi" themeColor="green" icon="<path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z' />" />
                <x-dashboard.sidebar-item target="status-pekerjaan" text="Status Pekerjaan" themeColor="green" icon="<path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z' />" />
                <x-dashboard.sidebar-item target="kuesioner" text="Kuesioner" themeColor="green" icon="<path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2' />" />
                <x-dashboard.sidebar-item target="pengaduan" text="Pengaduan" themeColor="green" icon="<path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z' />" />
                <x-dashboard.sidebar-item target="informasi-lowongan" text="Informasi Lowongan" themeColor="green" icon="<path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z' />" />
            </x-slot>
        </x-dashboard.sidebar>

        <!-- Main Content -->
        <main class="flex-1 p-6 lg:p-10">
            <x-dashboard.header :userName="auth()->user()->name" />

            <!-- Informasi Pribadi -->
            <x-dashboard.section id="informasi-pribadi">
                <x-dashboard.section-header title="Informasi Pribadi" accentColor="indigo">
                </x-dashboard.section-header>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <div>
                            <p class="text-sm text-gray-500">NIK</p>
                            <p class="font-medium text-gray-800">{{ auth()->user()->nik }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Nama Lengkap</p>
                            <p class="font-medium text-gray-800">{{ auth()->user()->name }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Nomor Telepon</p>
                            <p class="font-medium text-gray-800">{{ auth()->user()->no_telepon ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Tempat, Tanggal Lahir</p>
                            <p class="font-medium text-gray-800">
                                {{ auth()->user()->tempat_lahir }}, {{ auth()->user()->tanggal_lahir ? \Carbon\Carbon::parse(auth()->user()->tanggal_lahir)->format('d/m/Y') : '-' }}
                            </p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Domisili</p>
                            <p class="font-medium text-gray-800">
                                {{ auth()->user()->domisili_kelurahan }}, {{ auth()->user()->domisili_kecamatan }}
                            </p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Alamat Lengkap</p>
                            <p class="font-medium text-gray-800">{{ auth()->user()->alamat }}</p>
                        </div>
                    </div>
                    
                    @if(auth()->user()->kuesioner)
                    <div class="mt-6 pt-6 border-t border-gray-100">
                        <h4 class="font-medium text-gray-700 mb-4">Informasi Tambahan</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <p class="text-sm text-gray-500">Minat Bekerja di Luar Negeri</p>
                                <p class="font-medium text-gray-800">
                                    {{ auth()->user()->kuesioner->minat_luar_negeri ? 'Ya' : 'Tidak' }}
                                </p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">No. KK</p>
                                <p class="font-medium text-gray-800">{{ auth()->user()->kuesioner->kk ?? '-' }}</p>
                            </div>
                            <div class="md:col-span-2">
                                <p class="text-sm text-gray-500">Latar Belakang Pendidikan</p>
                                <p class="font-medium text-gray-800">{{ auth()->user()->kuesioner->latar_belakang_pendidikan ?? '-' }}</p>
                            </div>
                        </div>
                    </div>
                    @endif
                </x-dashboard.section>
                
            <!-- Status Pekerjaan Card -->
            <x-dashboard.section id="status-pekerjaan">
                <x-dashboard.section-header title="Status Pekerjaan" accentColor="green" statusText="Bekerja" statusColor="green" />
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <x-dashboard.info-card title="Profesi Utama" iconColor="green" icon="<path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z' />">
                            <p class="text-2xl font-bold text-gray-800">{{ auth()->user()->profesi ?: '-' }}</p>
                            <div class="mt-4">
                                <a href="{{ route('profesi-utama') }}" class="inline-flex items-center px-4 py-2 border border-green-300 rounded-md shadow-sm text-sm font-medium text-green-700 bg-white hover:bg-green-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                    <svg class="-ml-1 mr-2 h-5 w-5 text-green-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    Ubah Profesi
                                </a>
                            </div>
                        </x-dashboard.info-card>
                        
                        <x-dashboard.info-card title="Status Profesi Lain" iconColor="purple" icon="<path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2' />">
                            <p class="text-2xl font-bold text-gray-800">
                                @if(auth()->user()->status_profesi_lain)
                                    <span class="text-green-600">Ya</span> - {{ auth()->user()->profesi_lain ?? 'Tidak Didefinisikan' }}
                                @else
                                    <span class="text-gray-600">Tidak</span>
                                @endif
                            </p>
                            <div class="mt-4">
                                <a href="{{ route('profesi-lain') }}" class="inline-flex items-center px-4 py-2 border border-green-300 rounded-md shadow-sm text-sm font-medium text-green-700 bg-white hover:bg-green-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                    <svg class="-ml-1 mr-2 h-5 w-5 text-green-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    Ubah Status
                                </a>
                            </div>
                        </x-dashboard.info-card>
                        
                        <x-dashboard.info-card title="Status Kuesioner" iconColor="green" icon="<path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z' />">
                            @if(auth()->user()->kuesioner)
                                <div class="flex items-center">
                                    <span class="text-green-600 text-2xl font-bold">Telah Diisi</span>
                                    <span class="ml-2 px-2 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full">Lengkap</span>
                                </div>
                                <p class="text-sm text-gray-500 mt-1">Terakhir diperbarui: {{ auth()->user()->kuesioner->updated_at->format('d M Y') }}</p>
                            @else
                                <div class="flex items-center">
                                    <span class="text-yellow-600 text-2xl font-bold">Belum Diisi</span>
                                    <span class="ml-2 px-2 py-1 bg-yellow-100 text-yellow-800 text-xs font-medium rounded-full">Perlu Dilengkapi</span>
                                </div>
                                <p class="text-sm text-gray-500 mt-1">Silakan lengkapi kuesioner Anda</p>
                            @endif
                        </x-dashboard.info-card>
                    </div>
                    
                    @if(auth()->user()->kuesioner)
                    <div class="mt-6 p-4 bg-green-50 rounded-lg border border-green-100">
                        <h4 class="font-medium text-green-800 mb-2">Ringkasan Keterampilan</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-600">Keterampilan Saat Ini</p>
                                <p class="font-medium text-gray-800">{{ auth()->user()->kuesioner->keterampilan_saat_ini ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Keterampilan Diharapkan</p>
                                <p class="font-medium text-gray-800">{{ auth()->user()->kuesioner->keterampilan_diharapkan ?? '-' }}</p>
                            </div>
                            <div class="md:col-span-2">
                                <p class="text-sm text-gray-600">Pengalaman Kerja</p>
                                <p class="font-medium text-gray-800">{{ auth()->user()->kuesioner->pengalaman_kerja ?? 'Tidak ada pengalaman kerja' }}</p>
                            </div>
                        </div>
                    </div>
                    @endif
                </x-dashboard.section>

            <!-- Kuesioner Section -->
            <x-dashboard.section id="kuesioner">
                <x-dashboard.section-header title="Kuesioner Ketenagakerjaan" accentColor="green" statusText="{{ auth()->user()->kuesioner ? 'Sudah Diisi' : 'Belum Diisi' }}" statusColor="{{ auth()->user()->kuesioner ? 'green' : 'yellow' }}" />

                    @if(auth()->user()->kuesioner)
                        <!-- Kuesioner sudah diisi - tampilkan ringkasan -->
                        <div class="bg-green-50 p-5 rounded-xl mb-6">
                            <div class="flex items-center mb-3">
                                <div class="p-2 bg-green-100 rounded-lg mr-3">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <h3 class="font-medium text-green-800">Kuesioner Anda telah diisi</h3>
                            </div>
                            <p class="text-gray-600">Kuesioner ketenagakerjaan Anda telah diisi. Data ini membantu kami untuk menyediakan layanan dan informasi yang lebih sesuai dengan kebutuhan Anda.</p>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <p class="text-sm text-gray-500">Nomor KK</p>
                                <p class="font-medium text-gray-800">{{ auth()->user()->kuesioner->kk }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Latar Belakang Pendidikan</p>
                                <p class="font-medium text-gray-800">{{ auth()->user()->kuesioner->latar_belakang_pendidikan }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Keterampilan Saat Ini</p>
                                <p class="font-medium text-gray-800">{{ auth()->user()->kuesioner->keterampilan_saat_ini ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Keterampilan Diharapkan</p>
                                <p class="font-medium text-gray-800">{{ auth()->user()->kuesioner->keterampilan_diharapkan ?? '-' }}</p>
                            </div>
                            <div class="md:col-span-2">
                                <p class="text-sm text-gray-500">Pengalaman Kerja</p>
                                <p class="font-medium text-gray-800">{{ auth()->user()->kuesioner->pengalaman_kerja ?? 'Tidak ada pengalaman kerja' }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Minat Bekerja di Luar Negeri</p>
                                <p class="font-medium text-gray-800">
                                    @if(auth()->user()->kuesioner->minat_luar_negeri)
                                        <span class="text-green-600">Ya</span>
                                    @else
                                        <span class="text-gray-600">Tidak</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                        
                        <!-- Button to Edit Form -->
                        <div class="flex justify-end mt-4 border-t border-gray-100 pt-4">
                            <button type="button" id="toggleEditForm" class="flex items-center text-green-600 px-4 py-2 border border-green-300 rounded-lg hover:bg-green-50 transition-colors">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                                Edit Kuesioner
                            </button>
                        </div>
                    @else
                        <!-- Kuesioner belum diisi - tampilkan informasi untuk mengisi -->
                        <div class="bg-green-50 p-5 rounded-xl mb-6">
                            <div class="flex items-center mb-3">
                                <div class="p-2 bg-green-100 rounded-lg mr-3">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <h3 class="font-medium text-green-800">Kuesioner Belum Diisi</h3>
                            </div>
                            <p class="text-gray-600">Kuesioner ketenagakerjaan membantu kami memahami kebutuhan dan keterampilan Anda. Data ini sangat berguna untuk menyediakan layanan dan informasi yang relevan.</p>
                            <div class="mt-4">
                                <button type="button" id="toggleForm" class="flex items-center bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                    </svg>
                                    Isi Kuesioner Sekarang
                                </button>
                            </div>
                        </div>
                    @endif

                    <!-- Form Kuesioner (hidden by default) -->
                    <div id="kuesionerForm" class="border-t border-gray-100 pt-6 mt-4" style="display: {{ old('kk') || session('errors') || session('error') ? 'block' : 'none' }}">
                        <h3 class="text-lg font-medium text-gray-800 mb-4">{{ auth()->user()->kuesioner ? 'Edit Kuesioner' : 'Isi Kuesioner Baru' }}</h3>
                        @if(session('error'))
                        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm text-red-700">{{ session('error') }}</p>
                                </div>
                            </div>
                        </div>
                        @endif
                        
                        <form action="{{ route('kuesioner.store') }}" method="POST" class="space-y-6">
                            @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="kk" class="block text-lg font-medium text-gray-700">Nomor Kartu Keluarga (KK)</label>
                            <input type="text" name="kk" id="kk" class="mt-2 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-lg px-4 py-2" value="{{ auth()->user()->kuesioner->kk ?? old('kk') }}" placeholder="Masukkan nomor KK (16 digit)">
                            @error('kk')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="latar_belakang_pendidikan" class="block text-lg font-medium text-gray-700">Latar Belakang Pendidikan</label>
                            <select name="latar_belakang_pendidikan" id="latar_belakang_pendidikan" class="mt-2 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-lg px-4 py-2">
                                <option value="">Pilih Latar Belakang Pendidikan</option>
                                <option value="Tidak Tamat SD/Sederajat" {{ (auth()->user()->kuesioner->latar_belakang_pendidikan ?? old('latar_belakang_pendidikan')) == 'Tidak Tamat SD/Sederajat' ? 'selected' : '' }}>Tidak Tamat SD/Sederajat</option>
                                <option value="Tamat SD/Sederajat" {{ (auth()->user()->kuesioner->latar_belakang_pendidikan ?? old('latar_belakang_pendidikan')) == 'Tamat SD/Sederajat' ? 'selected' : '' }}>Tamat SD/Sederajat</option>
                                <option value="Tamat SMP/Sederajat" {{ (auth()->user()->kuesioner->latar_belakang_pendidikan ?? old('latar_belakang_pendidikan')) == 'Tamat SMP/Sederajat' ? 'selected' : '' }}>Tamat SMP/Sederajat</option>
                                <option value="Tamat SMA/Sederajat" {{ (auth()->user()->kuesioner->latar_belakang_pendidikan ?? old('latar_belakang_pendidikan')) == 'Tamat SMA/Sederajat' ? 'selected' : '' }}>Tamat SMA/Sederajat</option>
                                <option value="Sarjana/Diploma (S1/D4)" {{ (auth()->user()->kuesioner->latar_belakang_pendidikan ?? old('latar_belakang_pendidikan')) == 'Sarjana/Diploma (S1/D4)' ? 'selected' : '' }}>Sarjana/Diploma (S1/D4)</option>
                                <option value="Magister (S2)" {{ (auth()->user()->kuesioner->latar_belakang_pendidikan ?? old('latar_belakang_pendidikan')) == 'Magister (S2)' ? 'selected' : '' }}>Magister (S2)</option>
                                <option value="Doktor (S3)" {{ (auth()->user()->kuesioner->latar_belakang_pendidikan ?? old('latar_belakang_pendidikan')) == 'Doktor (S3)' ? 'selected' : '' }}>Doktor (S3)</option>
                            </select>
                            @error('latar_belakang_pendidikan')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="pengalaman_kerja" class="block text-lg font-medium text-gray-700">Pengalaman Kerja</label>
                        <textarea name="pengalaman_kerja" id="pengalaman_kerja" rows="3" class="mt-2 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-lg px-4 py-2" placeholder="Contoh: 2 tahun sebagai kasir di minimarket, 1 tahun sebagai asisten rumah tangga">{{ auth()->user()->kuesioner->pengalaman_kerja ?? old('pengalaman_kerja') }}</textarea>
                        @error('pengalaman_kerja')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="keterampilan_saat_ini" class="block text-lg font-medium text-gray-700">Keterampilan Saat Ini</label>
                            <input type="text" name="keterampilan_saat_ini" id="keterampilan_saat_ini" class="mt-2 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-lg px-4 py-2" value="{{ auth()->user()->kuesioner->keterampilan_saat_ini ?? old('keterampilan_saat_ini') }}" placeholder="Contoh: Memasak, menjahit, mengoperasikan komputer">
                            @error('keterampilan_saat_ini')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="keterampilan_diharapkan" class="block text-lg font-medium text-gray-700">Keterampilan yang Diharapkan</label>
                            <input type="text" name="keterampilan_diharapkan" id="keterampilan_diharapkan" class="mt-2 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-lg px-4 py-2" value="{{ auth()->user()->kuesioner->keterampilan_diharapkan ?? old('keterampilan_diharapkan') }}" placeholder="Contoh: Bahasa Inggris, mengemudi, komputer">
                            @error('keterampilan_diharapkan')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="flex items-center">
                        <input type="hidden" name="minat_luar_negeri" value="0">
<input type="checkbox" name="minat_luar_negeri" id="minat_luar_negeri" class="form-checkbox h-5 w-5 text-blue-600" value="1" {{ (auth()->user()->kuesioner->minat_luar_negeri ?? old('minat_luar_negeri', 0)) ? 'checked' : '' }}>
                        <label for="minat_luar_negeri" class="ml-2 text-lg">Apakah Anda tertarik bekerja di luar negeri?</label>
                    </div>

                    <div class="flex justify-end space-x-4 mt-6 pt-6 border-t border-gray-100">
                        <button type="button" id="cancelForm" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700">
                            {{ auth()->user()->kuesioner ? 'Perbarui Kuesioner' : 'Simpan Kuesioner' }}
                        </button>
                    </div>
                </form>
            </div> <!-- Penutup div kuesionerForm -->
                
            @if(auth()->user()->kuesioner || !auth()->user()->kuesioner)
                <!-- JavaScript untuk toggle form -->
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const toggleFormBtn = document.getElementById('toggleForm');
                        const toggleEditFormBtn = document.getElementById('toggleEditForm');
                        const cancelFormBtn = document.getElementById('cancelForm');
                        const kuesionerForm = document.getElementById('kuesionerForm');
                        
                        if (toggleFormBtn) {
                            toggleFormBtn.addEventListener('click', function() {
                                kuesionerForm.style.display = 'block';
                                toggleFormBtn.parentElement.parentElement.style.display = 'none';
                            });
                        }
                        
                        if (toggleEditFormBtn) {
                            toggleEditFormBtn.addEventListener('click', function() {
                                kuesionerForm.style.display = 'block';
                                toggleEditFormBtn.parentElement.style.display = 'none';
                            });
                        }
                        
                        if (cancelFormBtn) {
                            cancelFormBtn.addEventListener('click', function() {
                                kuesionerForm.style.display = 'none';
                                if (toggleFormBtn) {
                                    toggleFormBtn.parentElement.parentElement.style.display = 'block';
                                }
                                if (toggleEditFormBtn) {
                                    toggleEditFormBtn.parentElement.style.display = 'flex';
                                }
                            });
                        }
                    });
                </script>
            @endif
            </x-dashboard.section> <!-- Penutup section kuesioner -->
            
            <!-- Pengaduan -->
            <x-dashboard.section id="pengaduan">
                <x-dashboard.section-header title="Pengaduan" accentColor="green">
                    <a href="{{ route('pengaduan.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                        <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
                        </svg>
                        Buat Pengaduan Baru
                    </a>
                </x-dashboard.section-header>

                @if($pengaduan->isEmpty())
                    <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                        <div class="p-6 bg-white border-b border-gray-200 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada pengaduan</h3>
                            <p class="mt-1 text-sm text-gray-500">Mulai dengan membuat pengaduan baru.</p>
                            <div class="mt-6">
                                <a href="{{ route('pengaduan.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                    <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
                                    </svg>
                                    Buat Pengaduan Baru
                                </a>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="bg-white shadow overflow-hidden sm:rounded-md">
                        <ul role="list" class="divide-y divide-gray-200">
                            @foreach($pengaduan->take(5) as $item)
                                <li>
                                    <a href="{{ route('pengaduan.show', $item->id) }}" class="block hover:bg-gray-50">
                                        <div class="px-4 py-4 sm:px-6">
                                            <div class="flex items-center justify-between">
                                                <p class="text-sm font-medium text-green-600 truncate">{{ $item->judul }}</p>
                                                <div class="ml-2 flex-shrink-0 flex">
                                                    @php
                                                        $statusClasses = [
                                                            'menunggu' => 'bg-yellow-100 text-yellow-800',
                                                            'diproses' => 'bg-blue-100 text-blue-800',
                                                            'selesai' => 'bg-green-100 text-green-800',
                                                        ][$item->status] ?? 'bg-gray-100 text-gray-800';
                                                    @endphp
                                                    <p class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusClasses }}">
                                                        {{ ucfirst($item->status) }}
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="mt-2 sm:flex sm:justify-between">
                                                <div class="sm:flex">
                                                    <p class="flex items-center text-sm text-gray-500">
                                                        <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                            <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd" />
                                                        </svg>
                                                        {{ $item->created_at->format('d M Y') }}
                                                    </p>
                                                </div>
                                                <div class="mt-2 flex items-center text-sm text-gray-500 sm:mt-0">
                                                    <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-3a1 1 0 00-.867.5 1 1 0 11-1.731-1A3 3 0 0113 8a3.001 3.001 0 01-2 2.83V11a1 1 0 11-2 0v-1a1 1 0 011-1 1 1 0 100-2zm0 8a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                                                    </svg>
                                                    {{ $item->status === 'selesai' ? 'Selesai' : 'Dalam Proses' }}
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                        <div class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
                            <div class="flex-1 flex justify-between sm:hidden">
                                <a href="{{ route('pengaduan.index') }}" class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                                    Lihat Semua
                                </a>
                            </div>
                            <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                                <div>
                                    <p class="text-sm text-gray-700">
                                        Menampilkan
                                        <span class="font-medium">{{ min($pengaduan->count(), 5) }}</span>
                                        dari
                                        <span class="font-medium">{{ $pengaduan->count() }}</span>
                                        hasil
                                    </p>
                                </div>
                                <div>
                                    <a href="{{ route('pengaduan.index') }}" class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                                        Lihat Semua
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </x-dashboard.section>

            <!-- Informasi Lowongan Terbaru - Card 1 -->
                <x-dashboard.section id="informasi-lowongan">
                    <x-dashboard.section-header title="Informasi Lowongan Terbaru" accentColor="green">
                        <a href="{{ route('lowongan.public') }}" class="flex items-center text-green-600 hover:text-green-800 transition-colors">
                            <span class="mr-1">Lihat Semua Lowongan</span>
                            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                            </svg>
                        </a>
                    </x-dashboard.section-header>
                    
                    @if($lowongans->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($lowongans->take(3) as $lowongan)
                            <x-dashboard.lowongan-card :lowongan="$lowongan" />
                        @endforeach
                    </div>
                    
                    @if($lowongans->count() > 3)
                        <div class="mt-4 text-center">
                            <a href="{{ route('lowongan.public') }}" class="inline-flex items-center px-4 py-2 bg-green-50 text-green-600 rounded-lg hover:bg-green-100 transition duration-150">
                                <span>Lihat {{ $lowongans->count() - 3 }} lowongan lainnya</span>
                                <svg class="ml-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L12.586 11H5a1 1 0 110-2h7.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                </svg>
                            </a>
                        </div>
                    @endif

                @else
                    <div class="text-center py-8 bg-green-50 rounded-lg">
                        <svg class="mx-auto h-12 w-12 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                        </svg>
                        <h3 class="mt-2 text-lg font-medium text-gray-900">Tidak ada lowongan tersedia</h3>
                        <p class="mt-1 text-gray-500">Silakan periksa kembali nanti untuk lowongan terbaru.</p>
                    </div>
                @endif
            </x-dashboard.section>

            <!-- Kelola Lowongan - Card 2 -->
            <x-dashboard.section id="kelola-lowongan" class="mt-8">
                <x-dashboard.section-header title="Kelola Lowongan Pekerjaan" accentColor="blue">
                </x-dashboard.section-header>
                
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <div class="flex items-center justify-between p-5 border-b border-gray-100">
                        <div>
                            <h3 class="text-lg font-medium text-gray-900">Lowongan Saya</h3>
                            <p class="text-sm text-gray-500 mt-1">Kelola lowongan pekerjaan yang telah Anda buat</p>
                        </div>
                        <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-1 rounded-full">{{ auth()->user()->informasiLowongans()->count() }} Lowongan</span>
                    </div>
                    
                    <div class="p-5 flex flex-col md:flex-row items-center justify-between gap-4">
                        <a href="{{ route('lowongan.index') }}" class="w-full md:w-auto flex items-center justify-center px-6 py-2.5 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                            <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                                <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd" />
                            </svg>
                            Kelola Lowongan Saya
                        </a>
                        
                        <a href="{{ route('lowongan.create') }}" class="w-full md:w-auto flex items-center justify-center px-6 py-2.5 bg-green-600 text-white rounded-md hover:bg-green-700 transition-colors">
                            <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
                            </svg>
                            Buat Lowongan
                        </a>
                    </div>
                </div>
            </x-dashboard.section>
        </main>
    </div>
    </div> <!-- End of flex-1 -->
</div>

<script src="{{ asset('js/dashboard.js') }}"></script>

@if(session('kuesioner_terisi'))
<script>
    document.body.setAttribute('data-kuesioner-terisi', true);
</script>
@endif

<!-- Animation styles are now included in dashboard.js -->
@endsection