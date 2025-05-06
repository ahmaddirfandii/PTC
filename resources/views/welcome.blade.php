@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<div class="relative bg-gradient-to-r from-blue-600 to-blue-800 overflow-hidden">
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 items-center">
        <!-- Title Section -->
        <div class="relative z-10 pb-8 sm:pb-16 md:pb-20 lg:pb-28 xl:pb-32">
            <main class="mt-10 mx-auto max-w-7xl px-4 sm:mt-12 sm:px-6 md:mt-16 lg:mt-20 lg:px-8 xl:mt-28">
                <div class="sm:text-center lg:text-left">
                    <h1 class="text-5xl tracking-tight font-extrabold text-white sm:text-6xl md:text-7xl" style="font-family: 'Poppins', sans-serif;">
                        <span class="block">Sistem Informasi</span>
                        <span class="block text-blue-200">Ketenagakerjaan Kota Parepare</span>
                    </h1>
                    <p class="mt-3 text-base text-blue-100 sm:mt-5 sm:text-lg sm:max-w-xl sm:mx-auto md:mt-5 md:text-xl lg:mx-0">
                        Portal resmi Dinas Tenaga Kerja Kota Parepare yang menyediakan pelayanan kerja, informasi lowongan pekerjaan, dan layanan ketenagakerjaan lainnya.
                    </p>
                    <div class="mt-5 sm:mt-8 sm:flex sm:justify-center lg:justify-start">
                        <div class="rounded-md shadow">
                            <a href="{{ route('register') }}" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-blue-700 bg-white hover:bg-blue-50 md:py-4 md:text-lg md:px-10">
                                Register
                            </a>
                        </div>
                        <div class="mt-3 sm:mt-0 sm:ml-3">
                            <a href="{{ route('login') }}" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-500 hover:bg-blue-600 md:py-4 md:text-lg md:px-10">
                                Login
                            </a>
                        </div>
                    </div>
                </div>
            </main>
        </div>

        <!-- Walikota Section -->
        <div class="relative flex justify-center items-center">
            <div class="bg-white shadow-md rounded-md p-8 w-120 animate-fadeInUp">
                <img src="/images/walikota.jpg" alt="Walikota" class="w-full h-70 object-cover rounded-md mb-4">
                <h3 class="text-xl font-bold">Walikota dan Wakil Walikota Parepare</h3>
                <p class="text-sm text-gray-600">Teks dinamis yang dapat diubah oleh Admin sesuai situasi.</p>
            </div>
        </div>
    </div>
</div>

<!-- Section Bidang-bidang -->
<div id="bidang" class="py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="lg:text-center">
            <h2 class="text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                Bidang-bidang
            </h2>
            <p class="mt-4 max-w-2xl text-xl text-gray-500 lg:mx-auto">
                Bidang-bidang Dinas Tenaga Kerja Kota Parepare
            </p>
        </div>

        <div class="mt-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Bidang 1 -->
            <a href="/bidang/penempatan-pelatihan" class="group block bg-gradient-to-r from-blue-500 to-blue-400 p-6 rounded-lg shadow-md hover:shadow-lg transition">
                <div class="flex items-center space-x-4">
                    <div class="p-3 bg-white rounded-full">
                        <svg class="h-8 w-8 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-white">Penempatan dan Pelatihan</h3>
                </div>
            </a>

            <!-- Bidang 2 -->
            <a href="/bidang/hubungan-industrial" class="group block bg-gradient-to-r from-green-500 to-green-400 p-6 rounded-lg shadow-md hover:shadow-lg transition">
                <div class="flex items-center space-x-4">
                    <div class="p-3 bg-white rounded-full">
                        <svg class="h-8 w-8 text-green-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-white">Hubungan Industrial</h3>
                </div>
            </a>

            <!-- Bidang 3 -->
            <a href="/bidang/koperasi-usaha-mikro" class="group block bg-gradient-to-r from-yellow-500 to-yellow-400 p-6 rounded-lg shadow-md hover:shadow-lg transition">
                <div class="flex items-center space-x-4">
                    <div class="p-3 bg-white rounded-full">
                        <svg class="h-8 w-8 text-yellow-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-white">Koperasi dan Usaha Mikro</h3>
                </div>
            </a>

            <!-- Bidang 4 -->
            <a href="/bidang/uptd-balai-latihan-kerja" class="group block bg-gradient-to-r from-purple-500 to-purple-400 p-6 rounded-lg shadow-md hover:shadow-lg transition">
                <div class="flex items-center space-x-4">
                    <div class="p-3 bg-white rounded-full">
                        <svg class="h-8 w-8 text-purple-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-white">UPTD Balai Latihan Kerja</h3>
                </div>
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

        <div class="mt-10 grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Berita Utama (Kiri) -->
            <div class="lg:col-span-2 relative">
                <div id="berita-carousel" class="relative w-full h-96 overflow-hidden rounded-lg">
                    @foreach($beritaUtama as $berita)
                        <div class="absolute inset-0 transition-opacity duration-1000 ease-in-out" style="display: none;">
                            <img src="{{ $berita->gambar ? asset('storage/' . $berita->gambar) : asset('images/default-image.png') }}" alt="{{ $berita->judul }}" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-b from-transparent to-black opacity-60"></div>
                            <div class="absolute bottom-0 left-0 right-0 p-6 text-white">
                                <h3 class="text-3xl font-bold">{{ $berita->judul }}</h3>
                                <div class="mt-2 text-lg" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                                    {!! Str::limit($berita->clean_description, 150) !!}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Berita Populer (Kanan) -->
            <div class="lg:col-span-1">
                <div class="overflow-y-auto max-h-96 space-y-4">
                    @foreach($beritaPopuler as $berita)
                        <div class="bg-white shadow-md rounded-md p-4">
                            <h3 class="text-lg font-bold">{{ $berita->judul }}</h3>
                            <p class="text-sm text-gray-600">{{ $berita->tanggal->format('d M Y') }}</p>
                            <p class="text-sm mt-2">{{ Str::limit($berita->deskripsi, 100) }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const slides = document.querySelectorAll('#berita-carousel > div');
        let currentIndex = 0;

        function showSlide(index) {
            slides.forEach((slide, i) => {
                slide.style.display = i === index ? 'block' : 'none';
            });
        }

        function nextSlide() {
            currentIndex = (currentIndex + 1) % slides.length;
            showSlide(currentIndex);
        }

        showSlide(currentIndex);
        setInterval(nextSlide, 5000);
    });
</script>

<!-- Layanan Section -->
<div id="layanan" class="py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="lg:text-center">
            <h2 class="text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                Layanan Kami
            </h2>
            <p class="mt-4 max-w-2xl text-xl text-gray-500 lg:mx-auto">
                Berbagai layanan ketenagakerjaan yang disediakan oleh Dinas Tenaga Kerja Kota Parepare
            </p>
        </div>

        <div class="mt-10">
            <div class="grid grid-cols-1 gap-10 sm:grid-cols-2 lg:grid-cols-3">
                <!-- Layanan 1 -->
                <div class="relative group">
                    <div class="relative bg-white p-6 rounded-lg shadow-md hover:shadow-xl transition-all duration-300">
                        <div class="w-12 h-12 rounded-lg flex items-center justify-center bg-blue-600 text-white mb-6">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Pendataan Angkatan Kerja</h3>
                        <p class="text-gray-600">
                            Sistem pendataan angkatan kerja yang akurat dan terstruktur untuk perencanaan kebijakan.
                        </p>
                    </div>
                </div>

                <!-- Layanan 2 -->
                <div class="relative group">
                    <div class="relative bg-white p-6 rounded-lg shadow-md hover:shadow-xl transition-all duration-300">
                        <div class="w-12 h-12 rounded-lg flex items-center justify-center bg-blue-600 text-white mb-6">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Informasi Lowongan</h3>
                        <p class="text-gray-600">
                            Akses informasi lowongan pekerjaan dalam negeri maupun luar negeri yang terpercaya.
                        </p>
                    </div>
                </div>

                <!-- Layanan 3 -->
                <div class="relative group">
                    <div class="relative bg-white p-6 rounded-lg shadow-md hover:shadow-xl transition-all duration-300">
                        <div class="w-12 h-12 rounded-lg flex items-center justify-center bg-blue-600 text-white mb-6">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Pencari Kerja</h3>
                        <p class="text-gray-600">
                            Layanan registrasi dan informasi untuk pencari kerja dengan sistem yang terintegrasi.
                        </p>
                    </div>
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
                <div class="relative group">
                    <div class="relative bg-white p-6 rounded-lg shadow-lg">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Visi & Misi</h3>
                        <div class="space-y-4">
                            <div>
                                <h4 class="text-lg font-semibold text-blue-600">Visi</h4>
                                <p class="mt-2 text-gray-600">
                                    Mewujudkan tenaga kerja Kota Parepare yang berkualitas, kompetitif dan sejahtera
                                </p>
                            </div>
                            <div>
                                <h4 class="text-lg font-semibold text-blue-600">Misi</h4>
                                <ul class="mt-2 text-gray-600 list-disc list-inside space-y-2">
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
                <div class="relative group">
                    <div class="relative bg-white p-6 rounded-lg shadow-lg">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Struktur Organisasi</h3>
                        <div class="space-y-4">
                            <div class="text-center">
                                <div class="inline-block">
                                    <div class="p-4 bg-blue-600 text-white rounded-lg">
                                        <p class="font-semibold">Kepala Dinas</p>
                                        <p class="text-sm">Nama Lengkap</p>
                                    </div>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-4 mt-4">
                                <div class="text-center">
                                    <div class="p-3 bg-blue-500 text-white rounded-lg">
                                        <p class="font-medium">Bidang Penempatan dan Pelatihan Ketenagakerjaan</p>
                                        <p class="text-sm">Nama Lengkap</p>
                                    </div>
                                </div>
                                <div class="text-center">
                                    <div class="p-3 bg-blue-500 text-white rounded-lg">
                                        <p class="font-medium">Bidang Hubungan Industrial dan Jaminan Sosial Tenaga Kerja</p>
                                        <p class="text-sm">Nama Lengkap</p>
                                    </div>
                                </div>
                                <div class="text-center">
                                    <div class="p-3 bg-blue-500 text-white rounded-lg">
                                        <p class="font-medium">Bidang Koperasi & Usaha Mikro</p>
                                        <p class="text-sm">Nama Lengkap</p>
                                    </div>
                                </div>
                                <div class="text-center">
                                    <div class="p-3 bg-blue-500 text-white rounded-lg">
                                        <p class="font-medium">UPTD Balai Latihan Kerja</p>
                                        <p class="text-sm">Nama Lengkap</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Hubungi Kami Section -->
<div id="hubungi" class="py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="lg:text-center">
            <h2 class="text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                Hubungi Kami
            </h2>
            <p class="mt-4 max-w-2xl text-xl text-gray-500 lg:mx-auto">
                Jangan ragu untuk menghubungi kami jika Anda memiliki pertanyaan
            </p>
        </div>

        <div class="mt-10">
            <div class="grid grid-cols-1 gap-10 lg:grid-cols-2">
                <!-- Informasi Kontak -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900">Informasi Kontak</h3>
                    <dl class="mt-4 space-y-6">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <dt class="text-sm font-medium text-gray-500">Email</dt>
                                <dd class="mt-1 text-sm text-gray-900">disnaker@parepare.go.id</dd>
                            </div>
                        </div>

                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <dt class="text-sm font-medium text-gray-500">Telepon</dt>
                                <dd class="mt-1 text-sm text-gray-900">+62 421 21456</dd>
                            </div>
                        </div>

                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <dt class="text-sm font-medium text-gray-500">Alamat</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    Jl. Jend. Ahmad Yani No. 45, Kota Parepare, Sulawesi Selatan 91111
                                </dd>
                            </div>
                        </div>
                    </dl>
                </div>

                <!-- Peta -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                    <div class="h-96">
                        <iframe class="w-full h-full" frameborder="0" scrolling="no" marginheight="0" marginwidth="0"
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3982.563747562654!2d119.6269!3d-4.0123!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zM8KwMDAnNDQuMyJTIDExOcKwMzcnMzcuMiJF!5e0!3m2!1sen!2sid!4v1620181234567!5m2!1sen!2sid">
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
    // Inisialisasi AOS (Animate On Scroll)
    AOS.init({
        duration: 1000,
        easing: 'ease-in-out',
        once: true,
        mirror: false
    });

    // Smooth scrolling untuk anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
</script>
@endpush

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
<style>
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
@endsection
