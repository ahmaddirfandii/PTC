@extends('layouts.app')

@section('content')
<div class="flex flex-col min-h-screen bg-gray-100">
    <x-dashboard.mobile-menu-button themeColor="orange" />
    
    <!-- Main Content with Sidebar -->
    <div class="flex flex-1">
    
    <div class="flex flex-1 w-full">
        <x-dashboard.sidebar title="HRD Dashboard" subtitle="{{ $hrdData->nama_perusahaan }}" themeColor="orange">
            <x-slot name="navItems">
                <a href="{{ route('hrd.dashboard') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-orange-50 hover:text-orange-600 rounded-lg transition-all duration-200 group">
                    <svg class="w-5 h-5 mr-3 text-gray-400 group-hover:text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6' />
                    </svg>
                    <span class="font-medium">Dashboard</span>
                </a>
                <a href="{{ route('hrd.applicants') }}" class="flex items-center px-4 py-3 bg-orange-50 text-orange-600 rounded-lg transition-all duration-200 group">
                    <svg class="w-5 h-5 mr-3 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <span class="font-medium">Daftar Pelamar</span>
                </a>
                <a href="{{ route('hrd.lowongan.index') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-orange-50 hover:text-orange-600 rounded-lg transition-all duration-200 group">
                    <svg class="w-5 h-5 mr-3 text-gray-400 group-hover:text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    <span class="font-medium">Kelola Lowongan</span>
                </a>
            </x-slot>
        </x-dashboard.sidebar>

        <!-- Main Content -->
        <main class="flex-1 w-0 min-w-0 p-4 sm:p-6 lg:p-8 overflow-x-hidden">
            <div class="max-w-5xl mx-auto">
                <!-- Back Button -->
                <div class="mb-6">
                    <a href="{{ route('hrd.applicants') }}" class="inline-flex items-center text-sm text-gray-600 hover:text-orange-600 transition-colors duration-200">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Kembali ke Daftar Pelamar
                    </a>
                </div>

                <!-- Header -->
                <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                    <div class="flex items-start justify-between">
                        <div class="flex items-center">
                            <div class="h-16 w-16 rounded-full bg-gradient-to-br from-orange-400 to-orange-600 flex items-center justify-center text-white text-2xl font-bold">
                                {{ strtoupper(substr($application->nama_lengkap, 0, 1)) }}
                            </div>
                            <div class="ml-4">
                                <h1 class="text-2xl font-bold text-gray-900">{{ $application->nama_lengkap }}</h1>
                                <p class="text-sm text-gray-600 mt-1">Melamar untuk: <span class="font-medium text-orange-600">{{ $application->lowongan->judul ?? 'N/A' }}</span></p>
                            </div>
                        </div>
                        <div class="text-right">
                            @if($application->status === 'applied')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                    Melamar
                                </span>
                            @elseif($application->status === 'clicked')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                    Diklik
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">
                                    {{ ucfirst($application->status) }}
                                </span>
                            @endif
                            <p class="text-xs text-gray-500 mt-2">Melamar pada: {{ \Carbon\Carbon::parse($application->applied_at)->format('d M Y, H:i') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Personal Information -->
                <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        Informasi Pribadi
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <p class="text-sm text-gray-500">NIK</p>
                            <p class="font-medium text-gray-900">{{ $application->nik ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Email</p>
                            <p class="font-medium text-gray-900">{{ $application->email }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Nomor Telepon</p>
                            <p class="font-medium text-gray-900">{{ $application->telepon ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Jenis Kelamin</p>
                            <p class="font-medium text-gray-900">{{ $application->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Tanggal Lahir</p>
                            <p class="font-medium text-gray-900">{{ $application->tanggal_lahir ? \Carbon\Carbon::parse($application->tanggal_lahir)->format('d M Y') : '-' }}</p>
                        </div>
                        <div class="md:col-span-2">
                            <p class="text-sm text-gray-500">Alamat</p>
                            <p class="font-medium text-gray-900">{{ $application->alamat ?? '-' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Education & Experience -->
                <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        Pendidikan & Pengalaman
                    </h2>
                    <div class="space-y-4">
                        <div>
                            <p class="text-sm text-gray-500">Pendidikan Terakhir</p>
                            <p class="font-medium text-gray-900">{{ $application->pendidikan_terakhir ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Pengalaman Kerja</p>
                            <div class="font-medium text-gray-900 whitespace-pre-line">{{ $application->pengalaman_kerja ?? 'Tidak ada pengalaman kerja' }}</div>
                        </div>
                        @if($application->user && $application->user->kuesioner)
                        <div>
                            <p class="text-sm text-gray-500 mb-2">Keterampilan Saat Ini</p>
                            <div class="font-medium text-gray-900 whitespace-pre-line bg-gray-50 p-3 rounded-lg">
                                {{ $application->user->kuesioner->keterampilan_saat_ini ?? 'Tidak ada data' }}
                            </div>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 mb-2">Keterampilan yang Diharapkan</p>
                            <div class="font-medium text-gray-900 whitespace-pre-line bg-gray-50 p-3 rounded-lg">
                                {{ $application->user->kuesioner->keterampilan_diharapkan ?? 'Tidak ada data' }}
                            </div>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 mb-2">Minat Kerja Luar Negeri</p>
                            <div class="font-medium text-gray-900">
                                @if($application->user->kuesioner->minat_luar_negeri)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                        Ya, Berminat
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                        Tidak Berminat
                                    </span>
                                @endif
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Application Details -->
                <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Detail Lamaran
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <p class="text-sm text-gray-500">Posisi yang Dilamar</p>
                            <p class="font-medium text-gray-900">{{ $application->lowongan->judul ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Perusahaan</p>
                            <p class="font-medium text-gray-900">{{ $application->lowongan->perusahaan ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Tanggal Melamar</p>
                            <p class="font-medium text-gray-900">{{ \Carbon\Carbon::parse($application->applied_at)->format('d M Y, H:i') }}</p>
                        </div>
                        @if($application->viewed_at)
                        <div>
                            <p class="text-sm text-gray-500">Dilihat Pada</p>
                            <p class="font-medium text-gray-900">{{ \Carbon\Carbon::parse($application->viewed_at)->format('d M Y, H:i') }}</p>
                        </div>
                        @endif
                        @if($application->clicked_at)
                        <div>
                            <p class="text-sm text-gray-500">Link Diklik Pada</p>
                            <p class="font-medium text-gray-900">{{ \Carbon\Carbon::parse($application->clicked_at)->format('d M Y, H:i') }}</p>
                        </div>
                        @endif
                        <div>
                            <p class="text-sm text-gray-500">IP Address</p>
                            <p class="font-medium text-gray-900">{{ $application->ip_address ?? '-' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Approval Status -->
                @if(session('success'))
                <div class="bg-green-50 border-l-4 border-green-400 p-4 mb-6 rounded-lg">
                    <div class="flex">
                        <svg class="h-5 w-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <p class="ml-3 text-sm text-green-700">{{ session('success') }}</p>
                    </div>
                </div>
                @endif

                @if($application->approval_status !== 'pending')
                <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Status Persetujuan</h2>
                    @if($application->approval_status === 'accepted')
                        <div class="bg-green-50 border-l-4 border-green-400 p-4 rounded-lg">
                            <div class="flex items-center">
                                <svg class="h-6 w-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-green-800">Pelamar Diterima</p>
                                    <p class="text-xs text-green-700 mt-1">Diterima pada: {{ \Carbon\Carbon::parse($application->approved_at)->format('d M Y, H:i') }}</p>
                                </div>
                            </div>
                        </div>
                    @elseif($application->approval_status === 'rejected')
                        <div class="bg-red-50 border-l-4 border-red-400 p-4 rounded-lg">
                            <div class="flex items-start">
                                <svg class="h-6 w-6 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-red-800">Pelamar Ditolak</p>
                                    <p class="text-xs text-red-700 mt-1">Ditolak pada: {{ \Carbon\Carbon::parse($application->rejected_at)->format('d M Y, H:i') }}</p>
                                    @if($application->rejection_reason)
                                    <p class="text-sm text-red-700 mt-2"><strong>Alasan:</strong> {{ $application->rejection_reason }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
                @endif

                <!-- Actions -->
                <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Aksi</h2>
                    <div class="flex flex-wrap gap-3">
                        @if($application->external_url)
                        <a href="{{ $application->external_url }}" target="_blank" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-orange-600 hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 transition-colors duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                            </svg>
                            Buka Link Pendaftaran
                        </a>
                        @endif
                        <a href="mailto:{{ $application->email }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 transition-colors duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            Kirim Email
                        </a>
                        @if($application->telepon)
                        <a href="tel:{{ $application->telepon }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 transition-colors duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            Hubungi via Telepon
                        </a>
                        @endif
                    </div>
                </div>

                <!-- Approval Actions -->
                @if($application->approval_status === 'pending')
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Keputusan Lamaran</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Accept Button -->
                        <form action="{{ route('hrd.applicants.approve', $application->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menerima pelamar ini?')">
                            @csrf
                            <button type="submit" class="w-full inline-flex justify-center items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors duration-200">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Terima Pelamar
                            </button>
                        </form>

                        <!-- Reject Button -->
                        <button type="button" onclick="openRejectModal()" class="w-full inline-flex justify-center items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors duration-200">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Tolak Pelamar
                        </button>
                    </div>
                </div>

                <!-- Reject Modal -->
                <div id="rejectModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
                    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
                        <div class="mt-3">
                            <h3 class="text-lg font-medium leading-6 text-gray-900 mb-4">Alasan Penolakan</h3>
                            <form action="{{ route('hrd.applicants.reject', $application->id) }}" method="POST">
                                @csrf
                                <div class="mb-4">
                                    <label for="rejection_reason" class="block text-sm font-medium text-gray-700 mb-2">Masukkan alasan penolakan:</label>
                                    <textarea id="rejection_reason" name="rejection_reason" rows="4" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500" placeholder="Contoh: Kualifikasi tidak sesuai dengan kebutuhan perusahaan..."></textarea>
                                    @error('rejection_reason')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div class="flex gap-3">
                                    <button type="button" onclick="closeRejectModal()" class="flex-1 px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition-colors duration-200">
                                        Batal
                                    </button>
                                    <button type="submit" class="flex-1 px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition-colors duration-200">
                                        Tolak
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </main>
    </div>
    </div>
</div>

<script src="{{ asset('js/dashboard.js') }}"></script>
<script>
function openRejectModal() {
    document.getElementById('rejectModal').classList.remove('hidden');
}

function closeRejectModal() {
    document.getElementById('rejectModal').classList.add('hidden');
}

// Close modal when clicking outside
document.getElementById('rejectModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeRejectModal();
    }
});
</script>
@endsection
