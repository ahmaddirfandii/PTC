@props(['id' => 'lowonganDetailModal'])

<div id="{{ $id }}" 
    x-data="{
        open: false,
        lowonganId: null,
        lowongan: null,
        showConfirmation: false,
        applyUrl: '',
        isLoading: false,
        relatedJobs: [],
        
        // Show confirmation dialog
        confirmApply(url) {
            this.applyUrl = url;
            this.showConfirmation = true;
        },
        
        // Handle confirmed application
        handleConfirmedApply() {
            if (this.applyUrl) {
                window.open(this.applyUrl, '_blank');
            }
            this.showConfirmation = false;
            this.open = false;
        },
        
        init() {
            document.addEventListener('show-lowongan-detail', event => {
                console.log('Event received:', event.detail);
                if (event.detail && event.detail.id) {
                    this.showLowongan(event.detail.id);
                }
            });
        },
        
        showLowongan(id) {
            this.open = true;
            this.lowonganId = id;
            this.isLoading = true;
            
            fetch(`/api/lowongan/${id}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Lowongan data:', data);
                    this.lowongan = data.lowongan;
                    this.relatedJobs = data.relatedJobs || [];
                    this.isLoading = false;
                })
                .catch(error => {
                    console.error('Error fetching lowongan data:', error);
                    this.isLoading = false;
                    alert('Terjadi kesalahan saat memuat data. Silakan coba lagi.');
                });
        },
        
        formatDate(dateString) {
            if (!dateString) return '';
            try {
                const date = new Date(dateString);
                return date.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
            } catch (e) {
                return dateString;
            }
        }
}" 
    x-show="open" 
    x-cloak 
    @keydown.escape.window="open = false" 
    style="display: none;"
    class="fixed inset-0 z-50 overflow-y-auto" 
    aria-modal="true" 
    role="dialog">
    
    <!-- Confirmation Dialog -->
    <div x-show="showConfirmation" 
         x-transition:enter="ease-out duration-300" 
         x-transition:enter-start="opacity-0" 
         x-transition:enter-end="opacity-100" 
         x-transition:leave="ease-in duration-200" 
         x-transition:leave-start="opacity-100" 
         x-transition:leave-end="opacity-0" 
         class="fixed inset-0 z-60 overflow-y-auto" 
         style="display: none;"
         @click.self="showConfirmation = false">
        
        <!-- Backdrop with dynamic color based on dashboard -->
        <div class="fixed inset-0"
             :class="{
                'bg-blue-100 bg-opacity-80 backdrop-filter backdrop-blur-sm': window.location.pathname.includes('/dashboard/uk'),
                'bg-green-100 bg-opacity-80 backdrop-filter backdrop-blur-sm': window.location.pathname.includes('/dashboard/akb'),
                'bg-purple-100 bg-opacity-80 backdrop-filter backdrop-blur-sm': window.location.pathname.includes('/dashboard/aktb'),
                'bg-transparent': window.location.pathname.includes('/lowongan'),
                'bg-gray-100 bg-opacity-80 backdrop-filter backdrop-blur-sm': !window.location.pathname.includes('/dashboard') && !window.location.pathname.includes('/lowongan')
             }">
        </div>
        
        <div class="flex items-center justify-center min-h-screen p-4">
            <div x-show="showConfirmation"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="relative bg-white rounded-2xl shadow-xl max-w-md w-full p-6 mx-4 transform transition-all">
                
                <!-- Close Button -->
                <button @click="showConfirmation = false" 
                        class="absolute top-4 right-4 text-gray-400 hover:text-gray-500 transition-colors">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
                
                <!-- Dialog Content -->
                <div class="flex flex-col items-center">
                    <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-blue-100 mb-4">
                        <svg class="h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    
                    <h3 class="text-xl font-semibold text-gray-900 mb-2 text-center">Konfirmasi Lamaran</h3>
                    <p class="text-gray-600 text-center mb-6 px-2">
                        Apakah Anda yakin ingin melamar pekerjaan ini? Anda akan diarahkan ke halaman eksternal untuk melanjutkan proses lamaran.
                    </p>
                    
                    <div class="w-full flex flex-col sm:flex-row gap-3 mt-4">
                        <button type="button" 
                                @click="showConfirmation = false" 
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                            Batal
                        </button>
                        <button type="button" 
                                @click="handleConfirmedApply()" 
                                class="w-full px-4 py-2.5 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                            Ya, Lanjutkan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    }"
    x-show="open" 
    x-cloak 
    @keydown.escape.window="open = false" 
    style="display: none;"
    class="fixed inset-0 z-50 overflow-y-auto" 
    aria-modal="true" 
    role="dialog">
    
    <div class="min-h-screen px-4 flex items-center justify-center">
        <!-- Backdrop with dynamic color based on dashboard -->
        <div x-show="open" 
            x-transition:enter="transition ease-out duration-300" 
            x-transition:enter-start="opacity-0" 
            x-transition:enter-end="opacity-100" 
            x-transition:leave="transition ease-in duration-200" 
            x-transition:leave-start="opacity-100" 
            x-transition:leave-end="opacity-0"
            :class="{
                'fixed inset-0 bg-blue-100 bg-opacity-80 backdrop-filter backdrop-blur-sm': window.location.pathname.includes('/dashboard/uk'),
                'fixed inset-0 bg-green-100 bg-opacity-80 backdrop-filter backdrop-blur-sm': window.location.pathname.includes('/dashboard/akb'),
                'fixed inset-0 bg-purple-100 bg-opacity-80 backdrop-filter backdrop-blur-sm': window.location.pathname.includes('/dashboard/aktb'),
                'fixed inset-0 bg-transparent': window.location.pathname.includes('/lowongan'),
                'fixed inset-0 bg-gray-100 bg-opacity-80 backdrop-filter backdrop-blur-sm': !window.location.pathname.includes('/dashboard') && !window.location.pathname.includes('/lowongan')
            }"
            @click="open = false">
        </div>
        
        <!-- Modal Content -->
        <div x-show="open" 
            x-transition:enter="transition ease-out duration-300" 
            x-transition:enter-start="opacity-0 transform scale-95" 
            x-transition:enter-end="opacity-100 transform scale-100" 
            x-transition:leave="transition ease-in duration-200" 
            x-transition:leave-start="opacity-100 transform scale-100" 
            x-transition:leave-end="opacity-0 transform scale-95" 
            class="relative z-50 w-full max-w-3xl mx-auto my-20 max-h-[calc(100vh-10rem)] overflow-y-auto rounded-2xl shadow-2xl">
            
            <!-- Loading State -->
            <div x-show="isLoading" class="absolute inset-0 flex items-center justify-center bg-white bg-opacity-75 z-10 rounded-2xl">
                <div class="animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-indigo-500"></div>
            </div>
            
            <!-- Modal Header with Close Button -->
            <div class="px-4 sm:px-6 py-4 bg-gradient-to-r from-indigo-600 to-purple-600 relative rounded-t-2xl shadow-lg">
                <button @click="open = false" class="absolute top-3 right-4 text-white hover:text-indigo-200 transition-colors group">
                    <svg class="w-6 h-6 group-hover:rotate-90 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
                
                <template x-if="lowongan">
                    <div>
                        <!-- Tags -->
                        <div class="flex flex-wrap items-center gap-2 mb-3">
                            <template x-if="lowongan.jenis_lowongan">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium" 
                                      :class="lowongan.jenis_lowongan === 'dalam_negeri' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800'">
                                    <span x-text="lowongan.jenis_lowongan === 'dalam_negeri' ? 'Dalam Negeri' : 'Luar Negeri'"></span>
                                </span>
                            </template>
                            <template x-if="lowongan.kategori">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                    <span x-text="lowongan.kategori"></span>
                                </span>
                            </template>
                            <template x-if="lowongan.jenis_pekerjaan">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                    <span x-text="{ 
                                        'penuh_waktu': 'Penuh Waktu',
                                        'paruh_waktu': 'Paruh Waktu', 
                                        'magang': 'Magang', 
                                        'kontrak': 'Kontrak', 
                                        'freelance': 'Freelance' 
                                    }[lowongan.jenis_pekerjaan] || lowongan.jenis_pekerjaan"></span>
                                </span>
                            </template>
                            <template x-if="lowongan.status">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium"
                                      :class="lowongan.status === 'aktif' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800'">
                                    <span x-text="lowongan.status === 'aktif' ? 'Aktif' : 'Tidak Aktif'"></span>
                                </span>
                            </template>
                        </div>
                        
                        <!-- Job Title -->
                        <h1 class="text-xl font-bold text-white mb-2" x-text="lowongan.judul"></h1>
                        
                        <!-- Key Info -->
                        <div class="flex flex-wrap gap-3 text-white text-opacity-90 text-sm">
                            <template x-if="lowongan.created_at">
                                <div class="flex items-center gap-1.5">
                                    <svg class="h-4 w-4 text-white text-opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <span x-text="formatDate(lowongan.created_at)"></span>
                                </div>
                            </template>
                            
                            <template x-if="lowongan.perusahaan">
                                <div class="flex items-center gap-1.5">
                                    <svg class="h-4 w-4 text-white text-opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                    <span x-text="lowongan.perusahaan"></span>
                                </div>
                            </template>
                            
                            <template x-if="lowongan.lokasi">
                                <div class="flex items-center gap-1.5">
                                    <svg class="h-4 w-4 text-white text-opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span x-text="lowongan.lokasi"></span>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>
            </div>
            
            <!-- Modal Body -->
            <div class="p-4 sm:p-6 bg-white overflow-y-auto rounded-b-2xl shadow-lg">
                <template x-if="lowongan">
                    <div class="flex flex-col space-y-4 sm:space-y-6">
                        <!-- Job Image -->
                        <template x-if="lowongan.poster">
                            <div class="mb-6">
                                <img :src="`/storage/${lowongan.poster}`" class="w-full h-auto object-cover rounded-lg shadow-sm" :alt="lowongan.judul">
                            </div>
                        </template>
                        
                        <!-- Main Details -->
                        <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-indigo-100 mb-6">
                            <div class="flex justify-between items-center px-5 py-3 bg-indigo-50 border-b border-indigo-100">
                                <h2 class="text-lg font-semibold text-indigo-800">Informasi Lowongan</h2>
                                
                                <template x-if="lowongan.gaji">
                                    <div class="flex items-center text-indigo-600 font-medium">
                                        <span x-text="lowongan.gaji"></span>
                                    </div>
                                </template>
                            </div>
                            
                            <div class="p-5 space-y-4">
                                <!-- Company & Location -->
                                <template x-if="lowongan.perusahaan">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center">
                                            <svg class="h-6 w-6 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                            </svg>
                                        </div>
                                        <div class="ml-4">
                                            <h3 class="text-lg font-medium text-gray-900" x-text="lowongan.perusahaan"></h3>
                                            <template x-if="lowongan.lokasi">
                                                <p class="text-gray-600 mt-1">
                                                    <svg class="inline h-4 w-4 mr-1 text-gray-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
                                                    </svg>
                                                    <span x-text="lowongan.lokasi"></span>
                                                </p>
                                            </template>
                                        </div>
                                    </div>
                                </template>
                                
                                <!-- Date Info -->
                                <template x-if="lowongan.created_at">
                                    <div class="flex items-center text-gray-600 text-sm">
                                        <svg class="h-5 w-5 text-indigo-500 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        <span>Diposting: <span x-text="formatDate(lowongan.created_at)"></span></span>
                                    </div>
                                </template>
                                
                                <!-- Apply Button -->
                                <div class="pt-4">
                                    @if(auth()->check() && auth()->user()->role === 'hrd')
                                        <div class="relative group">
                                            <button 
                                                disabled
                                                class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-100 text-indigo-700 cursor-not-allowed relative"
                                                aria-describedby="hrd-tooltip"
                                            >
                                                <svg class="-ml-1 mr-2 h-5 w-5 text-indigo-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd" />
                                                </svg>
                                                Tidak Tersedia
                                            </button>
                                            <div id="hrd-tooltip" role="tooltip" class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 z-[9999] hidden group-hover:block w-64 px-4 py-3 text-sm text-indigo-900 bg-indigo-50 border border-indigo-200 rounded-lg shadow-xl transition-opacity duration-300 transform">
                                                <div class="flex items-center">
                                                    <svg class="w-4 h-4 mr-2 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h2a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                                    </svg>
                                                    <span class="font-medium">Informasi</span>
                                                </div>
                                                <p class="mt-1 text-indigo-700">Akun HRD tidak dapat melamar lowongan. Silakan gunakan akun pencari kerja untuk melamar.</p>
                                                <div class="absolute w-3 h-3 -bottom-1.5 left-1/2 -translate-x-1/2 bg-indigo-50 border-r border-b border-indigo-200 transform rotate-45"></div>
                                            </div>
                                        </div>
                                    @elseif(!auth()->check() || auth()->user()->role !== 'hrd')
                                        <template x-if="lowongan.link_pendaftaran">
                                            <button @click="confirmApply(lowongan.link_pendaftaran)" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors duration-200">
                                                <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M10.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L12.586 11H5a1 1 0 110-2h7.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                                </svg>
                                                Lamar Sekarang
                                            </button>
                                        </template>

                                        <template x-if="!lowongan.link_pendaftaran">
                                            <button @click="confirmApply(lowongan.link_pendaftaran)" class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors duration-200">
                                                <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                                </svg>
                                                Lamar Sekarang
                                            </button>
                                        </template>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <!-- Job Description -->
                        <template x-if="lowongan.deskripsi">
                            <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-indigo-100 mb-6">
                                <div class="px-5 py-3 bg-indigo-50 border-b border-indigo-100">
                                    <h2 class="text-lg font-semibold text-indigo-800">Deskripsi Pekerjaan</h2>
                                </div>
                                <div class="p-5">
                                    <!-- Fix text wrapping with white-space: normal and word-break -->
                                    <div x-html="lowongan.deskripsi" class="prose prose-indigo max-w-none whitespace-normal break-words"></div>
                                </div>
                            </div>
                        </template>
                        
                        <!-- Qualifications -->
                        <template x-if="lowongan.kualifikasi">
                            <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-indigo-100 mb-6">
                                <div class="px-5 py-3 bg-indigo-50 border-b border-indigo-100">
                                    <h2 class="text-lg font-semibold text-indigo-800">Kualifikasi</h2>
                                </div>
                                <div class="p-5">
                                    <!-- Fix text wrapping with white-space: normal and word-break -->
                                    <div x-html="lowongan.kualifikasi" class="prose prose-indigo max-w-none whitespace-normal break-words"></div>
                                </div>
                            </div>
                        </template>
                        
                        <!-- Related Jobs -->
                        <template x-if="relatedJobs && relatedJobs.length > 0">
                            <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-indigo-100 mb-6">
                                <div class="px-5 py-3 bg-indigo-50 border-b border-indigo-100">
                                    <h2 class="text-lg font-semibold text-indigo-800">Lowongan Serupa</h2>
                                </div>
                                <div class="p-5">
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <template x-for="job in relatedJobs" :key="job.id">
                                            <div class="border border-gray-100 rounded-lg hover:border-indigo-200 transition-all duration-200">
                                                <a href="#" 
                                                   @click.prevent="showLowongan(job.id)"
                                                   class="block hover:bg-gray-50 transition-colors p-4">
                                                    <template x-if="job.judul">
                                                        <h3 class="font-medium text-indigo-700 mb-1" x-text="job.judul"></h3>
                                                    </template>
                                                    
                                                    <div class="flex flex-wrap text-sm text-gray-500 items-center gap-2">
                                                        <template x-if="job.perusahaan">
                                                            <span x-text="job.perusahaan"></span>
                                                        </template>
                                                        
                                                        <template x-if="job.created_at">
                                                            <div class="flex items-center gap-1">
                                                                <span class="text-gray-400">•</span>
                                                                <span x-text="formatDate(job.created_at)"></span>
                                                            </div>
                                                        </template>
                                                    </div>
                                                    
                                                    <div class="flex flex-wrap gap-2 mt-2">
                                                        <template x-if="job.kategori">
                                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-indigo-100 text-indigo-800">
                                                                <span x-text="job.kategori"></span>
                                                            </span>
                                                        </template>
                                                        
                                                        <template x-if="job.jenis_lowongan">
                                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium" 
                                                                  :class="job.jenis_lowongan === 'dalam_negeri' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800'">
                                                                <span x-text="job.jenis_lowongan === 'dalam_negeri' ? 'Dalam Negeri' : 'Luar Negeri'"></span>
                                                            </span>
                                                        </template>
                                                    </div>
                                                </a>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </template>
            </div>
        </div>
    </div>
</div>
