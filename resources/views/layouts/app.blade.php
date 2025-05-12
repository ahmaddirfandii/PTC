<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">


    <title>{{ config('app.name', 'SIMNAKERPARE') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Custom Styles -->
    <style>
        /* Navbar Styles */
        .nav-link {
            font-family: 'Poppins', sans-serif;
            padding: 0 10px;
            position: relative;
            display: inline-block;
        }

        .nav-line {
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background-color: #2563eb;
            transition: width 0.3s ease;
        }

        .nav-link:hover .nav-line {
            width: 100%;
        }
        


        .nav-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .auth-buttons {
            display: flex;
            gap: 15px;
        }

        .auth-buttons a {
            transition: transform 0.2s ease, background-color 0.3s ease;
        }

        .auth-buttons a:hover {
            transform: scale(1.05);
        }

        nav {
            position: sticky;
            top: 0;
            z-index: 50;
        }

        /* Smooth Scroll */
        html {
            scroll-behavior: smooth;
            scroll-padding-top: 5rem;
        }

        /* Animations */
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
            animation: fadeInUp 0.6s ease-out;
        }

        .section-animate {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.6s ease-out, transform 0.6s ease-out;
        }

        .section-animate.visible {
            opacity: 1;
            transform: translateY(0);
        }

        h1, h2, h3 {
            font-family: 'Poppins', sans-serif;
        }
    </style>

    @stack('styles')
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100">
        <!-- Navigation -->
        <nav class="bg-white shadow-md">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="nav-container h-16">
                    <div class="flex">
                        <a href="/" class="flex-shrink-0 flex items-center">
                            <img src="/images/logo.png" alt="Logo" class="h-8 w-auto mr-2">
                            <span class="text-xl font-bold text-blue-600">SIMNAKERPARE</span>
                        </a>
                        <div class="hidden sm:ml-6 sm:flex sm:space-x-4">

                            <li class="relative group inline-block">
                                <a href="#" class="nav-link text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md">Bidang<span class="nav-line"></span></a>
                                <ul class="absolute hidden group-hover:block bg-white shadow-lg rounded-md mt-2 w-48">
                                    <li class="px-4 py-2 hover:bg-blue-100"><a href="/bidang/sekretariat" class="text-gray-700">Sekretariat</a></li>
                                    <li class="px-4 py-2 hover:bg-blue-100"><a href="/bidang/penempatan-pelatihan" class="text-gray-700">Bidang Penempatan dan Pelatihan</a></li>
                                    <li class="px-4 py-2 hover:bg-blue-100"><a href="/bidang/hubungan-industrial" class="text-gray-700">Bidang Hubungan Industrial</a></li>
                                    <li class="px-4 py-2 hover:bg-blue-100"><a href="/bidang/koperasi-usaha-mikro" class="text-gray-700">Bidang Koperasi dan Usaha Mikro</a></li>
                                    <li class="px-4 py-2 hover:bg-blue-100"><a href="/bidang/uptd-balai-latihan-kerja" class="text-gray-700">UPTD Balai Latihan Kerja</a></li>
                                </ul>
                            </li>
                            <a href="#berita" class="nav-link text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md">Berita<span class="nav-line"></span></a>
                            <a href="#layanan" class="nav-link text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md">Layanan<span class="nav-line"></span></a>
                            <a href="#tentang" class="nav-link text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md">Tentang Kami<span class="nav-line"></span></a>
                            <a href="#hubungi" class="nav-link text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md">Hubungi Kami<span class="nav-line"></span></a>
                            
                        </div>
                    </div>
                    <div class="hidden sm:ml-6 sm:flex sm:items-center auth-buttons">
                        @guest
                            <a href="{{ route('login') }}" class="text-lg text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md border border-blue-600">Login</a>
                            <a href="{{ route('register') }}" class="text-lg text-white bg-blue-600 hover:bg-blue-700 px-3 py-2 rounded-md">Register</a>
                        @else
                            <a href="{{ route('dashboard') }}" class="text-lg text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md">Dashboard</a>
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="text-lg text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md">Logout</button>
                            </form>
                        @endguest
                    </div>
                </div>
            </div>
        </nav>

        <!-- Notifikasi -->
        @if(session('success'))
            <div id="notification" class="fixed top-20 right-4 bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-md z-50 transform transition-transform duration-300 ease-in-out" style="max-width: 24rem;">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-green-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium">{{ session('success') }}</p>
                    </div>
                    <div class="ml-auto pl-3">
                        <div class="-mx-1.5 -my-1.5">
                            <button type="button" onclick="closeNotification()" class="inline-flex text-green-500 hover:text-green-700">
                                <span class="sr-only">Dismiss</span>
                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                // Otomatis tutup notifikasi setelah 5 detik
                setTimeout(function() {
                    closeNotification();
                }, 5000);

                function closeNotification() {
                    const notification = document.getElementById('notification');
                    if (notification) {
                        notification.classList.add('translate-x-full');
                        setTimeout(function() {
                            notification.remove();
                        }, 300);
                    }
                }
            </script>
        @endif
        
        <!-- Page Content -->
        <main>
            @yield('content')
        </main>

        <!-- Footer -->
        @include('components.footer')
        
        <!-- Lowongan Detail Modal -->
        @if(View::exists('components.modal.lowongan-detail'))
            <x-modal.lowongan-detail id="lowonganDetailModal" />
        @endif
    </div>

    <!-- Scripts lainnya -->
    
    <!-- Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // Smooth scroll with animation
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const targetId = this.getAttribute('href').substring(1);
                    const targetElement = document.getElementById(targetId);
                    
                    if (targetElement) {
                        // Scroll to target with offset for fixed navbar
                        const offset = 80; // Adjust based on navbar height
                        const targetPosition = targetElement.getBoundingClientRect().top + window.pageYOffset - offset;
                        
                        window.scrollTo({
                            top: targetPosition,
                            behavior: 'smooth'
                        });
                    }
                });
            });

            // Intersection Observer for section animations
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                    }
                });
            }, {
                threshold: 0.1
            });

            // Observe all sections
            document.querySelectorAll('section, #berita, #layanan, #tentang, #hubungi').forEach(section => {
                section.classList.add('section-animate');
                observer.observe(section);
            });
        });
    </script>
    <!-- Script untuk menangani modal lowongan -->
    <script>
        // Fungsi global untuk menampilkan modal lowongan
        function showLowonganDetail(id) {
            console.log('Showing lowongan detail for ID:', id);
            const modalElement = document.getElementById('lowonganDetailModal');
            
            if (!modalElement) {
                console.error('Modal element tidak ditemukan');
                return;
            }
            
            try {
                // Coba dapatkan komponen Alpine dari elemen modal
                if (typeof Alpine !== 'undefined') {
                    const modalData = Alpine.$data(modalElement);
                    if (modalData && typeof modalData.showLowongan === 'function') {
                        // Gunakan fungsi Alpine untuk menampilkan modal
                        console.log('Menampilkan modal via Alpine.js');
                        modalData.showLowongan(id);
                        return;
                    }
                }
                
                // Fallback: Jika Alpine tidak berfungsi, gunakan fetch API langsung
                console.log('Fallback: Fetching data & buka modal secara manual');
                fetch(`/api/lowongan/${id}`)
                    .then(response => {
                        if (!response.ok) throw new Error('Gagal mengambil data lowongan');
                        return response.json();
                    })
                    .then(data => {
                        // Buka modal secara manual dan tampilkan data
                        const modal = document.getElementById('lowonganDetailModal');
                        if (modal) {
                            // Set properti Alpine secara manual (akan muncul jika Alpine ada)
                            if (typeof Alpine !== 'undefined') {
                                const modalData = Alpine.$data(modal);
                                if (modalData) {
                                    modalData.lowongan = data.lowongan;
                                    modalData.relatedJobs = data.relatedJobs || [];
                                    modalData.open = true;
                                }
                            }
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Terjadi kesalahan saat memuat detail lowongan.');
                    });
            } catch (error) {
                console.error('Error handling modal:', error);
            }
        }
        
        // Juga tetap dengarkan event untuk kompatibilitas
        document.addEventListener('DOMContentLoaded', () => {
            document.addEventListener('show-lowongan-detail', (event) => {
                console.log('Event received:', event.detail);
                if (event.detail && event.detail.id) {
                    showLowonganDetail(event.detail.id);
                }
            });
        });
    </script>
    
    @stack('scripts')
</body>
</html>