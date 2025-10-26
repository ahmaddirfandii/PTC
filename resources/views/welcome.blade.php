@extends('layouts.app')

@php
    use App\Helpers\DateHelper;
@endphp

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
<style>
    /* Custom Animations */
    @keyframes blob {
        0% { transform: translate(0px, 0px) scale(1); }
        33% { transform: translate(30px, -50px) scale(1.1); }
        66% { transform: translate(-20px, 20px) scale(0.9); }
        100% { transform: translate(0px, 0px) scale(1); }
    }
    
    .animate-blob {
        animation: blob 7s infinite;
    }
    
    .animation-delay-2000 { animation-delay: 2s; }
    .animation-delay-4000 { animation-delay: 4s; }
    
    /* Smooth Transitions */
    #profile-image,
    #profile-title {
        transition: opacity 0.3s ease-in-out, transform 0.3s ease-in-out;
    }
    
    /* Gradient Text Animation */
    .gradient-text {
        background: linear-gradient(90deg, #3b82f6, #8b5cf6, #ec4899);
        background-size: 200% auto;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: gradient 8s linear infinite;
    }
    
    @keyframes gradient {
        0% { background-position: 0% center; }
        50% { background-position: 100% center; }
        100% { background-position: 0% center; }
    }
    
    /* Scroll Down Animation */
    @keyframes bounce {
        0%, 20%, 50%, 80%, 100% { transform: translateY(0) translateX(-50%); }
        40% { transform: translateY(-20px) translateX(-50%); }
        60% { transform: translateY(-10px) translateX(-50%); }
    }
    
    .animate-bounce { animation: bounce 2s infinite; }
    
    /* Glass Morphism Effect */
    .glass-card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    /* Profile Image Container */
    .profile-image-container {
        position: relative;
        overflow: hidden;
        border-radius: 1rem;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
    
    .profile-image-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(
            to bottom,
            rgba(0, 0, 0, 0.2) 0%,
            rgba(0, 0, 0, 0.6) 100%
        );
        z-index: 1;
    }
    
    /* Custom animations */
    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
        100% { transform: translateY(0px); }
    }
    
    .floating { animation: float 6s ease-in-out infinite; }
    .delay-1 { animation-delay: 0s; }
    .delay-2 { animation-delay: 1s; }
    .delay-3 { animation-delay: 2s; }
</style>
@endpush

@section('content')
<!-- Hero Section -->
<div class="relative bg-gradient-to-br from-blue-700 via-blue-800 to-indigo-900 overflow-hidden min-h-screen flex items-center">
    <!-- Animated Background Elements -->
    <div class="absolute inset-0 overflow-hidden opacity-20">
        <div class="absolute -top-1/2 -left-1/2 w-[200%] h-[200%] bg-[url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI2MCIgaGVpZ2h0PSI2MCIgdmlld0JveD0iMCAwIDYwIDYwIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxnIGZpbGw9IiNmZmZmZmYiIGZpbGwtb3BhY2l0eT0iMC4xIj48cGF0aCBkPSJNMzYgMzRjMC0yLjIwOS0xLjc5MS00LTQtNHMtNCAxLjc5MS00IDQgMS43OTEgNCA0IDQgNC0xLjc5MSA0LTR6Ii8+PC9nPjwvZz48L3N2Zz4=')]"></div>
    </div>
    
    <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>
    
    <div class="relative z-10 w-full py-20 px-4 sm:px-6 lg:px-8 mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center max-w-7xl mx-auto">
            <!-- Left Column: Content -->
            <div class="text-center lg:text-left" data-aos="fade-right" data-aos-duration="800">
                <!-- Badge -->
                <div class="inline-flex items-center px-4 py-2 rounded-full bg-white/10 backdrop-blur-sm text-blue-100 text-sm font-medium mb-6 border border-white/20">
                    <span class="w-2 h-2 rounded-full bg-blue-400 mr-2 animate-pulse"></span>
                    Selamat Datang di Portal Resmi
                </div>
                
                <!-- Main Heading -->
                <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold text-white leading-tight mb-6">
                    <span class="block mb-2">Teknologi Sistem Manajemen</span>
                    <span class="bg-clip-text text-transparent bg-gradient-to-r from-blue-300 to-blue-100">
                        Ketenagakerjaan
                    </span>
                    <span class="block text-blue-200">Kota Parepare</span>
                </h1>
                
                <!-- Description -->
                <p class="text-lg md:text-xl text-blue-100 max-w-xl mx-auto lg:mx-0 mb-10 leading-relaxed">
                    Portal resmi Dinas Tenaga Kerja Kota Parepare yang menyediakan pelayanan kerja, informasi lowongan pekerjaan, dan layanan ketenagakerjaan lainnya.
                </p>
                
                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    <a href="{{ route('register') }}" class="px-8 py-4 bg-white text-blue-600 font-semibold rounded-lg border-2 border-blue-400 hover:bg-gray-50 transition-all duration-300 transform hover:-translate-y-1 hover:shadow-lg flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z" clip-rule="evenodd" />
                        </svg>
                        Register
                    </a>
                    <a href="{{ route('login') }}" class="px-8 py-4 bg-blue-600 text-white font-semibold rounded-lg border-2 border-blue-400 hover:bg-blue-700 transition-all duration-300 transform hover:-translate-y-1 hover:shadow-lg flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                        </svg>
                        Login
                    </a>
                </div>
                
                <!-- Quick Stats -->
                <div class="mt-12 grid grid-cols-2 gap-4 max-w-md mx-auto lg:mx-0">
                    <div class="bg-white/10 backdrop-blur-sm p-4 rounded-xl border border-white/10 hover:bg-white/20 transition-colors duration-300">
                        <div class="text-2xl font-bold text-white">{{ number_format($jumlahLowongan) }}+</div>
                        <div class="text-blue-100 text-sm">Lowongan Tersedia</div>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm p-4 rounded-xl border border-white/10 hover:bg-white/20 transition-colors duration-300">
                        <div class="text-2xl font-bold text-white">{{ number_format($jumlahPendudukUsiaKerja) }}+</div>
                        <div class="text-blue-100 text-sm">Penduduk Usia Kerja</div>
                    </div>
                </div>
            </div>
            
            <!-- Right Column: Profile Card -->
            <div class="relative" data-aos="fade-left" data-aos-duration="800" data-aos-delay="200">
                <div class="relative max-w-md mx-auto">
                    <!-- Decorative Elements -->
                    <div class="absolute -top-6 -left-6 w-24 h-24 bg-blue-500 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob"></div>
                    <div class="absolute -bottom-8 -right-6 w-24 h-24 bg-indigo-500 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob animation-delay-2000"></div>
                    <div class="absolute top-1/2 -right-10 w-24 h-24 bg-blue-400 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob animation-delay-4000"></div>
                                        <!-- Profile Card -->
                    <div class="relative bg-white/90 backdrop-blur-lg rounded-2xl overflow-hidden shadow-2xl transform transition-all duration-500 hover:scale-[1.02] border border-white/20">
                        <!-- Header Badge -->
                        
                        
                        <!-- Profile Image -->
                        <div class="relative overflow-hidden pt-10 px-6">
                            <div class="relative overflow-hidden rounded-2xl shadow-2xl" style="padding-top: 120%;">
                                <div id="profile-image-container" class="absolute inset-0">
                                    <!-- Default image will be set by JavaScript -->
                                    <img 
                                        id="profile-image"
                                        src="" 
                                        alt="" 
                                        class="absolute top-0 left-0 w-full h-full object-cover transition-all duration-1000 ease-in-out opacity-0"
                                        onerror="this.onerror=null; this.src='https://via.placeholder.com/400x500?text=Kadisnakertrans'"
                                    />
                                </div>
                                <!-- Decorative Border -->
                                <div class="absolute inset-0 border-4 border-white/20 rounded-2xl pointer-events-none"></div>
                                
                                <!-- Navigation Dots -->
                                <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-2 z-10">
                                    <button class="profile-dot w-2 h-2 rounded-full bg-white/50 hover:bg-white transition-colors" data-index="0" aria-label="Tampilkan Kepala Dinas"></button>
                                    <button class="profile-dot w-2 h-2 rounded-full bg-white/50 hover:bg-white transition-colors" data-index="1" aria-label="Tampilkan Walikota"></button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Profile Info -->
                        <div id="profile-title" class="p-6 text-center transition-all duration-500">
                            <div class="mb-2">
                                <h3 class="text-2xl font-bold text-gray-800">Kepala Dinas Tenaga Kerja</h3>
                                <p class="text-blue-600 font-medium">Kota Parepare</p>
                            </div>
                            <p class="text-sm text-gray-600 mt-2">Selamat Datang di Portal Resmi Kami</p>
                            
                            <!-- Navigation Dots -->
                            <div class="flex justify-center mt-4 space-x-2">
                                <button class="profile-dot w-2 h-2 rounded-full bg-blue-300 opacity-50" data-index="0"></button>
                                <button class="profile-dot w-2 h-2 rounded-full bg-blue-300 opacity-50" data-index="1"></button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Floating Elements -->
                <div class="absolute -bottom-8 -left-8 w-16 h-16 bg-blue-400/30 rounded-full blur-xl"></div>
                <div class="absolute -top-8 -right-8 w-20 h-20 bg-indigo-400/30 rounded-full blur-xl"></div>
            </div>
        </div>
    </div>
    
    <!-- Scroll Down Indicator -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
        <a href="#bidang" class="text-white/60 hover:text-white transition-colors">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
            </svg>
        </a>
    </div>
    </div>
</div>

<!-- Section Bidang-bidang -->
<div id="bidang" class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">
                Bidang-bidang
            </h2>
            <p class="mt-3 max-w-2xl mx-auto text-xl text-gray-500">
                Bidang-bidang Dinas Tenaga Kerja Kota Parepare
            </p>
        </div>

        <!-- Baris 1: 3 Bidang Utama -->
        <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Bidang 1: Sekretariat -->
            <a href="/bidang/sekretariat" class="group flex flex-col h-full bg-gradient-to-br from-pink-500 to-pink-400 p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center space-x-4">
                    <div class="p-3 bg-white/20 rounded-xl backdrop-blur-sm">
                        <svg class="h-10 w-10 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-white">Sekretariat</h3>
                </div>
                <p class="mt-4 text-white/90 text-sm">
                    Mengkoordinasikan perencanaan, pengelolaan keuangan, dan administrasi umum
                </p>
            </a>

            <!-- Bidang 2: Penempatan dan Pelatihan Ketenagakerjaan -->
            <a href="/bidang/penempatan-pelatihan" class="group flex flex-col h-full bg-gradient-to-br from-blue-500 to-blue-400 p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center space-x-4">
                    <div class="p-3 bg-white/20 rounded-xl backdrop-blur-sm">
                        <svg class="h-10 w-10 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-white">Penempatan dan Pelatihan Ketenagakerjaan</h3>
                </div>
                <p class="mt-4 text-white/90 text-sm">
                    Menyelenggarakan pelatihan dan penempatan tenaga kerja yang kompeten
                </p>
            </a>

            <!-- Bidang 3: Hubungan Industrial dan Jaminan Sosial Tenaga Kerja -->
            <a href="/bidang/hubungan-industrial" class="group flex flex-col h-full bg-gradient-to-br from-green-500 to-green-400 p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center space-x-4">
                    <div class="p-3 bg-white/20 rounded-xl backdrop-blur-sm">
                        <svg class="h-10 w-10 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-white">Hubungan Industrial dan Jaminan Sosial Tenaga Kerja</h3>
                </div>
                <p class="mt-4 text-white/90 text-sm">
                    Membina hubungan industrial yang harmonis antara pekerja dan pengusaha
                </p>
            </a>
        </div>

        <!-- Baris 2: 2 Bidang Tambahan -->
        <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Bidang 4: Koperasi dan Usaha Mikro -->
            <a href="/bidang/koperasi-usaha-mikro" class="group flex flex-col h-full bg-gradient-to-br from-yellow-500 to-yellow-400 p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center space-x-4">
                    <div class="p-3 bg-white/20 rounded-xl backdrop-blur-sm">
                        <svg class="h-10 w-10 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-white">Koperasi dan Usaha Mikro</h3>
                </div>
                <p class="mt-4 text-white/90 text-sm">
                    Mengembangkan koperasi dan usaha mikro untuk menciptakan lapangan kerja
                </p>
            </a>

            <!-- Bidang 5: UPTD Balai Latihan Kerja -->
            <a href="/bidang/uptd-balai-latihan-kerja" class="group flex flex-col h-full bg-gradient-to-br from-purple-500 to-purple-400 p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center space-x-4">
                    <div class="p-3 bg-white/20 rounded-xl backdrop-blur-sm">
                        <svg class="h-10 w-10 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-white">UPTD Balai Latihan Kerja</h3>
                </div>
                <p class="mt-4 text-white/90 text-sm">
                    Menyelenggarakan pelatihan vokasi untuk meningkatkan kompetensi tenaga kerja
                </p>
            </a>
        </div>
    </div>
</div>

<!-- Berita Utama Section -->
<div id="berita" class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="lg:text-center">
            <h2 class="text-4xl font-extrabold tracking-tight text-gray-900 sm:text-5xl" style="font-family: 'Poppins', sans-serif;">
                Berita Terkini
            </h2>
            <p class="mt-4 max-w-2xl text-xl text-gray-500 lg:mx-auto">
                Informasi dan berita terbaru mengenai ketenagakerjaan di Kota Parepare
            </p>
        </div>

        <div class="mt-10 grid grid-cols-1 lg:grid-cols-3 gap-8" style="min-height: 600px;">
            <!-- Berita Utama (Kiri) - Carousel -->
            <div class="lg:col-span-2 relative h-full flex flex-col">
                @if($beritaUtama->count() > 0)
                    <div id="berita-carousel" class="relative w-full h-full overflow-hidden rounded-xl bg-gray-100 shadow-lg">
                        @foreach($beritaUtama as $index => $berita)
                            <div class="berita-slide absolute w-full h-full transition-opacity duration-500 ease-in-out {{ $index === 0 ? 'opacity-100' : 'opacity-0 pointer-events-none' }}" data-index="{{ $index }}">
                                <a href="{{ route('berita.show', $berita->id) }}" class="block h-full">
                                    @if($berita->gambar)
                                        <img src="{{ asset('storage/' . $berita->gambar) }}" 
                                             alt="{{ $berita->judul }}" 
                                             class="w-full h-full object-cover transition-transform duration-700 ease-in-out hover:scale-105">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-blue-50 to-gray-100">
                                            <span class="text-gray-400">Tidak ada gambar</span>
                                        </div>
                                    @endif
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
                                    <div class="absolute bottom-0 left-0 right-0 p-6 text-white">
                                        <span class="inline-block bg-blue-600 text-white text-xs px-3 py-1 rounded-full mb-2 font-medium">BERITA UTAMA</span>
                                        <h3 class="text-2xl md:text-3xl font-bold mb-2 leading-tight">{{ $berita->judul }}</h3>
                                        <p class="text-sm text-blue-100 mb-2 font-medium">
                                            {{ DateHelper::indonesianDate($berita->tanggal, false) }} | {{ $berita->penulis ?? 'Admin' }}
                                        </p>
                                        <div class="text-sm md:text-base text-gray-200 line-clamp-2">
                                            {!! strip_tags(Str::limit($berita->deskripsi, 150)) !!}
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                        
                        <!-- Navigation Dots -->
                        <div class="absolute bottom-4 left-0 right-0 flex justify-center space-x-2 z-10 px-4">
                            @foreach($beritaUtama as $index => $berita)
                                <button class="carousel-dot w-3 h-3 rounded-full bg-white/50 transition-all duration-300 {{ $index === 0 ? 'bg-white w-8' : '' }}" 
                                        data-index="{{ $index }}" 
                                        aria-label="Pergi ke slide {{ $index + 1 }}">
                                    <span class="sr-only">Slide {{ $index + 1 }}</span>
                                </button>
                            @endforeach
                        </div>
                        
                        <!-- Navigation Arrows -->
                        <button class="absolute left-4 top-1/2 -translate-y-1/2 bg-black/30 hover:bg-black/50 text-white rounded-full p-2 z-10 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-white" 
                                id="prev-slide" 
                                aria-label="Slide sebelumnya">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                        </button>
                        <button class="absolute right-4 top-1/2 -translate-y-1/2 bg-black/30 hover:bg-black/50 text-white rounded-full p-2 z-10 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-white" 
                                id="next-slide" 
                                aria-label="Slide selanjutnya">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </div>
                @else
                    <div class="bg-gradient-to-br from-blue-50 to-gray-100 rounded-xl p-12 text-center shadow-inner">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                        </svg>
                        <p class="text-gray-500">Belum ada berita terbaru</p>
                @endif
            </div>

            <!-- Daftar Berita Terbaru (Kanan) -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-md overflow-hidden h-full flex flex-col">
                    <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
                        <h3 class="text-lg font-bold text-white flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 0v12h8V4H6z" clip-rule="evenodd" />
                            </svg>
                            Berita Terbaru
                        </h3>
                    </div>
                    <div class="flex-1 overflow-y-auto" style="max-height: 500px;">
                        @forelse($beritaTerbaru->take(5) as $berita)
                            <a href="{{ route('berita.show', $berita->id) }}" class="block group border-b border-gray-100 last:border-0 hover:bg-gray-50 transition-colors">
                                <div class="p-4">
                                    @if($berita->gambar)
                                    <div class="mb-3 rounded-lg overflow-hidden">
                                        <img src="{{ asset('storage/' . $berita->gambar) }}" 
                                             alt="{{ $berita->judul }}" 
                                             class="w-full h-36 object-cover transition-transform duration-300 group-hover:scale-105">
                                    </div>
                                    @endif
                                    <h4 class="font-medium text-gray-900 group-hover:text-blue-600 transition-colors line-clamp-2">
                                        {{ $berita->judul }}
                                    </h4>
                                    <div class="mt-2 flex items-center text-xs text-gray-500">
                                        <span>{{ DateHelper::indonesianDate($berita->tanggal, false) }}</span>
                                        <span class="mx-2">•</span>
                                        <span class="truncate">{{ $berita->penulis ?? 'Admin' }}</span>
                                    </div>
                                </div>
                            </a>
                        @empty
                            <div class="p-6 text-center text-gray-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-gray-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                                </svg>
                                <p class="text-sm">Belum ada berita terbaru</p>
                            </div>
                        @endforelse
                        
                        @if($beritaTerbaru->count() > 5)
                            <div class="p-4 text-center border-t border-gray-100">
                                <a href="{{ route('berita.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-800">
                                    Lihat semua berita
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Layanan Section -->
<div id="layanan" class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">
                Layanan Kami
            </h2>
            <p class="mt-3 max-w-2xl mx-auto text-xl text-gray-500">
                Berbagai layanan ketenagakerjaan yang disediakan oleh Dinas Tenaga Kerja Kota Parepare
            </p>
        </div>

        <div class="mt-10">
            <div class="grid grid-cols-1 gap-10 sm:grid-cols-2 lg:grid-cols-3">
                <!-- Layanan 1 -->
                <div class="group relative overflow-hidden bg-white p-6 rounded-xl shadow-md hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-100">
                    <div class="w-14 h-14 rounded-xl flex items-center justify-center bg-gradient-to-br from-blue-500 to-blue-600 text-white mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-blue-600 transition-colors">Pencari Kerja Terdaftar</h3>
                    <p class="text-gray-600 leading-relaxed">Pendaftaran dan pembaruan data tenaga kerja serta pencatatan pengalaman kerja.</p>
                </div>

                <!-- Layanan 2 -->
                <div class="group relative overflow-hidden bg-white p-6 rounded-xl shadow-md hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-100">
                    <div class="w-14 h-14 rounded-xl flex items-center justify-center bg-gradient-to-br from-green-500 to-green-600 text-white mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-green-600 transition-colors">Informasi Lowongan</h3>
                    <p class="text-gray-600 leading-relaxed">Informasi terbaru tentang lowongan pekerjaan dari berbagai sektor industri.</p>
                </div>

                <!-- Layanan 3 -->
                <div class="group relative overflow-hidden bg-white p-6 rounded-xl shadow-md hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-100">
                    <div class="w-14 h-14 rounded-xl flex items-center justify-center bg-gradient-to-br from-yellow-500 to-yellow-600 text-white mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-yellow-600 transition-colors">Program/Kegiatan Ketenagakerjaan</h3>
                    <p class="text-gray-600 leading-relaxed">Program pelatihan untuk meningkatkan keterampilan dan kompetensi tenaga kerja.</p>
                </div>

                <!-- Layanan 4 -->
                <div class="group relative overflow-hidden bg-white p-6 rounded-xl shadow-md hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-100">
                    <div class="w-14 h-14 rounded-xl flex items-center justify-center bg-gradient-to-br from-purple-500 to-purple-600 text-white mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-purple-600 transition-colors">Lembaga Penempatan Tenaga Kerja Dalam/Luar Negeri</h3>
                    <p class="text-gray-600 leading-relaxed">Fasilitas untuk mempertemukan pencari kerja dengan perusahaan yang membutuhkan tenaga kerja.</p>
                </div>

                <!-- Layanan 5 -->
                <div class="group relative overflow-hidden bg-white p-6 rounded-xl shadow-md hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-100">
                    <div class="w-14 h-14 rounded-xl flex items-center justify-center bg-gradient-to-br from-red-500 to-red-600 text-white mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-red-600 transition-colors">Pengaduan/Konseling Ketenagakerjaan</h3>
                    <p class="text-gray-600 leading-relaxed">Layanan konsultasi terkait permasalahan hukum ketenagakerjaan.</p>
                </div>

                <!-- Layanan 6 -->
                <div class="group relative overflow-hidden bg-white p-6 rounded-xl shadow-md hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-100">
                    <div class="w-14 h-14 rounded-xl flex items-center justify-center bg-gradient-to-br from-indigo-500 to-indigo-600 text-white mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-indigo-600 transition-colors">Informasi dan Regulasi Ketenagakerjaan</h3>
                    <p class="text-gray-600 leading-relaxed">Berbagai informasi terkait kebijakan dan program ketenagakerjaan terbaru.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tentang Kami Section -->
<div id="tentang" class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="lg:text-center">
            <h2 class="text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                Tentang Kami
            </h2>
            <p class="mt-4 max-w-2xl text-xl text-gray-500 lg:mx-auto">
                Dinas Tenaga Kerja Kota Parepare berkomitmen untuk meningkatkan kualitas tenaga kerja dan mengembangkan ketenagakerjaan
            </p>
        </div>
        <div class="mt-10">
            <div class="grid grid-cols-1 gap-10 lg:grid-cols-2">
                <!-- Visi & Misi -->
                <div class="relative group h-full flex flex-col">
                    <div class="relative bg-white p-6 rounded-lg shadow-lg h-full flex flex-col">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Visi & Misi</h3>
                        <div class="space-y-4 flex-1">
                            <div>
                                <h4 class="text-lg font-semibold text-blue-600">Visi</h4>
                                <p class="mt-2 text-gray-600">
                                    Mewujudkan tenaga kerja Kota Parepare yang berkualitas, kompetitif dan sejahtera
                                </p>
                            </div>
                            <div>
                                <h4 class="text-lg font-semibold text-blue-600">Misi</h4>
                                <ul class="mt-2 text-gray-600 list-disc list-inside space-y-2 text-left">
                                    <li>Meningkatkan kualitas dan produktivitas tenaga kerja</li>
                                    <li>Memperluas kesempatan kerja dan penempatan tenaga kerja</li>
                                    <li>Meningkatkan hubungan industrial yang harmonis</li>
                                    <li>Meningkatkan perlindungan dan jaminan sosial tenaga kerja</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Struktur Organisasi -->
                <div class="relative group h-full flex flex-col" x-data="{
                    open: false,
                    scale: 1,
                    translateX: 0,
                    translateY: 0,
                    dragging: false,
                    startX: 0,
                    startY: 0,
                    init() {
                        // Add keyboard event listener for ESC key
                        window.addEventListener('keydown', (e) => {
                            if (e.key === 'Escape') {
                                this.open = false;
                            }
                        });
                    },
                    resetZoom() {
                        this.scale = 1;
                        this.translateX = 0;
                        this.translateY = 0;
                    },
                    handleWheel(e) {
                        e.preventDefault();
                        const delta = e.deltaY < 0 ? 0.1 : -0.1;
                        this.scale = Math.max(1, Math.min(3, this.scale + delta));
                    },
                    startDrag(e) {
                        if (this.scale <= 1) return;
                        this.dragging = true;
                        this.startX = e.clientX - this.translateX;
                        this.startY = e.clientY - this.translateY;
                    },
                    onDrag(e) {
                        if (!this.dragging || this.scale <= 1) return;
                        this.translateX = e.clientX - this.startX;
                        this.translateY = e.clientY - this.startY;
                    },
                    stopDrag() {
                        this.dragging = false;
                    }
                }">
                    <div class="relative bg-white p-6 rounded-lg shadow-lg h-full flex flex-col justify-center">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Struktur Organisasi</h3>
                        <div class="flex justify-center items-center flex-1">
                            <img 
                                src="{{ asset('images/Struktur Organisasi DISNAKER.jpeg') }}" 
                                alt="Struktur Organisasi Dinas Tenaga Kerja Kota Parepare Tahun 2025"
                                class="w-full h-auto rounded-lg border-2 border-gray-200 shadow-lg object-contain max-h-[500px] cursor-zoom-in"
                                @click="open = true"
                            >
                        </div>
                        
                        <!-- Modal Pop Up -->
                        <div 
                            x-show="open"
                            x-transition:enter="ease-out duration-300"
                            x-transition:enter-start="opacity-0 backdrop-blur-0"
                            x-transition:enter-end="opacity-100 backdrop-blur-sm"
                            x-transition:leave="ease-in duration-200"
                            x-transition:leave-start="opacity-100 backdrop-blur-sm"
                            x-transition:leave-end="opacity-0 backdrop-blur-0"
                            class="fixed inset-0 z-50 flex items-center justify-center bg-black/30 p-4 backdrop-blur-sm"
                            @click.self="open = false"
                            x-cloak
                            style="backdrop-filter: blur(4px);"
                        >
                            <div class="absolute top-4 left-1/2 transform -translate-x-1/2 flex gap-2 z-50">
                                <button 
                                    @click.stop="scale = Math.max(1, scale - 0.2)" 
                                    class="bg-white bg-opacity-90 rounded-full w-10 h-10 flex items-center justify-center text-lg font-bold shadow hover:bg-opacity-100 transition-colors"
                                    aria-label="Perkecil"
                                >-</button>
                                <button 
                                    @click.stop="scale = Math.min(3, scale + 0.2)" 
                                    class="bg-white bg-opacity-90 rounded-full w-10 h-10 flex items-center justify-center text-lg font-bold shadow hover:bg-opacity-100 transition-colors"
                                    aria-label="Perbesar"
                                >+</button>
                                <button 
                                    @click.stop="resetZoom()" 
                                    class="bg-white bg-opacity-90 rounded-full px-4 h-10 flex items-center justify-center text-sm font-bold shadow hover:bg-opacity-100 transition-colors"
                                >Reset Zoom</button>
                            </div>
                            
                            <div class="relative max-w-full max-h-[90vh]">
                                <button 
                                    class="absolute -top-12 right-0 text-white bg-black bg-opacity-50 rounded-full w-10 h-10 flex items-center justify-center hover:bg-opacity-80 transition-colors"
                                    @click="open = false"
                                    aria-label="Tutup"
                                >
                                    &times;
                                </button>
                                <img 
                                    src="{{ asset('images/Struktur Organisasi DISNAKER.jpeg') }}"
                                    alt="Struktur Organisasi Dinas Tenaga Kerja Kota Parepare Tahun 2025 (Perbesar)"
                                    class="max-w-full max-h-[80vh] rounded-lg shadow-2xl border-4 border-white object-contain cursor-grab select-none"
                                    :style="`transform: scale(${scale}) translate(${translateX}px, ${translateY}px); transition: ${dragging ? 'none' : 'transform 0.2s'};`"
                                    @mousedown.prevent="startDrag($event)"
                                    @mousemove="onDrag($event)"
                                    @mouseup="stopDrag()"
                                    @mouseleave="stopDrag()"
                                    @click.stop
                                >
                            </div>
                        </div>
                        
                        <p class="mt-2 text-sm text-gray-500 text-center">
                            Struktur Organisasi DISNAKER Kota Parepare
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Hubungi Kami Section -->
<div id="hubungi" class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">
                Hubungi Kami
            </h2>
            <p class="mt-3 max-w-2xl mx-auto text-xl text-gray-500">
                Jangan ragu untuk menghubungi kami jika Anda memiliki pertanyaan
            </p>
        </div>

        <div class="mt-12">
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                <!-- Informasi Kontak -->
                <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 p-6 border border-gray-100">
                    <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center bg-gradient-to-br from-blue-500 to-blue-600 text-white">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 01-8 0 4 4 0 018 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14v7m0 0H9m3 0h3" />
                            </svg>
                        </div>
                        <span>Informasi Kontak</span>
                    </h3>
<dl class="space-y-7">
    <!-- Email -->
    <div class="flex flex-row items-start gap-4">
        <div class="flex-shrink-0 pt-1">
            <svg class="h-9 w-9 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
        </div>
        <div class="flex flex-col justify-center text-left w-full">
            <dt class="text-base font-semibold text-gray-700 leading-tight">Email</dt>
            <dd class="text-lg text-blue-900 font-bold tracking-wide select-all break-all">disnaker@parepare.go.id</dd>
        </div>
    </div>
    <!-- Telepon -->
    <div class="flex flex-row items-start gap-4">
        <div class="flex-shrink-0 pt-1">
            <svg class="h-9 w-9 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
            </svg>
        </div>
        <div class="flex flex-col justify-center text-left w-full">
            <dt class="text-base font-semibold text-gray-700 leading-tight">Telepon</dt>
            <dd class="text-lg text-blue-900 font-bold tracking-wide">+62 421 21456</dd>
        </div>
    </div>
    <!-- Alamat -->
    <div class="flex flex-row items-start gap-4">
        <div class="flex-shrink-0 pt-1">
            <svg class="h-9 w-9 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </div>
        <div class="flex flex-col justify-center text-left w-full">
            <dt class="text-base font-semibold text-gray-700 leading-tight">Alamat</dt>
            <dd class="text-lg text-blue-900 font-bold leading-snug">
                Jl. Jend. Ahmad Yani No. 45,<br>Kota Parepare, Sulawesi Selatan 91111
            </dd>
        </div>
    </div>
</dl>
                </div>

                <!-- Peta -->
                <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-100">
                    <div class="p-6 bg-white border-b border-gray-100">
                        <h3 class="text-xl font-bold text-gray-900 mb-2 flex items-center gap-2">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center bg-gradient-to-br from-green-500 to-green-600 text-white">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <span>Lokasi Kami</span>
                        </h3>
                        <p class="text-gray-600">Jl. Jend. Ahmad Yani No. 45, Kota Parepare, Sulawesi Selatan</p>
                    </div>
                    <div class="h-80">
                        <iframe class="w-full h-full" frameborder="0" scrolling="no" marginheight="0" marginwidth="0"
    src="https://www.google.com/maps?q=XJ8J%2B85%20Tiro%20Sompe,%20Parepare,%20South%20Sulawesi&output=embed"
    allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
    title="Lokasi Dinas Tenaga Kerja Kota Parepare">
</iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://unpkg.com/aos@next/dist/aos.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Data profil yang akan ditampilkan
        const profiles = [
            {
                image: '{{ asset('images/kadisnaker.jpg') }}',
                alt: 'Kepala Dinas Tenaga Kerja',
                title: 'Kepala Dinas Tenaga Kerja',
                subtitle: 'Kota Parepare',
                description: 'Selamat Datang di Portal Resmi Dinas Tenaga Kerja Kota Parepare. Kami hadir untuk memberikan pelayanan terbaik di bidang ketenagakerjaan.'
            },
            {
                image: '{{ asset('images/walikota.jpg') }}',
                alt: 'Walikota Parepare',
                title: 'Wali Kota dan Wakil Wali Kota',
                subtitle: 'Kota Parepare',
                description: 'Selamat Datang di Portal Resmi Pemerintah Kota Parepare. Mari bersama-sama membangun kota Parepare yang progresif dan berdaya saing global.'
            }
        ];
        
        // Inisialisasi elemen DOM
        const profileImage = document.getElementById('profile-image');
        const profileTitle = document.getElementById('profile-title');
        const profileDots = document.querySelectorAll('.profile-dot');
        let currentProfileIndex = 0;
        let rotationInterval;
        
        // Fungsi untuk memperbarui tampilan profil
        function updateProfile(index) {
            // Pastikan index valid
            if (index < 0 || index >= profiles.length) return;
            
            const profile = profiles[index];
            
            // Update image with fade effect
            if (profileImage) {
                profileImage.style.opacity = 0;
                
                setTimeout(() => {
                    profileImage.src = profile.image;
                    profileImage.alt = profile.alt;
                    profileImage.onload = () => {
                        profileImage.style.opacity = 1;
                    };
                }, 300);
            }
            
            // Update profile info
            if (profileTitle) {
                profileTitle.innerHTML = `
                    <div class="mb-2">
                        <h3 class="text-2xl font-bold text-gray-800">${profile.title}</h3>
                        <p class="text-blue-600 font-medium">${profile.subtitle}</p>
                    </div>
                    <p class="text-gray-600 text-sm">${profile.description}</p>
                `;
            }
            
            // Update active dot
            profileDots.forEach((dot, i) => {
                if (i === index) {
                    dot.classList.add('bg-white');
                    dot.classList.remove('bg-white/50');
                } else {
                    dot.classList.remove('bg-white');
                    dot.classList.add('bg-white/50');
                }
            });
            
            currentProfileIndex = index;
        }
        
        // Fungsi untuk rotasi otomatis profil
        function startRotation() {
            // Hentikan rotasi sebelumnya jika ada
            clearInterval(rotationInterval);
            
            // Mulai rotasi baru setiap 5 detik
            rotationInterval = setInterval(() => {
                const nextIndex = (currentProfileIndex + 1) % profiles.length;
                updateProfile(nextIndex);
            }, 5000);
        }
        
        // Inisialisasi
        if (profileImage && profileTitle && profileDots.length > 0) {
            // Set event listeners untuk dot navigation
            profileDots.forEach((dot, index) => {
                dot.addEventListener('click', () => {
                    clearInterval(rotationInterval);
                    updateProfile(index);
                    startRotation();
                });
            });
            
            // Mulai rotasi
            updateProfile(0);
            startRotation();
            
            // Hentikan rotasi saat hover pada card profil
            const profileCard = document.querySelector('.relative.bg-white\\/90');
            if (profileCard) {
                profileCard.addEventListener('mouseenter', () => {
                    clearInterval(rotationInterval);
                });
                
                profileCard.addEventListener('mouseleave', () => {
                    startRotation();
                });
            }
        }
        
        // Inisialisasi AOS (Animate On Scroll)
        AOS.init({
            duration: 800,
            once: true
        });
        
        // Berita Carousel
        const carousel = document.getElementById('berita-carousel');
        if (carousel) {
            const slides = carousel.querySelectorAll('.berita-slide');
            const dots = carousel.querySelectorAll('.carousel-dot');
            const prevBtn = document.getElementById('prev-slide');
            const nextBtn = document.getElementById('next-slide');
            const totalSlides = slides.length;
            let currentSlide = 0;
            let carouselInterval;
            const rotateInterval = 5000; // 5 seconds
            
            // Function to show a specific slide
            function showSlide(index) {
                // Update current slide index
                currentSlide = (index + totalSlides) % totalSlides;
                
                // Hide all slides
                slides.forEach(slide => {
                    slide.classList.remove('opacity-100');
                    slide.classList.add('opacity-0', 'pointer-events-none');
                });
                
                // Update all dots
                if (dots.length > 0) {
                    dots.forEach(dot => {
                        dot.classList.remove('bg-white', 'w-8');
                        dot.classList.add('bg-white/50', 'w-3');
                    });
                    
                    // Update the current dot
                    if (dots[currentSlide]) {
                        dots[currentSlide].classList.remove('bg-white/50', 'w-3');
                        dots[currentSlide].classList.add('bg-white', 'w-8');
                    }
                }
                
                // Show the current slide
                slides[currentSlide].classList.remove('opacity-0', 'pointer-events-none');
                slides[currentSlide].classList.add('opacity-100');
            }
            
            // Function to go to next slide
            function nextSlide() {
                showSlide(currentSlide + 1);
            }
            
            // Function to go to previous slide
            function prevSlide() {
                showSlide(currentSlide - 1);
            }
            
            // Start the automatic rotation
            function startCarousel() {
                if (isPaused) return;
                
                // Clear any existing interval to prevent multiple intervals
                if (carouselInterval) {
                    clearInterval(carouselInterval);
                }
                
                // Start new interval
                carouselInterval = setInterval(() => {
                    nextSlide();
                }, rotateInterval);
            }
            
            // Reset the carousel timer
            function resetCarouselTimer() {
                if (carouselInterval) {
                    clearInterval(carouselInterval);
                }
                startCarousel();
            }
            
            // Pause carousel on hover
            carousel.addEventListener('mouseenter', () => {
                isPaused = true;
                if (carouselInterval) {
                    clearInterval(carouselInterval);
                }
            });
            
            // Resume carousel on mouse leave
            carousel.addEventListener('mouseleave', () => {
                isPaused = false;
                resetCarouselTimer();
            });
            
            // Navigation dots
            dots.forEach((dot, index) => {
                dot.addEventListener('click', () => {
                    showSlide(index);
                    resetCarouselTimer();
                });
            });
            
            // Previous/Next buttons
            if (prevBtn) {
                prevBtn.addEventListener('click', () => {
                    prevSlide();
                    resetCarouselTimer();
                });
            }
            
            if (nextBtn) {
                nextBtn.addEventListener('click', () => {
                    nextSlide();
                    resetCarouselTimer();
                });
            }
            
            // Add keyboard navigation
            document.addEventListener('keydown', (e) => {
                if (e.key === 'ArrowLeft') {
                    prevSlide();
                    resetCarouselTimer();
                } else if (e.key === 'ArrowRight') {
                    nextSlide();
                    resetCarouselTimer();
                }
            });
            
            // Handle window resize
            window.addEventListener('resize', () => {
                // Force reflow to fix any layout issues
                carousel.style.display = 'none';
                carousel.offsetHeight; // Trigger reflow
                carousel.style.display = 'block';
            });
            
            // Initialize the carousel
            showSlide(0);
            startCarousel();
        }
    });
</script>
@endpush

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
<style>
    /* Custom Animations */
    @keyframes blob {
        0% {
            transform: translate(0px, 0px) scale(1);
        }
        33% {
            transform: translate(30px, -50px) scale(1.1);
        }
        66% {
            transform: translate(-20px, 20px) scale(0.9);
        }
        100% {
            transform: translate(0px, 0px) scale(1);
        }
    }
    
    .animate-blob {
        animation: blob 7s infinite;
    }
    
    .animation-delay-2000 {
        animation-delay: 2s;
    }
    
    .animation-delay-4000 {
        animation-delay: 4s;
    }
    
    /* Smooth Transitions */
    #profile-image,
    #profile-title {
        transition: opacity 0.3s ease-in-out, transform 0.3s ease-in-out;
    }
    
    /* Gradient Text Animation */
    .gradient-text {
        background: linear-gradient(90deg, #3b82f6, #8b5cf6, #ec4899);
        background-size: 200% auto;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: gradient 8s linear infinite;
    }
    
    @keyframes gradient {
        0% { background-position: 0% center; }
        50% { background-position: 100% center; }
        100% { background-position: 0% center; }
    }
    
    /* Scroll Down Animation */
    @keyframes bounce {
        0%, 20%, 50%, 80%, 100% {
            transform: translateY(0) translateX(-50%);
        }
        40% {
            transform: translateY(-20px) translateX(-50%);
        }
        60% {
            transform: translateY(-10px) translateX(-50%);
        }
    }
    
    .animate-bounce {
        animation: bounce 2s infinite;
    }
    
    /* Glass Morphism Effect */
    .glass-card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    /* Profile Image Container */
    .profile-image-container {
        position: relative;
        overflow: hidden;
        border-radius: 1rem;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
    
    .profile-image-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(
            to bottom,
            rgba(0, 0, 0, 0.2) 0%,
            rgba(0, 0, 0, 0.6) 100%
        );
        z-index: 1;
    }
    /* Custom animations */
    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
        100% { transform: translateY(0px); }
    }

    .animate-float {
        animation: float 6s ease-in-out infinite;
    }

    /* Gradient animation */
    @keyframes gradient {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .gradient-animate {
        background: linear-gradient(-45deg, #3b82f6, #1d4ed8, #2563eb, #3b82f6);
        background-size: 400% 400%;
        animation: gradient 15s ease infinite;
    }

    /* Smooth scrolling */
    html {
        scroll-behavior: smooth;
    }

    /* Custom scrollbar untuk berita populer */
    .custom-scrollbar {
        scrollbar-width: thin;
        scrollbar-color: rgba(37, 99, 235, 0.5) transparent;
    }

    .custom-scrollbar::-webkit-scrollbar {
        width: 6px;
    }

    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb {
        background-color: rgba(37, 99, 235, 0.5);
        border-radius: 3px;
    }

    /* Line clamp untuk deskripsi berita */
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* Sticky header for news section */
    .sticky {
        position: sticky;
        top: 0;
        background: white;
        z-index: 10;
    }

    /* Fade-in animation */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fadeInUp {
        animation: fadeInUp 1s ease-in-out;
    }
</style>
@endpush

<!-- Close all opened divs from the content section -->
</div>
</div>
</main>
</div>
</div>
</div>

@endsection