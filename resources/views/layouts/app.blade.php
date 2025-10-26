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
    <script src="{{ asset('js/navbar.js') }}"></script>
    <script src="{{ asset('js/job-application.js') }}" defer></script>
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js" integrity="sha384-4t4y0bVg8oX5Bz3S+qjZ+l5JlJj5P0JZ5S5Z5KJL6FZ5K6N4M3MN3al9mYlwj8" crossorigin="anonymous"></script>
    <script>
        document.addEventListener('alpine:init', () => {
            // Inisialisasi mobile menu terlebih dahulu
            Alpine.data('mobileMenu', () => ({
                open: false,
                init() {
                    // Inisialisasi di sini
                },
                toggle() {
                    this.open = !this.open;
                    document.body.style.overflow = this.open ? 'hidden' : '';
                    console.log('Mobile menu toggled:', this.open);
                },
                close() {
                    this.open = false;
                    document.body.style.overflow = '';
                    console.log('Mobile menu closed');
                }
            }));

            // Inisialisasi komponen dropdown
            Alpine.data('dropdown', () => ({
                open: false,
                toggle() {
                    this.open = !this.open;
                    this.$nextTick(() => {
                        if (this.open) {
                            const dropdown = this.$el.nextElementSibling;
                            if (dropdown) {
                                const rect = dropdown.getBoundingClientRect();
                                const isOutOfViewport = rect.bottom > window.innerHeight;
                                
                                if (isOutOfViewport) {
                                    dropdown.style.maxHeight = (window.innerHeight - rect.top - 20) + 'px';
                                    dropdown.style.overflowY = 'auto';
                                }
                            }
                        }
                    });
                },
                close() {
                    this.open = false;
                },
                isActive: false
            }));
        });
    </script>
    
    <!-- Custom Styles -->
    <style>
        /* Navbar Styles */
        nav {
            position: sticky;
            top: 0;
            z-index: 1000;
            transition: all 0.3s ease;
        }
        
        nav.scrolled {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        
        .nav-link {
            font-family: 'Poppins', sans-serif;
            padding: 0.5rem 1rem;
            position: relative;
            display: inline-flex;
            align-items: center;
            color: #374151;
            text-decoration: none;
            transition: color 0.2s ease;
            font-size: 0.9375rem;
            line-height: 1.5rem;
        }
        
        .nav-link:hover {
            color: #2563eb;
        }

        .nav-line {
            position: absolute;
            bottom: 0;
            left: 1rem;
            width: calc(100% - 2rem);
            height: 2px;
            background-color: #2563eb;
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s ease;
        }

        .nav-link:hover .nav-line,
        .nav-link:focus .nav-line {
            transform: scaleX(1);
        }
        
        /* Dropdown styles */
        .dropdown {
            position: relative;
            display: inline-block;
        }
        
        .dropdown-menu {
            position: absolute;
            top: 100%;
            left: 0;
            z-index: 50;
            min-width: 16rem;
            padding: 0.5rem 0;
            margin-top: 0.5rem;
            background-color: white;
            border-radius: 0.5rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            opacity: 0;
            visibility: hidden;
            transform: translateY(8px);
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid #e5e7eb;
        }
        
        .dropdown:hover .dropdown-menu,
        .dropdown:focus-within .dropdown-menu,
        .dropdown-menu:focus-within {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
            pointer-events: auto;
        }
        
        /* Ensure dropdown stays open when hovering over it */
        .dropdown-menu:hover {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        
        .dropdown-item {
            display: block;
            padding: 0.5rem 1rem;
            color: #374151;
            font-size: 0.875rem;
            line-height: 1.25rem;
            text-decoration: none;
            transition: background-color 0.2s;
            white-space: nowrap;
        }
        
        .dropdown-item:hover {
            background-color: #f3f4f6;
        }
        
        /* Auth buttons */
        .auth-buttons {
            display: flex;
            gap: 0.75rem;
            margin-left: 1rem;
        }
        
        .auth-buttons a,
        .auth-buttons button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            font-size: 0.875rem;
            line-height: 1.25rem;
            font-weight: 500;
            transition: all 0.2s ease;
            text-decoration: none;
        }
        
        .auth-buttons a:hover,
        .auth-buttons button:hover {
            transform: translateY(-1px);
        }
        
        /* Mobile menu */
        .mobile-menu {
            display: none;
            background-color: white;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            overflow-y: auto;
            max-height: calc(100vh - 4rem);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            -webkit-overflow-scrolling: touch;
        }
        
        .mobile-menu[style*='display: block'] {
            display: block;
            animation: slideDown 0.3s ease-out;
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Mobile dropdown items */
        .mobile-menu .dropdown-item {
            padding-left: 2rem;
            padding-right: 1rem;
            color: #4b5563;
            font-size: 0.9375rem;
            line-height: 1.5rem;
        }
        
        .mobile-menu .dropdown-item:hover {
            background-color: #f9fafb;
        }
        
        /* Mobile menu toggle button */
        .mobile-menu-button {
            transition: all 0.2s ease;
        }
        
        .mobile-menu-button:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.5);
            border-radius: 0.375rem;
        }
        
        /* Responsive adjustments */
        @media (max-width: 767px) {
            .mobile-menu-button {
                display: block;
                background: none;
                border: none;
                cursor: pointer;
                padding: 0.5rem;
                color: #4b5563;
            }
            
            .mobile-menu-button:hover {
                color: #2563eb;
            }
            
            .mobile-menu {
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                z-index: 50;
                border-top: 1px solid #e5e7eb;
            }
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
        <nav class="bg-white shadow-md" x-data="mobileMenu()" @keydown.escape="close()">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <!-- Logo -->
                    <div class="flex items-center">
                        <a href="/" class="flex-shrink-0 flex items-center">
                            <img src="/images/logo.png" alt="Logo" class="h-8 w-auto mr-2">
                            <span class="text-xl font-bold text-blue-600">TSMnakerpare</span>
                        </a>
                    </div>

                    <!-- Desktop Menu -->
                    <div class="hidden md:flex items-center space-x-1">
                        <div class="desktop-menu">
                            <!-- Bidang Dropdown -->
                            <div class="dropdown group">
                                <button class="nav-link flex items-center">
                                    Bidang
                                    <span class="nav-line"></span>
                                    <svg class="ml-1 h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                <div class="dropdown-menu">
                                    <a href="/bidang/sekretariat" class="dropdown-item">Sekretariat</a>
                                    <a href="/bidang/penempatan-pelatihan" class="dropdown-item">Bidang Penempatan dan Pelatihan</a>
                                    <a href="/bidang/hubungan-industrial" class="dropdown-item">Bidang Hubungan Industrial</a>
                                    <a href="/bidang/koperasi-usaha-mikro" class="dropdown-item">Bidang Koperasi dan Usaha Mikro</a>
                                    <a href="/bidang/uptd-balai-latihan-kerja" class="dropdown-item">UPTD Balai Latihan Kerja</a>
                                </div>
                            </div>
                            
                            <!-- Regular Menu Items -->
                            <a href="#berita" class="nav-link" data-section="berita">Berita<span class="nav-line"></span></a>
                            <a href="#layanan" class="nav-link" data-section="layanan">Layanan<span class="nav-line"></span></a>
                            <a href="#tentang" class="nav-link" data-section="tentang">Tentang Kami<span class="nav-line"></span></a>
                            <a href="#hubungi" class="nav-link" data-section="hubungi">Hubungi Kami<span class="nav-line"></span></a>
                        </div>
                        
                        <!-- Auth Buttons -->
                        <div class="auth-buttons">
                            @guest
                                <a href="{{ route('login') }}" class="text-blue-600 border border-blue-600 hover:bg-blue-50">Login</a>
                                <a href="{{ route('register') }}" class="text-white bg-blue-600 hover:bg-blue-700">Register</a>
                            @else
                                <a href="{{ route('dashboard') }}" class="text-blue-600 hover:bg-blue-50">Dashboard</a>
                                <form method="POST" action="{{ route('logout') }}" class="inline">
                                    @csrf
                                    <button type="submit" class="text-blue-600 hover:bg-blue-50">Logout</button>
                                </form>
                            @endguest
                        </div>
                    </div>
                    
                    <!-- Mobile menu button -->
                    <div class="md:hidden flex items-center">
                        <button @click="toggle()" 
                                type="button" 
                                class="p-2 rounded-md text-gray-500 hover:text-gray-600 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                :aria-expanded="open"
                                aria-controls="mobile-menu"
                                x-html="open ? 
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
                                
                            <span class="sr-only">Buka menu</span>
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Mobile Menu -->
            <div x-show="open" 
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-2"
                 @click.away="close()" 
                 class="md:hidden bg-white shadow-lg" 
                 id="mobile-menu"
                 style="display: none;">
                <div class="px-2 pt-2 pb-3 space-y-1">
                    <!-- Mobile Bidang Dropdown -->
                    <div x-data="{ open: false }" class="border-b border-gray-200">
                        <button @click="open = !open" 
                                type="button" 
                                class="flex justify-between items-center w-full px-4 py-3 text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none"
                                :aria-expanded="open">
                            <span>Bidang</span>
                            <svg :class="{'transform rotate-180': open}" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div x-show="open" 
                             x-collapse
                             class="pl-4 bg-gray-50">
                            <a href="/bidang/sekretariat" class="block px-4 py-2 text-base font-medium text-gray-600 hover:bg-gray-100 rounded">Sekretariat</a>
                            <a href="/bidang/penempatan-pelatihan" class="block px-4 py-2 text-base font-medium text-gray-600 hover:bg-gray-100 rounded">Bidang Penempatan dan Pelatihan</a>
                            <a href="/bidang/hubungan-industrial" class="block px-4 py-2 text-base font-medium text-gray-600 hover:bg-gray-100 rounded">Bidang Hubungan Industrial</a>
                            <a href="/bidang/koperasi-usaha-mikro" class="block px-4 py-2 text-base font-medium text-gray-600 hover:bg-gray-100 rounded">Bidang Koperasi dan Usaha Mikro</a>
                            <a href="/bidang/uptd-balai-latihan-kerja" class="block px-4 py-2 text-base font-medium text-gray-600 hover:bg-gray-100 rounded">UPTD Balai Latihan Kerja</a>
                        </div>
                    </div>
                    
                    <!-- Other Mobile Menu Items -->
                    <a href="#berita" class="block px-4 py-3 text-base font-medium text-gray-700 hover:bg-gray-50 border-b border-gray-100" data-section="berita">Berita</a>
                    <a href="#layanan" class="block px-4 py-3 text-base font-medium text-gray-700 hover:bg-gray-50 border-b border-gray-100" data-section="layanan">Layanan</a>
                    <a href="#tentang" class="block px-4 py-3 text-base font-medium text-gray-700 hover:bg-gray-50 border-b border-gray-100" data-section="tentang">Tentang Kami</a>
                    <a href="#hubungi" class="block px-4 py-3 text-base font-medium text-gray-700 hover:bg-gray-50 border-b border-gray-100" data-section="hubungi">Hubungi Kami</a>
                    
                    <!-- Mobile Auth Buttons -->
                    <div class="pt-2 pb-4 px-4 space-y-2 border-t border-gray-200 mt-2">
                        @guest
                            <a href="{{ route('login') }}" class="block w-full px-4 py-2 text-center text-base font-medium text-blue-600 border border-blue-600 rounded-md hover:bg-blue-50 transition duration-150">
                                Login
                            </a>
                            <a href="{{ route('register') }}" class="block w-full px-4 py-2 text-center text-base font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700 transition duration-150">
                                Register
                            </a>
                        @else
                            <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-base font-medium text-gray-700 hover:bg-gray-50 rounded-md">
                                Dashboard
                            </a>
                            <form method="POST" action="{{ route('logout') }}" class="w-full">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-base font-medium text-gray-700 hover:bg-gray-50 rounded-md">
                                    Logout
                                </button>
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
    
    <!-- FAQ Button Component -->
    @php
        $isAdminPanel = request()->is('admin*') || request()->is('filament*');
    @endphp
    @if(!$isAdminPanel)
        @include('components.faq-button')
    @endif
    
    <script>
        // Inisialisasi Alpine.js untuk komponen FAQ
        document.addEventListener('alpine:init', () => {
            // Pastikan komponen FAQ diinisialisasi dengan benar
            Alpine.data('faq', () => ({
                open: false,
                toggle() {
                    this.open = !this.open;
                },
                close() {
                    this.open = false;
                }
            }));
        });
    </script>
</body>
</html>