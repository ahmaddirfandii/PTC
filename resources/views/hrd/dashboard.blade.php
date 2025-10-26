@extends('layouts.app')

@section('content')
<div class="flex flex-col min-h-screen bg-gray-100" data-theme-color="orange">
    <x-dashboard.mobile-menu-button themeColor="orange" />
    
    <!-- Main Content with Sidebar -->
    <div class="flex flex-1">
    
    <div class="flex flex-1 w-full">
        <x-dashboard.sidebar title="HRD Dashboard" subtitle="{{ $hrdData->nama_perusahaan }}" themeColor="orange">
            <x-slot name="navItems">
                <x-dashboard.sidebar-item target="ringkasan" text="Ringkasan" themeColor="orange" icon="<path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6' />" />
                <x-dashboard.sidebar-item target="informasi-perusahaan" text="Informasi Perusahaan" themeColor="orange" icon="<path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4' />" />
                <x-dashboard.sidebar-item target="statistik-lowongan" text="Statistik Lowongan" themeColor="orange" icon="<path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z' />" />
                <a href="{{ route('hrd.applicants') }}" class="group flex items-center px-3 py-2.5 sm:px-4 sm:py-3 text-gray-700 hover:bg-orange-50 rounded-xl hover:text-orange-600 transition-all duration-200 ease-in-out">
                    <span class="flex items-center w-full">
                        <span class="w-1.5 h-1.5 rounded-full bg-transparent group-hover:bg-orange-600 mr-3 transition-all duration-200 ease-in-out"></span>
                        <svg class="w-5 h-5 mr-3 text-gray-400 group-hover:text-orange-500 transition-colors duration-200 ease-in-out flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <span class="font-medium truncate">Daftar Pelamar</span>
                    </span>
                </a>
                <x-dashboard.sidebar-item target="menu-cepat" text="Menu Cepat" themeColor="orange" icon="<path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M13 10V3L4 14h7v7l9-11h-7z' />" />
            </x-slot>
        </x-dashboard.sidebar>

        <!-- Main Content -->
        <main class="flex-1 w-0 min-w-0 p-4 sm:p-6 lg:p-8 overflow-x-hidden">
            <div class="max-w-7xl mx-auto">
                <x-dashboard.header :userName="$hrdData->nama_perusahaan" />

            <!-- Ringkasan -->
            <x-dashboard.section id="ringkasan">
                <x-dashboard.section-header title="Ringkasan" accentColor="orange" />
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <x-dashboard.info-card title="Total Lowongan" iconColor="orange" icon="<path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z' />">
                        <p class="text-3xl font-bold text-gray-900">{{ $totalLowongan }}</p>
                        <p class="text-sm text-gray-500 mt-1">Semua lowongan yang dibuat</p>
                    </x-dashboard.info-card>

                    <x-dashboard.info-card title="Lowongan Aktif" iconColor="green" icon="<path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z' />">
                        <p class="text-3xl font-bold text-gray-900">{{ $lowonganAktif }}</p>
                        <p class="text-sm text-gray-500 mt-1">Lowongan yang sedang aktif</p>
                    </x-dashboard.info-card>

                    <x-dashboard.info-card title="Menunggu Persetujuan" iconColor="yellow" icon="<path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z' />">
                        <p class="text-3xl font-bold text-gray-900">{{ $lowonganMenunggu }}</p>
                        <p class="text-sm text-gray-500 mt-1">Menunggu verifikasi admin</p>
                    </x-dashboard.info-card>

                    <x-dashboard.info-card title="Lowongan Ditutup" iconColor="red" icon="<path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M6 18L18 6M6 6l12 12' />">
                        <p class="text-3xl font-bold text-gray-900">{{ $lowonganDitutup }}</p>
                        <p class="text-sm text-gray-500 mt-1">Lowongan yang sudah ditutup</p>
                    </x-dashboard.info-card>
                </div>
            </x-dashboard.section>

            <!-- Informasi Perusahaan -->
            <x-dashboard.section id="informasi-perusahaan">
                <x-dashboard.section-header title="Informasi Perusahaan" accentColor="orange" />
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div>
                        <p class="text-sm text-gray-500">NIB</p>
                        <p class="font-medium text-gray-800">{{ $hrdData->nib }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Nama Perusahaan</p>
                        <p class="font-medium text-gray-800">{{ $hrdData->nama_perusahaan }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Bentuk Badan Usaha</p>
                        <p class="font-medium text-gray-800">{{ $hrdData->bentuk_badan_usaha }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Bidang Usaha</p>
                        <p class="font-medium text-gray-800">{{ $hrdData->bidang_usaha }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Nomor Kontak</p>
                        <p class="font-medium text-gray-800">{{ $hrdData->no_kontak_hrd }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Alamat</p>
                        <p class="font-medium text-gray-800">{{ $hrdData->alamat_domisili }}</p>
                    </div>
                </div>
            </x-dashboard.section>

            <!-- Statistik Lowongan -->
            <x-dashboard.section id="statistik-lowongan">
                <x-dashboard.section-header title="Statistik Lowongan" accentColor="orange" />
                
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Status Lowongan</h3>
                            <div class="space-y-3">
                                <div class="flex items-center justify-between p-3 bg-orange-50 rounded-lg">
                                    <span class="text-sm font-medium text-gray-700">Total Lowongan</span>
                                    <span class="text-lg font-bold text-orange-600">{{ $totalLowongan }}</span>
                                </div>
                                <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                                    <span class="text-sm font-medium text-gray-700">Aktif</span>
                                    <span class="text-lg font-bold text-green-600">{{ $lowonganAktif }}</span>
                                </div>
                                <div class="flex items-center justify-between p-3 bg-yellow-50 rounded-lg">
                                    <span class="text-sm font-medium text-gray-700">Menunggu</span>
                                    <span class="text-lg font-bold text-yellow-600">{{ $lowonganMenunggu }}</span>
                                </div>
                                <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg">
                                    <span class="text-sm font-medium text-gray-700">Ditutup</span>
                                    <span class="text-lg font-bold text-red-600">{{ $lowonganDitutup }}</span>
                                </div>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Tambahan</h3>
                            <div class="space-y-3">
                                <div class="p-4 bg-blue-50 rounded-lg">
                                    <div class="flex items-center">
                                        <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span class="text-sm text-gray-700">Lowongan yang menunggu persetujuan akan diverifikasi oleh admin dalam 1-2 hari kerja.</span>
                                    </div>
                                </div>
                                <div class="p-4 bg-purple-50 rounded-lg">
                                    <div class="flex items-center">
                                        <svg class="w-5 h-5 text-purple-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span class="text-sm text-gray-700">Pastikan informasi lowongan lengkap dan akurat untuk mempercepat proses verifikasi.</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </x-dashboard.section>

            <!-- Menu Cepat -->
            <x-dashboard.section id="menu-cepat">
                <x-dashboard.section-header title="Menu Cepat" accentColor="orange" />
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <a href="{{ route('hrd.lowongan.index') }}" class="group block p-6 bg-white rounded-lg shadow-sm hover:shadow-md transition-all duration-200 border-2 border-transparent hover:border-orange-500">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-orange-100 rounded-lg p-3 group-hover:bg-orange-500 transition-colors duration-200">
                                <svg class="w-6 h-6 text-orange-600 group-hover:text-white transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-base font-semibold text-gray-900 group-hover:text-orange-600 transition-colors duration-200">Kelola Lowongan</p>
                                <p class="text-sm text-gray-600">Lihat dan kelola semua lowongan</p>
                            </div>
                        </div>
                    </a>

                    <a href="{{ route('hrd.lowongan.create') }}" class="group block p-6 bg-white rounded-lg shadow-sm hover:shadow-md transition-all duration-200 border-2 border-transparent hover:border-green-500">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-green-100 rounded-lg p-3 group-hover:bg-green-500 transition-colors duration-200">
                                <svg class="w-6 h-6 text-green-600 group-hover:text-white transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-base font-semibold text-gray-900 group-hover:text-green-600 transition-colors duration-200">Buat Lowongan Baru</p>
                                <p class="text-sm text-gray-600">Posting lowongan pekerjaan baru</p>
                            </div>
                        </div>
                    </a>

                    <a href="{{ route('lowongan.public') }}" class="group block p-6 bg-white rounded-lg shadow-sm hover:shadow-md transition-all duration-200 border-2 border-transparent hover:border-purple-500">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-purple-100 rounded-lg p-3 group-hover:bg-purple-500 transition-colors duration-200">
                                <svg class="w-6 h-6 text-purple-600 group-hover:text-white transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-base font-semibold text-gray-900 group-hover:text-purple-600 transition-colors duration-200">Lihat Lowongan Publik</p>
                                <p class="text-sm text-gray-600">Lihat semua lowongan yang tersedia</p>
                            </div>
                        </div>
                    </a>
                </div>
            </x-dashboard.section>

            </div>
        </main>
    </div>
    </div>
</div>

<script src="{{ asset('js/dashboard.js') }}"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const sections = document.querySelectorAll('[id]');
    const navItems = document.querySelectorAll('[data-target]');
    
    // Smooth scroll to section
    navItems.forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('data-target');
            const targetSection = document.getElementById(targetId);
            
            if (targetSection) {
                targetSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
    
    // Highlight active section on scroll
    const observerOptions = {
        root: null,
        rootMargin: '-20% 0px -70% 0px',
        threshold: 0
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const id = entry.target.getAttribute('id');
                
                // Remove active class from all items
                navItems.forEach(item => {
                    item.classList.remove('active-menu-item');
                });
                
                // Add active class to current item
                const activeItem = document.querySelector(`[data-target="${id}"]`);
                if (activeItem) {
                    activeItem.classList.add('active-menu-item');
                }
            }
        });
    }, observerOptions);
    
    sections.forEach(section => {
        if (section.id) {
            observer.observe(section);
        }
    });
});
</script>
@endsection
