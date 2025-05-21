@extends('layouts.app')

@section('content')
<div class="flex flex-col min-h-screen bg-gray-100" data-theme-color="blue">
    <x-dashboard.mobile-menu-button themeColor="blue" />
    
    <!-- Main Content with Sidebar -->
    <div class="flex flex-1">
    
    <div class="flex flex-1 w-full">
        <x-dashboard.sidebar title="BAK Dashboard" subtitle="Bukan Angkatan Kerja" themeColor="blue">
            <x-slot name="navItems">
                <x-dashboard.sidebar-item target="informasi-pribadi" text="Informasi Pribadi" themeColor="blue" icon="<path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z' />" />
                <x-dashboard.sidebar-item target="status-pekerjaan" text="Status Pekerjaan" themeColor="blue" icon="<path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z' />" />
                <x-dashboard.sidebar-item target="kuesioner" text="Kuesioner" themeColor="blue" icon="<path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2' />" />
                <x-dashboard.sidebar-item target="informasi-lowongan" text="Informasi Lowongan" themeColor="blue" icon="<path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z' />" />
            </x-slot>
        </x-dashboard.sidebar>

        <!-- Main Content -->
        <main class="flex-1 w-0 min-w-0 p-4 sm:p-6 lg:p-8 overflow-x-hidden">
            <div class="max-w-7xl mx-auto">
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
                <x-dashboard.section-header title="Status Pekerjaan" accentColor="blue" statusText="{{ auth()->user()->kategori_kerja }}" statusColor="blue" />
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <x-dashboard.info-card title="Profesi Utama" iconColor="blue" icon="<path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z' />">
                            <p class="text-2xl font-bold text-gray-800">{{ auth()->user()->profesi ?: '-' }}</p>
                            <div class="mt-4">
                                <a href="{{ route('profesi-utama') }}" class="inline-flex items-center px-4 py-2 border border-blue-300 rounded-md shadow-sm text-sm font-medium text-blue-700 bg-white hover:bg-blue-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    <svg class="-ml-1 mr-2 h-5 w-5 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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
                                <a href="{{ route('profesi-lain') }}" class="inline-flex items-center px-4 py-2 border border-blue-300 rounded-md shadow-sm text-sm font-medium text-blue-700 bg-white hover:bg-blue-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    <svg class="-ml-1 mr-2 h-5 w-5 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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
                    <div class="mt-6 p-4 bg-blue-50 rounded-lg border border-blue-100">
                        <h4 class="font-medium text-blue-800 mb-2">Ringkasan Keterampilan</h4>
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
                <x-dashboard.section-header title="Kuesioner Ketenagakerjaan" accentColor="blue" statusText="Tidak Tersedia" statusColor="gray" />

                <!-- Informasi bahwa BAK tidak dapat mengakses kuesioner -->
                <div class="bg-gray-50 p-5 rounded-xl mb-6">
                    <div class="flex items-center mb-3">
                        <div class="p-2 bg-gray-100 rounded-lg mr-3">
                            <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="font-medium text-gray-800">Fitur Tidak Tersedia</h3>
                    </div>
                    <p class="text-gray-600">Kuesioner ketenagakerjaan hanya tersedia untuk Angkatan Kerja (AKB dan AKTB). Sebagai Bukan Angkatan Kerja (BAK), Anda tidak perlu mengisi kuesioner ini.</p>
                </div>
            </x-dashboard.section>

            <!-- Informasi Lowongan -->
            <x-dashboard.section id="informasi-lowongan">
                <x-dashboard.section-header title="Informasi Lowongan Terbaru" accentColor="blue">
                    <a href="{{ route('lowongan.index') }}" class="flex items-center text-blue-600 hover:text-blue-800 transition-colors">
                        <span class="mr-1">Lihat Semua</span>
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L12.586 11H5a1 1 0 110-2h7.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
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
                            <a href="{{ route('lowongan.index') }}" class="inline-flex items-center px-4 py-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition duration-150">
                                <span>Lihat {{ $lowongans->count() - 3 }} lowongan lainnya</span>
                                <svg class="ml-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L12.586 11H5a1 1 0 110-2h7.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                </svg>
                            </a>
                        </div>
                    @endif
                @else
                    <div class="text-center py-8 bg-blue-50 rounded-lg">
                        <svg class="mx-auto h-12 w-12 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                        </svg>
                        <h3 class="mt-2 text-lg font-medium text-gray-900">Tidak ada lowongan tersedia</h3>
                        <p class="mt-1 text-gray-500">Silakan periksa kembali nanti untuk lowongan terbaru.</p>
                    </div>
                @endif
            </x-dashboard.section>
            </div>
        </main>
    </div>
    </div> <!-- End of flex-1 -->
</div>

<script src="{{ asset('js/dashboard.js') }}"></script>

@if(session('kuesioner_terisi'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.body.setAttribute('data-kuesioner-terisi', true);
    });
</script>
@endif

<style>
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translate3d(0, 30px, 0);
        }
        to {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }
    }
    
    @keyframes fadeOutDown {
        from {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }
        to {
            opacity: 0;
            transform: translate3d(0, 30px, 0);
        }
    }
    
    .animate-fadeInUp {
        animation: fadeInUp 0.3s ease-out;
    }
    
    .animate-fadeOutDown {
        animation: fadeOutDown 0.3s ease-in forwards;
    }
    
    .hover\:scale-102:hover {
        transform: scale(1.02);
    }
</style>
@endsection